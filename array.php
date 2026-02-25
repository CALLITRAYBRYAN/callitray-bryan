<?php
function printArray($array) {
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
// Create an array
$fruits = array("Apple", "Banana", "Cherry", "Apple", "Berry");
// Print the array
printArray($fruits);
// Accessing array elements
echo "The first fruit is: " . $fruits[0] . "<br>";
echo "The second fruit is: " . $fruits[1] . "<br>";
echo "The third fruit is: " . $fruits[2] . "<br>";
echo "The fourth fruit is: " . $fruits[3] . "<br>";
echo "The fifth fruit is: " . $fruits[4] . "<br>";
// Count the number of elements in the array
echo "The number of fruits is: " . count($fruits) . "<br>";
// Add an element to the end of the array
$fruits[] = "Orange";
echo "After adding Orange: ";
printArray($fruits);

//Array_map() - Using more arrays
function show_Spanish (int $n, string $m) {
    return "The number $n is called $m in Spanish.";
}
function map_Spanish (int $n, string $m) {
    return [ $n => $m];
}
$a = [1, 2, 3, 4, 5];
$b = ["uno", "dos", "tres", "cuatro", "cinco"];
$c = array_map("show_Spanish", $a, $b);
printArray($c);
$d = array_map("map_Spanish", $a, $b);
printArray($d);

// A callback function is a function that is passed as an argument to another function. 
// The callback function is then called inside the other function to complete some kind of routine or action. 
// In this case, with PHP you can use callback functions with array functions like array_map(), array_filter(), and array_reduce().
?>