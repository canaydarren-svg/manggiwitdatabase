<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ── Change this to your actual URL ────────────────────────────
$config['base_url'] = 'http://localhost/mang-inasar-ci3/';

$config['index_page']        = '';   // blank = no index.php in URL
$config['uri_protocol']      = 'AUTO';
$config['url_suffix']        = '';
$config['language']          = 'english';
$config['charset']           = 'UTF-8';
$config['enable_hooks']      = FALSE;
$config['subclass_prefix']   = 'MY_';
$config['composer_autoload'] = FALSE;
$config['permitted_uri_chars']= 'a-z 0-9~%.:_\-';
$config['allow_get_array']   = TRUE;
$config['enable_query_strings'] = FALSE;
$config['controller_trigger']= 'c';
$config['function_trigger']  = 'm';
$config['directory_trigger'] = 'd';
$config['error_prefix']      = '<p>';
$config['error_suffix']      = '</p>';
$config['log_threshold']     = 1;
$config['log_path']          = '';
$config['log_file_extension']= '';
$config['log_file_permissions'] = 0644;
$config['log_date_format']   = 'Y-m-d H:i:s';
$config['cache_path']        = '';
$config['cache_query_string']= FALSE;
$config['encryption_key']    = 'mang_inasar_secret_key_2025';
$config['sess_driver']       = 'files';
$config['sess_cookie_name']  = 'mi_session';
$config['sess_expiration']   = 7200;
$config['sess_save_path']    = NULL;
$config['sess_match_ip']     = FALSE;
$config['sess_time_to_update']= 300;
$config['sess_regenerate_destroy'] = FALSE;
$config['cookie_prefix']     = 'mi_';
$config['cookie_domain']     = '';
$config['cookie_path']       = '/';
$config['cookie_secure']     = FALSE;
$config['cookie_httponly']   = FALSE;
$config['csrf_protection']   = FALSE; // enable in production
$config['csrf_token_name']   = 'csrf_token';
$config['csrf_cookie_name']  = 'csrf_cookie';
$config['csrf_expire']       = 7200;
$config['csrf_regenerate']   = TRUE;
$config['csrf_exclude_uris'] = array();
$config['compress_output']   = FALSE;
$config['time_reference']    = 'local';
$config['rewrite_short_tags']= FALSE;
$config['proxy_ips']         = '';

// Upload folder
$config['upload_path'] = FCPATH . 'assets/images/food/';
$config['delivery_fee'] = 50.00;
