<?php
session_start();
require_once '../includes/db.php';
session_destroy();
header('Location: '.base_url('admin/login.php'));
exit;
