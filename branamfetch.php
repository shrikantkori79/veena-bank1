<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$status=1; //Exist Branch Select	
$sql="select branameng,branamkan,incnameng,mobnum,phonum,allvoupri,allpasoffper,otplog from branchmaster 
where bracod='".$_GET['bcode']."' and sta='".$status."'";

$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
if($row==0)
	echo "incorrect";
else 
{
	$array = mysqli_fetch_array($result);
	echo  $array[0];  //0.Branch Name
}
echo "||";
}
//Fetching Customer Name And customer Id with respective Branch Code
$sql1="select cusid,cusnameng from customer where bracod='".$_GET['bcode']."'
and dat between '".$_GET['stadat']."' and '".$_GET['enddat']."' order by cusid";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	$x=0;
	while($array1 = mysqli_fetch_array($result1))
	{
		$cusid1[$x]=$array1[0];
		$cusnam1[$x]=$array1[1];
		$x++;
	}
	$cusid=json_encode($cusid1);
	echo $cusid;      //1.cusid
	echo "||";
	$cusnam=json_encode($cusnam1);
	echo $cusnam;     //2.cusnam
	echo "||";
}

//Fetching Share Type Name  with respective Branch Code
$sql2="select shanameng from mastershare where bracod='".$_GET['bcode']."' order by shanameng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	$y=0;
	while($array2 = mysqli_fetch_array($result2))
	{
		$shatyp1[$y]=$array2[0];
		$y++;
	}
	$shatyp=json_encode($shatyp1);
	echo $shatyp;     //3.shatyp
	echo "||";    
}

//Fetching Deposite Type Name  with respective Branch Code
$sql3="select deptypeng from mastersb where bracod='".$_GET['bcode']."' order by deptypeng";
$result3=mysqli_query($con,$sql3);
if($result3)
{
	$y=0;
	while($array3 = mysqli_fetch_array($result3))
	{
		$deptyp1[$y]=$array3[0];
		$y++;
	}
	$deptyp=json_encode($deptyp1);
	echo $deptyp;     //4.SBdeptyp
	echo "||";    
}

//Fetching Termm Deposite Type Name  with respective Branch Code
$sql4="select terdepnameng from mastertermdeposite where bracod='".$_GET['bcode']."' order by terdepnameng";
$result4=mysqli_query($con,$sql4);
if($result4)
{
	$y=0;
	while($array4 = mysqli_fetch_array($result4))
	{
		$deptyp4[$y]=$array4[0];
		$y++;
	}
	$deptyp3=json_encode($deptyp4);
	echo $deptyp3;     //5.termdeptyp
	echo "||";    
}	

//Fetching FD Type Name  with respective Branch Code
$sql5="select fixdepnameng from masterfd where bracod='".$_GET['bcode']."' order by fixdepnameng";
$result5=mysqli_query($con,$sql5);
if($result5)
{
	$y=0;
	while($array5 = mysqli_fetch_array($result5))
	{
		$deptyp5[$y]=$array5[0];
		$y++;
	}
	$deptyp5=json_encode($deptyp5);
	echo $deptyp5;     //6.FDdeptyp
	echo "||";    
}	

//Fetching Pigmy Type Name  with respective Branch Code
$sql6="select pigdepeng from masterpigmy where bracod='".$_GET['bcode']."' order by pigdepeng";
$result6=mysqli_query($con,$sql6);
if($result6)
{
	$y=0;
	while($array6 = mysqli_fetch_array($result6))
	{
		$deptyp6[$y]=$array6[0];
		$y++;
	}
	$deptyp6=json_encode($deptyp6);
	echo $deptyp6;     //7.FDdeptyp
	echo "||";    
}

//Fetching RD Type Name  with respective Branch Code
$sql7="select rddepeng from masterrd where bracod='".$_GET['bcode']."' order by rddepeng";
$result7=mysqli_query($con,$sql7);
if($result7)
{
	$y=0;
	while($array7 = mysqli_fetch_array($result7))
	{
		$deptyp7[$y]=$array7[0];
		$y++;
	}
	$deptyp7=json_encode($deptyp7);
	echo $deptyp7;     //8.RDdeptyp
	echo "||";    
}

//Fetching Installment Loan  Type Name  with respective Branch Code
$instyp="1";    //1 Means Installment Loan
$sql8="select loanameng from loanmaster where typofloa='".$instyp."' and 
bracod='".$_GET['bcode']."' order by loanameng";
$result8=mysqli_query($con,$sql8);
if($result8)
{
	$y=0;
	while($array8 = mysqli_fetch_array($result8))
	{
		$deptyp8[$y]=$array8[0];
		$y++;
	}
	$deptyp8=json_encode($deptyp8);
	echo $deptyp8;     //9.Installment Loan Type
	echo "||";    
}

//Fetching Non-Installment Loan  Type Name  with respective Branch Code
$instyp="2";    //2 Means Non-Installment Loan
$sql9="select loanameng from loanmaster where typofloa='".$instyp."' and 
bracod='".$_GET['bcode']."' order by loanameng";
$result9=mysqli_query($con,$sql9);
if($result9)
{
	$y=0;
	while($array9 = mysqli_fetch_array($result9))
	{
		$deptyp9[$y]=$array9[0];
		$y++;
	}
	$deptyp9=json_encode($deptyp9);
	echo $deptyp9;     //10.Non-Installment Loan Type
	echo "||";    
}	

//Fetching Income and Expense head names with respective Branch Code
$sql10="select incexpheanameng from incomeexpensehead where 
bracod='".$_GET['bcode']."' order by incexpheanameng";
$result10=mysqli_query($con,$sql10);
if($result10)
{
	$y=0;
	while($array10 = mysqli_fetch_array($result10))
	{
		$deptyp10[$y]=$array10[0];
		$y++;
	}
	$deptyp10=json_encode($deptyp10);
	echo $deptyp10;     //11.income and expanse Type
	echo "||";    
}	

//Fetching Other head names with respective Branch Code
$sql11="select heanameng from createotherhead where 
bracod='".$_GET['bcode']."' order by heanameng";
$result11=mysqli_query($con,$sql11);
if($result11)
{
	$y=0;
	while($array11 = mysqli_fetch_array($result11))
	{
		$deptyp11[$y]=$array11[0];
		$y++;
	}
	$deptyp11=json_encode($deptyp11);
	echo $deptyp11;     //12.Other Head Type
	echo "||";    
}
/////////////////////Branch in kannada
$result=mysqli_query($con,$sql);
$array = mysqli_fetch_array($result);
echo  $array[1];  //13.Branch Name in kan
echo "||"; 	
//////////////Editing a Branch Master//////////////////
echo  $array[2];  //14.Incharge Name in eng
echo "||"; 	
echo  $array[3];  //15.mobnum
echo "||"; 	
echo  $array[4];  //16.phonum
echo "||"; 	
echo  $array[5];  //17.Voucher printing
echo "||"; 	
echo  $array[6];  //18.passing officer
echo "||"; 
echo  $array[7];  //19.OTP Login yes or not
echo "||"; 	
///////////////////Fetching the BANK TITLE//////////////////////
$sql12="select bannameng,bannamkan,voutit from tablefontsize";
$result12=mysqli_query($con,$sql12);
$array12 = mysqli_fetch_array($result12);
echo $array12[0];	//20.Bank Name in Eng
echo "||"; 
echo $array12[1];	//21.Bank Name in Kan
echo "||"; 
echo $array12[2];	//22.Voucher Title
echo "||"; 
/////////////////////////////////////////////////////////////////
mysqli_close($con);
?>