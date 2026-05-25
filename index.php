<?php
require_once 'function.php';
// content 
$content = "hello my name is ali";
// عدد العناصر التي تريد عرضها 
$num_parts = 5; 
$parts = split_article($content, $num_parts);
echo $parts[0];
echo $parts[1];
echo $parts[2];
echo $parts[3];
echo $parts[4];
