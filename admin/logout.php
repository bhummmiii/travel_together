<?php
require_once 'includes/config.php';
session_unset();
session_destroy();
session_start();
set_flash('success', 'Admin logged out successfully.');
header("Location: " . ADMIN_URL . "/index.php");
exit();
