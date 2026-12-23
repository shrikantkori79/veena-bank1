<?php
	include 'session.php';
	include 'connection.php';
	if(mysqli_connect_errno())
	{
		echo "Failed to connect to mysqli:".mysqli_connect_error();
	}
	
	//================================SHARE======================================//	
	$sql="select * from mastershare where bracod='".$_GET["bracod"]."'";
	$result=mysqli_query($con,$sql);
	$x=0;
	$b=0;
	while($array= mysqli_fetch_assoc($result))
	{
		$sql55="select * from newshare where cusid Between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and bracod='".$_GET["bracod"]."' and 
		selsha='".$array["shanameng"]."' order by shanum";
		$result55=mysqli_query($con,$sql55);
		if($result55)
		{
            while($array55= mysqli_fetch_assoc($result55))
            {
                //Credit
                $shacre=0;
                $shadeb=0;
                $debcre=1;
                $sql1="select sum(facval*numofsha) from sharetran where shanam='".$array["shanameng"]."'
                and shanum='".$array55["shanum"]."' and bracod='".$_GET["bracod"]."' and dat<='".$_GET['enddat']."' and
                debcre='".$debcre."' ";
                $result1=mysqli_query($con,$sql1);
                if($result1)
                {
                    $array1 = mysqli_fetch_array($result1);
                    if(!($array1==null))
                        $shacre=$array1[0];
                }
                //Debit
                $debcre=2;
                $sql2="select sum(facval*numofsha) from sharetran where shanam='".$array["shanameng"]."'
                and shanum='".$array55["shanum"]."' and bracod='".$_GET["bracod"]."' and dat<='".$_GET['enddat']."' and
                debcre='".$debcre."'";
                $result2=mysqli_query($con,$sql2);
                if($result2)
                {
                    $array2 = mysqli_fetch_array($result2);
                    if(!($array2==null))
                        $shadeb=$array2[0];
                }
                $shabal=$shacre-$shadeb;
                $share[$x][0]=$array55["shanum"]; //shanam
                $share[$x][1]=$array55["selsha"];  //shanum
                $share[$x][2]=$shabal;   //shabal
                $clodat=date_create('1986-01-01');
                $shaclodat=date_create($array55["clodat"]);
                $dat=date_create($_GET['enddat']);
                if(($shaclodat>$clodat) && ($shaclodat<=$dat))
                    $share[$x][3]="(closed on) ".$array55["clodat"];
                else 
                    $share[$x][3]="(open)";
				$share[$x][4]	= $array55["cusid"];
                $x++;
            }
		
        }	
        $shanam[$b] =  $array["shanameng"];
        $b++;
	}

	if($x>0)
		echo json_encode($share);  //0
	else 
		echo 0; 
	    echo "||";
	if($b>0)
		echo json_encode($shanam);  //1
	else 
		echo 0; 
	    echo "||";


	//================================SB======================================//
	$sql="select * from mastersb where bracod='".$_GET["bracod"]."'";
	$result=mysqli_query($con,$sql);
	$y=0;
	$b=0;
	while($array= mysqli_fetch_assoc($result))
	{	
		$sql5="select * from depositsbnew where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and bracod='".$_GET["bracod"]."' and
		typofsb='".$array["deptypeng"]."' order by accnum";
		$result5=mysqli_query($con,$sql5);
		if($result5)
		{
            while($array5= mysqli_fetch_assoc($result5))
            {
                $sbcre=0;
                $sbdeb=0;
                $sbbal=0;
                $sql4="select sum(credit),sum(debit) from sbtra where typofsb='".$array["deptypeng"]."'
                and accnum='".$array5["accnum"]."' and bracod='".$_GET["bracod"]."' and dat<='".$_GET['enddat']."'";
                $result4=mysqli_query($con,$sql4);
                if($result4)
                {
                    $array4 = mysqli_fetch_array($result4);
                    if(!($array4[0]==null))
                        $sbcre=$array4[0];
                    if(!($array4[1]==null))
                        $sbdeb=$array4[1];
                
                }
                $sbbal=$sbcre-$sbdeb;
                $sb[$y][0]=$array5["typofsb"]; //shanam
                $sb[$y][1]=$array5["accnum"];  //shanum
                $sb[$y][2]=$sbbal;   //shabal
                $clodat=date_create('1986-01-01');
                $sbclodat=date_create($array5["clodat"]);
                $dat=date_create($_GET['enddat']);
                if(($sbclodat>$clodat) && ($sbclodat<=$dat))
                    $sb[$y][3]="(closed on) ".$array5["clodat"];
                else
                    $sb[$y][3]="(open)";
                    $y++;
				$sb[$y][4]	= $array55["cusid"];
            }
		}
        $sbnam[$b] =  $array["deptypeng"];
        $b++;
	}
	if($y>0)
		echo json_encode($sb);  //2
	else 
		echo 0;	
	    echo "||";
    if($b>0)
        echo json_encode($sbnam);  //3
    else 
        echo 0; 
        echo "||";

	// // // ================================TD======================================//
	$sql="select * from mastertermdeposite where bracod='".$_GET["bracod"]."'";
	$result=mysqli_query($con,$sql);
	$y=0;
	$tdbal=0;
	$b= 0;
	while($array= mysqli_fetch_assoc($result))
	{
		$sql8="select * from deposittermnew where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and bracod='".$_GET["bracod"]."'
			and casdat<='".$_GET['enddat']."' and typofterm='".$array["terdepnameng"]."' order by casdat";
		$result8=mysqli_query($con,$sql8);
		if($result8)
		{
				while($array8= mysqli_fetch_assoc($result8))
				{
					$td[$y][0]=$array8["typofterm"]; //dep name
					$td[$y][1]=$array8["accnum"];  //acc no
					$td[$y][2]=$array8["cernum"];   //cernum
					$td[$y][3]=$array8["depamo"];   //depamo
					$td[$y][4]=$array8["matamo"];   //matamo
					$witdat=date_create('1986-01-01');
					$tdwitdat=date_create($array8["witdat"]);
					$dat=date_create($_GET['enddat']);
					if(($tdwitdat>$witdat) && ($tdwitdat<=$dat))
					{
						$td[$y][5]="(Withdraw on) ".$array8["witdat"];
						$td[$y][6]="Withdraw Amount: ".$array8["witamo"];
						$td[$y][7]="";
						$td[$y][8]="";
					}
					else
					{
						$td[$y][5]="(open)";
						$td[$y][6]="";
						$td[$y][7]="Maturity Date: ".$array8["matdat"];
						$td[$y][8]="Maturity Amt: ".$array8["matamo"];
						//TD Balance/////////////////////////////////////////
						$tdbal=$tdbal+$td[$y][3];//Total Deposite
					}
					$td[$y][9]	= $array55["cusid"];

					$y++;	
				}
		}
		$tdnam[$b] = $array["terdepnameng"];
		$b++;
	}	
	if($y>0)
		echo json_encode($td);  //4
	else 
		echo 0; 
	echo "||";
	if($b>0)
		echo json_encode($tdnam);  //5
	else 
		echo 0; 
		echo "||";

	// // ////////////////////////////////////////FD/////////////////////////////////////////////////
	// $sql="select * from masterfd where bracod='".$_GET["bracod"]."'";
	// $result=mysqli_query($con,$sql);
	// $y=0;
	// $b=0;
	// $fdbal=0;
	// while($array= mysqli_fetch_assoc($result))
	// {
	// 	$sql12="select * from depositfdnew where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and bracod='".$_GET["bracod"]."'
	// 	and typoffd='".$array["fixdepnameng"]."'  and casdat<='".$_GET['enddat']."' order by casdat";
	// 	$result12=mysqli_query($con,$sql12);
	// 	if($result12)
	// 	{
	// 			while($array12= mysqli_fetch_assoc($result12))
	// 			{
	// 				/////////////////Dynamic Provision Calculation//////////////////////
	// 				//Fetching Provision Amount,Provision Date And Interest Amount
	// 				$sql1="select * from fdprovision where accnum='".$array12["accnum"]."' and cernum='".$array12["cernum"]."' 
	// 				and typoffd='".$array["fixdepnameng"]."' and bracod='".$_GET["bracod"]."' and prodat<='".$_GET['enddat']."'";
	// 				$result1=mysqli_query($con,$sql1);
	// 				$row=mysqli_num_rows($result1);
	// 				if($result1)
	// 				{
	// 					if($row>0)
	// 					{
	// 						$interest=0;
	// 						$proamt=0;
	// 						while($r1=mysqli_fetch_assoc($result1))
	// 						{
	// 							$interest=$interest+$r1["intamo"];
	// 							$provdate=$r1["prodat"];
	// 						}
	// 						$proamt=$array12["depamo"]+$interest;//deppamo+interest=Prov amt
	// 					}
	// 				}
	// 				///////////////END/////////////////////
	// 				$fd[$y][0]=$array12["typoffd"]; //dep name
	// 				$fd[$y][1]=$array12["accnum"];  //acc no
	// 				$fd[$y][2]=$array12["cernum"];   //cernum
	// 				$witdat=date_create('1986-01-01');
	// 				$fdwitdat=date_create($array12["witdat"]);
	// 				$dat=date_create($_GET['enddat']);
	// 				if(($fdwitdat>$witdat) && ($fdwitdat<=$dat))
	// 				{
	// 					$fd[$y][3]="(Withdraw on) ".$array12["witdat"];
	// 					$fd[$y][4]="Withdraw Amount: ".$array12["witamo"];
	// 					$fd[$y][5]="";
	// 					$fd[$y][6]="";
	// 					$fd[$y][7]=$proamt;
	// 				}
	// 				else
	// 				{
	// 					$fd[$y][3]="(open)";
	// 					$fd[$y][4]="";
	// 					$fd[$y][5]="Maturity Date: ".$array12["matdat"];
	// 					$fd[$y][6]="Maturity Amt: ".$array12["matamo"];
	// 					$fd[$y][7]=$proamt;
	// 					///////////FD Balance////////////////
	// 					$fdbal=$fdbal+$fd[$y][7];
	// 				}
	// 				//$fd[$y][7]=$array13[2];//deppamo
	// 					$y++;
	// 			}
	// 	}
	// 	$fdnam[$b] = $array["fixdepnameng"];
	// 	$b++;
	// }
	// if($y>0)
	// 	echo json_encode($fd); //6
	// else 
	// 	echo 0;
	// echo "||";
	// if($b>0)
	// 	echo json_encode($fdnam);  //7
	// else 
	// 	echo 0; 
	// 	echo "||";

	// // ////////////////////////////////////////RD/////////////////////////////////////////////////
	// $sql="select * from masterrd where bracod='".$_GET["bracod"]."'";
	// $result=mysqli_query($con,$sql);
	// $y=0;
	// $b=0;
	// $rdbal=0;
	// while($array= mysqli_fetch_assoc($result))
	// {
	// 	$sql66="select * from depositrdnew where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and bracod='".$_GET["bracod"]."' 
	// 	and typofrd='".$array["rddepeng"]."' and depdat<='".$_GET['enddat']."' order by depdat";
	// 	$result66=mysqli_query($con,$sql66);
	// 	if($result66)
	// 	{
	// 		while($array66= mysqli_fetch_assoc($result66))
	// 		{	
	// 					//fetching rddeposit
	// 						$sql18="select sum(credit) from rddeposit where bracod='".$_GET["bracod"]."' and 
	// 					typofrd='".$array66["typofrd"]."' and agenum='".$array66["agenum"]."' and
	// 					accnum='".$array66["accnum"]."' and cernum='".$array66["cernum"]."' and tradat<='".$_GET['enddat']."'";
	// 					$result18=mysqli_query($con,$sql18);
	// 					$array18= mysqli_fetch_array($result18);
						
	// 					$rd[$y][0]=$array66["typofrd"]; //dep name
	// 					$rd[$y][1]=$array66["accnum"];  //acc no
	// 					$rd[$y][2]=$array66["agenum"];   //age no
	// 					$rd[$y][3]=$array66["cernum"];   //cernum
	// 					/////////////////////////////////////////////
	// 					$witdat=date_create('1986-01-01');
	// 					$rdwitdat=date_create($array66["clodat"]);
	// 					$dat=date_create($_GET['enddat']);
	// 					if(($rdwitdat>$witdat) && ($rdwitdat<=$dat))
	// 					{
	// 						$rd[$y][4]="(Withdraw on) ".$array66["clodat"];
	// 						$rd[$y][5]="Withdraw Amount: ".$array66["cloamo"];
	// 						$rd[$y][6]="";
	// 						$rd[$y][7]="";
	// 					}
	// 					else
	// 					{
	// 						$rd[$y][4]="(open)";
	// 						$rd[$y][5]="";
	// 						$rd[$y][6]="Maturity Date: ".$array66["matdat"];
	// 						$rd[$y][7]="Maturity Amt: ".$array66["matamo"];
	// 						$rdbal=+$rdbal+$array18[0];
	// 					}
						
	// 					if($array66["instyp"]==1)
	// 						$rd[$y][8]="Monthly";   //instype
	// 					else if($array66["instyp"]==3)
	// 						$rd[$y][8]="Quarterly";
	// 					else if($array66["instyp"]==6)
	// 						$rd[$y][8]="Half Yearly";
	// 					else if($array66["instyp"]==12)
	// 						$rd[$y][8]="Yearly";
	// 					$rd[$y][9]=$array66["insamo"];   //insamo
	// 					$rd[$y][10]=$array18[0];//bal
	// 						$y++;
	// 		}
	// 	}
	// 	$rdnam[$b] = $array["rddepeng"];
	// 	$b++;
	// }	
	// if($y>0)
	// 	echo json_encode($rd); //8
	// else 
	// 	echo 0;
	// echo "||";
	// if($b>0)
	// 	echo json_encode($rdnam);  //9
	// else 
	// 	echo 0; 
	// echo "||";

	// // ////////////////////////////////////////Pigmy/////////////////////////////////////////////////
	// $sql="select * from masterpigmy where bracod='".$_GET["bracod"]."'";
	// $result=mysqli_query($con,$sql);
	// $y=0;
	// $b=0;
	// $pigbal=0;
	// while($array= mysqli_fetch_assoc($result))
	// {
	// 	$sql12="select * from depositpigmynew where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and bracod='".$_GET["bracod"]."' 
	// 	and typofpig='".$array["pigdepeng"]."' order by depdat";
	// 	$result12=mysqli_query($con,$sql12);
	// 	if($result12)
	// 	{
	// 		while($array12= mysqli_fetch_assoc($result12))
	// 		{
	// 				//Fetching Pigmy Balance
	// 				$sql133="select sum(credit),sum(debit) from pigmyaccountposting where bracod='".$_GET["bracod"]."' 
	// 					and typofpig='".$array12["typofpig"]."' and agenum='".$array12["agenum"]."' and 
	// 					accnum='".$array12["accnum"]."' and tradat<='".$_GET['enddat']."'";
	// 					$result133=mysqli_query($con,$sql133);
	// 					$array133= mysqli_fetch_array($result133); 
						
	// 					$pig[$y][0]=$array12["typofpig"]; //dep name
	// 					$pig[$y][1]=$array12["accnum"];  //acc no
	// 					$pig[$y][2]=$array12["agenum"];   //age no
	// 					/////////////////////////////////////////////
	// 					$witdat=date_create('1986-01-01');
	// 					$pigwitdat=date_create($array12["clodat"]);
	// 					$dat=date_create($_GET['enddat']);
	// 					if(($pigwitdat>$witdat) && ($pigwitdat<=$dat))
	// 					{
	// 						$pig[$y][3]="Bal: ".($array133[0]-$array133[1]);
	// 						$pig[$y][4]="(Withdraw on) ".$array12["clodat"];
	// 						$pig[$y][5]="Withdraw Amount: ".$array12["cloamo"];
	// 					}
	// 					else 
	// 					{
	// 						$pig[$y][3]="Bal: ".($array133[0]-$array133[1]);
	// 						$pig[$y][4]="(open)";
	// 						$pig[$y][5]="";
	// 						$pigbal=$pigbal+($array133[0]-$array133[1]);
	// 					}
	// 					$pig[$y][6]="Maturity Date: ".$array12["matdat"];
	// 						$y++;
	// 		}
	// 	}
	// 	$pgnam[$b] = $array["pigdepeng"];
	// 	$b++;
	// }
	// if($y>0)		
	// 	echo json_encode($pig); //10 
	// else 
	// 	echo 0; 
	// 	echo "||";
	// if($b>0)
	// 	echo json_encode($pgnam);  //11
	// else 
	// 	echo 0; 
	// 	echo "||";





	// //////////////////////////////////////LOAN///////////////////////////////////////////////////
	// ////////////////////////////////1.Installment loan//////////////////////////////////////////
	// $sql10="select typofloa from installmentloan where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and bracod='".$_GET["bracod"]."' group by typofloa";
	// $result10=mysqli_query($con,$sql10);
	// $row10=mysqli_num_rows($result10);	
	// if($result10)
	// {
	// 	if($row10>0)
	// 	{
	// 		$y=0;
	// 		while($array10= mysqli_fetch_array($result10))
	// 		{
	// 			$sql11="select loanum,sur1,sur2,sur3,sanamo,noofins,instyp,insamo,noofgap from installmentloan where cusid between '".$_GET['cusfrom']."' and 
    //             '".$_GET['custo']."' and bracod='".$_GET["bracod"]."' and typofloa='".$array10[0]."'";
	// 			$result11=mysqli_query($con,$sql11);
	// 			if($result11)
	// 			{
	// 				while($array11= mysqli_fetch_array($result11))
	// 				{
	// 					$sql12="select sum(witamt),sum(loapaid),min(casdat) from instalment_loan_tran
	// 					where  bracod='".$_GET["bracod"]."' and typofloa='".$array10[0]."' and
	// 					loanum='".$array11[0]."' and casdat<='".$_GET['enddat']."'";
	// 					$result12=mysqli_query($con,$sql12);
	// 					$array12= mysqli_fetch_array($result12);
	// 					$loabal=$array12[0]-$array12[1];  //loan Balance
						
	// 					$sql13="select cusnameng from customer where cusid='".$array11[1]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result13=mysqli_query($con,$sql13);
	// 					$array13= mysqli_fetch_array($result13);
	// 					$sur1=$array13[0];   //sur1
						
	// 					$sql14="select cusnameng from customer where cusid='".$array11[2]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result14=mysqli_query($con,$sql14);
	// 					$array14= mysqli_fetch_array($result14);
	// 					$sur2=$array14[0];   //sur2
						
	// 					$sql15="select cusnameng from customer where cusid='".$array11[3]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result15=mysqli_query($con,$sql15);
	// 					$array15= mysqli_fetch_array($result15);
	// 					$sur3=$array15[0];   //sur3
						
	// 					$insloa[$y][0]=$array10[0]; //loan name
	// 					$insloa[$y][1]=$array11[0]; //loan no
	// 					$insloa[$y][2]=$loabal; //loan bal
	// 					$insloa[$y][3]=$sur1; //sur1
	// 					$insloa[$y][4]=$sur2; //sur2
	// 					$insloa[$y][5]=$sur3; //sur3
						
					
	// 					//finding defaulter amount
	// 					$insloa[$y][6]=$array11[4]; //0 Saction Amount
	// 					$insloa[$y][7]=$array11[5]; //5 No.of installment
	// 					$insloa[$y][8]=$array11[6]; //6 Installment Type
						
	// 					$loapaid=0;
	// 					$sql3="select min(intdat),max(intdat)  from instalment_loan_tran where typofloa='".$array10[0]."'
	// 					and loanum='".$array11[0]."' and loapaid='".$loapaid."' and casdat<='".$_GET['enddat']."'
	// 					and bracod='".$_GET["bracod"]."'";
	// 					$result3=mysqli_query($con,$sql3);
	// 					$row3=mysqli_num_rows($result3);	
	// 					if($result3)
	// 					{
	// 						if($row3==1)
	// 						{
	// 							$array3 = mysqli_fetch_array($result3);
	// 							$insloa[$y][9]=$array3[0]; //4 Interest Date or withdrawal date
	// 							$insloa[$y][10]=$array3[1]; //7 Last Interest Date
	// 						}
	// 					}

	// 					$insloa[$y][11]=$array12[1]; //loan balance
	// 					$insloa[$y][12]=$array11[7]; //7 No.of Days
	// 					$insloa[$y][13]=$array11[8]; //8 No.of Gaps in Installment
	// 					$insloa[$y][14]=$array12[2]; //8 casdate

	// 					$y++;
	// 				}
	// 			}
	// 		}
	// 		if($y>0)
	// 			echo json_encode($insloa); //6
	// 		else 
	// 			echo 0;
	// 	} 
	// 	else 
	// 		echo 0; 
	// 	echo "||";
	// }

	// ////////////////////////////////2.Non-Installment loan//////////////////////////////////////////
	// $sql10="select typofloa from noninstallmentloan where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and 
	// bracod='".$_GET["bracod"]."' group by typofloa";
	// $result10=mysqli_query($con,$sql10);
	// $row10=mysqli_num_rows($result10);	
	// $k=0;
	// if($result10)
	// {
	// 	if($row10>0)
	// 	{
	// 		$y=0;
	// 		while($array10= mysqli_fetch_array($result10))
	// 		{
	// 			$sql11="select loanum,sur1,sur2,sur3 from noninstallmentloan where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' 
	// 			and bracod='".$_GET["bracod"]."' and typofloa='".$array10[0]."'";
	// 			$result11=mysqli_query($con,$sql11);
	// 			if($result11)
	// 			{
					
	// 				while($array11= mysqli_fetch_array($result11))
	// 				{
	// 					$sanamt=0;
	// 					$sql12="select sanloa from noninstallmentloan
	// 					where  bracod='".$_GET["bracod"]."' and typofloa='".$array10[0]."' and
	// 					loanum='".$array11[0]."' and loadat<='".$_GET['enddat']."'";
	// 					$result12=mysqli_query($con,$sql12);
	// 					$row1=mysqli_num_rows($result12);
	// 					if($row1>0)
	// 					{					
	// 						$array12= mysqli_fetch_array($result12);
	// 						$sanamt=$array12[0];  //Sanction Loan
	// 					}
	// 					$totwitamo=0;
	// 					$loapaid1=0;
	// 					$intper=0;
	// 					$panintper=0;
	// 					$sql2="select sum(witamt),sum(loapaid),intper,panintper,min(casdat) from noninstalment_loan_tran where 
	// 					typofloa='".$array10[0]."' and loanum='".$array11[0]."' and casdat<='".$_GET['enddat']."'";
	// 					$result2=mysqli_query($con,$sql2);
	// 					// echo $sql2;
	// 					$row2=mysqli_num_rows($result2);	
	// 					if($result2)
	// 					{
	// 						if($row2>0)
	// 						{
	// 							$array2 = mysqli_fetch_array($result2);
	// 							if(!($array2[0]==null))
	// 								$totwitamo=$array2[0];//3 Total Withdrawal Amount
	// 							if(!($array2[1]==null))
	// 								$loapaid1=$array2[1]; //5  tot Loan Paid
	// 							if(!($array2[2]==null))
	// 								$intper=$array2[2]; //4  Interest %
	// 							if(!($array2[3]==null))
	// 								$panintper=$array2[3]; //5  Panel Interest %

	// 								$witdat=$array2[4]; //5  Panel Interest %
	// 						}
	// 					}
	// 					$sql13="select cusnameng from customer where cusid='".$array11[1]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result13=mysqli_query($con,$sql13);
	// 					$array13= mysqli_fetch_array($result13);
	// 					$sur11=$array13[0];   //sur1
						
	// 					$sql14="select cusnameng from customer where cusid='".$array11[2]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result14=mysqli_query($con,$sql14);
	// 					$array14= mysqli_fetch_array($result14);
	// 					$sur22=$array14[0];   //sur2
						
	// 					$sql15="select cusnameng from customer where cusid='".$array11[3]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result15=mysqli_query($con,$sql15);
	// 					$array15= mysqli_fetch_array($result15);
	// 					$sur33=$array15[0];   //sur3
						
	// 					$noninsloa[$y][0]=$array10[0]; //loan name
	// 					$noninsloa[$y][1]=$array11[0]; //loan no
	// 					$noninsloa[$y][2]=$sanamt; //Sanction Amt
	// 					$noninsloa[$y][3]=$sur11; //sur1
	// 					$noninsloa[$y][4]=$sur22; //sur2
	// 					$noninsloa[$y][5]=$sur33; //sur3
	// 					$noninsloa[$y][6]=$totwitamo; //tot withdrawal
	// 					$totbal=$totwitamo-$loapaid1;//4 Bal to Pay or Defaulter Amt
	// 					$noninsloa[$y][7]=$totbal; //tot balance
	// 					$noninsloa[$y][8]=$loapaid1; //tot Loan Paid
	// 					$noninsloa[$y][9]=$intper; //Int %
	// 					$noninsloa[$y][10]=$panintper; //Panel Int %
	// 					$noninsloa[$y][11]=$witdat; //Panel Int %
	// 					$y++;
	// 					/////////Fetching the all withdrawals////////////////////////////// 
	// 					$loapaid=0;
	// 					$sql3="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,
	// 					panintper,nar,creusenam,chenum,traby,idnum,bracod,intper,vounum,trato,traaccnum from 
	// 					noninstalment_loan_tran where typofloa='".$array10[0]."' and casdat<='".$_GET['enddat']."' and 
	// 					loanum='".$array11[0]."' and loapaid='".$loapaid."'and bracod='".$_GET["bracod"]."'
	// 					order by casdat,idnum";
	// 					$result3=mysqli_query($con,$sql3);
	// 					$row3=mysqli_num_rows($result3);
	// 					$fie=mysqli_num_fields($result3);
	// 					$tn=array(array($fie));	
	// 					if($result3)
	// 					{
	// 						$sql33="select max(intdat) from noninstalment_loan_tran where typofloa='".$array10[0]."' 
	// 						and loanum='".$array11[0]."' and (loapaid>0 or intpaid>0 or panintpaid>0) and
	// 						bracod='".$_GET["bracod"]."'";
	// 						$result33=mysqli_query($con,$sql33);
	// 						$r13 = mysqli_fetch_array($result33);
	// 							while($r1 = mysqli_fetch_array($result3))
	// 							{
	// 								$intdat=$r1[3];
	// 								if($r13[0]!=null && $r13[0]>$intdat)
	// 									$intdat=$r13[0];
	// 								for($j=0;$j<$fie;$j++)
	// 								{
	// 									if($j==3)
	// 										$tn[$k][$j]= $intdat;
	// 									else			
	// 										$tn[$k][$j]= $r1[$j];	
	// 								}	
	// 								$k=$k+1;
	// 							}
	// 					}
	// 				}/////////////end of loan numbers///////////////////// 
	// 			}
	// 		}
	// 		if($y>0)
	// 			echo json_encode($noninsloa); //7
	// 		else 
	// 			echo 0;
	// 	} 
	// 	else 
	// 		echo 0; 
	// 	echo "||";
	// }

	// ////////////////////////////////3.Deposit loan//////////////////////////////////////////
	// $sql10="select typofloa,loahea from depositeloannew where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."' and 
	// bracod='".$_GET["bracod"]."' group by typofloa";
	// $result10=mysqli_query($con,$sql10);
	// $row10=mysqli_num_rows($result10);
	// $k1=0;	
	// if($result10)
	// {
	// 	if($row10>0)
	// 	{
	// 		$y=0;
	// 		while($array10= mysqli_fetch_array($result10))
	// 		{
	// 			$sql11="select loanum,sur1,sur2,sur3 from depositeloannew where cusid between '".$_GET['cusfrom']."' and '".$_GET['custo']."'
	// 			and bracod='".$_GET["bracod"]."' and typofloa='".$array10[0]."'";
	// 			$result11=mysqli_query($con,$sql11);
	// 			if($result11)
	// 			{
	// 				while($array11= mysqli_fetch_array($result11))
	// 				{
	// 					$sanamo=0;
	// 					$sql1="select sanloa from depositeloannew  where
	// 					typofloa='".$array10[0]."' and loanum='".$array11[0]."' and 
	// 					bracod='".$_GET['bracod']."' and loadat<='".$_GET['enddat']."'";
	// 					$result1=mysqli_query($con,$sql1);
	// 					$row1=mysqli_num_rows($result1);	
	// 					if($result1)
	// 					{
	// 						if($row1>0)
	// 						{
	// 							$array1 = mysqli_fetch_array($result1);
	// 							$sanamo=$array1[0]; //0 Saction Amount
	// 						}
	// 					}
	// 					$totwitamo=0;
	// 					$loapaid1=0;
	// 					$intper=0;
	// 					$panintper=0;
	// 					$sql2="select sum(witamt),sum(loapaid),intper,panintper,min(casdat) from deposit_loan_tran where 
	// 					typofloa='".$array10[0]."' and loanum='".$array11[0]."' and casdat<='".$_GET['enddat']."'";
	// 					$result2=mysqli_query($con,$sql2);
	// 					$row2=mysqli_num_rows($result2);	
	// 					if($result2)
	// 					{
	// 						if($row2>0)
	// 						{
	// 							$array2 = mysqli_fetch_array($result2);
	// 							if(!($array2[0]==null))
	// 								$totwitamo=$array2[0];//3 Total Withdrawal Amount
	// 							if(!($array2[1]==null))
	// 								$loapaid1=$array2[1]; //5  tot Loan Paid
	// 							if(!($array2[2]==null))
	// 								$intper=$array2[2]; //4  Interest %
	// 							if(!($array2[3]==null))
	// 								$panintper=$array2[3]; //5  Panel Interest %

	// 								$witdat=$array2[4]; //6 witdat
	// 						}
	// 					}
	// 					$sql13="select cusnameng from customer where cusid='".$array11[1]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result13=mysqli_query($con,$sql13);
	// 					$array13= mysqli_fetch_array($result13);
	// 					$sur111=$array13[0];   //sur1
						
	// 					$sql14="select cusnameng from customer where cusid='".$array11[2]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result14=mysqli_query($con,$sql14);
	// 					$array14= mysqli_fetch_array($result14);
	// 					$sur222=$array14[0];   //sur2
						
	// 					$sql15="select cusnameng from customer where cusid='".$array11[3]."'
	// 					and  bracod='".$_GET["bracod"]."'";
	// 					$result15=mysqli_query($con,$sql15);
	// 					$array15= mysqli_fetch_array($result15);
	// 					$sur333=$array15[0];   //sur3
						
	// 					$sql16="select typofloa,accnum,cernum,agenum from depositloanfledgedetail where 
	// 					bracod='".$_GET["bracod"]."' and typofloa='".$array10[0]."' and loahea='".$array10[1]."'
	// 					and loanum='".$array11[0]."'";
	// 					$result16=mysqli_query($con,$sql16);
	// 					$array16= mysqli_fetch_array($result16);
						
	// 					$deploa[$y][0]=$array10[0]; //loan name
	// 					$deploa[$y][1]=$array11[0]; //loan no
	// 					$deploa[$y][2]=$sanamo; //Sanction Amount
	// 					$deploa[$y][3]=$sur111; //sur1
	// 					$deploa[$y][4]=$sur222; //sur2
	// 					$deploa[$y][5]=$sur333; //sur3
	// 					$deploa[$y][6]=$array16[0]; //typofloa
	// 					$deploa[$y][7]=$array16[1]; //accnum
	// 					$deploa[$y][8]=$array16[2]; //cernum
	// 					$deploa[$y][9]=$array16[3]; //agenum
	// 					$deploa[$y][10]=$totwitamo; //tot withdrawal
	// 					$totbal=$totwitamo-$loapaid1;//4 Bal to Pay or Defaulter Amt
	// 					$deploa[$y][11]=$totbal; //tot balance
	// 					$deploa[$y][12]=$loapaid1; //tot Loan Paid
	// 					$deploa[$y][13]=$intper; //Int %
	// 					$deploa[$y][14]=$panintper; //Panel Int %
	// 					$deploa[$y][15]=$witdat; //Panel Int %
	// 					$y++;
	// 					/////////Fetching the all withdrawals////////////////////////////// 
	// 					$loapaid=0;
	// 					$sql3="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,
	// 					intper,panintper,nar,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum from 
	// 					deposit_loan_tran where typofloa='".$array10[0]."' and casdat<='".$_GET['enddat']."' and 
	// 					loanum='".$array11[0]."' and loapaid='".$loapaid."'and bracod='".$_GET["bracod"]."'
	// 					order by casdat,idnum";
	// 					$result3=mysqli_query($con,$sql3);
	// 					$row3=mysqli_num_rows($result3);
	// 					$fie=mysqli_num_fields($result3);
	// 					$tn=array(array($fie));	
	// 					if($result3)
	// 					{
	// 						$sql33="select max(intdat) from deposit_loan_tran where typofloa='".$array10[0]."' 
	// 						and loanum='".$array11[0]."' and (loapaid>0 or intpaid>0 or panintpaid>0) and
	// 						bracod='".$_GET["bracod"]."'";
	// 						$result33=mysqli_query($con,$sql33);
	// 						$r13 = mysqli_fetch_array($result33);
	// 							while($r1 = mysqli_fetch_array($result3))
	// 							{
	// 								$intdat=$r1[3];
	// 								if($r13[0]!=null && $r13[0]>$intdat)
	// 									$intdat=$r13[0];
	// 								for($j=0;$j<$fie;$j++)
	// 								{
	// 									if($j==3)
	// 										$tn1[$k1][$j]= $intdat;
	// 									else			
	// 										$tn1[$k1][$j]= $r1[$j];	
	// 								}	
	// 								$k1=$k1+1;
	// 							}
	// 					}
	// 				}/////////////////End of Loan Numbers///////////////////////////////
	// 			}
	// 		}
	// 		if($y>0)
	// 			echo json_encode($deploa); //8
	// 		else 
	// 			echo 0;
	// 	} 
	// 	else 
	// 		echo 0; 
	// 	echo "||";
	// }

	// echo $tdbal; //9
	// echo "||";
	// echo $fdbal; //10
	// echo "||";
	// echo $rdbal; //11
	// echo "||";
	// echo $pigbal; //12
	// echo "||"; 
	// if($k>0)
	// 	echo json_encode($tn); //13	
	// else
	// 	echo 1;//13	
	// echo "||"; 
	// if($k1>0)
	// 	echo json_encode($tn1); //14	
	// else
	// 	echo 1;//14	
	// echo "||"; 
    mysqli_close($con);
?>