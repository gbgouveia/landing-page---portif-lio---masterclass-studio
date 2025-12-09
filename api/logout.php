<?php
/**
 * API para Logout
 * MasterClass Studio
 */

require_once __DIR__ . '/../includes/auth.php';

Auth::logout();
header('Location: ' . dirname(dirname($_SERVER['PHP_SELF'])) . '/index.php');
exit;
?>
