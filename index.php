<?php
    

    $name = "Tony";
    $lastName = "Stark";
    $age = 19;
    $currentYear = 2026;
    $birthyear = $currentYear - $age;

    echo "My name is $name $lastName and I was born in $birthyear.<br><br>";


    $num1 = 5;
    $num2 = 10;
    $sum = $num1 + $num2;
    $div = $num2 / $num1;
    $mult = $num1 * $num2;
    $sub = $num2 - $num1;

    echo "Sum: $sum<br>";
    echo "Division: $div<br>";
    echo "Multiplication: $mult<br>";
    echo "Subtraction: $sub<br>";



    $celcius = 30;
    $fahrenheit = ($celcius * 9/5) + 32;

   echo "<br>$celcius °C is equal to $fahrenheit °F.<br><br>";


   $length = 5;
    $width = 10;
    $area = $length * $width;
    $perimeter = 2 * ($length + $width);

    echo "Area of rectangle: $area<br>";
    echo "Perimeter of rectangle: $perimeter<br><br>";


    $a = 10;
    $b = 20;

   echo "Before swap: a = $a, b = $b <br>";

    $temp = $a;
    $a = $b;
    $b = $temp;

    echo "After swap: a = $a, b = $b<br><br>";


?>