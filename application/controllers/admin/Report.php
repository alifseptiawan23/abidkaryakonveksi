<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends MY_Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Report_model', 'report_model');
    }

    public function index()
    {
        $filters = $this->filters();
        $data = $this->report_data($filters);
        $this->render_admin('report/vreport', $data);
    }

    public function cetak()
    {
        $filters = $this->filters();
        $data = $this->report_data($filters);
        $this->load->view('admin/report/vcetak_report', $data);
    }

    private function report_data($filters)
    {
        $report_types = $this->report_types();
        $report_type = isset($report_types[$filters['jenis_report']]) ? $filters['jenis_report'] : 'ringkasan_penjualan';

        $result = $this->get_report_result($report_type, $filters);

        return array(
            'report_types' => $report_types,
            'report_type' => $report_type,
            'report_title' => $report_types[$report_type],
            'filters' => $filters,
            'status_options' => $this->status_options(),
            'customer_options' => $this->report_model->customers_options(),
            'produk_options' => $this->report_model->products_options(),
            'jenis_kain_options' => $this->report_model->jenis_kain_options(),
            'media_cetak_options' => $this->report_model->media_cetak_options(),
            'varian_options' => $this->report_model->varian_options(),
            'kombinasi_warna_options' => $this->report_model->kombinasi_warna_options(),
            'result' => $result,
            'totals' => $this->report_model->totals($filters),
            'print_url' => site_url('dashboard_abidkonveksi/cetak_report?' . http_build_query($filters))
        );
    }

    private function get_report_result($report_type, $filters)
    {
        switch ($report_type) {
            case 'status_order':
                return $this->report_model->status_report($filters);
            case 'produk_terlaris':
                return $this->report_model->top_products($filters);
            case 'customer':
                return $this->report_model->customers($filters);
            case 'omzet_bulanan':
                return $this->report_model->monthly_revenue($filters);
            case 'biaya_tambahan':
                return $this->report_model->additional_costs($filters);
            case 'detail_order':
                return $this->report_model->detail_orders($filters);
            case 'ringkasan_penjualan':
            default:
                return $this->report_model->sales_summary($filters);
        }
    }

    private function filters()
    {
        $tanggal_awal = trim((string) $this->input->get('tanggal_awal', TRUE));
        $tanggal_akhir = trim((string) $this->input->get('tanggal_akhir', TRUE));

        if ($tanggal_awal === '') {
            $tanggal_awal = date('Y-m-01');
        }

        if ($tanggal_akhir === '') {
            $tanggal_akhir = date('Y-m-t');
        }

        return array(
            'jenis_report' => $this->clean_report_type($this->input->get('jenis_report', TRUE)),
            'tanggal_awal' => $this->valid_date_or_default($tanggal_awal, date('Y-m-01')),
            'tanggal_akhir' => $this->valid_date_or_default($tanggal_akhir, date('Y-m-t')),
            'status' => trim((string) $this->input->get('status', TRUE)),
            'id_customer' => $this->clean_int_filter('id_customer'),
            'id_produk' => $this->clean_int_filter('id_produk'),
            'id_jenis_kain' => $this->clean_int_filter('id_jenis_kain'),
            'id_media_cetak' => $this->clean_int_filter('id_media_cetak'),
            'id_varian' => $this->clean_int_filter('id_varian'),
            'id_kombinasi_warna' => $this->clean_int_filter('id_kombinasi_warna')
        );
    }

    private function clean_report_type($value)
    {
        $value = trim((string) $value);
        return isset($this->report_types()[$value]) ? $value : 'ringkasan_penjualan';
    }

    private function clean_int_filter($field)
    {
        $value = trim((string) $this->input->get($field, TRUE));
        return ctype_digit($value) && (int) $value > 0 ? (int) $value : '';
    }

    private function valid_date_or_default($date, $default)
    {
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date ? $date : $default;
    }

    private function report_types()
    {
        return array(
            'ringkasan_penjualan' => 'Ringkasan Penjualan',
            'status_order' => 'Report Status Order',
            'produk_terlaris' => 'Report Produk Terlaris',
            'customer' => 'Report Customer',
            'omzet_bulanan' => 'Report Omzet Bulanan',
            'biaya_tambahan' => 'Report Biaya Tambahan',
            'detail_order' => 'Report Detail Order'
        );
    }

    private function status_options()
    {
        return array(
            'Menunggu Konfirmasi',
            'Menunggu DP',
            'Proses',
            'Pelunasan',
            'Selesai',
            'Batal'
        );
    }
}
