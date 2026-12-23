<?php
$ip="localhost";
$textCnt  = "E:\SETTING_FILES\ipaddress.txt";
$contents = @file_get_contents($textCnt);
if($contents!="")
	$ip=$contents;

$con=mysqli_connect($ip,"root","","inventory1","3308");
//$con=mysqli_connect("localhost","root","","inventory1");

if(mysqli_connect_error())
{
	echo "failed to connect to mysql:".mysqli_connect_error();
}
ini_set('max_execution_time',0);

$invcon=mysqli_connect($ip,"root","","inventory1","3308");
//$invcon=mysqli_connect("localhost","root","","inventory1");

if(mysqli_connect_error())
{
	echo "failed to connect to mysql:".mysqli_connect_error();
}
?>