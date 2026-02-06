<?php
// Updated driver_detection.php

// Initialize camera
function initializeCamera() {
    // Camera initialization code goes here
    // Fix for Arabic language support
    if (strpos($_SERVER['HTTP_ACCEPT_LANGUAGE'], 'ar') !== false) {
        // Load Arabic resources
    }
}

// Logout functionality
function logout() {
    // Ensure user session is cleared
    session_start();
    session_unset();
    session_destroy();
    header('Location: login.php?logout=1');
    exit();
}

initializeCamera();
// Additional code for driver detection
?>