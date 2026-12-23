<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$t=0;
//Fetching Loan Numbers from installmentloan table
//$clodat="1986-01-01";
$sql="select loanum,sanloa from depositeloannew where bracod='".$_GET['bracod']."'
and typofloa='".$_GET['deptyp']."' order by loanum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
if($result)
{
	if($row>0)
	{
		$x=0;
		while($r=mysqli_fetch_array($result))
		{
		/* //Setting From Date and To Date
		$sql1="select min(casdat) from deposit_loan_tran where bracod='".$_GET['bracod']."'
		and typofloa='".$_GET['deptyp']."' and loanum='".$r[0]."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($result1)
		{
			if($row1==1)
			{
			$r1=mysqli_fetch_array($result1);
			if(!$r1[0]==null)
			{
			
			$mintradat=$r1[0];
			
		if($_GET['stadat']==$_GET['enddat'])
		{
			if($_GET['stadat']>$mintradat)
			$stadat=$mintradat;
			else
			$stadat=$_GET['stadat'];
			$enddat=$_GET['stadat'];
		}
		else if($_GET['stadat']<$_GET['enddat'])
		{
			if($_GET['stadat']<$mintradat)
			$mintradat=$_GET['stadat']; 
			$stadat=$_GET['stadat'];
			$enddat=$_GET['enddat'];
		} */
			$mintradat="1986-01-01";
			$stadat=$_GET['stadat'];
			$enddat=$_GET['enddat'];
			$froval=$_GET['depamolimfro'];
			$toval=$_GET['depamolimto'];

			//Fetching Opening Balance
			$ob=0;
	        $cresum=0;
			$debsum=0;
			$sql3="SELECT sum(witamt),sum(loapaid) from 
			deposit_loan_tran where 
			 casdat>='".$mintradat."' and casdat<'".$stadat."' and 
			 typofloa='".$_GET['deptyp']."' and bracod='".$_GET['bracod']."'
			 and loanum='".$r[0]."'";
			$result3=mysqli_query($con,$sql3);
			$row3=mysqli_num_rows($result3);
			if($row3==1)
			{
				$r3=mysqli_fetch_array($result3);
				if(!($r3[0]==null))
					$cresum=$r3[0];
				if(!($r3[1]==null))
					$debsum=$r3[1];
				$ob=$cresum-$debsum; //Opening Balance
			}
			
			//Fetching Current Balance
			$datbetbal=0;
	        $cresum1=0;
			$debsum1=0;
			$cb=0;
			$sql5="SELECT sum(witamt),sum(loapaid) from deposit_loan_tran where 
			  casdat between  '".$stadat."' and '".$enddat."' and 
			 typofloa='".$_GET['deptyp']."' and bracod='".$_GET['bracod']."'
			 and loanum='".$r[0]."'";
			$result5=mysqli_query($con,$sql5);
			$row5=mysqli_num_rows($result5);
			if($row5==1)
			{
				$r5=mysqli_fetch_array($result5);
				if(!($r5[0]==null))
					$cresum1=$r5[0];
				if(!($r5[1]==null))
					$debsum1=$r5[1];
				$datbetbal=$cresum1-$debsum1; //Date Between Balance
				$cb=$ob+$datbetbal; //current balance
			}
			
			
			
			if($cb>=$froval && $cb<=$toval)	
			{	
				//Fetching Customer name
				$sql8="select cusid from depositeloannew where typofloa='".$_GET['deptyp']."' and
				bracod='".$_GET['bracod']."' and loanum='".$r[0]."'";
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

				$sql13="SELECT min(casdat),min(intdat) from deposit_loan_tran where 
				typofloa='".$_GET['deptyp']."' and bracod='".$_GET['bracod']."' and loanum='".$r[0]."'";
				$result13=mysqli_query($con,$sql13);
				$row13=mysqli_num_rows($result13);
				if($result13){
				$r13 = mysqli_fetch_array($result13);
				if($r13[0] == null)
					$minwitdat = "1986-01-01";
				else 
					$minwitdat = $r13[0];
				}

				//Sending Data
				$tn[$x][0]= $r[0]; //Account number
				$tn[$x][1]= $ob; //Opening Balance
				$tn[$x][2]=$cresum1; //Credit
				$tn[$x][3]=$debsum1; //Debit
				$tn[$x][4]=$cb;  //Current Balance
				$tn[$x][5]=$cusnameng;  //cuseng
				$tn[$x][6]=$cusnamkan;  //cuskan
				$tn[$x][7]=$r8[0];  //cusid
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
				$tn[$x][35]=$minwitdat;		//Sanction Date			
				$tn[$x][36]=$r[1];			//sanction Amount	
				$x++;
			}
			/* echo "||";
			echo $stadat;
			echo "||";
			echo $enddat;
			echo "||";
			echo $mintradat; */
		}	//end of If	
	
		if($x>0)
		{
			$tralis=json_encode($tn);
			echo $tralis;
		}
		 else
		{
			echo "no records";
		}
		echo "||";
			 //fetching Non-Installment Loan Kannada Name
			////////Fetching Kannada name
		$sql12="select loahea from depositeloannew where typofloa='".$_GET['deptyp']."'";
		$result12=mysqli_query($con,$sql12);
		$r12=mysqli_fetch_array($result12);
		if($r12[0]==1)  //TD
		{
			$sql4="select terdepnamkan from mastertermdeposite where terdepnameng='".$_GET['deptyp']."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4==1)
			{
				$r4=mysqli_fetch_array($result4);
				$kan=$r4[0];
			}
			else if($row4==0)
				$kan=0;
		}
		else if($r12[0]==2) //FD
		{
			$sql4="select fixdepnamkan from masterfd where fixdepnameng='".$_GET['deptyp']."' ";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4==1)
			{
				$r4=mysqli_fetch_array($result4);
				$kan=$r4[0];
			}
			else if($row4==0)
				$kan=0;
		}
		else if($r12[0]==3)  //PD
		{
			$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$_GET['deptyp']."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$kan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$kan=$r77[0]; //pigmy Kannada Name
			}
		}
		else if($r12[0]==4)  //RD
		{
			$sql77="select rddepkan from masterrd where rddepeng='".$_GET['deptyp']."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$kan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$kan=$r77[0]; //RD Kannada Name
			}
		}
		$kan=$kan." ಸಾಲ";
		echo $kan;
}
else
echo "no loaner";	
}		
if($t==0)
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>