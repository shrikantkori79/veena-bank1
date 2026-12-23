<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$x=0;
$y=0;
$z=0;
$w=0;

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];

$clodat="1986-01-01";
$sql="select typofloa,loanum,loadat,cusid,sur1,sur2,sur3,dirnam,sanamo,noofins,clodat,insamo,instyp,bracod from 
installmentloan where bracod='".$_GET['bracod']."' and typofloa='".$_GET['deptyp']."' and
clodat='".$clodat."' order by loanum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);	
if($result)
{
	if($row==0)
		echo "no records";
	else if($row>0)
	{
		$t=0;
		$x=0;
		$a=0;
		$b=0;
		$c=0;
		$insamo1=0;
		$noofgaps1=0;
		while($r=mysqli_fetch_array($result))
		{
			$sqlq="select loanum from instalment_loan_tran where bracod='".$_GET['bracod']."' and 
			typofloa='".$_GET['deptyp']."' and loanum='".$r[1]."' and casdat<='".$stadat."'  group by loanum";
			$resultq=mysqli_query($con,$sqlq);
			$rowq=mysqli_num_rows($resultq);
			if($resultq)
			{
				if($rowq==1)
				{
					$r88 = mysqli_fetch_array($resultq);
					$sql1="select sanamo,noofins,instyp,insamo,noofgap  from installmentloan where
					typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."' and 
					bracod='".$_GET['bracod']."'";
					$result1=mysqli_query($con,$sql1);
					// echo $sql1;
					$row1=mysqli_num_rows($result1);	
					if($result1)
					{
						if($row1==1)
						{
							$array1 = mysqli_fetch_array($result1);
							$sanamo=$array1[0]; //0 Saction Amount
							$tn[$a][0]=$sanamo;
							$noofins=$array1[1]; //1 NoofIns
							$tn[$a][1]=$noofins;
							$instype=$array1[2]; //2 instype
							$tn[$a][2]=$instype;
							$insamo[$b]=$array1[3];   //noofdays
							$insamo1=$array1[3];   //noofdays
							$noofdays = $array1[3];
							$noofgap[$b]=$array1[4];   //noofgaps
							$noofgaps1=$array1[4];   //noofgaps
							$x=1;
							$b++;
						}
					}
					$totwitamo=0;
					$loapaid1=0;
					$sql2="select sum(witamt),sum(loapaid),intper,panintper,sum(intpaid),sum(panintpaid) from 
					instalment_loan_tran where 
					typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."' and bracod='".$_GET['bracod']."'
					and casdat<='".$stadat."'";
					$result2=mysqli_query($con,$sql2);
					$row2=mysqli_num_rows($result2);	
					if($result2)
					{
						if($row2==1)
						{
							$array2 = mysqli_fetch_array($result2);
							if(!($array2[0]==null))
								$totwitamo=$array2[0];//3 Total Withdrawal Amount
							if(!($array2[1]==null))
								$loapaid1=$array2[1]; //5  tot Loan Paid
							
								$tn[$a][3]=$totwitamo;
								$totbal=$totwitamo-$loapaid1;//4 Bal to Pay or Defaulter Amt
								$tn[$a][4]=$totbal;
								$tn[$a][5]=$loapaid1;
								
							$y=1;
						}
					}
					$loapaid=0;
					$sql3="select min(intdat) from instalment_loan_tran where 
					typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."'
					and loapaid='".$loapaid."' and bracod='".$_GET['bracod']."' and intdat<='".$stadat."'";
					$result3=mysqli_query($con,$sql3);
					$row3=mysqli_num_rows($result3);	
					if($result3)
					{
						if($row3==1)
						{
							$array3 = mysqli_fetch_array($result3);
							//////////GETTING INTEREST % and PANEL %//////////////////////
							$sql77="select intper,panintper from instalment_loan_tran where typofloa='".$_GET['deptyp']."'
							and loanum='".$r88[0]."' and bracod='".$_GET['bracod']."' and intdat='".$array3[0]."' and witamt>0";
							$result77=mysqli_query($con,$sql77);
							$array77 = mysqli_fetch_array($result77);
							$intper=$array77[0]; //6  Interest %
							$tn[$a][6]=$intper;
							$panintper=$array77[1]; //7  Panel Interest %
							$tn[$a][7]=$panintper;
							///////////////////////////////////////////////////////////////
							$witdat=$array3[0]; //8 Interest Date or withdrawal date
							$tn[$a][8]=$witdat;
							$z=1;
						}
					}
					
					$sql4="select DATE_FORMAT(max(intdat),'%d %b %Y') from instalment_loan_tran where 
					typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."'
					and bracod='".$_GET['bracod']."' and intdat<='".$stadat."' and intdat<='".$stadat."'";
					$result4=mysqli_query($con,$sql4);
					$row4=mysqli_num_rows($result4);	
					if($result4)
					{
						if($row4==1)
						{
							$array4 = mysqli_fetch_array($result4);
							if($array4[0]==null)
							$lasintdat=$array3[0];
							else			
							$lasintdat=$array4[0]; //9 Last Interest Date 
							$tn[$a][9]=$lasintdat; 
							$w=1;
						}
					}
					
					$sql5="select cusnameng,cusnamkan,mobnum from customer where cusid='".$r[4]."'
					and bracod='".$_GET['bracod']."'";
					$result5=mysqli_query($con,$sql5);
					if($result5)
					{
						$r5=mysqli_fetch_array($result5);       
						if($r5[0]==null)
							$tn[$a][10]=0;			//10 sur1eng
						else 
						$tn[$a][10]=$r5[0]; 
						if($r5[1]==null)
							$tn[$a][11]=0;			//11 sur1kan
						else 
						$tn[$a][11]=$r5[1]; 
						$sur1mob=$r5[2];			
					}
					
					$sql6="select cusnameng,cusnamkan,mobnum from customer where cusid='".$r[5]."'
					and bracod='".$_GET['bracod']."'";
					$result6=mysqli_query($con,$sql6);
					if($result6)
					{
						$r6=mysqli_fetch_array($result6); 
						if($r6[0]==null)
							$tn[$a][12]=0;			
						else 
						$tn[$a][12]=$r6[0];       //12 sur2eng
						if($r6[1]==null)
							$tn[$a][13]=0;			//13 sur2kan
						else 
						$tn[$a][13]=$r6[1]; 
						$sur2mob=$r6[2];			
					}
				
					$sql7="select cusnameng,cusnamkan,mobnum from customer where cusid='".$r[6]."'
					and bracod='".$_GET['bracod']."'";
					$result7=mysqli_query($con,$sql7);
					if($result7)
					{
						$r7=mysqli_fetch_array($result7); 
						if($r7[0]==null)
							$tn[$a][14]=0;			
						else 
						$tn[$a][14]=$r7[0];       //14 sur3eng
						if($r7[1]==null)
							$tn[$a][15]=0;			//15 sur3kan
						else 
						$tn[$a][15]=$r7[1]; 
						$sur3mob=$r7[2];			
					}
				
					$sql8="select dirnamkan from masterdirector where dirnameng='".$r[7]."'
					and bracod='".$_GET['bracod']."'";
					$result8=mysqli_query($con,$sql8);
					if($result8)
					{
						$r8=mysqli_fetch_array($result8); 
						if($r8[0]==null)
							$tn[$a][16]=0;			//16 dirkan
						else 
						$tn[$a][16]=$r8[0];       
					}
					
					$sql9="select pla,cas,pri,mobnum,addr1,addr2,addr3,kanaddr1,kanaddr2,
					kanaddr3 from customer where cusid='".$r[3]."' and 
					bracod='".$_GET['bracod']."'";
					$result9=mysqli_query($con,$sql9);
					if($result9)
					{
						$r9=mysqli_fetch_array($result9);
						$tn[$a][17]=$r9[0];        //17 place
						$tn[$a][18]=$r9[1];			//18 caste									
						$tn[$a][19]=$r9[2];			//19 category
						$tn[$a][20]=$r9[3];			//20 Mob No
						$tn[$a][21]=$r9[4];			//21 addr1
						$tn[$a][22]=$r9[5];			//22 addr2
						$tn[$a][23]=$r9[6];			//23 addr3
						if($r9[7]==null)
							$tn[$a][24]=0;			//24 kanaddr1
						else 
							$tn[$a][24]=$r9[7];
						if($r9[8]==null)
							$tn[$a][25]=0;			//25 kanaddr2
						else 
							$tn[$a][25]=$r9[8];
						if($r9[9]==null)
							$tn[$a][26]=0;			//26 kanaddr3
						else 
							$tn[$a][26]=$r9[9];
					}
				
					$sql10="select plakan from place where plaeng='".$r9[0]."'";
					$result10=mysqli_query($con,$sql10);
					if($result10)
					{
						$r10=mysqli_fetch_array($result10);
						if($r10[0]==null)
							$tn[$a][27]=0;			//27 plakan
						else 
						$tn[$a][27]=$r10[0];
					}
				
					$sql11="select caskan from caste where caseng='".$r9[1]."'";
					$result11=mysqli_query($con,$sql11);
					if($result11)
					{
						$r11=mysqli_fetch_array($result11);
						if($r11[0]==null)				//28 caskan
							$tn[$a][28]=0;
						else 
						$tn[$a][28]=$r11[0];
					}
					
					$sql12="select prikan from priority where prieng='".$r9[2]."'";
					$result12=mysqli_query($con,$sql12);
					if($result12)
					{
						$r12=mysqli_fetch_array($result12);
						if($r12[0]==null)			//29 prikan
							$tn[$a][29]=0;
						else 
						$tn[$a][29]=$r12[0];
					}
				
					$sql13="select cusnameng,cusnamkan from customer where cusid='".$r[3]."'
					and bracod='".$_GET['bracod']."'";
					$result13=mysqli_query($con,$sql13);
					if($result13)
					{
						$r13=mysqli_fetch_array($result13); 
						if($r13[0]==null)
							$tn[$a][30]=0;			//10 sur1eng
						else 
						$tn[$a][30]=$r13[0];       //30 cuseng
						if($r13[1]==null)
							$tn[$a][31]=0;			//31 cuskan
						else 
						$tn[$a][31]=$r13[1];       
					} 

					$tn[$a][32]=$r[1];  //32 Loan No
					$tn[$a][33]=$r[3];  //33 Cusid
					$tn[$a][34]=$sur1mob;  //34 Sur1mobnum
					$tn[$a][35]=$sur2mob;  //35 Sur1mobnum
					$tn[$a][36]=$sur3mob;  //36 Sur1mobnum
					$tn[$a][37]=$r[7];  //37 Director Eng Name
					//////////getting Share details//////////////////////////
					$shano=0;
					$shatyp=0;
					$sql1="select shanum,selsha from newshare where cusid='".$r[3]."' and bracod='".$_GET['bracod']."'";
					$result1=mysqli_query($con,$sql1);
					$r1=mysqli_fetch_array($result1); 
					if($r1[0]!=null)
						$shano=$r1[0];
					$tn[$a][38]=$shano;		//38 Share No
					if($r1[1]!=null)
						$shatyp=$r1[1];
					$tn[$a][39]=$shatyp;		//39 Share Type
					/////////////////Director Mob.no//////////////////////
					$sql1="select mobnum from masterdirector where dirnameng='".$r[7]."' and bracod='".$_GET['bracod']."'";
					$result1=mysqli_query($con,$sql1);
					$r1=mysqli_fetch_array($result1); 
					$tn[$a][40]=$r1[0];		//40 Director Mob.no
					$tn[$a][41]=$noofdays;		//40 Director Mob.no
					$dirmobno=$r1[0];
					//////////////////////////////////////////		
					/* if($array2[1]==0 && $array2[4]==0 && $array2[5]==0)
					{
						$sql88="select intdat,witamt from instalment_loan_tran where
						typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."'
						and bracod='".$_GET['bracod']."' and intdat<='".$stadat."'";
						$result88=mysqli_query($con,$sql88);
						$d=0;
						while($array88 = mysqli_fetch_array($result88))
						{
							$rec[$c][$d]=$array88[0];
							$rec[$c][$d+1]=$array88[1];
							$d=$d+2;
						}
						
					}
					else
					{
						$d=0;
						$rec[$c][$d]=0;
						$rec[$c][$d+1]=0;
					} */
					$witamt=0;
					$sql3="select `typofloa`,`loanum`,`casdat`,`intdat`,`duedat`,`witamt`,`loapaid`,`intpaid`,`panintpaid`,`misc`,`panintper`,`nar`,`creusenam`,`chenum`,`traby`,`idnum`,`bracod`,`intper`,`vounum`,`trato`,`traaccnum` FROM `instalment_loan_tran` where intdat<='".$stadat."' and 
					typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."' and witamt>'".$witamt."'
					and bracod='".$_GET['bracod']."' order by casdat,idnum";
					$result3=mysqli_query($con,$sql3);
					$row3=mysqli_num_rows($result3);
					$fie=mysqli_num_fields($result3);	
					if($result3)
					{
						$k=0;
						$sql33="select max(intdat) from instalment_loan_tran where typofloa='".$_GET['deptyp']."' and intdat<='".$stadat."'
						and loanum='".$r88[0]."' and (loapaid>0 or intpaid>0 or panintpaid>0) and bracod='".$_GET['bracod']."'";
						$result33=mysqli_query($con,$sql33);
						$r13 = mysqli_fetch_array($result33);
						
							while($r1 = mysqli_fetch_array($result3))
							{
								$intdat=$r1[3];
								if($r13[0]!=null && $r13[0]>$intdat)
									$intdat=$r13[0];
								for($j=0;$j<$fie;$j++)
								{
									if($j==3)
										$rec[$a][$k][$j]= $intdat;
									else			
										$rec[$a][$k][$j]= $r1[$j];	
								}	
								$k=$k+1;
							}
							if($row3==0)
							{
								for($j=0;$j<$fie;$j++)
								{			
									if($j==3)
										$rec[$a][$k][$j]= "1986-01-01";
									else			
										$rec[$a][$k][$j]= 0;	
								}	
							}
					}
					$a++;
				}//end of if of insloatran	table 
			}//end of if result of insloatran table		
			
		}//end of Loan.No While
	
		if($a>0)
		{
			$tn2=json_encode($tn);
			echo $tn2;	//0
			echo "||";
			$insamt=json_encode($insamo);
			echo $insamt;	//1
			echo "||";
			$tn1=json_encode($rec);
			echo $tn1;  //2 int record
			echo "||";
			$sql9="select loanamkan from loanmaster where loanameng='".$_GET['deptyp']."'";
			$result9=mysqli_query($con,$sql9);
			$array9 = mysqli_fetch_array($result9);
			echo $array9[0];	//3
			echo "||";
			echo json_encode($noofgap);	//4
			echo "||";
			echo $ip;    //5 IPADDRESS
			echo "||";
		}
		else
		{
			echo "no transaction";
		}
	}//end of else if
}//end of If
if($x==0 && $y==0 && $z==0 && $w==0 )
{
	$error=mysqli_error($con);
	echo $error;
}  
mysqli_close($con);
?>