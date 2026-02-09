<?php
require_once __DIR__ . '/../src/EmailHelper.php';

function assertEquals($expected, $actual, $message) {
    if ($expected === $actual) {
        echo "PASS: $message\n";
    } else {
        echo "FAIL: $message\n";
        echo "  Expected: " . var_export($expected, true) . "\n";
        echo "  Actual:   " . var_export($actual, true) . "\n";
        exit(1);
    }
}

echo "Running tests...\n";

// Test composeMessage
assertEquals(
    "Name: John Doe\nEmail:	john@example.com\nWrote the following: \n\nHello",
    EmailHelper::composeMessage("John Doe", "john@example.com", "Hello"),
    "composeMessage should return correctly formatted string"
);

// Test getHeaders
assertEquals(
    "From: john@example.com",
    EmailHelper::getHeaders("john@example.com"),
    "getHeaders should return correctly formatted From header"
);

echo "All tests passed!\n";
