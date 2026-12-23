<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
/* $sql="select * from rddeposit group by accnum";
$res=mysqli_query($con,$sql);
while($arr=mysqli_fetch_array($res))
{
	$sql1="select * from depositrdnew where accnum='".$arr['accnum']."'";
	$res1=mysqli_query($con,$sql1);
	$row=mysqli_num_rows($res1);
	if($row==0)
	{
		echo $arr['accnum']."||";
	}
}  */

$s=0;
$t=0;
$clodat="1986-01-01";
//Fetching RD acc Numbers from rddeposit table
$sql="select accnum,cusid,cernum,nomnam,relwitcust from depositrdnew where bracod='".$_GET['bracod']."'
and typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."' order by accnum,cernum";
//echo $sql;
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$stadat=$_GET['stadat'];
$froval=$_GET['depamolimfro'];
$toval=$_GET['depamolimto'];
if($result)
{
	if($row>0)
	{
		$x=0;
		while($r=mysqli_fetch_array($result))
		{
			//Fetching Current Balance
	        $cresum1=0;
			$cb=0;
			$debsum1=0;
			$sql3="SELECT sum(credit) from rddeposit where tradat<='".$stadat."' and  accnum='".$r[0]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."' and cernum='".$r[2]."'";
			//echo $sql3."||";
			$result3=mysqli_query($con,$sql3);
			$row3=mysqli_num_rows($result3);
			if($row3>0)
			{
				$r3=mysqli_fetch_array($result3);
				if($r3[0]!=null)
					$cresum1=$cresum1+$r3[0];
			}
			//Fetching Close Amount
			$sql2="SELECT sum(cloamo) from depositrdnew where clodat<='".$stadat."' and accnum='".$r[0]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."' and cernum='".$r[2]."'";
			$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);
			if($row2>0)
			{
				$r2=mysqli_fetch_array($result2);
				if($r2[0]!=null)
					$debsum1=$debsum1+$r2[0];
			} 
			$cb=$cresum1-$debsum1; //current balance
			
if($cb>=$froval && $cb<=$toval)	
{	
	//Fetching Customer name
				$sql9="select cusnameng,cusnamkan,pla,occ,cas,pri,gen,mobnum,aadcarnum,addr1,addr2,addr3,kanaddr1,
				kanaddr2,kanaddr3,phonum,qua,pancarnum,votcarnumorratcarnum,ratcarnum,inccerno,inccerdat,nomnameng,relwitcuseng from 
				customer where cusid='".$r[1]."' and bracod='".$_GET['bracod']."'";
					$result9=mysqli_query($con,$sql9);
					$row9=mysqli_num_rows($result9);
					if($row9>0)
					{
						$r9=mysqli_fetch_array($result9);
						$cusnameng=$r9[0];
						$cusnamkan=$r9[1];
						$pla=$r9[2];
						$occ=$r9[3];
						$cas=$r9[4];
						$pri=$r9[5];
						$gen=$r9[6];
						$mobnum=$r9[7];
						$aadcarnum=$r9[8];
						$addr1=$r9[9];
						$addr2=$r9[10];
						$addr3=$r9[11];
						$kanaddr1=$r9[12];
						$kanaddr2=$r9[13];
						$kanaddr3=$r9[14];
						$dcc=$r9[15];
						$qua=$r9[16];
						$panno=$r9[17];
						$votno=$r9[18];
						$ratno=$r9[19];
						$incno=$r9[20];
						$incdat=$r9[21];
						$nomnam=$r9[22];
						$relwitcus=$r9[23];
					}
					else
					{
						$cusnameng=0;
						$cusnamkan=0;
						$pla=0;
						$occ=0;
						$cas=0;
						$pri=0;
						$gen=0;
						$mobnum=0;
						$aadcarnum=0;
						$addr1=0;
						$addr2=0;
						$addr3=0;
						$kanaddr1=0;
						$kanaddr2=0;
						$kanaddr3=0;
						$dcc=0;
						$qua=0;
						$panno=0;
						$votno=0;
						$ratno=0;
						$incno=0;
						$incdat=0;
						$nomnam=0;
						$relwitcus=0;
					}
			$sql10="select plakan from place where plaeng='".$pla."'";
			$result10=mysqli_query($con,$sql10);
			if($result10)
			{
				$r10=mysqli_fetch_array($result10);
				 if($r10[0]==null)
					$plakan=0;			//24 plakan
				else 
				$plakan=$r10[0];
			}
			
			$sql11="select caskan from caste where caseng='".$cas."'";
			$result11=mysqli_query($con,$sql11);
			if($result11)
			{
				$r11=mysqli_fetch_array($result11);
				if($r11[0]==null)				//25 caskan
					$caskan=0;
				else 
					$caskan=$r11[0];
			}
			
			$sql12="select prikan from priority where prieng='".$pri."'";
			$result12=mysqli_query($con,$sql12);
			if($result12)
			{
				$r12=mysqli_fetch_array($result12);
				if($r12[0]==null)			//26 prikan
					$prikan=0;
				else 
					$prikan=$r12[0];
			}
			
			$sql12="select occkan from occupation where occeng='".$occ."'";
			$result12=mysqli_query($con,$sql12);
			if($result12)
			{
				$r12=mysqli_fetch_array($result12);
				if($r12[0]==null)			//26 prikan
					$occkan=0;
				else 
					$occkan=$r12[0];
			}
			
			$sql12="select quakan from qualification where quaeng='".$qua."'";
			$result12=mysqli_query($con,$sql12);
			if($result12)
			{
				$r12=mysqli_fetch_array($result12);
				if($r12[0]==null)			//26 prikan
					$quakan=0;
				else 
					$quakan=$r12[0];
			}
			//Sending Data
			$ob=0;
			$tn[$x][0]= $r[0]; //Account number
			$tn[$x][1]= $ob; //Opening Balance
			$tn[$x][2]=$cresum1; //Credit
			$tn[$x][3]=$cb;  //Current Balance
			$tn[$x][4]=$cusnameng;  //cuseng
			$tn[$x][5]=$cusnamkan;  //cuskan
			$tn[$x][6]=$debsum1; //Debit
			$tn[$x][7]=$r[1]; //cusid
			$tn[$x][8]=$r[3];  //nom name
			$tn[$x][9]=$r[4];  //relwitcust
			$tn[$x][10]=$pla;  
			$tn[$x][11]=$occ;  
			$tn[$x][12]=$cas; 
			$tn[$x][13]=$pri; 
			$tn[$x][14]=$gen; 
			$tn[$x][15]=$mobnum;  
			$tn[$x][16]=$aadcarnum;  
			$tn[$x][17]=$addr1;  
			$tn[$x][18]=$addr2;  
			$tn[$x][19]=$addr3; 
			$tn[$x][20]=$kanaddr1;  
			$tn[$x][21]=$kanaddr2; 
			$tn[$x][22]=$kanaddr3; 
			$tn[$x][23]=$plakan; 
			$tn[$x][24]=$caskan; 
			$tn[$x][25]=$prikan; 
			$tn[$x][26]=$occkan; 
			$tn[$x][27]=$dcc; 
			$tn[$x][28]=$qua; 
			$tn[$x][29]=$panno; 
			$tn[$x][30]=$votno; 
			$tn[$x][31]=$ratno; 
			$tn[$x][32]=$incno; 
			$tn[$x][33]=$incdat; 
			$tn[$x][34]=$quakan; 
			$tn[$x][35]=$nomnam; 
			$tn[$x][36]=$relwitcus;
			$x++;
}
		
		}	//end of while
		if($x>0)
		{
			$tralis=json_encode($tn);
			echo $tralis;
			echo "||";
			//fetching pigmy Kannada Name
		$sql7="select rddepkan from masterrd where 
				rddepeng='".$_GET['deptyp']."' and
					bracod='".$_GET['bracod']."'";
					$result7=mysqli_query($con,$sql7);
					$row7=mysqli_num_rows($result7);
					if($row7==1)
					{
						$r7=mysqli_fetch_array($result7);
						$rdkan=$r7[0];
						echo $rdkan;
						$t=1;
					}
					else if($row7==0)
					$rdkan=0;
		}
		else 
		{
			echo "No Records";
			echo "||";
		}
		$t=1;
		
	}	//End of If
	else
		echo "no transaction";
}	//End of If result

if($t==0 && $s==0)
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>