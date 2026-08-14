<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Customer payment endpoints and public Midtrans notification endpoint.
 *
 * Browser callbacks are intentionally never used to mark an order as paid.
 * Only a verified server-to-server notification may change payment state.
 */
class Payment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Payment_model', 'payment_model');
        $this->load->library('Midtrans_service');
        $this->load->library('session');
    }

    public function create_dp($id_order)
    {
        return $this->create_payment((int) $id_order, 'dp');
    }

    public function create_final($id_order)
    {
        return $this->create_payment((int) $id_order, 'pelunasan');
    }

    /**
     * Reconcile a customer's latest transaction with Midtrans. This enables
     * safe Sandbox localhost testing without trusting Snap browser callbacks.
     */
    public function sync($id_order)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            return $this->json_response(405, array('success' => FALSE, 'message' => 'Method tidak diizinkan.'));
        }

        if (!$this->is_customer_logged_in()) {
            return $this->json_response(401, array('success' => FALSE, 'message' => 'Silakan login kembali.'));
        }

        $order = $this->payment_model->find_owned_order(
            (int) $id_order,
            (int) $this->session->userdata('id_customer')
        );
        $payment = $order ? $this->payment_model->find_latest_payment($order->id) : NULL;

        if (!$order || !$payment) {
            return $this->json_response(404, array('success' => FALSE, 'message' => 'Transaksi tidak ditemukan.'));
        }

        try {
            $response = $this->midtrans_service->get_transaction_status($payment->midtrans_order_id);
            $payload = (array) $response;
            $transaction_status = isset($payload['transaction_status'])
                ? strtolower((string) $payload['transaction_status'])
                : '';
            $fraud_status = isset($payload['fraud_status'])
                ? strtolower((string) $payload['fraud_status'])
                : '';
            $amount = $this->parse_idr_amount(isset($payload['gross_amount']) ? $payload['gross_amount'] : NULL);

            if ($transaction_status === '' || $amount !== (int) $payment->gross_amount) {
                return $this->json_response(422, array('success' => FALSE, 'message' => 'Status atau nominal Midtrans tidak sesuai.'));
            }

            $raw_payload = json_encode($payload, JSON_UNESCAPED_SLASHES);
            $this->db->trans_begin();
            $this->payment_model->update_payment(
                $payment->id,
                $this->build_payment_update($payload, $transaction_status, $fraud_status, $raw_payload)
            );
            $this->apply_order_payment_state($payment, $transaction_status, $fraud_status);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return $this->json_response(500, array('success' => FALSE, 'message' => 'Status belum dapat disinkronkan.'));
            }

            $this->db->trans_commit();
            $updated_order = $this->payment_model->find_owned_order(
                $order->id,
                (int) $this->session->userdata('id_customer')
            );

            return $this->json_response(200, array(
                'success' => TRUE,
                'message' => $this->is_success_status($transaction_status, $fraud_status)
                    ? 'Pembayaran terverifikasi dan status pesanan diperbarui.'
                    : 'Status pembayaran berhasil disinkronkan.',
                'status' => $updated_order->status,
                'payment_status' => $updated_order->payment_status
            ));
        } catch (Throwable $exception) {
            log_message('error', 'Sinkronisasi Midtrans gagal: ' . $exception->getMessage());
            return $this->json_response(502, array(
                'success' => FALSE,
                'message' => 'Status Midtrans belum dapat diperiksa. Silakan coba lagi.'
            ));
        }
    }

    /**
     * Receive classic Snap/Core API HTTP notifications from Midtrans.
     */
    public function notification()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            return $this->json_response(405, array('success' => FALSE, 'message' => 'Method tidak diizinkan.'));
        }

        if (!$this->midtrans_service->is_configured()) {
            return $this->json_response(503, array('success' => FALSE, 'message' => 'Midtrans belum dikonfigurasi.'));
        }

        $raw_payload = (string) $this->input->raw_input_stream;
        $payload = json_decode($raw_payload, TRUE);

        if (!is_array($payload) || empty($payload['order_id'])) {
            return $this->json_response(400, array('success' => FALSE, 'message' => 'Payload tidak valid.'));
        }

        $event_hash = hash('sha256', $raw_payload);

        // Midtrans may retry a notification; duplicate delivery is successful.
        $existing_notification = $this->payment_model->find_notification_by_hash($event_hash);
        if ($existing_notification && in_array($existing_notification->processing_status, array('processed', 'ignored'), TRUE)) {
            return $this->json_response(200, array('success' => TRUE, 'message' => 'Notifikasi sudah diproses.'));
        }

        $payment = $this->payment_model->find_by_midtrans_order_id($payload['order_id']);
        $notification_data = array(
            'id_payment' => $payment ? $payment->id : NULL,
            'midtrans_order_id' => (string) $payload['order_id'],
            'transaction_id' => isset($payload['transaction_id']) ? (string) $payload['transaction_id'] : NULL,
            'event_hash' => $event_hash,
            'transaction_status' => isset($payload['transaction_status']) ? (string) $payload['transaction_status'] : NULL,
            'payload' => $raw_payload,
            'processing_status' => 'received',
            'processing_message' => NULL,
            'received_at' => date('Y-m-d H:i:s')
        );

        if ($existing_notification) {
            $notification_id = (int) $existing_notification->id;
            $this->payment_model->update_notification($notification_id, $notification_data);
        } else {
            $notification_id = $this->payment_model->insert_notification($notification_data);
        }

        if (!$payment) {
            $this->fail_notification($notification_id, 'Midtrans order ID tidak dikenal.');
            return $this->json_response(404, array('success' => FALSE, 'message' => 'Transaksi tidak ditemukan.'));
        }

        if (!$this->midtrans_service->verify_notification_signature($payload)) {
            $this->fail_notification($notification_id, 'Signature webhook tidak valid.');
            return $this->json_response(403, array('success' => FALSE, 'message' => 'Signature tidak valid.'));
        }

        $notification_amount = $this->parse_idr_amount(isset($payload['gross_amount']) ? $payload['gross_amount'] : NULL);

        if ($notification_amount === NULL || $notification_amount !== (int) $payment->gross_amount) {
            $this->fail_notification($notification_id, 'Nominal webhook tidak sesuai database.', TRUE);
            return $this->json_response(422, array('success' => FALSE, 'message' => 'Nominal tidak sesuai.'));
        }

        $transaction_status = isset($payload['transaction_status'])
            ? strtolower((string) $payload['transaction_status'])
            : '';
        $fraud_status = isset($payload['fraud_status'])
            ? strtolower((string) $payload['fraud_status'])
            : '';

        if ($transaction_status === '') {
            $this->fail_notification($notification_id, 'Status transaksi tidak tersedia.', TRUE);
            return $this->json_response(422, array('success' => FALSE, 'message' => 'Status transaksi tidak tersedia.'));
        }

        $already_successful = in_array($payment->transaction_status, array('capture', 'settlement'), TRUE)
            && strtolower((string) $payment->fraud_status) !== 'challenge'
            && strtolower((string) $payment->fraud_status) !== 'deny';

        // A late expire/cancel notification must never downgrade settled money.
        if ($already_successful && !in_array($transaction_status, array('capture', 'settlement'), TRUE)) {
            $this->payment_model->update_notification($notification_id, array(
                'is_signature_valid' => 1,
                'processing_status' => 'ignored',
                'processing_message' => 'Status sukses tidak diturunkan oleh notifikasi terlambat.',
                'processed_at' => date('Y-m-d H:i:s')
            ));

            return $this->json_response(200, array('success' => TRUE, 'message' => 'Notifikasi diabaikan dengan aman.'));
        }

        $payment_update = $this->build_payment_update($payload, $transaction_status, $fraud_status, $raw_payload);

        $this->db->trans_begin();
        $this->payment_model->update_payment($payment->id, $payment_update);
        $this->apply_order_payment_state($payment, $transaction_status, $fraud_status);
        $this->payment_model->update_notification($notification_id, array(
            'is_signature_valid' => 1,
            'processing_status' => 'processed',
            'processing_message' => 'Notifikasi berhasil diproses.',
            'processed_at' => date('Y-m-d H:i:s')
        ));

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            log_message('error', 'Gagal memproses webhook Midtrans untuk ' . $payload['order_id']);
            return $this->json_response(500, array('success' => FALSE, 'message' => 'Notifikasi belum dapat diproses.'));
        }

        $this->db->trans_commit();
        return $this->json_response(200, array('success' => TRUE, 'message' => 'Notifikasi berhasil diproses.'));
    }

    private function create_payment($id_order, $stage)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            return $this->json_response(405, array('success' => FALSE, 'message' => 'Method tidak diizinkan.'));
        }

        if (!$this->is_customer_logged_in()) {
            return $this->json_response(401, array('success' => FALSE, 'message' => 'Silakan login kembali.'));
        }

        $id_customer = (int) $this->session->userdata('id_customer');
        $this->db->trans_begin();
        $order = $this->payment_model->lock_order($id_order, $id_customer);

        if (!$order) {
            $this->db->trans_rollback();
            return $this->json_response(404, array('success' => FALSE, 'message' => 'Order tidak ditemukan.'));
        }

        $eligibility_error = $this->validate_payment_eligibility($order, $stage);
        if ($eligibility_error !== '') {
            $this->db->trans_rollback();
            return $this->json_response(422, array('success' => FALSE, 'message' => $eligibility_error));
        }

        if (!$this->midtrans_service->is_configured()) {
            $this->db->trans_rollback();
            return $this->json_response(503, array('success' => FALSE, 'message' => 'Pembayaran online belum dikonfigurasi.'));
        }

        $active_payment = $this->payment_model->find_active_payment($id_order, $stage);
        if ($active_payment && !empty($active_payment->snap_token)) {
            $this->db->trans_commit();
            return $this->json_response(200, array(
                'success' => TRUE,
                'snap_token' => $active_payment->snap_token,
                'payment_stage' => $stage
            ));
        }

        if ($active_payment) {
            $this->db->trans_rollback();
            return $this->json_response(409, array(
                'success' => FALSE,
                'message' => 'Transaksi sedang disiapkan. Silakan coba beberapa saat lagi.'
            ));
        }

        $amount = $this->calculate_stage_amount($order->total_harga, $stage);
        if ($amount <= 0) {
            $this->db->trans_rollback();
            return $this->json_response(422, array('success' => FALSE, 'message' => 'Nominal pembayaran tidak valid.'));
        }

        $attempt = $this->payment_model->next_attempt_number($id_order, $stage);
        $stage_code = $stage === 'dp' ? 'DP' : 'FINAL';
        $midtrans_order_id = $order->no_transaksi . '-' . $stage_code . '-' . sprintf('%02d', $attempt);
        $idempotency_key = hash('sha256', $midtrans_order_id . '|' . $amount);
        $expiry_hours = (int) $this->midtrans_service->get('expiry_hours', 24);
        $expiry_hours = $expiry_hours > 0 ? $expiry_hours : 24;

        $id_payment = $this->payment_model->insert_payment(array(
            'id_order' => $id_order,
            'payment_stage' => $stage,
            'attempt_number' => $attempt,
            'midtrans_order_id' => $midtrans_order_id,
            'idempotency_key' => $idempotency_key,
            'gross_amount' => $amount,
            'currency' => 'IDR',
            'transaction_status' => 'created',
            'expiry_time' => date('Y-m-d H:i:s', time() + ($expiry_hours * 3600)),
            'created_at' => date('Y-m-d H:i:s')
        ));

        if ($this->db->trans_status() === FALSE || !$id_payment) {
            $this->db->trans_rollback();
            return $this->json_response(500, array('success' => FALSE, 'message' => 'Transaksi belum dapat dibuat.'));
        }

        $this->db->trans_commit();

        try {
            $params = $this->build_snap_params($order, $stage, $midtrans_order_id, $amount);
            $response = $this->midtrans_service->create_snap_transaction($params, $idempotency_key);

            $this->payment_model->update_payment($id_payment, array(
                'snap_token' => isset($response->token) ? $response->token : NULL,
                'redirect_url' => isset($response->redirect_url) ? $response->redirect_url : NULL,
                'initial_response_payload' => json_encode($response, JSON_UNESCAPED_SLASHES),
                'updated_at' => date('Y-m-d H:i:s')
            ));

            if (empty($response->token)) {
                throw new RuntimeException('Midtrans tidak mengembalikan Snap Token.');
            }

            return $this->json_response(200, array(
                'success' => TRUE,
                'snap_token' => $response->token,
                'payment_stage' => $stage
            ));
        } catch (Throwable $exception) {
            $this->payment_model->update_payment($id_payment, array(
                'transaction_status' => 'api_error',
                'status_message' => substr($exception->getMessage(), 0, 255),
                'updated_at' => date('Y-m-d H:i:s')
            ));
            log_message('error', 'Midtrans create transaction gagal: ' . $exception->getMessage());

            return $this->json_response(502, array(
                'success' => FALSE,
                'message' => 'Midtrans belum dapat membuat transaksi. Silakan coba lagi.'
            ));
        }
    }

    private function validate_payment_eligibility($order, $stage)
    {
        if ($order->status === 'Batal' || $order->payment_status === 'cancelled') {
            return 'Order sudah dibatalkan.';
        }

        if ($stage === 'dp') {
            if (in_array($order->payment_status, array('dp_paid', 'final_pending', 'paid'), TRUE)) {
                return 'DP untuk order ini sudah dibayar.';
            }

            if ($order->status !== 'Menunggu DP' || empty($order->price_locked_at)) {
                return 'Harga harus dikonfirmasi admin sebelum DP dapat dibayar.';
            }

            return '';
        }

        if ($order->payment_status === 'paid') {
            return 'Order ini sudah lunas.';
        }

        if (!in_array($order->payment_status, array('dp_paid', 'final_pending'), TRUE)) {
            return 'DP harus lunas sebelum melakukan pelunasan.';
        }

        if ($order->status !== 'Pelunasan') {
            return 'Pelunasan tersedia setelah admin menyelesaikan tahap produksi.';
        }

        return '';
    }

    private function calculate_stage_amount($total_harga, $stage)
    {
        $total = (float) $total_harga;

        if ($total <= 0 || floor($total) !== $total) {
            return 0;
        }

        $total = (int) $total;
        $dp = intdiv($total, 2);
        return $stage === 'dp' ? $dp : $total - $dp;
    }

    private function build_snap_params($order, $stage, $midtrans_order_id, $amount)
    {
        $name = trim((string) $order->nama_lengkap);
        if ($name === '') {
            $name = (string) $order->username;
        }

        $label = $stage === 'dp' ? 'DP 50%' : 'Pelunasan';
        $params = array(
            'transaction_details' => array(
                'order_id' => $midtrans_order_id,
                'gross_amount' => (int) $amount
            ),
            'item_details' => array(array(
                'id' => $stage === 'dp' ? 'DP' : 'FINAL',
                'price' => (int) $amount,
                'quantity' => 1,
                'name' => substr($label . ' ' . $order->no_transaksi, 0, 50)
            )),
            'customer_details' => array(
                'first_name' => substr($name, 0, 50),
                'email' => (string) $order->email,
                'phone' => (string) $order->no_wa
            ),
            'expiry' => array(
                'start_time' => date('Y-m-d H:i:s O'),
                'unit' => 'hour',
                'duration' => (int) $this->midtrans_service->get('expiry_hours', 24)
            )
        );

        return $params;
    }

    private function build_payment_update(array $payload, $transaction_status, $fraud_status, $raw_payload)
    {
        return array(
            'transaction_id' => isset($payload['transaction_id']) ? (string) $payload['transaction_id'] : NULL,
            'payment_type' => isset($payload['payment_type']) ? (string) $payload['payment_type'] : NULL,
            'transaction_status' => $transaction_status,
            'fraud_status' => $fraud_status !== '' ? $fraud_status : NULL,
            'status_code' => isset($payload['status_code']) ? (string) $payload['status_code'] : NULL,
            'status_message' => isset($payload['status_message']) ? substr((string) $payload['status_message'], 0, 255) : NULL,
            'transaction_time' => $this->normalize_datetime(isset($payload['transaction_time']) ? $payload['transaction_time'] : NULL),
            'settlement_time' => $this->normalize_datetime(isset($payload['settlement_time']) ? $payload['settlement_time'] : NULL),
            'expiry_time' => $this->normalize_datetime(isset($payload['expiry_time']) ? $payload['expiry_time'] : NULL),
            'paid_at' => $this->is_success_status($transaction_status, $fraud_status) ? date('Y-m-d H:i:s') : NULL,
            'last_notification_at' => date('Y-m-d H:i:s'),
            'latest_notification_payload' => $raw_payload,
            'updated_at' => date('Y-m-d H:i:s')
        );
    }

    private function apply_order_payment_state($payment, $transaction_status, $fraud_status)
    {
        $is_success = $this->is_success_status($transaction_status, $fraud_status);
        $is_pending = $transaction_status === 'pending'
            || ($transaction_status === 'capture' && $fraud_status === 'challenge');
        $is_failure = in_array($transaction_status, array('deny', 'cancel', 'expire', 'failure'), TRUE)
            || ($transaction_status === 'capture' && $fraud_status === 'deny');

        if ($is_success) {
            if ($payment->payment_stage === 'dp') {
                $this->payment_model->update_order($payment->id_order, array(
                    'payment_status' => 'dp_paid',
                    'status' => 'Proses'
                ));
            } else {
                $this->payment_model->update_order($payment->id_order, array(
                    'payment_status' => 'paid',
                    'status' => 'Selesai',
                    'payment_completed_at' => date('Y-m-d H:i:s')
                ));
            }
            return;
        }

        if ($is_pending) {
            $this->payment_model->update_order($payment->id_order, array(
                'payment_status' => $payment->payment_stage === 'dp' ? 'dp_pending' : 'final_pending'
            ));
            return;
        }

        if ($is_failure && $this->payment_model->is_latest_attempt(
            $payment->id_order,
            $payment->payment_stage,
            $payment->attempt_number
        )) {
            $this->payment_model->update_order($payment->id_order, array(
                'payment_status' => $payment->payment_stage === 'dp' ? 'unpaid' : 'dp_paid'
            ));
        }
    }

    private function is_success_status($transaction_status, $fraud_status)
    {
        return $transaction_status === 'settlement'
            || ($transaction_status === 'capture'
                && $fraud_status !== 'challenge'
                && $fraud_status !== 'deny');
    }

    private function parse_idr_amount($value)
    {
        $value = trim((string) $value);
        if (!preg_match('/^([0-9]+)(?:\.0{1,2})?$/', $value, $matches)) {
            return NULL;
        }

        return (int) $matches[1];
    }

    private function normalize_datetime($value)
    {
        if (empty($value)) {
            return NULL;
        }

        $timestamp = strtotime((string) $value);
        return $timestamp ? date('Y-m-d H:i:s', $timestamp) : NULL;
    }

    private function fail_notification($notification_id, $message, $signature_valid = FALSE)
    {
        $this->payment_model->update_notification($notification_id, array(
            'is_signature_valid' => $signature_valid ? 1 : 0,
            'processing_status' => 'failed',
            'processing_message' => $message,
            'processed_at' => date('Y-m-d H:i:s')
        ));
    }

    private function is_customer_logged_in()
    {
        return $this->session->userdata('logged_in')
            && $this->session->userdata('role') === 'user'
            && (int) $this->session->userdata('id_customer') > 0;
    }

    private function json_response($status_code, array $payload)
    {
        // Return a refreshed token when CSRF regeneration is enabled so AJAX
        // payment retries can continue without reloading the whole page.
        if ($this->config->item('csrf_protection')) {
            $payload['csrf'] = array(
                'name' => $this->security->get_csrf_token_name(),
                'hash' => $this->security->get_csrf_hash()
            );
        }

        return $this->output
            ->set_status_header((int) $status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload));
    }
}
