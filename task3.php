<?php

// 1. Start a session
session_start();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['delete'])) {
        // 3. Delete the session
        session_unset();
        session_destroy();
        echo "<p style='color:red;'>Session deleted successfully.</p>";
    } else {
        // Store form data in session
        $_SESSION['name'] = $_POST['name'];
        $_SESSION['budget'] = $_POST['budget'];
    }
}

// 2. Store the data in session and show “Welcome, (name)! Your budget is (amount).”
if (isset($_SESSION['name']) && isset($_SESSION['budget'])) {
    echo "<h3>Welcome, " . ($_SESSION['name']) . "! Your budget is " . ($_SESSION['budget']) . ".</h3>";
}

?>

<!-- 1. Simple Form to take name and budget -->
<form method="post">
    <label>Name: </label>
    <input type="text" name="name" required>
    <br><br>
    <label>Budget: </label>
    <input type="number" name="budget" required>
    <br><br>
    <input type="submit" value="Save Session">
</form>

<!-- 3. Button to delete session -->
<form method="post">
    <input type="hidden" name="delete" value="1">
    <button type="submit">Delete Session</button>
</form>

<hr>

<?php
// 4. Recursive function to calculate sum from an array
function recursiveSum($arr) {
    if (count($arr) == 0) return 0;
    $first = array_shift($arr);
    return $first + recursiveSum($arr);
}

$numbers = [10, 20, 30, 40];
echo "<strong>Recursive Sum of Array:</strong> " . recursiveSum($numbers) . "<br><br>";

// 5. Function that applies a discount using a callback
function applyDiscount($amount, $callback) {
    return $callback($amount);
}

$discountFunction = function($amount) {
    return $amount * 0.9; // 10% discount
};

$originalPrice = 1000;
$discounted = applyDiscount($originalPrice, $discountFunction);
echo "<strong>Original Price:</strong> $originalPrice<br>";
echo "<strong>Discounted Price (10% off):</strong> $discounted<br><br>";

// 6. Function that divides two numbers and handle errors with try-catch-finally
function divide($a, $b) {
    try {
        if ($b == 0) {
            throw new Exception("Division by zero is not allowed!");
        }
        $result = $a / $b;
        echo "<strong>Result:</strong> $result<br>";
    } catch (Exception $e) {
        echo "<strong>Error:</strong> " . $e->getMessage() . "<br>";
    } finally {
        echo "<em>Division process completed.</em><br>";
    }
}

// Test divide function
divide(10, 2);
divide(5, 0);

?>