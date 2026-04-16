<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ── Customer Routes ───────────────────────────────────────────
$route['default_controller'] = 'Home';
$route['404_override']       = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['login']              = 'Auth/login';
$route['login/post']         = 'Auth/do_login';
$route['register']           = 'Auth/register';
$route['register/post']      = 'Auth/do_register';
$route['logout']             = 'Auth/logout';

// Menu & Orders
$route['menu']               = 'Home/menu';
$route['track']              = 'Home/track';
$route['track/(:any)']       = 'Home/track_order/$1';

// Cart (AJAX)
$route['cart/add']           = 'Cart/add';
$route['cart/update']        = 'Cart/update';
$route['cart/remove']        = 'Cart/remove';
$route['cart/get']           = 'Cart/get';
$route['cart/clear']         = 'Cart/clear';

// Orders (AJAX)
$route['order/place']        = 'Order/place';
$route['order/track']        = 'Order/track';

// API (JSON)
$route['api/menu']           = 'Api/menu';
$route['api/featured']       = 'Api/featured';
$route['api/categories']     = 'Api/categories';
$route['api/settings']       = 'Api/settings';

// ── Admin Routes ──────────────────────────────────────────────
$route['admin']                      = 'Admin/dashboard';
$route['admin/dashboard']            = 'Admin/dashboard';
$route['admin/login']                = 'Admin/login';
$route['admin/login/post']           = 'Admin/do_login';
$route['admin/logout']               = 'Admin/logout';

// Admin Orders
$route['admin/orders']               = 'Admin/orders';
$route['admin/orders/update_status'] = 'Admin/update_order_status';
$route['admin/orders/detail/(:num)'] = 'Admin/order_detail/$1';

// Admin Menu
$route['admin/menu']                 = 'Admin/menu_items';
$route['admin/menu/add']             = 'Admin/add_item';
$route['admin/menu/edit/(:num)']     = 'Admin/edit_item/$1';
$route['admin/menu/delete/(:num)']   = 'Admin/delete_item/$1';

// Admin Customers
$route['admin/customers']            = 'Admin/customers';

// Admin Settings
$route['admin/settings']             = 'Admin/settings';
$route['admin/settings/save']        = 'Admin/save_settings';
$route['admin/settings/password']    = 'Admin/change_password';
$route['admin/settings/username']    = 'Admin/change_username';
$route['admin/settings/gcash']       = 'Admin/save_gcash';
