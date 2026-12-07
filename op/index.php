<?php

$num = 234; 

$result = match ($num) {
    1 =>"one",
    2 =>"two",
    234 =>"two hundred thirty-four",
    default =>"not found"
};

   echo $result;

?>