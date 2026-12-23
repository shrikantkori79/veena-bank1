<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$record=0;
////////////////////////////////1.SHARE////////////////////////////////////////////////////////
$sql1="select * from temp_sharetran where  dat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
///////////////////////////////////end/////////////////////////////
/////////////////////////////////////2.Deposite//////////////////////////////////////////////////
$sql1="select * from temp_sbtra where  dat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////TD/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_deposittermnew where  casdat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////MIS/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_mistransaction where casdat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////FD/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_depositfdnew where casdat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////pigmyagentposting/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_pigmyagentposting where  tradat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////pigmyaccountposting/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_pigmyaccountposting where  tradat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////depositpigmynew/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_depositpigmynew where clodat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////pigmyagentcommision/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_pigmyagentcommision where tradat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////New RD/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_depositrdnew where  depdat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////RD deposit/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_rddeposit where  tradat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////rdagentcommision/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_rdagentcommision where  tradat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////Installment Loan/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_instalment_loan_tran where  casdat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////Non-Installment Loan/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_noninstalment_loan_tran where  casdat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
//////////////////////////////////Deposit Loan/////////////////////////////////////////////////////////////////////
$sql1="select * from temp_deposit_loan_tran where casdat='".$_SESSION['logdate']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	$record=1;
}
///////////////////////////////////end/////////////////////////////
	echo $record;
	echo "||";
////////////////selecting Date from the passing_officer_date table//////////////
if($record==1)
{
	//Delete Before Date from Passing officer table//////////////
	$sql1="delete from passing_officer_date where bcod='".$_SESSION['branchcode']."'";
	$result1=mysqli_query($con,$sql1);
	
	///Insert a New Date to passing_officer_date table
	$sql2="insert into passing_officer_date(dat,bcod) values('".$_SESSION['logdate']."','".$_SESSION['branchcode']."')";
	$result2=mysqli_query($con,$sql2);
}	
/////////checking a values of counter when server is going off(day close)/////////////////////
$sql1="select countval from log_counter ";
$result1=mysqli_query($con,$sql1);
$row=mysqli_num_rows($result1);
if($row>0)
{
	$res=mysqli_fetch_array($result1);
	if($res[0]>1)
		echo 1;
}
//////////////////////////////////////////////	
mysqli_close($con);
?>
