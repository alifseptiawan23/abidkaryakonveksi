<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Thin wrapper around the official Midtrans SDK.
 *
 * Keeping SDK configuration here prevents controllers from knowing secrets
 * and gives Sandbox and Production exactly the same application flow.
 */
class Midtrans_service
{
    private $CI;
    private $settings = array();

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->config->load('midtrans', TRUE);
        $this->settings = (array) $this->CI->config->item('midtrans');

        if (!class_exists('\Midtrans\Config')) {
            throw new RuntimeException('SDK Midtrans belum tersedia. Jalankan composer install.');
        }

        \Midtrans\Config::$serverKey = $this->get('server_key');
        \Midtrans\Config::$isProduction = (bool) $this->get('is_production', FALSE);
        \Midtrans\Config::$isSanitized = (bool) $this->get('is_sanitized', TRUE);
        \Midtrans\Config::$is3ds = (bool) $this->get('is_3ds', TRUE);

        if ($this->get('notification_url') !== '') {
            \Midtrans\Config::$overrideNotifUrl = $this->get('notification_url');
        }
    }

    /**
     * Create one Snap transaction for either DP or final payment.
     */
    public function create_snap_transaction(array $params, $idempotency_key)
    {
        $this->assert_configured();

        \Midtrans\Config::$paymentIdempotencyKey = (string) $idempotency_key;

        try {
            $response = \Midtrans\Snap::createTransaction($params);
        } finally {
            // Static SDK configuration must not leak into the next request.
            \Midtrans\Config::$paymentIdempotencyKey = NULL;
        }

        return $response;
    }

    /** Fetch authoritative transaction state directly from Midtrans. */
    public function get_transaction_status($midtrans_order_id)
    {
        $this->assert_configured();
        return \Midtrans\Transaction::status((string) $midtrans_order_id);
    }

    /**
     * Validate the SHA-512 signature supplied in a classic Midtrans webhook.
     */
    public function verify_notification_signature(array $payload)
    {
        foreach (array('order_id', 'status_code', 'gross_amount', 'signature_key') as $field) {
            if (!isset($payload[$field])) {
                return FALSE;
            }
        }

        $expected = hash(
            'sha512',
            $payload['order_id']
            . $payload['status_code']
            . $payload['gross_amount']
            . $this->get('server_key')
        );

        return hash_equals($expected, (string) $payload['signature_key']);
    }

    public function get($key, $default = '')
    {
        return array_key_exists($key, $this->settings) ? $this->settings[$key] : $default;
    }

    public function is_configured()
    {
        return (bool) $this->get('is_configured', FALSE);
    }

    private function assert_configured()
    {
        if (!$this->is_configured()) {
            throw new RuntimeException('Konfigurasi Midtrans belum lengkap di environment server.');
        }
    }
}
