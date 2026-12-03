<?php
/*
Full Stack Web Development
Noor Intan Nafisya Bt. Haimidon 

Activity : My First PHP Version 

*/

// This line prints a message to the browser
echo "Hellooo World !!";

# You can also include HTML tags inside echo 
echo "<h1>Welcome to Full Stack web Development Class</h1>";
echo "<h1>Selamat Datang</h1>";

?>

<?php 
$nama = "Ali"; // string, teks
$umur = 11; // integer, nombor bulat 
$berat = 30.5; // float, perpuluhan 
$isStudent = true; // boolean, atau benar/salah 

// tanpa letak variable, PHP dah boleh detect variable sendiri 

// Display output 
echo "<hr>";

echo $nama . "<br>"; 
echo $umur . "<br>";
echo $berat ."<br>";
echo $isStudent;

echo "<br> Name $nama";
echo '<br> Name $nama';

// Defining constant 


// 1. Defining a Constant (fixed value)
define ("TAX_RATE", 0.06);

// 2. Declaring variables (can changes)
$itemName = "Laptop"; // 6% Sales Tax
$price = 2500 ;

$itemName = "Keyboard";
$price = 150 ;


// 3. Calculation
$totalTax = $price * TAX_RATE;
$totalPrice = $price + $totalTax;

// 4. Output 
echo "<br>";
echo "<hr>";
echo "<h1> Variables VS Constant</h1>";
echo "Item : " . $itemName . "<br>";
echo "Base Price : RM " . $price . "<br>";
echo "Total with Tax : RM " .$totalPrice;



?>
