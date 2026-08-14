<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Persistence layer for two-stage Midtrans payments and webhook audit logs.
 */
class Payment_model extends CI_Model
{
    public function find_owned_order($id_order, $id_customer)
    {
        return $this->db
            ->select('orders.*, users.nama_lengkap, users.username, users.email, users.no_wa')
            ->from('orders')
            ->join('users', 'users.id = orders.id_customer', 'left')
            ->where('orders.id', (int) $id_order)
            ->where('orders.id_customer', (int) $id_customer)
            ->get()
            ->row();
    }

    /** Lock the order row while choosing the next payment attempt. */
    public function lock_order($id_order, $id_customer)
    {
        $sql = 'SELECT orders.*, users.nama_lengkap, users.username, users.email, users.no_wa
                FROM orders
                LEFT JOIN users ON users.id = orders.id_customer
                WHERE orders.id = ? AND orders.id_customer = ?
                FOR UPDATE';

        return $this->db->query($sql, array((int) $id_order, (int) $id_customer))->row();
    }

    public function find_by_midtrans_order_id($midtrans_order_id)
    {
        return $this->db
            ->where('midtrans_order_id', (string) $midtrans_order_id)
            ->get('order_payments')
            ->row();
    }

    public function find_latest_payment($id_order)
    {
        return $this->db
            ->where('id_order', (int) $id_order)
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('order_payments')
            ->row();
    }

    public function find_active_payment($id_order, $stage)
    {
        return $this->db
            ->where('id_order', (int) $id_order)
            ->where('payment_stage', (string) $stage)
            ->where_in('transaction_status', array('created', 'pending', 'challenge'))
            ->group_start()
                ->where('expiry_time IS NULL', NULL, FALSE)
                ->or_where('expiry_time >', date('Y-m-d H:i:s'))
            ->group_end()
            ->order_by('attempt_number', 'DESC')
            ->limit(1)
            ->get('order_payments')
            ->row();
    }

    public function next_attempt_number($id_order, $stage)
    {
        $row = $this->db
            ->select('COALESCE(MAX(attempt_number), 0) AS last_attempt', FALSE)
            ->where('id_order', (int) $id_order)
            ->where('payment_stage', (string) $stage)
            ->get('order_payments')
            ->row();

        return (int) $row->last_attempt + 1;
    }

    public function is_latest_attempt($id_order, $stage, $attempt_number)
    {
        $row = $this->db
            ->select('COALESCE(MAX(attempt_number), 0) AS last_attempt', FALSE)
            ->where('id_order', (int) $id_order)
            ->where('payment_stage', (string) $stage)
            ->get('order_payments')
            ->row();

        return (int) $row->last_attempt === (int) $attempt_number;
    }

    public function insert_payment(array $data)
    {
        $this->db->insert('order_payments', $data);
        return (int) $this->db->insert_id();
    }

    public function update_payment($id_payment, array $data)
    {
        return $this->db
            ->where('id', (int) $id_payment)
            ->update('order_payments', $data);
    }

    public function update_order($id_order, array $data)
    {
        return $this->db
            ->where('id', (int) $id_order)
            ->update('orders', $data);
    }

    public function has_payment_records($id_order)
    {
        return $this->db
            ->where('id_order', (int) $id_order)
            ->count_all_results('order_payments') > 0;
    }

    /** Return the authoritative amount received for one order. */
    public function get_paid_amount($id_order)
    {
        $row = $this->db
            ->select('COALESCE(SUM(gross_amount), 0) AS paid_amount', FALSE)
            ->where('id_order', (int) $id_order)
            ->where_in('transaction_status', array('capture', 'settlement'))
            ->group_start()
                ->where('fraud_status IS NULL', NULL, FALSE)
                ->or_where_not_in('fraud_status', array('challenge', 'deny'))
            ->group_end()
            ->get('order_payments')
            ->row();

        return $row ? (int) $row->paid_amount : 0;
    }

    public function find_notification_by_hash($event_hash)
    {
        return $this->db
            ->where('event_hash', (string) $event_hash)
            ->get('payment_notification_logs')
            ->row();
    }

    public function insert_notification(array $data)
    {
        $this->db->insert('payment_notification_logs', $data);
        return (int) $this->db->insert_id();
    }

    public function update_notification($id_notification, array $data)
    {
        return $this->db
            ->where('id', (int) $id_notification)
            ->update('payment_notification_logs', $data);
    }
}
