
<?php

// Load database connection and helper functions
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$passed = 0;
$failed = 0;

// Function to display test results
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
echo "DATABASE AUTOMATED TESTING\n";
echo "====================================\n\n";

// TEST 1: Database connection
runTest(
    "Database connection is successful",
    $conn instanceof mysqli
);

// TEST 2: Count all categories
$categoryCount = get_count(
    $conn,
    "SELECT COUNT(*) FROM categories"
);

runTest(
    "get_count() counts categories",
    is_int($categoryCount) && $categoryCount >= 0
);

// TEST 3: Count all items
$itemCount = get_count(
    $conn,
    "SELECT COUNT(*) FROM items"
);

runTest(
    "get_count() counts items",
    is_int($itemCount) && $itemCount >= 0
);

// TEST 4: Count items with Open status
$openItems = get_count(
    $conn,
    "SELECT COUNT(*) FROM items WHERE status = ?",
    ['Open'],
    's'
);

// Independently retrieve the expected count
$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM items WHERE status = 'Open'"
);

$row = mysqli_fetch_row($result);
$expectedOpenItems = (int) $row[0];

runTest(
    "get_count() correctly counts Open items",
    $openItems === $expectedOpenItems
);

// TEST 5: Count items with Claimed status
$claimedItems = get_count(
    $conn,
    "SELECT COUNT(*) FROM items WHERE status = ?",
    ['Claimed'],
    's'
);

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM items WHERE status = 'Claimed'"
);

$row = mysqli_fetch_row($result);
$expectedClaimedItems = (int) $row[0];

runTest(
    "get_count() correctly counts Claimed items",
    $claimedItems === $expectedClaimedItems
);

// TEST 6: Count items with Returned status
$returnedItems = get_count(
    $conn,
    "SELECT COUNT(*) FROM items WHERE status = ?",
    ['Returned'],
    's'
);

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM items WHERE status = 'Returned'"
);

$row = mysqli_fetch_row($result);
$expectedReturnedItems = (int) $row[0];

runTest(
    "get_count() correctly counts Returned items",
    $returnedItems === $expectedReturnedItems
);

// TEST 7: Count items with a status that does not exist
$nonExistingItems = get_count(
    $conn,
    "SELECT COUNT(*) FROM items WHERE status = ?",
    ['NonExistingStatus'],
    's'
);

runTest(
    "get_count() returns zero for a non-existing status",
    $nonExistingItems === 0
);

// Close database connection
mysqli_close($conn);

// Display summary
echo "\n====================================\n";
echo "TEST SUMMARY\n";
echo "====================================\n";

echo "Passed: $passed\n";
echo "Failed: $failed\n";
echo "Total: " . ($passed + $failed) . "\n";

if ($failed === 0) {
    echo "\nAll database tests passed successfully!\n";
} else {
    echo "\nSome database tests failed. Check the errors above.\n";
    exit(1);
}

?>
