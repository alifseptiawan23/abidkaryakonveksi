<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$hosting_google = array();
if (ENVIRONMENT === 'production' && is_file(APPPATH . 'config/hosting.php')) {
    $loaded_hosting_settings = include APPPATH . 'config/hosting.php';
    if (is_array($loaded_hosting_settings) && isset($loaded_hosting_settings['google']) && is_array($loaded_hosting_settings['google'])) {
        $hosting_google = $loaded_hosting_settings['google'];
    }
}

$google_client_id = getenv('GOOGLE_CLIENT_ID');
$google_client_secret = getenv('GOOGLE_CLIENT_SECRET');
$google_redirect_uri = getenv('GOOGLE_REDIRECT_URI');
$config['google_client_id'] = trim((string) ($google_client_id !== FALSE ? $google_client_id : (isset($hosting_google['client_id']) ? $hosting_google['client_id'] : '')));
$config['google_client_secret'] = trim((string) ($google_client_secret !== FALSE ? $google_client_secret : (isset($hosting_google['client_secret']) ? $hosting_google['client_secret'] : '')));
$config['google_redirect_uri'] = trim((string) ($google_redirect_uri !== FALSE ? $google_redirect_uri : (isset($hosting_google['redirect_uri']) ? $hosting_google['redirect_uri'] : '')));

// Local Laragon credentials are kept outside version control.
$google_local_path = APPPATH . 'config/google_local.php';
if (ENVIRONMENT !== 'production' && is_file($google_local_path)) {
    include $google_local_path;
}
