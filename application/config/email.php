<?php defined('BASEPATH') OR exit('No direct script access allowed');

$config = array(
    'protocol' => 'smtp', // 'mail', 'sendmail', or 'smtp'
    'smtp_host' => env('SMTP_HOST', 'smtp.googlemail.com'),
    'smtp_port' => (int) env('SMTP_PORT', 465),
    'smtp_user' => env('SMTP_USER', ''),
    'smtp_pass' => env('SMTP_PASS', ''),
    'smtp_crypto' => env('SMTP_CRYPTO', 'ssl'), // 'ssl' or 'tls'
    'mailtype' => 'html', // 'text' or 'html'
    'smtp_timeout' => '4', // in seconds
    'charset' => 'utf-8',
    'wordwrap' => TRUE,
);
