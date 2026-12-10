<?php

$baseUrl = "http://localhost:8000";

$passed = 0;
$failed = 0;

function testEndpoint($name, $url, $method, $expectedStatus, $body = null)
{
    global $passed, $failed;

    $options = [
        "http" => [
            "method" => $method,
            "ignore_errors" => true,
            "header" => "Content-Type: application/json\r\n"
        ]
    ];

    if ($body !== null) {
        $options["http"]["content"] = json_encode($body);
    }

    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);

    $status = 0;

    if (isset($http_response_header[0])) {
        preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches);
        $status = isset($matches[1]) ? (int)$matches[1] : 0;
    }

    if ($status === $expectedStatus) {
        echo "PASS: $name\n";
        $passed++;
    } else {
        echo "FAIL: $name - Expected $expectedStatus, got $status\n";
        $failed++;
    }
}

// Test 1: Health endpoint
testEndpoint(
    "Health check",
    "$baseUrl/health",
    "GET",
    200
);

// Test 2: Get existing transfer
testEndpoint(
    "Get transfer",
    "$baseUrl/transfers/11",
    "GET",
    200
);

// Test 3: Invalid transfer amount
testEndpoint(
    "Reject invalid transfer amount",
    "$baseUrl/transfers",
    "POST",
    400,
    [
        "customer_id" => 1,
        "recipient_id" => 1,
        "amount" => 5
    ]
);

echo "\nTests passed: $passed\n";
echo "Tests failed: $failed\n";

if ($failed > 0) {
    exit(1);
}

echo "All API tests passed!\n";

?>