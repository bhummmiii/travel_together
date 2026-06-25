<?php
require_once 'includes/config.php';
session_unset();
session_destroy();
session_start();
set_flash('success', 'You have been logged out successfully.');
header("Location: " . SITE_URL . "/index.php");
exit();
