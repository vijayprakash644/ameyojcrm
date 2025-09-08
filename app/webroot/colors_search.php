<?php

$url = 'https://colors.ameyoj.jp/customers/ameyo/';

$phone = $_GET['phone'];
//$queueid = $_GET['queueId'];
//$dstPhone = $_GET['dstPhone'];


$url = $url . $phone . "/". $dstPhone . "/". $queueid ;

/*
var_dump("------------------"); 
var_dump($_GET); 
var_dump("------------------"); 



var_dump("------------------"); 
var_dump($queue); 
var_dump("------------------"); 
*/

header('Location: ' . $url);

?>


