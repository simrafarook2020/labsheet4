<?php
$num1 = 20;
$num2 = 5;
$operator = '*';

switch ($operator) {
    case '+':
        echo $num1 + $num2;
        break;
    case '-':
        echo $num1 - $num2;
        break;
    case '*':
        echo $num1 * $num2;
        break;
    case '/':
        echo $num1 / $num2;
        break;
    case '%':
        echo $num1 % $num2;
        break;
    default:
        echo "Invalid operator!";
}
?>
