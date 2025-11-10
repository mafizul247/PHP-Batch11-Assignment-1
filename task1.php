<?php
// 1. Create constants for app name and author.
define("APP_NAME", "Expense Management");
define("AUTHOR", "Mafizul Islam");

// 2. Print them using echo, print, and printf.
echo "APP: " . APP_NAME . " Author: " . AUTHOR . "<br>";
print ("APP: " . APP_NAME . " Author: " . AUTHOR . "<br>");
printf("APP: %s Author: %s <br><br>", APP_NAME, AUTHOR);

// 3. Create variables for food, transport, and other expenses.
$food = 200;
$transport = 300;
$other = 100;


// 4. Calculate total and average expense.
$total = $food + $transport + $other;
$avarage = $total / 3;
// echo $total . "<br>";
// echo $avarage . "<br> <br>";

// 5. If total > 1000, show “Budget Exceeded”, else “Within Budget”.
if ($total > 1000) {
    echo "Budget Exceeded <br><br>";
} else {
    echo "Within Budget <br><br>";
}

// 6. Use ternary and switch case for expense range message.

$message_ternary = $total > 1000 ? "Hight Expense" : (($total > 500) ? "Medium Expense" : "Low Expense");

echo $message_ternary . "<br><br>";


switch (true) {
    case ($total > 1000):
        echo "Very High Expense<br><br>";
        break;
    case ($total > 500):
        echo "Medium Expense<br><br>";
        break;
    default:
        echo "Low Expense<br><br>";
        break;
}

// 7. Write a function to calculate total expense.

function calculateTotal($food, $transport, $other)
{
    return $food + $transport + $other;
}

echo calculateTotal($food, $transport, $other);
echo "<br><br>";


// 8. Write another function to check the budget and show the result.

function checkBudget($total)
{
    if ($total > 1000) {
        echo "Budget Exceeded <br><br>";
    } else {
        echo "Within Budget <br><br>";
    }
}

echo checkBudget($total);

?>