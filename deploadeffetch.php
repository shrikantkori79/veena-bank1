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
$sql="select loahea,typofloa,loanum,loadat,cusid,sur1,sur2,sur3,dirnam,posloa,sanloa,loaper,intper,panintper,clodat,bracod 
from depositeloannew where bracod='".$_GET['bracod']."' and 
typofloa='".$_GET['deptyp']."' and clodat='".$clodat."' order by loanum";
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
			$h=0;
	while($r=mysqli_fetch_array($result))
	{
		$sqlq="select loanum from deposit_loan_tran where bracod='".$_GET['bracod']."' and 
		typofloa='".$_GET['deptyp']."' and loanum='".$r[2]."' group by loanum";
		$resultq=mysqli_query($con,$sqlq);
		$rowq=mysqli_num_rows($resultq);
		if($resultq)
		{
			if($rowq>0)
			{
				$r88 = mysqli_fetch_array($resultq);
		$sql1="select sanloa from depositeloannew  where
		typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."' and 
		bracod='".$_GET['bracod']."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);	
		if($result1)
		{
			if($row1>0)
			{
				$array1 = mysqli_fetch_array($result1);
				 $sanamo=$array1[0]; //0 Saction Amount
				$tn[$t][0]=$sanamo;
				$x=1;
			}
		}

		$sql2="select sum(witamt),sum(loapaid) from deposit_loan_tran where
		typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."' and bracod='".$_GET['bracod']."' and casdat<='".$stadat."'";
		$result2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($result2);	
		if($result2)
		{
			if($row2>0)
			{
				$array2 = mysqli_fetch_array($result2);
				if(!($array2[0]==null))
					$totwitamo=$array2[0];//3 Total Withdrawal Amount
				if(!($array2[1]==null))
					$loapaid1=$array2[1]; //5  tot Loan Paid
					$tn[$t][1]=$totwitamo;
					$totbal=$totwitamo-$loapaid1;//4 Bal to Pay or Defaulter Amt
					$tn[$t][2]=$totbal;
					$tn[$t][3]=$loapaid1;
				$y=1;
			}
		}
		///////////////GETTING INTEREST % and PANEL INTEREST %/////////////////////////////
		$sql33="select min(intdat) from deposit_loan_tran where 
		typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."'
		and witamt>0 and bracod='".$_GET['bracod']."' and intdat<='".$stadat."'";
		$result33=mysqli_query($con,$sql33);
		if($result33)
		{
				$array33 = mysqli_fetch_array($result33);
				$sql77="select intper,panintper from deposit_loan_tran where typofloa='".$_GET['deptyp']."'
				and loanum='".$r88[0]."' and bracod='".$_GET['bracod']."' and intdat='".$array33[0]."' and witamt>0";
				$result77=mysqli_query($con,$sql77);
				$array77 = mysqli_fetch_array($result77);
				$intper=$array77[0]; //6  Interest %
				$tn[$t][4]=$intper;
				$panintper=$array77[1]; //7  Panel Interest %
				$tn[$t][5]=$panintper;
		}
		///////////////////////////////////////////////////////////////////////////////////
		$loapaid=0;
		$sql3="select DATE_FORMAT(max(intdat),'%d %b %Y') from deposit_loan_tran where 
		typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."'
		and loapaid='".$loapaid."' and bracod='".$_GET['bracod']."' and intdat<='".$stadat."'";
		$result3=mysqli_query($con,$sql3);
		$row3=mysqli_num_rows($result3);	
		if($result3)
		{
			if($row3==1)
			{
				$array3 = mysqli_fetch_array($result3);
				/* if($array3[0]==null)
				$witdat="null";
				else */
				$witdat=$array3[0]; //Maximum withdrawal date
				$z=1;
			}
		}
		
		$witamt=0;
		$sql4="select DATE_FORMAT(max(intdat),'%d %b %Y') from deposit_loan_tran where 
		typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."'
		and witamt='".$witamt."' and bracod='".$_GET['bracod']."' and intdat<='".$stadat."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);	
		if($result4)
		{
			if($row4==1)
			{
				$array4 = mysqli_fetch_array($result4);
				 if($array4[0]==null)
				$lasintdat=$witdat;
				else 			
				 $lasintdat=$array4[0]; //6 Last Interest Date 
				$tn[$t][6]=$lasintdat; 
				$w=1;
			}
		}
		
		$sql5="select cusnameng,cusnamkan,mobnum from customer where cusid='".$r[5]."'
		and bracod='".$_GET['bracod']."'";
		$result5=mysqli_query($con,$sql5);
		if($result5)
			{
				$r5=mysqli_fetch_array($result5); 
				$tn[$t][7]=$r5[0];       //7 sur1eng
				if($r5[1]==null)
					$tn[$t][8]=0;			//8 sur1kan
				else 
				$tn[$t][8]=$r5[1];
				$sur1mob=$r5[2];			
			}
		
		$sql6="select cusnameng,cusnamkan,mobnum from customer where cusid='".$r[6]."'
		and bracod='".$_GET['bracod']."'";
		$result6=mysqli_query($con,$sql6);
		if($result6)
			{
				$r6=mysqli_fetch_array($result6); 
				$tn[$t][9]=$r6[0];       //9 sur2eng
				if($r6[1]==null)
					$tn[$t][10]=0;			//10 sur2kan
				else 
				$tn[$t][10]=$r6[1]; 
				$sur2mob=$r6[2];			
			}
			
			$sql7="select cusnameng,cusnamkan,mobnum from customer where cusid='".$r[7]."'
		and bracod='".$_GET['bracod']."'";
		$result7=mysqli_query($con,$sql7);
		if($result7)
			{
				$r7=mysqli_fetch_array($result7); 
				$tn[$t][11]=$r7[0];       //11 sur3eng
				if($r7[1]==null)
					$tn[$t][12]=0;			//12 sur3kan
				else 
				$tn[$t][12]=$r7[1];  
				$sur3mob=$r7[2];			
			}
			
			$sql8="select dirnamkan from masterdirector where dirnameng='".$r[8]."'
		and bracod='".$_GET['bracod']."'";
		$result8=mysqli_query($con,$sql8);
		if($result8)
			{
				$r8=mysqli_fetch_array($result8); 
				if($r8[0]==null)
					$tn[$t][13]=0;			//13 dirkan
				else 
				$tn[$t][13]=$r8[0];       
			}
			
			$sql9="select pla,cas,pri,mobnum,addr1,addr2,addr3,kanaddr1,kanaddr2,
			kanaddr3 from customer where cusid='".$r[4]."' and 
			bracod='".$_GET['bracod']."'";
			$result9=mysqli_query($con,$sql9);
			if($result9)
			{
				$r9=mysqli_fetch_array($result9);
				$tn[$t][14]=$r9[0];        //14 place
				$tn[$t][15]=$r9[1];			//15 caste									
				$tn[$t][16]=$r9[2];			//16 category
				$tn[$t][17]=$r9[3];			//17 Mob No
				$tn[$t][18]=$r9[4];			//18 addr1
				$tn[$t][19]=$r9[5];			//19 addr2
				$tn[$t][20]=$r9[6];			//20 addr3
				if($r9[7]==null)
					$tn[$t][21]=0;			//21 kanaddr1
				else 
				$tn[$t][21]=$r9[7];
			if($r9[8]==null)
					$tn[$t][22]=0;			//22 kanaddr2
				else 
				$tn[$t][22]=$r9[8];
			if($r9[9]==null)
					$tn[$t][23]=0;			//23 kanaddr3
				else 
				$tn[$t][23]=$r9[9];
			}
			
			$sql10="select plakan from place where plaeng='".$r9[0]."'";
			$result10=mysqli_query($con,$sql10);
			if($result10)
			{
				$r10=mysqli_fetch_array($result10);
				 if($r10[0]==null)
					$tn[$t][24]=0;			//24 plakan
				else 
				$tn[$t][24]=$r10[0];
			}
			
			$sql11="select caskan from caste where caseng='".$r9[1]."'";
			$result11=mysqli_query($con,$sql11);
			if($result11)
			{
				$r11=mysqli_fetch_array($result11);
				if($r11[0]==null)				//25 caskan
					$tn[$t][25]=0;
				else 
				$tn[$t][25]=$r11[0];
			}
			
			$sql12="select prikan from priority where prieng='".$r9[2]."'";
			$result12=mysqli_query($con,$sql12);
			if($result12)
			{
				$r12=mysqli_fetch_array($result12);
				if($r12[0]==null)			//26 prikan
					$tn[$t][26]=0;
				else 
				$tn[$t][26]=$r12[0];
			}
			
			$sql13="select cusnameng,cusnamkan from customer where cusid='".$r[4]."'
		and bracod='".$_GET['bracod']."'";
		$result13=mysqli_query($con,$sql13);
		if($result13)
			{
				$r13=mysqli_fetch_array($result13); 
				$tn[$t][27]=$r13[0];       //27 cuseng
				if($r13[1]==null)
					$tn[$t][28]=0;			//28 cuskan
				else 
				$tn[$t][28]=$r13[1];       
			}
			$tn[$t][29]=$r[2];  //29 Loan No
			$tn[$t][30]=$r[4];  //30 cusid
			$tn[$t][31]=$sur1mob;  //31 sur1mobnum
			$tn[$t][32]=$sur2mob;  //32 sur2mobnum
			$tn[$t][33]=$sur3mob;  //33 sur3mobnum
				
			//////////Getting First Withdraw Date And First Due Date//////////////////////
			$duedat="1986-01-01";
			$sqlqq="select DATE_FORMAT(min(intdat),'%d %b %Y'),DATE_FORMAT(min(duedat),'%d %b %Y') from 
			deposit_loan_tran where bracod='".$_GET['bracod']."' and 
		typofloa='".$_GET['deptyp']."' and loanum='".$r[2]."' and duedat<>'".$duedat."' and intdat<='".$stadat."'";
		$resultqq=mysqli_query($con,$sqlqq);
		$r17=mysqli_fetch_array($resultqq); 
		$tn[$t][34]=0;  //34 First Witdat
		$tn[$t][35]=0;  //35 First duedat
		if($r17[0]!=null)
			$tn[$t][34]=$r17[0];
		if($r17[1]!=null)
			$tn[$t][35]=$r17[1];
		//////////getting Share details//////////////////////////
		$shano=0;
		$shatyp=0;
			$sql1="select shanum,selsha from newshare where cusid='".$r[4]."' and bracod='".$_GET['bracod']."'";
			$result1=mysqli_query($con,$sql1);
			$r1=mysqli_fetch_array($result1); 
			if($r1[0]!=null)
				$shano=$r1[0];
			$tn[$t][36]=$shano;		//36 Share No
			if($r1[1]!=null)
				$shatyp=$r1[1];
			$tn[$t][37]=$shatyp;		//37 Share Type
			/////////////////Director Mob.no//////////////////////
			$sql1="select mobnum from masterdirector where dirnameng='".$r[8]."' and bracod='".$_GET['bracod']."'";
			$result1=mysqli_query($con,$sql1);
			$r1=mysqli_fetch_array($result1); 
			$tn[$t][38]=$r1[0];		//38 Director Mob.no
			$dirmobno=$r1[0];
			$tn[$t][39]=$r[8];  //39 director name eng
			//////////////////////////////////////////
		$t++;
			
	
$loapaid=0;
$sql33="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,
creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum,DATE_FORMAT(duedat,'%d %b %Y') from deposit_loan_tran where
 typofloa='".$_GET['deptyp']."' and loanum='".$r88[0]."' and loapaid='".$loapaid."' and bracod='".$_GET['bracod']."' and
 casdat<='".$stadat."' order by casdat,idnum";
$result33=mysqli_query($con,$sql33);
$row33=mysqli_num_rows($result33);
$fie33=mysqli_num_fields($result33);
$tn33=array(array($fie33));	
if($result33)
{
	$sql32="select max(intdat) from deposit_loan_tran where typofloa='".$_GET['deptyp']."' and
	loanum='".$r88[0]."' and (loapaid>0 or intpaid>0 or panintpaid>0) and bracod='".$_GET['bracod']."' 
	and intdat<='".$stadat."'";
	$result32=mysqli_query($con,$sql32);
	$r12 = mysqli_fetch_array($result32);
	
		while($r33 = mysqli_fetch_array($result33))
		{
			$intdat=$r33[3];
			if($r12[0]!=null && $r12[0]>$intdat)
				$intdat=$r12[0];
			for($g=0;$g<$fie33;$g++)
			{
				if($g==3)
					$tn3[$h][$g]= $intdat;
				else
					$tn3[$h][$g]= $r33[$g];	
			}
			$h=$h+1;
		}
		if($row33==0)
		{
			for($g=0;$g<$fie33;$g++)
			{
				 if($g==3)
					$tn3[$h][$g]=  "1986-01-01";
				else 			
					$tn3[$h][$g]= 0;	
			}
		}
		$z=1;
}
}//end of if of insloatran	table 
		}//end of if result of insloatran table	
}//end of While

if($t>0)
{
	$tn2=json_encode($tn);
	echo $tn2;		//0
	echo "||";
	$tn1=json_encode($tn3);
		echo $tn1; //1 Table Records	
	echo "||";
	////////Fetching Kannada name
	$kan=0;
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
		echo $kan;		//2
		echo "||";
		echo $ip;    //3 IPADDRESS
		echo "||";
}
else
{
	echo "no transaction";
}
}//end of If
}//end of else if
if($x==0 && $y==0 && $z==0 && $w==0 )
{
	$error=mysqli_error($con);
	echo $error;
}  
mysqli_close($con);
?>