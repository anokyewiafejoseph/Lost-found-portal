
<?php

require_once __DIR__ . '/../includes/functions.php';

$passed = 0;
$failed = 0;

// A reusable function for checking test results
function test_result($test_name, $condition) {

    global $passed, $failed;

    if ($condition) {
        echo "[PASS] $test_name\n";
        $passed++;
    } else {
        echo "[FAIL] $test_name\n";
        $failed++;
    }
}


// =====================================
// TEST 1: INPUT SANITIZATION
// =====================================

$input = "  <script>alert('test')</script>  ";

$result = sanitize_input($input);

test_result(
    "Input is trimmed",
    $result === htmlspecialchars("<script>alert('test')</script>")
);

test_result(
    "HTML tags are escaped",
    strpos($result, '<script>') === false
);


// =====================================
// TEST 2: ITEM TYPE BADGES
// =====================================

$lost_badge = get_type_badge('Lost');
$found_badge = get_type_badge('Found');

test_result(
    "Lost badge is generated",
    strpos($lost_badge, 'Lost') !== false
);

test_result(
    "Found badge is generated",
    strpos($found_badge, 'Found') !== false
);

test_result(
    "Item type is case-insensitive",
    strpos(get_type_badge('LOST'), 'Lost') !== false
);


// =====================================
// TEST 3: ITEM STATUSES
// =====================================

$statuses = get_item_statuses();

test_result(
    "All three item statuses exist",
    $statuses === ['Open', 'Claimed', 'Returned']
);


// =====================================
// TEST 4: REPORTER ITEM STATUSES
// =====================================

test_result(
    "Open item allows Open and Returned",
    get_reporter_item_statuses('Open') === ['Open', 'Returned']
);

test_result(
    "Claimed item allows Claimed and Returned",
    get_reporter_item_statuses('Claimed') === ['Claimed', 'Returned']
);

test_result(
    "Returned item cannot change status",
    get_reporter_item_statuses('Returned') === ['Returned']
);

test_result(
    "Invalid status returns empty array",
    get_reporter_item_statuses('Invalid') === []
);


// =====================================
// TEST 5: STATUS BADGES
// =====================================

test_result(
    "Open status badge is generated",
    strpos(get_status_badge('Open'), 'Open') !== false
);

test_result(
    "Claimed status badge is generated",
    strpos(get_status_badge('Claimed'), 'Claimed') !== false
);

test_result(
    "Returned status badge is generated",
    strpos(get_status_badge('Returned'), 'Returned') !== false
);


// =====================================
// TEST 6: DATE FORMATTING
// =====================================

$date = format_date('2026-07-18');

test_result(
    "Date is formatted correctly",
    $date === 'Jul 18, 2026'
);


// =====================================
// FINAL TEST SUMMARY
// =====================================

echo "\n";
echo "=================================\n";
echo "AUTOMATED TEST SUMMARY\n";
echo "=================================\n";

echo "Passed: $passed\n";
echo "Failed: $failed\n";

if ($failed > 0) {
    exit(1);
}

echo "All automated tests passed!\n";

exit(0);
