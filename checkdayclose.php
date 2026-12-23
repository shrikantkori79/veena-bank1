<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$record=0;
$casdat="1986-01-01";
////////////////////////////////1.SHARE////////////////////////////////////////////////////////
$sql1="select dat from temp_sharetran where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
///////////////////////////////////end/////////////////////////////
/////////////////////////////////////2.Deposite//////////////////////////////////////////////////
$sql1="select dat from temp_sbtra where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////TD/////////////////////////////////////////////////////////////////////
$sql1="select casdat from temp_deposittermnew where bracod='".$_GET['bracod']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////MIS/////////////////////////////////////////////////////////////////////
$sql1="select casdat from temp_mistransaction where bracod='".$_GET['bracod']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////FD/////////////////////////////////////////////////////////////////////
$sql1="select casdat from temp_depositfdnew where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////pigmyagentposting/////////////////////////////////////////////////////////////////////
$sql1="select tradat from temp_pigmyagentposting where bracod='".$_GET['bracod']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////pigmyaccountposting/////////////////////////////////////////////////////////////////////
$sql1="select tradat from temp_pigmyaccountposting where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////depositpigmynew/////////////////////////////////////////////////////////////////////
$sql1="select clodat from temp_depositpigmynew where bracod='".$_GET['bracod']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////pigmyagentcommision/////////////////////////////////////////////////////////////////////
$sql1="select tradat from temp_pigmyagentcommision where bracod='".$_GET['bracod']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////New RD/////////////////////////////////////////////////////////////////////
$sql1="select depdat from temp_depositrdnew where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////RD deposit/////////////////////////////////////////////////////////////////////
$sql1="select tradat from temp_rddeposit where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////rdagentcommision/////////////////////////////////////////////////////////////////////
$sql1="select tradat from temp_rdagentcommision where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////Installment Loan/////////////////////////////////////////////////////////////////////
$sql1="select casdat from temp_instalment_loan_tran where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////Non-Installment Loan/////////////////////////////////////////////////////////////////////
$sql1="select casdat from temp_noninstalment_loan_tran where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
//////////////////////////////////Deposit Loan/////////////////////////////////////////////////////////////////////
$sql1="select casdat from temp_deposit_loan_tran where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{	
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		$casdat=$dat1[0];
		$record=1;
	}
}
///////////////////////////////////end/////////////////////////////
	echo $record; //0.
	echo "||";
	echo $casdat;  //1.
	echo "||";
////////////////selecting Date from the Date_Lock table//////////////
if($record==0)
{
	$sql1="select locdat from datelock where bracod='".$_GET['bracod']."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		echo $dat1[0];
	}
	else if($row1==0)
		echo 0;   //2.
}
echo "||";
		
mysqli_close($con);
?>
