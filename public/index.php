<?php

// Load configuration
$data = require __DIR__ . '/../config/data.php';

// Handle Form Submission
$success_message = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    // Basic Validation
    if (!empty($name) && !empty($email) && !empty($message)) {
        // In a real application, you would send an email here.
        // For this portfolio template, we will simulate a successful send.
        
        // Example mail usage (requires server setup):
        // mail($data['contact']['email'], "Portfolio Contact: $subject", $message, "From: $email");

        // Log to a file for demonstration purposes
        $log_entry = date('Y-m-d H:i:s') . " - From: $name ($email) - Subject: $subject - Message: $message" . PHP_EOL;
        file_put_contents(__DIR__ . '/../contact_log.txt', $log_entry, FILE_APPEND);

        $success_message = "Thank you, $name! Your message has been sent successfully.";
    }
}

// Render Template
require __DIR__ . '/../templates/home.php';
