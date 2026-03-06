<?php

$beer = new stdClass();

$beer->name = "Pilsen";
$beer->price = 10;
$beer->alcohol = 8.5;


echo "<pre style='
   background-color: #2b2b2b;
   color: #e6e6e6;
   padding: 15px;
   border-radius: 8px;
   border: 1px solid #444;
   font-family: Monaco, monospace;
   font-size: 13px;
   line-height: 1.4;
   margin: 10px 0;
   box-shadow: 0 2px 4px rgba(0,0,0,0.2);
   overflow: auto;
'>";
ob_start();
echo gettype($beer);
var_dump($beer);
$output = ob_get_clean();
$output = str_replace('public', '<span style="color: #ff0000;">public</span>', $output);
$output = str_replace('"name"', '<span style="color: #ffd700;">"name"</span>', $output);
$output = str_replace('"price"', '<span style="color: #ffd700;">"price"</span>', $output);
$output = str_replace('"alcohol"', '<span style="color: #ffd700;">"alcohol"</span>', $output);
echo $output;
echo "</pre>";



$arr = (array) $beer;
echo "<pre>";
var_dump($arr);
echo "</pre>";




