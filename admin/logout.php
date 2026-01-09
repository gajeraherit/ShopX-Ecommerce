<?php

/**
 * ShopX E-Commerce - Admin Logout
 * Destroy admin session and redirect
 */

require_once '../config/config.php';

// Destroy session
session_destroy();

// Redirect to admin login
header('Location: ' . SITE_URL . '/admin/login.php');
exit();
