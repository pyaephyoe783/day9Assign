<?php
$array = [
    'a' => 'dog',
    'b' => 'cow',
    'c' => 'duck',
    'd' => 'goose',
    'e' => 'elephant'
];

var_dump(array_is_list($array));

echo "<br>";

$array1 =[1,2,3,4,5];

var_dump(array_find($array1, function (string $value,$key) {
    return $key == 3;
}));

var_dump(array_find_key($array, function (string $value) {
    return strlen($value) > 4;
}));

echo "<br><br>";

var_dump(array_any($array, function (string $value) {
    return strlen($value) > 5;
}));

echo "<br><br>";

var_dump(array_all($array, function (string $value) {
    return strlen($value) > 5;
}));

echo "<br><br>";

var_dump(array_is_list([0 => 'apple', 1 => 'bar']));


echo "<br>";


$num1 = 5;

$result = $num1 > 6 ?  'yes' : 'no';

echo $result;

echo "<Br>";

$name= "John";

$result = $name?: 'Foo';
var_dump($result);

echo "<br>";

$arr = ['name'=>'john','age'=>21];

var_dump($arr['name'] ?? 'No');

echo "<br><br>";

$num1 = 3;
$num2 = 2;

echo $num1<=>$num2 ;

define("num", 
[5,6,2,1,9]);

$sortnum = num;


usort($sortnum,function($a,$b){
    return $b <=> $a;
});

var_dump(num);