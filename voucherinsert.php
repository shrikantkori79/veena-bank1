<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	//if((!empty($_GET["shanameng"])) )
 //{
	 $totjam=$_GET['totjam'];
			$totkar=$_GET['totkar'];
			$inte=$_GET['inte'];
			$panint=$_GET['panint'];
			$misc=$_GET['mis'];
			$accnum=$_GET['shanum'];
			$vounum=$_GET['vounum'];
			$accnam=$_GET['shanameng'];
			$cernum=$_GET['cernum'];
			$heanam=$_GET['heanam'];
			$dat=$_GET['datoftra'];
			$cash=$_GET['cash'];
			$contra=$_GET['contra'];
			$sql2="insert into voucherprinting(totjam,totkar,inte,panint,misc,accnam,
			vouno,accnum,cernum,heanam,dat,bracod,cash,contra) values('".$totjam."','".$totkar."',
			'".$inte."','".$panint."','".$misc."','".$accnam."','".$vounum."','".$accnum."',
			'".$cernum."','".$heanam."','".$dat."','".$_SESSION["branchcode"]."',
			'".$cash."','".$contra."')";
			$result2=mysqli_query($con,$sql2);
			if($result2)
				echo"inserted";
			else
			{
				$error=mysqli_error($con);
				echo $error;
			}
   //}
 }
?>