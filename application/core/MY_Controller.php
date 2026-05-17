<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }
}

class MY_Admin_Controller extends MY_Controller
{
    protected $minimum_order_qty = 12;
    protected $size_fields = array('s', 'm', 'l', 'xl', '2xl', '3xl', '4xl', '5xl');

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
    }

    protected function render_admin($view, $data = array())
    {
        $this->load->view('admin/template/head');
        $this->load->view('admin/template/navbar');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/' . $view, $data);
        $this->load->view('admin/template/footer');
    }

    protected function get_size_inputs()
    {
        $size_inputs = array();

        foreach ($this->size_fields as $field) {
            $size_inputs[$field] = max(0, (int) $this->input->post('size_' . $field));
        }

        return $size_inputs;
    }

    protected function calculate_total_qty($size_inputs)
    {
        return array_sum($size_inputs);
    }

    protected function build_size_breakdown($order)
    {
        $size_map = array(
            'S' => isset($order->s) ? $order->s : 0,
            'M' => isset($order->m) ? $order->m : 0,
            'L' => isset($order->l) ? $order->l : 0,
            'XL' => isset($order->xl) ? $order->xl : 0,
            '2XL' => isset($order->size_2xl) ? $order->size_2xl : 0,
            '3XL' => isset($order->size_3xl) ? $order->size_3xl : 0,
            '4XL' => isset($order->size_4xl) ? $order->size_4xl : 0,
            '5XL' => isset($order->size_5xl) ? $order->size_5xl : 0
        );

        $result = array();

        foreach ($size_map as $label => $qty) {
            if ((int) $qty > 0) {
                $result[] = $label . ': ' . $qty;
            }
        }

        return $result;
    }
}
