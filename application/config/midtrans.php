<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Midtrans environment configuration
|--------------------------------------------------------------------------
| Credentials are read exclusively from server environment variables so
| production keys never become part of the repository.
*/
$hosting_settings = array();
if (ENVIRONMENT === 'production' && is_file(APPPATH . 'config/hosting.php')) {
    $loaded_hosting_settings = include APPPATH . 'config/hosting.php';
    $hosting_settings = is_array($loaded_hosting_settings) ? $loaded_hosting_settings : array();
}
$hosting_midtrans = isset($hosting_settings['midtrans']) && is_array($hosting_settings['midtrans'])
    ? $hosting_settings['midtrans']
    : array();

$midtrans_production_value = getenv('MIDTRANS_IS_PRODUCTION');
$default_midtrans_production = isset($hosting_midtrans['is_production'])
    ? ($hosting_midtrans['is_production'] ? 'true' : 'false')
    : 'false';
$midtrans_is_production = filter_var(
    $midtrans_production_value !== FALSE ? $midtrans_production_value : $default_midtrans_production,
    FILTER_VALIDATE_BOOLEAN
);

$midtrans_server_key = getenv('MIDTRANS_SERVER_KEY');
$midtrans_client_key = getenv('MIDTRANS_CLIENT_KEY');
$midtrans_notification_url = getenv('MIDTRANS_NOTIFICATION_URL');
$config['server_key'] = trim((string) ($midtrans_server_key !== FALSE ? $midtrans_server_key : (isset($hosting_midtrans['server_key']) ? $hosting_midtrans['server_key'] : '')));
$config['client_key'] = trim((string) ($midtrans_client_key !== FALSE ? $midtrans_client_key : (isset($hosting_midtrans['client_key']) ? $hosting_midtrans['client_key'] : '')));
$config['is_production'] = $midtrans_is_production;
$config['is_sanitized'] = TRUE;
$config['is_3ds'] = TRUE;
$config['expiry_hours'] = 24;
$config['notification_url'] = trim((string) ($midtrans_notification_url !== FALSE ? $midtrans_notification_url : (isset($hosting_midtrans['notification_url']) ? $hosting_midtrans['notification_url'] : '')));

// Local-only credentials may override environment variables during
// development. This file is excluded from Git and must never be deployed.
$midtrans_local_path = APPPATH . 'config/midtrans_local.php';
if (ENVIRONMENT !== 'production' && is_file($midtrans_local_path)) {
    $midtrans_local = include $midtrans_local_path;

    if (is_array($midtrans_local)) {
        foreach (array('server_key', 'client_key', 'notification_url') as $key) {
            if (isset($midtrans_local[$key])) {
                $config[$key] = trim((string) $midtrans_local[$key]);
            }
        }

        if (array_key_exists('is_production', $midtrans_local)) {
            $midtrans_is_production = (bool) $midtrans_local['is_production'];
            $config['is_production'] = $midtrans_is_production;
        }
    }
}

$config['snap_js_url'] = $midtrans_is_production
    ? 'https://app.midtrans.com/snap/snap.js'
    : 'https://app.sandbox.midtrans.com/snap/snap.js';

// The UI stays usable without credentials, but payment buttons are disabled.
$config['is_configured'] = $config['server_key'] !== '' && $config['client_key'] !== '';
