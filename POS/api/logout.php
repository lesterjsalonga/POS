<?php
/**
 * Logout API Endpoint
 */

require_once '../config/config.php';

header('Content-Type: application/json');

// Destroy session
session_destroy();

sendJsonResponse(['success' => true, 'message' => 'Logged out successfully']);
?>
