<?php
$ip="localhost";
$textCnt  = "E:\SETTING_FILES\ipaddress.txt";
$contents = @file_get_contents($textCnt);
if($contents!="")
	$ip=$contents;
//GETTING SERVER IP ADDRESS
//$ip=$_SERVER['SERVER_NAME'];
$con=mysqli_connect($ip,"root","","bankdb","3308");
//$con=mysqli_connect("192.168.1.35","root","","bankdb");

if(mysqli_connect_error())
{
	echo "failed to connect to mysql:".mysqli_connect_error();
}
ini_set('max_execution_time',0);

////////////GETTING MYSQL-VERSION///////////////////////
$mysqlversion="5.6.12";
$textCnt1  = "E:\SETTING_FILES\mysqlversion.txt";
$contents1 = @file_get_contents($textCnt1);
if($contents1!="")
	$mysqlversion=$contents1;
//GETTING MYSQL VERSION FOR BACKUP
/* $a = mysqli_get_server_info();
$mysqlversion = substr($a, 0, strpos($a, "-")); */
//echo "<script> alert(\"$mysqlversion\");</script>";
?>