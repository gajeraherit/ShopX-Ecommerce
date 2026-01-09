<?php

/**
 * ShopX E-Commerce - User Logout
 * Destroy user session and redirect
 */

require_once '../config/config.php';

// Destroy session
session_destroy();

// Redirect to homepage
header('Location: ' . SITE_URL . '/index.php');
exit();
