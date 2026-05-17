<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Order_model', 'order_model');
    }

    public function index()
    {
        $monthly_sales = $this->order_model->monthly_sales(date('Y'))->result();
        $monthly_map = array();
        $month_labels = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');

        foreach ($monthly_sales as $item) {
            $monthly_map[(int) $item->bulan] = array(
                'total_order' => (int) $item->total_order,
                'total_qty' => (int) $item->total_qty
            );
        }

        $chart_order_data = array();
        $chart_qty_data = array();

        for ($month = 1; $month <= 12; $month++) {
            $chart_order_data[] = isset($monthly_map[$month]) ? $monthly_map[$month]['total_order'] : 0;
            $chart_qty_data[] = isset($monthly_map[$month]) ? $monthly_map[$month]['total_qty'] : 0;
        }

        $this->render_admin('template/content', array(
            'summary' => $this->order_model->dashboard_summary(),
            'dashboard_orders' => $this->order_model->dashboard_orders(8)->result(),
            'month_labels' => $month_labels,
            'chart_order_data' => $chart_order_data,
            'chart_qty_data' => $chart_qty_data
        ));
    }
}
