
<?php

require_once __DIR__ . '/../includes/functions.php';

$passed = 0;
$failed = 0;

function runTest($testName, $condition) {
    global $passed, $failed;

    if ($condition) {
        echo "[PASS] $testName" . PHP_EOL;
        $passed++;
    } else {
        echo "[FAIL] $testName" . PHP_EOL;
        $failed++;
    }
}

echo "====================================\n";
echo "IMAGE UPLOAD AUTOMATED TESTING\n";
echo "====================================\n\n";

// Test 1: No file was supplied
$result = upload_image(
    null,
    sys_get_temp_dir() . '/lost_found_test/'
);

runTest(
    "Missing upload returns the default image",
    $result === 'default.png'
);

// Test 2: Upload error
$result = upload_image(
    [
        'error' => UPLOAD_ERR_NO_FILE
    ],
    sys_get_temp_dir() . '/lost_found_test/'
);

runTest(
    "Upload error returns the default image",
    $result === 'default.png'
);

// Test 3: Reject unsupported file extension
$result = upload_image(
    [
        'name' => 'document.pdf',
        'tmp_name' => '',
        'size' => 50000,
        'error' => UPLOAD_ERR_OK
    ],
    sys_get_temp_dir() . '/lost_found_test/'
);

runTest(
    "Unsupported file extension is rejected",
    $result === false
);

// Test 4: Reject file larger than 2MB
$result = upload_image(
    [
        'name' => 'large_image.jpg',
        'tmp_name' => '',
        'size' => 3 * 1024 * 1024,
        'error' => UPLOAD_ERR_OK
    ],
    sys_get_temp_dir() . '/lost_found_test/'
);

runTest(
    "Image larger than 2MB is rejected",
    $result === false
);

// Summary
echo "\n====================================\n";
echo "TEST SUMMARY\n";
echo "====================================\n";

echo "Passed: $passed\n";
echo "Failed: $failed\n";
echo "Total: " . ($passed + $failed) . "\n";

if ($failed === 0) {
    echo "\nAll image validation tests passed!\n";
} else {
    echo "\nSome tests failed. Check the results above.\n";
    exit(1);
}

?>
