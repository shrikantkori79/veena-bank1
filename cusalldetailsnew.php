<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	
$sql123 = "Delete From cusdea_report";
$result123=mysqli_query($con,$sql123) or die("Sql123 Delete Query Failed");

$cusfrom = $_GET["cusfrom"];
$custo = $_GET["custo"];

for ($i=$cusfrom; $i <= $custo ; $i++) { 
    $sql="select bracod,cusid,cusnameng from customer where bracod='".$_GET['bracod']."' 
    and dat <= '".$_GET['enddat']."' and cusid = $i  order by cusid ";
    $result=mysqli_query($con,$sql) or die("Sql Query Failed :". mysql_error( ));	
    if($result)
    {
    
        $cusrow = mysqli_fetch_assoc($result);
        $sql1= "INSERT INTO `cusdea_report`(`cusid`, `cusnameng`) value('".$cusrow['cusid']."','".$cusrow['cusnameng']."')";
        $result1=mysqli_query($con,$sql1) or die("Sql1 Query Failed");
        // print_r($cusrow);

        $sql="select * from mastershare where bracod='".$_GET["bracod"]."' order by shanameng";
        $result=mysqli_query($con,$sql);
        $x=0;
        $textvalue = "";
        $a = 0;
        while($array= mysqli_fetch_assoc($result))
        {
            // $textvalue = "Share Name is ";
            $textvalue = "";
            $a = $a + 1;
            $shanam = $array['shanameng'];
            $sqlalter = "SELECT `$shanam` FROM cusdea_report";
            $res = mysqli_query($con,$sqlalter);
            if(!$res){
                $sql2 = "ALTER TABLE cusdea_report ADD `$shanam` VARCHAR(255) NOT NULL  Default '0' ";
                $res2 = mysqli_query($con,$sql2);
            }

            $sql55="select * from newshare where cusid = '".$cusrow["cusid"]."'  and bracod='".$_GET["bracod"]."' and 
            selsha='".$array["shanameng"]."' order by shanum";
            $result55=mysqli_query($con,$sql55);
            if($result55)
            {
                $b = 0;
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
                    $clodat=date_create('1986-01-01');
                    $shaclodat=date_create($array55["clodat"]);
                    $dat=date_create($_GET['enddat']);
                    if(($shaclodat>$clodat) && ($shaclodat<=$dat))
                        $shadea="(closed on) ".$array55["clodat"];
                    else {
                        $shadea="(open)";
                        // if($shabal <> 0){
                            // $textvalue = $textvalue . $array55["selsha"] . " and Share Number is " . $array55["shanum"] . " and Balance => " .$shabal;
                            $textvalue = "Share Number is " . $array55["shanum"] . " and Balance => " .$shabal .",";
                            $b = 1;
                        // }
                    }
                }
                if($b == 1){
                    $textvalue = rtrim($textvalue,",");
                    $sql124 = "UPDATE `cusdea_report` SET `$shanam`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                }
            }	
            
        }

        //================================SB======================================//
        $sql="select * from mastersb where bracod='".$_GET["bracod"]."'";
        $result=mysqli_query($con,$sql);
        $y=0;
        while($array= mysqli_fetch_assoc($result))
        {	
            // $textvalue = "Deposit Name is ";
            $textvalue = "";
            $a = $a + 1;
            $sbnam = $array["deptypeng"];
            $sqlalter = "SELECT `$sbnam` FROM cusdea_report";
            $res = mysqli_query($con,$sqlalter);
            if(!$res){
                $sql2 = "ALTER TABLE cusdea_report ADD `$sbnam` VARCHAR(255) NOT NULL  Default '0' ";
                $res2 = mysqli_query($con,$sql2);
            }


            $sql5="select * from depositsbnew where cusid = '".$cusrow["cusid"]."' and bracod='".$_GET["bracod"]."' and
            typofsb='".$array["deptypeng"]."' order by accnum";
            $result5=mysqli_query($con,$sql5);
            if($result5)
            {
                $b=0;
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
                    // $sb[$y][0]=$array5["typofsb"]; //shanam
                    // $sb[$y][1]=$array5["accnum"];  //shanum
                    // $sb[$y][2]=$sbbal;   //shabal
                    $clodat=date_create('1986-01-01');
                    $sbclodat=date_create($array5["clodat"]);
                    $dat=date_create($_GET['enddat']);
                    if(($sbclodat>$clodat) && ($sbclodat<=$dat))
                        $sbdea="(closed on) ".$array5["clodat"];
                    else{
                        $sbdea="(open)";
                        $y++;
                        // if($sbbal <> 0){
                            
                        // }
                        // $textvalue = $textvalue . $array5["typofsb"] . " and Account Number is " . $array5["accnum"] . " and Balance => " .$sbbal;
                        $textvalue = "Account Number is " . $array5["accnum"] . " and Balance => " .$sbbal;
                        $b = 1;
                    }
                }
                if($b == 1){
                    $textvalue = rtrim($textvalue,",");
                    // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $sql124 = "UPDATE `cusdea_report` SET `$sbnam`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                }
            }
           
        }


        // // // ================================TD======================================//
	    $sql="select * from mastertermdeposite where bracod='".$_GET["bracod"]."'";
        $result=mysqli_query($con,$sql);
        $y=0;
        $tdbal=0;
        while($array= mysqli_fetch_assoc($result))
        {
            // $textvalue = "Term Deposit Name is ";
            $textvalue = "";
            $a = $a + 1;
            $tdnam = $array["terdepnameng"];
            $sqlalter = "SELECT `$tdnam` FROM cusdea_report";
            $res = mysqli_query($con,$sqlalter);
            if(!$res){
                $sql2 = "ALTER TABLE cusdea_report ADD `$tdnam` VARCHAR(255) NOT NULL  Default '0' ";
                $res2 = mysqli_query($con,$sql2);
            }
            $sql8="select * from deposittermnew where cusid = '".$cusrow["cusid"]."' and bracod='".$_GET["bracod"]."'
            and casdat<='".$_GET['enddat']."' and typofterm='".$array["terdepnameng"]."' order by casdat";
            $result8=mysqli_query($con,$sql8);
            if($result8)
            {
                $b=0;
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
                        $textvalue = "Account Number is " . $array8["accnum"] ." and Balance => " .$tdbal .",";
                        // $textvalue = $textvalue . $array8["typofterm"] . " and Account Number is " . $array8["accnum"] . 
                        // " and Balance => " .$tdbal .",";
                        $b = 1;
                    }
                    $td[$y][9]	= $array55["cusid"];
                    $y++;
                }
                if($b == 1){
                    $textvalue = rtrim($textvalue,",");
                    $sql124 = "UPDATE `cusdea_report` SET `$tdnam`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                }
            }
	    }	

        // //// ================================FD======================================//
        $sql="select * from masterfd where bracod='".$_GET["bracod"]."'";
        $result=mysqli_query($con,$sql);
        $y=0;
        $fdbal=0;
        while($array= mysqli_fetch_assoc($result))
        {
            $a = $a + 1;
            // $textvalue = "Fixed Deposit Name is ";
            $textvalue = "";
            $fdnam = $array["fixdepnameng"];
            $sqlalter = "SELECT `$fdnam` FROM cusdea_report";
            $res = mysqli_query($con,$sqlalter);
            if(!$res){
                $sql2 = "ALTER TABLE cusdea_report ADD `$fdnam` VARCHAR(255) NOT NULL  Default '0' ";
                $res2 = mysqli_query($con,$sql2);
            }
            $sql12="select * from depositfdnew where cusid = '".$cusrow['cusid']."'  and bracod='".$_GET["bracod"]."'
            and typoffd='".$array["fixdepnameng"]."'  and casdat<='".$_GET['enddat']."' order by casdat";
            $result12=mysqli_query($con,$sql12);
            if($result12)
            {
                $b=0;
                while($array12= mysqli_fetch_assoc($result12))
                {
                    /////////////////Dynamic Provision Calculation//////////////////////
                    //Fetching Provision Amount,Provision Date And Interest Amount
                    $sql1="select * from fdprovision where accnum='".$array12["accnum"]."' and cernum='".$array12["cernum"]."' 
                    and typoffd='".$array["fixdepnameng"]."' and bracod='".$_GET["bracod"]."' and prodat<='".$_GET['enddat']."'";
                    $result1=mysqli_query($con,$sql1);
                    $row=mysqli_num_rows($result1);
                    if($result1)
                    {
                        if($row>0)
                        {
                            $interest=0;
                            $proamt=0;
                            while($r1=mysqli_fetch_assoc($result1))
                            {
                                $interest=$interest+$r1["intamo"];
                                $provdate=$r1["prodat"];
                            }
                            $proamt=$array12["depamo"]+$interest;//deppamo+interest=Prov amt
                        }
                    }
                    ///////////////END/////////////////////
                    $fd[$y][0]=$array12["typoffd"]; //dep name
                    $fd[$y][1]=$array12["accnum"];  //acc no
                    $fd[$y][2]=$array12["cernum"];   //cernum
                    $witdat=date_create('1986-01-01');
                    $fdwitdat=date_create($array12["witdat"]);
                    $dat=date_create($_GET['enddat']);
                    if(($fdwitdat>$witdat) && ($fdwitdat<=$dat))
                    {
                        $fd[$y][3]="(Withdraw on) ".$array12["witdat"];
                        $fd[$y][4]="Withdraw Amount: ".$array12["witamo"];
                        $fd[$y][5]="";
                        $fd[$y][6]="";
                        $fd[$y][7]=$proamt;
                    }
                    else
                    {
                        $fd[$y][3]="(open)";
                        $fd[$y][4]="";
                        $fd[$y][5]="Maturity Date: ".$array12["matdat"];
                        $fd[$y][6]="Maturity Amt: ".$array12["matamo"];
                        $fd[$y][7]=$proamt;
                        ///////////FD Balance////////////////
                        $fdbal=$fdbal+$fd[$y][7];
                    }
                    //$fd[$y][7]=$array13[2];//deppamo
                    $y++;
                    if($fdbal >0){
                        $textvalue = "Account Number is " . $array12["accnum"] . " and Balance => " .$fdbal.",";
                        // $textvalue = $textvalue . $array12["typoffd"] . " and Account Number is " . $array12["accnum"] . " and Balance => " .$fdbal.",";
                        $b = 1;
                    }
                }
                if($b == 1){
                    $textvalue = rtrim($textvalue,",");
                    // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $sql124 = "UPDATE `cusdea_report` SET `$fdnam`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                }
            }
        }


        // ////////////////////////////////////////RD/////////////////////////////////////////////////
        $sql="select * from masterrd where bracod='".$_GET["bracod"]."'";
        $result=mysqli_query($con,$sql);
        $y=0;
        $rdbal=0;
        while($array= mysqli_fetch_assoc($result))
        {
            // $textvalue = "RD Name is ";
            $textvalue = "";
            $a = $a + 1;
            $rdnam = $array["rddepeng"];
            $sqlalter = "SELECT `$rdnam` FROM cusdea_report";
            $res = mysqli_query($con,$sqlalter);
            if(!$res){
                $sql2 = "ALTER TABLE cusdea_report ADD `$rdnam` VARCHAR(255) NOT NULL  Default '0' ";
                $res2 = mysqli_query($con,$sql2);
            }
        	$sql66="select * from depositrdnew where cusid = '".$cusrow['cusid']."'  and bracod='".$_GET["bracod"]."' 
        	and typofrd='".$array["rddepeng"]."' and depdat<='".$_GET['enddat']."' order by depdat";
        	$result66=mysqli_query($con,$sql66);
        	if($result66)
        	{
                $b=0;
        		while($array66= mysqli_fetch_assoc($result66))
        		{	
                    //fetching rddeposit
                    $sql18="select sum(credit) from rddeposit where bracod='".$_GET["bracod"]."' and 
                    typofrd='".$array66["typofrd"]."' and agenum='".$array66["agenum"]."' and
                    accnum='".$array66["accnum"]."' and cernum='".$array66["cernum"]."' and tradat<='".$_GET['enddat']."'";
                    $result18=mysqli_query($con,$sql18);
                    $array18= mysqli_fetch_array($result18);
                    
                    $rd[$y][0]=$array66["typofrd"]; //dep name
                    $rd[$y][1]=$array66["accnum"];  //acc no
                    $rd[$y][2]=$array66["agenum"];   //age no
                    $rd[$y][3]=$array66["cernum"];   //cernum
                    /////////////////////////////////////////////
                    $witdat=date_create('1986-01-01');
                    $rdwitdat=date_create($array66["clodat"]);
                    $dat=date_create($_GET['enddat']);
                    if(($rdwitdat>$witdat) && ($rdwitdat<=$dat))
                    {
                        $rd[$y][4]="(Withdraw on) ".$array66["clodat"];
                        $rd[$y][5]="Withdraw Amount: ".$array66["cloamo"];
                        $rd[$y][6]="";
                        $rd[$y][7]="";
                        $rdbal = "Closed on ".$array66["clodat"];
                    }
                    else
                    {
                        $rd[$y][4]="(open)";
                        $rd[$y][5]="";
                        $rd[$y][6]="Maturity Date: ".$array66["matdat"];
                        $rd[$y][7]="Maturity Amt: ".$array66["matamo"];
                        $rdbal=+$rdbal+$array18[0];
                        $x++;
                        if($rdbal > 0){
                            // $textvalue = $textvalue . $array66["typofrd"] . " and Account Number is " . $array66["accnum"] . " and Balance => " .$rdbal.",";
                            $textvalue = "Account Number is " . $array66["accnum"] . " and Balance => " .$rdbal.",";
                            $b = 1;
                        }
                    }
                
                    if($b == 1){
                        $textvalue = rtrim($textvalue,",");
                        // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                        $sql124 = "UPDATE `cusdea_report` SET `$rdnam`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                        $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                    }
                }
            }
        }	
     

        // ////////////////////////////////////////Pigmy/////////////////////////////////////////////////
        $sql="select * from masterpigmy where bracod='".$_GET["bracod"]."'";
        $result=mysqli_query($con,$sql);
        $y=0;
        $b=0;
        $pigbal=0;
        while($array= mysqli_fetch_assoc($result))
        {
            $textvalue = "";
            // $textvalue = "Pigmy Deposit Name is ";
            $a = $a + 1;
            $pignam = $array["pigdepeng"];
            $sqlalter = "SELECT `$pignam` FROM cusdea_report";
            $res = mysqli_query($con,$sqlalter);
            if(!$res){
                $sql2 = "ALTER TABLE cusdea_report ADD `$pignam` VARCHAR(255) NOT NULL  Default '0' ";
                $res2 = mysqli_query($con,$sql2);
            }
        	$sql12="select * from depositpigmynew where cusid = '".$cusrow['cusid']."'  and bracod='".$_GET["bracod"]."' 
        	and typofpig='".$array["pigdepeng"]."' order by depdat";
        	$result12=mysqli_query($con,$sql12);
        	if($result12)
        	{
                $b=0;
        		while($array12= mysqli_fetch_assoc($result12))
        		{
                    //Fetching Pigmy Balance
                    $sql133="select sum(credit),sum(debit) from pigmyaccountposting where bracod='".$_GET["bracod"]."' 
                    and typofpig='".$array12["typofpig"]."' and agenum='".$array12["agenum"]."' and 
                    accnum='".$array12["accnum"]."' and tradat<='".$_GET['enddat']."'";
                    $result133=mysqli_query($con,$sql133);
                    $array133= mysqli_fetch_array($result133); 
                    
                    $pig[$y][0]=$array12["typofpig"]; //dep name
                    $pig[$y][1]=$array12["accnum"];  //acc no
                    $pig[$y][2]=$array12["agenum"];   //age no
                    /////////////////////////////////////////////
                    $witdat=date_create('1986-01-01');
                    $pigwitdat=date_create($array12["clodat"]);
                    $dat=date_create($_GET['enddat']);
                    if(($pigwitdat>$witdat) && ($pigwitdat<=$dat))
                    {
                        $pig[$y][3]="Bal: ".($array133[0]-$array133[1]);
                        $pig[$y][4]="(Withdraw on) ".$array12["clodat"];
                        $pig[$y][5]="Withdraw Amount: ".$array12["cloamo"];
                        $pigbal="(Withdraw on) ".$array12["clodat"]." Balance ".$pig[$y][3];
                    }
                    else 
                    {
                        $pig[$y][3]="Bal: ".($array133[0]-$array133[1]);
                        $pig[$y][4]="(open)";
                        $pig[$y][5]="";
                        $pigbal=$pigbal+($array133[0]-$array133[1]);
                        $x++;
                        if($pigbal > 0){
                            // $textvalue = $textvalue . $array12["typofpig"] . " and Account Number is " . $array12["accnum"] . " and Agent Number is " .$array12["agenum"] ." Balance => " .$pigbal.",";
                            $textvalue = "Account Number is " . $array12["accnum"] . " and Agent Number is " .$array12["agenum"] ." Balance => " .$pigbal.",";
                            $b = 1;
                        }
                    }
                    $pig[$y][6]="Maturity Date: ".$array12["matdat"];
                    $y++;
                }
                if($b == 1){
                    $textvalue = rtrim($textvalue,",");
                    // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $sql124 = "UPDATE `cusdea_report` SET `$pignam`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                }
            }
        }

        // //////////////////////////////////////LOAN///////////////////////////////////////////////////
        ////////////////////////////////1.Installment loan//////////////////////////////////////////
        $sql109 = "SELECT * FROM loanmaster where typofloa = 1 and bracod='".$_GET["bracod"]."' order by loanameng";
        $result109=mysqli_query($con,$sql109);
        $loabal=0;
        while ($array109 = mysqli_fetch_assoc($result109)) {
            $a = $a + 1;  
            $loanam = $array109["loanameng"];
            $sqlalter = "SELECT `$loanam` FROM cusdea_report";
            $res = mysqli_query($con,$sqlalter);
            if(!$res){
                $sql2 = "ALTER TABLE cusdea_report ADD `$loanam` VARCHAR(255) NOT NULL  Default '0' ";
                $res2 = mysqli_query($con,$sql2);
            }      
            $sql11="select loanum,sanamo,noofins,instyp,insamo,noofgap from installmentloan where cusid = '".$cusrow['cusid']."' 
            and bracod='".$_GET["bracod"]."' and typofloa='".$array109["loanameng"]."'";
            $result11=mysqli_query($con,$sql11);
            $rows11 = mysqli_num_rows($result11);
            if($result11)
            {
              
                $b=0;
                // $textvalue = "Installment Loan Name is ";
                $textvalue = "";
                while($array11= mysqli_fetch_array($result11))
                {
                    $sql12="select sum(witamt),sum(loapaid),min(casdat) from instalment_loan_tran
                    where  bracod='".$_GET["bracod"]."' and typofloa='".$array109["loanameng"]."' and
                    loanum='".$array11[0]."' and casdat<='".$_GET['enddat']."'";
                    $result12=mysqli_query($con,$sql12);
                    $array12= mysqli_fetch_array($result12);
                    $loabal=$array12[0]-$array12[1];  //loan Balance
                    
                    
                    $insloa[$y][0]=$array109["loanameng"]; //loan name
                    $insloa[$y][1]=$array11[0]; //loan no
                    $insloa[$y][2]=$loabal; //loan bal
                    $y++;
                    $x++;
                    if($loabal > 0){
                        // $textvalue = $textvalue .$array109["loanameng"] ." and Account Number is " . $array11[0]. " and Balance => " .$loabal.",";
                        $textvalue = "Account Number is " . $array11[0]. " and Balance => " .$loabal.",";
                        $b = 1;
                    }
                }
                if($b == 1){
                    $textvalue = rtrim($textvalue,",");
                    // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $sql124 = "UPDATE `cusdea_report` SET `$loanam`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                }
            
            }
        }


        ////////////////////////////////2.Non-Installment loan//////////////////////////////////////////
        $sql110 = "SELECT * FROM loanmaster where typofloa = 2 and bracod='".$_GET["bracod"]."' order by loanameng";
        $result110=mysqli_query($con,$sql110);
        $totbal=0;
        while ($array110 = mysqli_fetch_assoc($result110)) {
            $a = $a + 1;
            $noninsloanam = $array110["loanameng"];
            $sqlalter = "SELECT `$noninsloanam` FROM cusdea_report";
            $res = mysqli_query($con,$sqlalter);
            if(!$res){
                $sql2 = "ALTER TABLE cusdea_report ADD `$noninsloanam` VARCHAR(255) NOT NULL  Default '0' ";
                $res2 = mysqli_query($con,$sql2);

            } 
            $sql11="select loanum from noninstallmentloan where cusid = '".$cusrow['cusid']."'  
            and bracod='".$_GET["bracod"]."' and typofloa='".$array110["loanameng"]."'";
            $result11=mysqli_query($con,$sql11);
            $row11=mysqli_num_rows($result11);	
            if($result11)
            {

    
                $b=0;
                // $textvalue = "Non Installment Loan Name is ";
                $textvalue = "";
                while($array11= mysqli_fetch_array($result11))
                {
                    $sanamt=0;
                    $sql12="select sanloa from noninstallmentloan
                    where  bracod='".$_GET["bracod"]."' and typofloa='".$array110["loanameng"]."' and
                    loanum='".$array11[0]."' and loadat<='".$_GET['enddat']."'";
                    $result12=mysqli_query($con,$sql12);
                    $row1=mysqli_num_rows($result12);
                    if($row1>0)
                    {					
                        $array12= mysqli_fetch_array($result12);
                        $sanamt=$array12[0];  //Sanction Loan
                    }
                    $totwitamo=0;
                    $loapaid1=0;
                    $intper=0;
                    $panintper=0;
                    $sql2="select sum(witamt),sum(loapaid),intper,panintper,min(casdat) from noninstalment_loan_tran where 
                    typofloa='".$array110["loanameng"]."' and loanum='".$array11[0]."' and casdat<='".$_GET['enddat']."'";
                    $result2=mysqli_query($con,$sql2);
                    // echo $sql2;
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
                            if(!($array2[2]==null))
                                $intper=$array2[2]; //4  Interest %
                            if(!($array2[3]==null))
                                $panintper=$array2[3]; //5  Panel Interest %

                                $witdat=$array2[4]; //5  Panel Interest %
                        }
                    }
                
                    // $noninsloa[$y][0]=$array110["loanameng"]; //loan name
                    // $noninsloa[$y][1]=$array11[0]; //loan no
                    // $noninsloa[$y][2]=$sanamt; //Sanction Amt
                    // $noninsloa[$y][6]=$totwitamo; //tot withdrawal
                    $totbal=$totwitamo-$loapaid1;//4 Bal to Pay or Defaulter Amt
                    $y++;
                    if($totbal > 0){
                        // $textvalue = $textvalue .$array110["loanameng"] ." and Account Number is " . $array11[0]. " and Balance => " .$totbal.",";
                        $textvalue = "Account Number is " . $array11[0]. " and Balance => " .$totbal.",";
                        $b = 1;
                    }
                }/////////////end of loan numbers///////////////////// 
                if($b == 1){
                    $textvalue = rtrim($textvalue,",");
                    // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $sql124 = "UPDATE `cusdea_report` SET `$noninsloanam`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                    $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                }
                
            }
            
        }   

        // ////////////////////////////////3.Deposit loan//////////////////////////////////////////

        $sql10="select typofloa,loahea from depositeloannew where  bracod='".$_GET["bracod"]."' group by typofloa order by loahea,typofloa";
        $result10=mysqli_query($con,$sql10);
        $row10=mysqli_num_rows($result10);
        $k1=0;	
        if($result10)
        {
            if($row10>0)
            {
                $y=0;
                
                while($array10= mysqli_fetch_array($result10))
                {
                    $a=$a+1;
                    if($array10["loahea"] == 1) $deploahea = "Term Deposit Loan";
                    else if($array10["loahea"] == 2) $deploahea = "Fixed Deposit Loan";
                    else if($array10["loahea"] == 3) $deploahea = "Recurring Deposit Loan";
                    else if($array10["loahea"] == 4) $deploahea = "Pigmy Deposit Loan";
                    $deploanam = $array10["typofloa"];
                    $sqlalter = "SELECT `$deploahea` FROM cusdea_report";
                    $res = mysqli_query($con,$sqlalter);
                    if(!$res){
                        $sql2 = "ALTER TABLE cusdea_report ADD `$deploahea` VARCHAR(255) NOT NULL  Default '0' ";
                        $res2 = mysqli_query($con,$sql2);
                    } 
                    $sql11="select loanum from depositeloannew where cusid = '".$cusrow['cusid']."' and bracod='".$_GET["bracod"]."' and typofloa='".$array10[0]."'";
                    $result11=mysqli_query($con,$sql11);
                    $row11=mysqli_num_rows($result11);	
                    if($result11)
                    {
                        $b=0;

                        $textvalue = "Deposit Loan Name is ";
                        while($array11= mysqli_fetch_array($result11))
                        {
                            $sanamo=0;
                            $sql1="select sanloa from depositeloannew  where
                            typofloa='".$array10[0]."' and loanum='".$array11[0]."' and 
                            bracod='".$_GET['bracod']."' and loadat<='".$_GET['enddat']."'";
                            $result1=mysqli_query($con,$sql1);
                            $row1=mysqli_num_rows($result1);	
                            if($result1)
                            {
                                if($row1>0)
                                {
                                    $array1 = mysqli_fetch_array($result1);
                                    $sanamo=$array1[0]; //0 Saction Amount
                                }
                            }
                            $totwitamo=0;
                            $loapaid1=0;
                            $intper=0;
                            $panintper=0;
                            $sql2="select sum(witamt),sum(loapaid),intper,panintper,min(casdat) from deposit_loan_tran where 
                            typofloa='".$array10[0]."' and loanum='".$array11[0]."' and casdat<='".$_GET['enddat']."'";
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
                                    if(!($array2[2]==null))
                                        $intper=$array2[2]; //4  Interest %
                                    if(!($array2[3]==null))
                                        $panintper=$array2[3]; //5  Panel Interest %

                                        $witdat=$array2[4]; //6 witdat
                                }
                            }
                            
                            
                            $sql16="select typofloa,accnum,cernum,agenum from depositloanfledgedetail where 
                            bracod='".$_GET["bracod"]."' and typofloa='".$array10[0]."' and loahea='".$array10[1]."'
                            and loanum='".$array11[0]."'";
                            $result16=mysqli_query($con,$sql16);
                            $array16= mysqli_fetch_array($result16);
                            
                            // $deploa[$y][0]=$array10[0]; //loan name
                            // $deploa[$y][1]=$array11[0]; //loan no
                            // $deploa[$y][2]=$sanamo; //Sanction Amount
                            // $deploa[$y][7]=$array16[1]; //accnum
                            // $deploa[$y][8]=$array16[2]; //cernum
                            // $deploa[$y][9]=$array16[3]; //agenum

                            $totbal=$totwitamo-$loapaid1;//4 Bal to Pay or Defaulter Amt
                            if($totbal > 0){
                                $textvalue = $textvalue .$array10[0] ." and Loan Number is " . $array11[0]." and Account Number is " .$array16[1] 
                                ." and Certificate Number is " .$array16[2] . " and Balance => " .$totbal.",";
                                $b = 1;
                            }
                        }/////////////end of loan numbers///////////////////// 
                        if($b == 1){
                            $textvalue = rtrim($textvalue,",");
                            // $sql124 = "UPDATE `cusdea_report` SET `col$a`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                            $sql124 = "UPDATE `cusdea_report` SET `$deploahea`= '$textvalue' WHERE cusid = '".$cusrow['cusid']."'";
                            $result124=mysqli_query($con,$sql124) or die("Sql124 Query Failed");
                        }
                            
                        
                    }
                }
            } 
         
        }
    }
}


$sql231 = "SELECT * FROM cusdea_report";
$res231 = mysqli_query($con,$sql) or die("sql231 Failed : " . mysql_error( ));
$rows231 = mysqli_num_rows($res231);
if($rows231 > 0){
    echo 1;
}
else echo 0;
mysqli_close($con);
?>