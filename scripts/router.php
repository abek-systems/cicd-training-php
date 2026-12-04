<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/style.css') return false;
require dirname(__DIR__) . '/public/index.php';
