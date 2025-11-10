<?php
// 1. Create an array with categories and expenses.
$expenses = [
    "food" => 300,
    "transport" => 400,
    "others" => 500,
];


echo "<pre>";
print_r($expenses);
echo "<pre>";
echo "<br><br>";

// 2. Use array functions like array_push, array_pop, array_merge, and array_sum.

$values = array_values($expenses);

// array_push 
array_push($values, 100);

echo "<pre>";
print_r($values);
echo "<pre>";
echo "<br><br>";

// array_pop
array_pop($values);

echo "<pre>";
print_r($values);
echo "<pre>";
echo "<br><br>";

// array_merge
$newExpenses = [
    "entertain" => 200,
    "rent" => 100
];

$margeArray = array_merge($expenses, $newExpenses);

echo "<pre>";
print_r($margeArray);
echo "<pre>";
echo "<br><br>";


// array_sum 

$total = array_sum($margeArray);

echo "Total: " . $total . "<br><br>";

// 3. Convert a string of expenses to array (explode) and back to string (implode).

$expenesString = "200, 300, 400, 500";

$explodeArray = explode(", ", $expenesString);

echo "<pre>";
print_r($explodeArray);
echo "<pre>";
echo "<br><br>";

$backString = implode(", ", $explodeArray);

echo $backString;
echo "<br><br>";


// 4. Use string functions like strtoupper, strlen, substr, and str_replace.
$text = "This is our first exam";

echo "Uppercase: " . strtoupper($text) . "<br><br>";
echo "String Lenght: " . strlen($text) . "<br><br>";
echo "Substring (first 5 chars): " . substr($text, 0, 5) . "<br><br>";
echo "Replace: " . str_replace("first", "one no", $text) . "<br><br>";


// 5. Create a file named expenses.txt and write your expense data into it.

$file = "expenses.txt";
$data = "Expenses:\n";
foreach ($margeArray as $category => $amount) {
    $data .= "$category: $amount\n";
}
file_put_contents($file, $data);
echo "File created and data written.<br><br>";

// 6. Append a new expense and read the file to show data on page.
file_put_contents($file, $data . "House: 300");


?>