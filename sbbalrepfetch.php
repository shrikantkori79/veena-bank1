<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
/* $sql="select * from sbtra where typofsb='".$_GET['deptyp']."' group by accnum";
$res=mysqli_query($con,$sql);
while($arr=mysqli_fetch_array($res))
{
	$sql1="select * from depositsbnew where accnum='".$arr['accnum']."' and typofsb='".$_GET['deptyp']."'";
	$res1=mysqli_query($con,$sql1);
	$row=mysqli_num_rows($res1);
	if($row==0)
	{
		echo $arr['accnum']."||";
	}
}
///finding duplicate accnum
//select accnum,count(accnum) from depositsbnew  where `typofsb`="saving account"
/// group by accnum having count(accnum)>1
*/

$s=0;
$t=0;
//Fetching SB Numbers from depositsbnew table
$clodat="1986-01-01";
$sql="select accnum from depositsbnew where bracod='".$_GET['bracod']."' 
and typofsb='".$_GET['deptyp']."' and (clodat='".$clodat."' or clodat>'".$_GET['stadat']."') order by accnum";
$result=mysqli_query($con,$sql);

$row=mysqli_num_rows($result);
if($result)
{
	if($row>0)
	{
		$x=0;
		while($r=mysqli_fetch_array($result))
		{
			$stadat=$_GET['stadat'];
			$froval=$_GET['depamolimfro'];
			$toval=$_GET['depamolimto'];

			//Fetching Current Balance
			$cresum1=0;
			$cb=0;
			$debit=0; //cresum
			$sql5="SELECT sum(credit) from sbtra where debit='".$debit."' and dat<='".$stadat."' and 
			typofsb='".$_GET['deptyp']."' and bracod='".$_GET['bracod']."' and accnum='".$r[0]."'";
			$result5=mysqli_query($con,$sql5);
			$r5=mysqli_fetch_array($result5);
			if($r5[0]!=null)
				$cresum1=$r5[0];
			
			$debsum1=0;
			$credit=0; //debsum
			$sql6="SELECT sum(debit) from sbtra where credit='".$credit."' and dat<='".$stadat."' and
			typofsb='".$_GET['deptyp']."'  and bracod='".$_GET['bracod']."' and accnum='".$r[0]."' ";
			$result6=mysqli_query($con,$sql6);
			$r6=mysqli_fetch_array($result6);
			if($r6[0]!=null)
				$debsum1=$r6[0];
			
			$cb=$cresum1-$debsum1; //Date Between Balance
			
			//echo $froval."||".$toval.||;			
			if($cb>=$froval && $cb<=$toval)	
			{
				//echo $cb."||";	
				//Fetching Customer name
				$cusnameng=0;
				$cusnamkan=0;
				$sql8="select cusid from depositsbnew where typofsb='".$_GET['deptyp']."' and
				bracod='".$_GET['bracod']."' and accnum='".$r[0]."'";
				$result8=mysqli_query($con,$sql8);
				$row8=mysqli_num_rows($result8);
				if($row8>0)
				{
					$r8=mysqli_fetch_array($result8);  //cusid
					$sql9="select cusnameng,cusnamkan,pla,occ,cas,pri,gen,mobnum,aadcarnum,addr1,addr2,addr3,kanaddr1,kanaddr2,kanaddr3,phonum,qua,pancarnum,votcarnumorratcarnum,ratcarnum,inccerno,inccerdat,nomnameng,relwitcuseng from 
					customer where cusid='".$r8[0]."' and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
						// echo $sql9;
						$row9=mysqli_num_rows($result9);
						if($row9>0)
						{
							$r9=mysqli_fetch_array($result9);
							$cusnameng=$r9[0];
							$cusnamkan=$r9[1];
							//$cusnameng=iconv("UTF-8","UTF-8//IGNORE",$cusnameng);
							//$cusnamkan=iconv("UTF-8","UTF-8//IGNORE",$cusnamkan);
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
				$tn[$x][0]= $r[0]; //Account number
				$tn[$x][1]= 0; //Opening Balance
				$tn[$x][2]=0; //Credit
				$tn[$x][3]=0; //Debit
				$tn[$x][4]=$cb;  //Current Balance
				$tn[$x][5]=$cusnameng;  //cuseng
				$tn[$x][6]=$cusnamkan;  //cuskan
				$tn[$x][7]=$r8[0];  //cus ID
				$tn[$x][8]=$pla;  
				$tn[$x][9]=$occ;  
				$tn[$x][10]=$cas; 
				$tn[$x][11]=$pri; 
				$tn[$x][12]=$gen; 
				$tn[$x][13]=$mobnum;  
				$tn[$x][14]=$aadcarnum;  
				$tn[$x][15]=$addr1;  
				$tn[$x][16]=$addr2;  
				$tn[$x][17]=$addr3; 
				$tn[$x][18]=$kanaddr1;  
				$tn[$x][19]=$kanaddr2; 
				$tn[$x][20]=$kanaddr3; 
				$tn[$x][21]=$plakan; 
				$tn[$x][22]=$caskan; 
				$tn[$x][23]=$prikan; 
				$tn[$x][24]=$occkan; 
				$tn[$x][25]=$dcc; 
				$tn[$x][26]=$qua; 
				$tn[$x][27]=$panno; 
				$tn[$x][28]=$votno; 
				$tn[$x][29]=$ratno; 
				$tn[$x][30]=$incno; 
				$tn[$x][31]=$incdat; 
				$tn[$x][32]=$quakan; 
				$tn[$x][33]=$nomnam; 
				$tn[$x][34]=$relwitcus;
				$x++;
			}
			/* echo "||";
			echo $stadat;
			echo "||";
			echo $enddat;
			echo "||";
			echo $mintradat; */
		}//end of while
		if($x>0)
		{
			$tralis=json_encode($tn);
			echo $tralis;
			echo "||";
			//fetching SB Kannada Name
			$sql7="select deptypkan from mastersb where deptypeng='".$_GET['deptyp']."' 
			and bracod='".$_GET['bracod']."'";
			$result7=mysqli_query($con,$sql7);
			$row7=mysqli_num_rows($result7);
			if($row7==0)
				$sbkan=0;
			else if($row7==1)
			{
				$r7=mysqli_fetch_array($result7);
				$sbkan=$r7[0]; //SB Kannada Name
				echo $sbkan;
				$t=1;
			}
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