<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'User';
$route['dashboard_abidkonveksi'] = 'admin/dashboard';
$route['dashboard_abidkonveksi/index'] = 'admin/dashboard';
$route['dashboard_abidkonveksi/lihat_produk'] = 'admin/products';
$route['dashboard_abidkonveksi/tambah_produk'] = 'admin/products/tambah';
$route['dashboard_abidkonveksi/simpan_produk'] = 'admin/products/simpan';
$route['dashboard_abidkonveksi/edit_produk/(:num)'] = 'admin/products/edit/$1';
$route['dashboard_abidkonveksi/update_produk'] = 'admin/products/update';
$route['dashboard_abidkonveksi/hapus_produk/(:num)'] = 'admin/products/hapus/$1';
$route['dashboard_abidkonveksi/tambah_produk_baru'] = 'admin/products/tambah_baru';
$route['dashboard_abidkonveksi/lihat_customer'] = 'admin/customers';
$route['dashboard_abidkonveksi/tambah_customer'] = 'admin/customers/tambah';
$route['dashboard_abidkonveksi/simpan_customer'] = 'admin/customers/simpan';
$route['dashboard_abidkonveksi/edit_customer/(:num)'] = 'admin/customers/edit/$1';
$route['dashboard_abidkonveksi/update_customer'] = 'admin/customers/update';
$route['dashboard_abidkonveksi/hapus_customer/(:num)'] = 'admin/customers/hapus/$1';
$route['dashboard_abidkonveksi/lihat_orders'] = 'admin/orders';
$route['dashboard_abidkonveksi/tambah_orders'] = 'admin/orders/tambah';
$route['dashboard_abidkonveksi/simpan_orders'] = 'admin/orders/simpan';
$route['dashboard_abidkonveksi/edit_orders/(:num)'] = 'admin/orders/edit/$1';
$route['dashboard_abidkonveksi/update_orders'] = 'admin/orders/update';
$route['dashboard_abidkonveksi/update_status_orders'] = 'admin/orders/update_status';
$route['dashboard_abidkonveksi/hapus_orders/(:num)'] = 'admin/orders/hapus/$1';
$route['dashboard_abidkonveksi/cetak_orders/(:num)'] = 'admin/orders/cetak/$1';
$route['dashboard_abidkonveksi/download_desain/(:num)'] = 'admin/orders/download_desain/$1';
$route['dashboard_abidkonveksi/order_notifications'] = 'admin/notifications/orders';
$route['dashboard_abidkonveksi/report'] = 'admin/report';
$route['dashboard_abidkonveksi/report/cetak'] = 'admin/report/cetak';
$route['dashboard_abidkonveksi/cetak_report'] = 'admin/report/cetak';
$route['dashboard_abidkonveksi/lihat_jenis_kain'] = 'admin/jenis_kain';
$route['dashboard_abidkonveksi/tambah_jenis_kain'] = 'admin/jenis_kain/tambah';
$route['dashboard_abidkonveksi/simpan_jenis_kain'] = 'admin/jenis_kain/simpan';
$route['dashboard_abidkonveksi/edit_jenis_kain/(:num)'] = 'admin/jenis_kain/edit/$1';
$route['dashboard_abidkonveksi/update_jenis_kain'] = 'admin/jenis_kain/update';
$route['dashboard_abidkonveksi/hapus_jenis_kain/(:num)'] = 'admin/jenis_kain/hapus/$1';
$route['dashboard_abidkonveksi/lihat_warna'] = 'admin/warna';
$route['dashboard_abidkonveksi/tambah_warna'] = 'admin/warna/tambah';
$route['dashboard_abidkonveksi/simpan_warna'] = 'admin/warna/simpan';
$route['dashboard_abidkonveksi/edit_warna/(:num)'] = 'admin/warna/edit/$1';
$route['dashboard_abidkonveksi/update_warna'] = 'admin/warna/update';
$route['dashboard_abidkonveksi/hapus_warna/(:num)'] = 'admin/warna/hapus/$1';
$route['dashboard_abidkonveksi/lihat_media_cetak'] = 'admin/media_cetak';
$route['dashboard_abidkonveksi/tambah_media_cetak'] = 'admin/media_cetak/tambah';
$route['dashboard_abidkonveksi/simpan_media_cetak'] = 'admin/media_cetak/simpan';
$route['dashboard_abidkonveksi/edit_media_cetak/(:num)'] = 'admin/media_cetak/edit/$1';
$route['dashboard_abidkonveksi/update_media_cetak'] = 'admin/media_cetak/update';
$route['dashboard_abidkonveksi/hapus_media_cetak/(:num)'] = 'admin/media_cetak/hapus/$1';
$route['dashboard_abidkonveksi/lihat_kombinasi_warna'] = 'admin/kombinasi_warna';
$route['dashboard_abidkonveksi/tambah_kombinasi_warna'] = 'admin/kombinasi_warna/tambah';
$route['dashboard_abidkonveksi/simpan_kombinasi_warna'] = 'admin/kombinasi_warna/simpan';
$route['dashboard_abidkonveksi/edit_kombinasi_warna/(:num)'] = 'admin/kombinasi_warna/edit/$1';
$route['dashboard_abidkonveksi/update_kombinasi_warna'] = 'admin/kombinasi_warna/update';
$route['dashboard_abidkonveksi/hapus_kombinasi_warna/(:num)'] = 'admin/kombinasi_warna/hapus/$1';
$route['dashboard_abidkonveksi/lihat_varian_baju'] = 'admin/varian_baju';
$route['dashboard_abidkonveksi/tambah_varian_baju'] = 'admin/varian_baju/tambah';
$route['dashboard_abidkonveksi/simpan_varian_baju'] = 'admin/varian_baju/simpan';
$route['dashboard_abidkonveksi/edit_varian_baju/(:num)'] = 'admin/varian_baju/edit/$1';
$route['dashboard_abidkonveksi/update_varian_baju'] = 'admin/varian_baju/update';
$route['dashboard_abidkonveksi/hapus_varian_baju/(:num)'] = 'admin/varian_baju/hapus/$1';
$route['dashboard_abidkonveksi/lihat_ukuran'] = 'admin/orders';
$route['dashboard_abidkonveksi/tambah_ukuran'] = 'admin/orders/tambah';
$route['dashboard_abidkonveksi/simpan_ukuran'] = 'admin/orders/tambah';
$route['dashboard_abidkonveksi/edit_ukuran/(:num)'] = 'admin/orders';
$route['dashboard_abidkonveksi/update_ukuran'] = 'admin/orders';
$route['dashboard_abidkonveksi/hapus_ukuran/(:num)'] = 'admin/orders';
$route['customer'] = 'user/dashboard';
$route['customer/katalog'] = 'user/katalog';
$route['customer/order'] = 'user/order';
$route['customer/order/kirim'] = 'user/submit_order';
$route['customer/checkout/(:num)'] = 'user/checkout/$1';
$route['customer/mulai-order'] = 'user/mulai_order';
$route['customer/mulai-order/(:num)'] = 'user/mulai_order/$1';
$route['customer/profile'] = 'user/profile';
$route['customer/profile/update'] = 'user/update_profile';
$route['customer/history'] = 'user/history';
$route['customer/cetak-order/(:num)'] = 'user/cetak_order/$1';
$route['customer/payment/dp/(:num)'] = 'payment/create_dp/$1';
$route['customer/payment/pelunasan/(:num)'] = 'payment/create_final/$1';
$route['customer/payment/sinkronisasi/(:num)'] = 'payment/sync/$1';
$route['payment/midtrans/notification'] = 'payment/notification';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
