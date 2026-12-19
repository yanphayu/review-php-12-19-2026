<?php 
$a = 10;
$b = '10';

echo "$a + $b = " . $a+$b . '<br>';
echo "$a - $b = " . $a-$b . '<br>';
echo "$a * $b = " . $a*$b . '<br>';
echo "$a / $b = " . $a/$b . '<br>';
echo "$a % $b = " . $a%$b . '<br>';

echo '<hr>';

$a+=10;
echo "a += 10 : " . $a . '<br>';
$a-=10;
echo "a -= 10 : " . $a . '<br>';
$a*=10;
echo "a *= 10 : " . $a . '<br>';
$a/=10;
echo "a /= 10 : " . $a . '<br>';

echo '<hr>';

var_dump($a == $b);
var_dump($a === $b);
var_dump($a != $b);
var_dump($a !== $b);
var_dump($a > $b);
var_dump($a >= $b);
var_dump($a < $b);
var_dump($a <= $b);

echo '<hr>';

echo '++$a = ' . ++$a . '<br>';
echo '$b-- = ' . $b-- . '<br>';
echo 'b = ' . $b . '<br>';

echo '<hr>';

$a = true;
$b = false;
var_dump($a && $b);
var_dump($a || $b);
var_dump(!$a);

echo '<hr>';

$a = "Yan";
$b = "Phayu";
$ab = $a . " " . $b;
echo $a . " " . $b . '<br>';
echo $ab . '<br>';

echo '<hr>';

$name = null;
// ??
echo $name ?? "Yan Phayu" . "<br>";
// ?:
echo ($name == "Yan Phayu")? "Yes" : "No" . "<br>";
// ??=
$name ??= "King Phayu";
echo $name ?? "Yan Phayu" . "<br>";

?>