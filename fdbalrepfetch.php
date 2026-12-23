<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$s=0;
$t=0;
//Fetching Share Numbers from sbtra table
$witdat="1986-01-01";
$sql="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,depamo,
matdat,intper,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,witintper,witintamo,
witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,joi,DATE_FORMAT(prodat,'%d %b %Y') from depositfdnew where
bracod='".$_GET['bracod']."' and typoffd='".$_GET['deptyp']."' and 
(witdat='".$witdat."' or witdat>'".$_GET['enddat']."') and casdat<='".$_GET['enddat']."' order by accnum,cernum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));	

$froval=$_GET['depamolimfro'];
$toval=$_GET['depamolimto'];

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];

if($result)
{
	if($row>0)
	{
		$x=0;
		while($r=mysqli_fetch_array($result))
		{
			$days=0;
			$proamo=0;
			$proamo=$r[30];
			$provdate=$r[1];
			$provdate1=$r[34];
			/////////////////Dynamic Provision Calculation//////////////////////
			//Fetching Provision Amount,Provision Date And Interest Amount
			$sql1="select typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,idnum,creusenam,bracod,DATE_FORMAT(prodat,'%d %b %Y')
			from fdprovision where accnum='".$r[2]."' and cernum='".$r[3]."' and typoffd='".$r[16]."'
			and bracod='".$r[31]."' and prodat<='".$enddat."'";
			$result1=mysqli_query($con,$sql1);
			$row=mysqli_num_rows($result1);
			if($result1)
			{
				if($row>0)
				{
					$interest=0;
					while($r1=mysqli_fetch_array($result1))
					{
						$interest=$interest+$r1[5];
						$provdate=$r1[3];
						$provdate1=$r1[10];
					}
					$proamo=$proamo+$interest;
					$intamo[$x]=$interest;
					$prodat2[$x]=$provdate1;
					$proamo2[$x]=$proamo;
				}
				else
				{
					$intamo[$x]=0;
					$prodat2[$x]=0;
					$proamo2[$x]=0;
				}
			}
			//echo "++";
			//////////////////////end///////////////////////////////
			
			//Checking Deposit Amount is In-between Range of dep amo and Date or not
			if(($proamo>=$froval && $proamo<=$toval) &&
				($provdate>=$stadat && $provdate<=$enddat))	
			{
				for($j=0;$j<$fie;$j++)
				{
					$tn[$x][$j]= $r[$j];	
				}
			
	
			//Fetching Customer name
			$sql8="select cusid from depositfdnew where typoffd=
			'".$_GET['deptyp']."' and bracod='".$_GET['bracod']."' and 
			accnum='".$r[2]."'";
			$result8=mysqli_query($con,$sql8);
			$row8=mysqli_num_rows($result8);
			if($row8>0)
			{
				$r8=mysqli_fetch_array($result8);  //cusid
				$sql9="select cusnameng,cusnamkan,pla,occ,cas,pri,gen,mobnum,aadcarnum,addr1,addr2,addr3,kanaddr1,
				kanaddr2,kanaddr3,phonum,qua,pancarnum,votcarnumorratcarnum,ratcarnum,inccerno,inccerdat,nomnameng,relwitcuseng from 
				customer where cusid='".$r8[0]."' and bracod='".$_GET['bracod']."'";
					$result9=mysqli_query($con,$sql9);
					$row9=mysqli_num_rows($result9);
					if($row9>0)
					{
						$r9=mysqli_fetch_array($result9);
						$cusnameng[$x]=$r9[0];
						$cusnamkan[$x]=$r9[1];
						/* $cusnameng[$x]=0;
						$cusnamkan[$x]=0; */ 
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
						$cusnameng[$x]=0;
						$cusnamkan[$x]=0;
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
			
			$tn[$x][$fie]=$pla;  
			$tn[$x][$fie+1]=$occ;  
			$tn[$x][$fie+2]=$cas; 
			$tn[$x][$fie+3]=$pri; 
			$tn[$x][$fie+4]=$gen; 
			$tn[$x][$fie+5]=$mobnum;  
			$tn[$x][$fie+6]=$aadcarnum;  
			$tn[$x][$fie+7]=$addr1;  
			$tn[$x][$fie+8]=$addr2;  
			$tn[$x][$fie+9]=$addr3; 
			$tn[$x][$fie+10]=$kanaddr1;  
			$tn[$x][$fie+11]=$kanaddr2; 
			$tn[$x][$fie+12]=$kanaddr3; 
			$tn[$x][$fie+13]=$plakan; 
			$tn[$x][$fie+14]=$caskan; 
			$tn[$x][$fie+15]=$prikan; 
			$tn[$x][$fie+16]=$occkan; 
			$tn[$x][$fie+17]=$dcc; 
			$tn[$x][$fie+18]=$qua; 
			$tn[$x][$fie+19]=$panno; 
			$tn[$x][$fie+20]=$votno; 
			$tn[$x][$fie+21]=$ratno; 
			$tn[$x][$fie+22]=$incno; 
			$tn[$x][$fie+23]=$incdat; 
			$tn[$x][$fie+24]=$quakan;
			$tn[$x][$fie+25]=$nomnam;
			$tn[$x][$fie+26]=$relwitcus;			
			$x++;
			}//end of if Condn check
			//}
		}//End of while
		//fetching kannada name of fdtype 
				$sql4="select fixdepnamkan from masterfd where 
				fixdepnameng='".$_GET['deptyp']."' and
					bracod='".$_GET['bracod']."'";
					$result4=mysqli_query($con,$sql4);
					$row4=mysqli_num_rows($result4);
					if($row4==1)
					{
						$r4=mysqli_fetch_array($result4);
						$fdkan=$r4[0];
					}
					else if($row4==0)
					$fdkan=0;
		if($x>0)
		{
			$tn1=json_encode($tn);
			echo $tn1;
			echo "||";
			$prodat1=json_encode($prodat2);
			echo $prodat1;
			echo "||";
			$proamo1=json_encode($proamo2);
			echo $proamo1;
			echo "||";
			$intamo1=json_encode($intamo);
			echo $intamo1;
			echo "||";
			$cunaen=json_encode($cusnameng);
			echo $cunaen;
			echo "||";
			$cunaka=json_encode($cusnamkan);
			echo $cunaka;
			echo "||";
			echo $fdkan; 
		}
		else 
			echo "no records";
	}
	else
		echo "no transaction";
}		
else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>