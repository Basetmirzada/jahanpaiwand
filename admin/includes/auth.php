<?php
require_once dirname(__DIR__, 2) . '/includes/db.php';
secure_session_init();
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . base_url('admin/login.php'));
    exit;
}
