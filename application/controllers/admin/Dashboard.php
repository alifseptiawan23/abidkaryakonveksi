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

        $fabric_recommendations = $this->order_model->fabric_purchase_recommendations(6);
        $fabric_chart_labels = array();
        $fabric_chart_data = array();

        foreach ($fabric_recommendations as $fabric) {
            $fabric_chart_labels[] = $fabric->nama_kain;
            $fabric_chart_data[] = (int) $fabric->estimasi_minggu_depan;
        }

        $this->render_admin('template/content', array(
            'summary' => $this->order_model->dashboard_summary(),
            'attention_orders' => $this->order_model->attention_orders(6)->result(),
            'status_breakdown' => $this->order_model->status_breakdown()->result(),
            'fabric_recommendations' => $fabric_recommendations,
            'top_fabric_colors' => $this->order_model->top_fabric_colors(8)->result(),
            'top_products' => $this->order_model->top_products(5)->result(),
            'month_labels' => $month_labels,
            'chart_order_data' => $chart_order_data,
            'chart_qty_data' => $chart_qty_data,
            'fabric_chart_labels' => $fabric_chart_labels,
            'fabric_chart_data' => $fabric_chart_data
        ));
    }
}
