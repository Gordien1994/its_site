<?php
session_start();
require_once __DIR__ . '/includes/csrf.php';

if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
