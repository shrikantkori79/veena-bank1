<?php
    include 'connection.php';
    if(mysqli_connect_errno())
    {
        echo "Failed to connect to mysqli:".mysqli_connect_error();
    }	
		
    //Selecting Report Sub-Heads 
	$sql9="select engnam,kannam from report_heads";
	$result9=mysqli_query($con,$sql9);
	$i=0;
	while($res9=mysqli_fetch_array($result9))
	{
		$engnam[$i]=$res9[0];
		$kannam[$i]=$res9[1];
		$i++;
	}
 
    // $cresum=0;
    // $debsum=0;
    // $x = 0;
    $sql11 = "DELETE FROM `trailbalancesheet`";
    $res11 = mysqli_query($con,$sql11);


    $dat = $_GET["dat"];
    $dat = strtotime($dat);
    $dat1 = date("m-d",$dat);
    $year = date("Y",$dat);

    if($dat1 < "03-31") {
        $date1 = ($year - 1) ."-04-01";
        $date2 = $_GET["dat"];
    } else {
        $date1 = $year . "-04-01";
        $date2 = $_GET["dat"];
    }

    $_GET['dat1'] = $date1;
    $_GET['dat2'] = $date2;
    // include 'prolosrep.php';

    function insert($heanameng,$subheanameng,$openingbal,$credit,$debit,$closingbal){
        include 'connection.php';
        if(mysqli_connect_errno())
        {
            echo "Failed to connect to mysqli:".mysqli_connect_error();
        }	
        $sql = "INSERT INTO `trailbalancesheet`(`heanameng`, `subheanameng`, `openingbal`, `credit`, `debit`, `closingbal`)
        values('$heanameng','$subheanameng','$openingbal','$credit','$debit','$closingbal')";
        $result = mysqli_query($con,$sql);
        if($result){
            $x = 1;
        }
    }

    //////////////////////////Share///////////////////////////////////////////////
   
    $sql1 = "SELECT * FROM Mastershare where bracod = '".$_GET['bracod']."'";
    $result1= mysqli_query($con,$sql1);
    $rows1 = mysqli_num_rows($result1);
    if($rows1 > 0){
        $entfee=0;
        $sercha=0;
        $mis=0;
        while ($array1 =mysqli_fetch_array($result1)) {
            $shacre1=0;
            $shadeb1=0;
            $shacre=0;
            $shadeb=0;
            $shaob=0;
			$shacb=0;
            $deb=2; //debit
            $cre=1; //credit
            $shanameng = $array1["shanameng"];
            $shanamkan = $array1['shanamkan'];
            $entcas = 0;
            $sercas = 0;
            $miscas = 0;

            $sql2="select sum(facval*numofsha) from sharetran where bracod='".$_GET['bracod']."' and dat < '".$_GET['dat']."' 
            and  debcre='".$cre."' and shanam = '".$shanameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $r2=mysqli_fetch_array($res2);
            if(!$r2[0]==null)
            $shacre=$r2[0];

            $sql2="select sum(facval*numofsha) from sharetran where bracod='".$_GET['bracod']."' and dat < '".$_GET['dat']."' 
            and  debcre='".$deb."' and shanam = '".$shanameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $r2=mysqli_fetch_array($res2);
            if(!$r2[0]==null)
            $shadeb=$r2[0];

            $shaob = $shacre - $shadeb;



            //////////////////////credit///////////////////////////////
            $sql2="select sum(facval*numofsha),sum(entfee),sum(sercha),sum(mis) from sharetran where bracod='".$_GET['bracod']."' and dat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and  debcre='".$cre."' and shanam = '".$shanameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $shaeng="Share";
            
            if($row2>0)
            {
                $r2=mysqli_fetch_array($res2);
                if(!$r2[0]==null)
                $shacre1=$r2[0];

                if(!$r2[1]==null)
                $entfee=$r2[1];

                if(!$r2[2]==null)
                $sercha=$r2[2];

                if(!$r2[3]==null)
                $mis=$r2[3];
            }

            ///////////////DEBIT/////////////////////
          
            $sql3="select sum(facval*numofsha) from sharetran where bracod='".$_GET['bracod']."' 
            and  dat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and debcre='".$deb."' and shanam = '".$shanameng."'";
            $res3=mysqli_query($con,$sql3);
            $row3=mysqli_num_rows($res3);
            $shaeng="Share";
            if($row3>0)
            {
                $r3=mysqli_fetch_array($res3);
                
                if(!$r3[0]==null)
                $shadeb1=$r3[0];
            }
            
            $shacb = $shaob + $shacre1 - $shadeb1;
            insert($shanameng,0,$shaob,$shacre1,$shadeb1,$shacb);
        }

        //Share Enternce Fee ,Service Charge ,Misslaneous 
        $sql8="select sum(entfee),sum(sercha),sum(mis)from sharetran where 
        debcre='".$cre."' and dat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and bracod='".$_GET['bracod']."'";
        $result8=mysqli_query($con,$sql8);
        $r8=mysqli_fetch_array($result8);
        if(!$r8[0]==null)
            $entcas=$r8[0];
        if(!$r8[1]==null)
            $sercas=$r8[1];
        if(!$r8[2]==null)
            $miscas=$r8[2];

        //Share Old Balance
        $entob=$entcas;
        $serob=$sercas;
        $misob=$miscas;
        $shadeb2 = 0;		

        //Inserting Data into Trial BALANCE SHEET  table
        /* $heanam=$shaeng." Enterence Fee";
        $heakan=$shakan." Enterence Fee"; */
        $heanam=$shaeng." ".$engnam[0];
        // $heakan=$shakan." ".$kannam[0];
        $entcb = $entob + $entfee - $shadeb2;
        insert($heanam,0,$entob,$entfee,$shadeb2,$entcb);

        
        /* $heanam=$shaeng." Service Charge";
        $heakan=$shakan." Service Charge"; */
        $heanam=$shaeng." ".$engnam[1];
        // $heakan=$shakan." ".$kannam[1];
        $sercb = $serob + $sercha - $shadeb2;
        insert($heanam,0,$serob,$sercha,$shadeb2,$sercb);

    
        /* $heanam=$shaeng." Misc";
        $heakan=$shakan." Misc"; */
        $heanam=$shaeng." ".$engnam[2];
        // $heakan=$shakan." ".$kannam[2];
        $miscb = $misob + $mis - $shadeb2;
        insert($heanam,0,$misob,$mis,$shadeb2,$miscb);
    }


    //////////////////////////SB///////////////////////////////////////////////
    $sql1 = "SELECT * FROM Mastersb where bracod = '".$_GET['bracod']."'";
    $result1= mysqli_query($con,$sql1);
    $rows1 = mysqli_num_rows($result1);
    if($rows1 > 0){
        $pasfee = 0;
        $entfee = 0;
        $mis = 0;
        while ($array1 =mysqli_fetch_array($result1)) {
            $sbcre1=0;
            $sbdeb1=0;
            $sbob = 0;
            $sbcb = 0;
            $sbnameng = $array1['deptypeng'];
            $sbnamkan = $array1['deptypkan'];

            $sql2="select sum(credit)-sum(debit) from sbtra 
            where bracod='".$_GET['bracod']."' and dat < '".$_GET['dat']."'  and typofsb = '".$sbnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $r2=mysqli_fetch_array($res2);
            if(!$r2[0]==null)
            $sbob=$r2[0];
            

            $sql2="select sum(credit),sum(debit) from sbtra 
            where bracod='".$_GET['bracod']."' and dat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofsb = '".$sbnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $Sbeng="SB";
            if($row2>0)
            {
                $r2=mysqli_fetch_array($res2);
                if(!$r2[0]==null)
                $sbcre1=$r2[0];
                if(!$r2[1]==null)
                $sbdeb1=$r2[1];
                // if(!$r2[2]==null)
                // $pasfee=$r2[2];
                // if(!$r2[3]==null)
                // $entfee=$r2[3];
                // if(!$r2[4]==null)
                // $mis=$r2[4];

            }
            $sbcb = $sbob + $sbcre1 -$sbdeb1;
            insert($sbnameng,0,$sbob,$sbcre1,$sbdeb1,$sbcb);
        }
        //Share Enternce Fee ,Service Charge ,Misslaneous 
        $sql8="SELECT sum(pasfee),sum(entfee),sum(mis) FROM depositsbnew where depdat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and bracod='".$_GET['bracod']."'";
        $result8=mysqli_query($con,$sql8);
        $r8=mysqli_fetch_array($result8);
        
        if(!$r8[0]==null)
            $pasfee=$r8[0];
        if(!$r8[1]==null)
            $entfee=$r8[1];
        if(!$r8[2]==null)
            $mis=$r8[2];

        //Share Old Balance
        $pasfeeob=$pasfee;
        $entfeeob=$entfee;
        $misob=$mis;
        $shadeb2 = 0;	
        	
        $sql8="SELECT sum(pasfee),sum(entfee),sum(mis) FROM depositsbnew where depdat between '".$_GET['dat']."' and '".$_GET['enddat']."' and bracod='".$_GET['bracod']."'";
        $result8=mysqli_query($con,$sql8);
        $r8=mysqli_fetch_array($result8);
        $pasfee1 = 0;
        $entfee1 = 0;
        $mis1 = 0;
        if(!$r8[0]==null)
            $pasfee1=$r8[0];
        if(!$r8[1]==null)
            $entfee1=$r8[1];
        if(!$r8[2]==null)
            $mis1=$r8[2];


        //Inserting Data into Trial BALANCE SHEET  table
        /* $heanam=$sbeng." passbook Fee";
        $heakan=$shakan." passbook Fee"; */
        // $heakan=$shakan." ".$kannam[0];

        $heanam=$Sbeng." ".$engnam[3];
        $pasfeecb = $pasfeeob + $pasfee1 - $shadeb2;
        insert($heanam,0,$pasfeeob,$pasfee1,$shadeb2,$pasfeecb);

        
        /* $heanam=$sbeng." Enterence Charge";
        $heakan=$shakan." Enterence Charge"; */
        // $heakan=$shakan." ".$kannam[1];

        $heanam=$Sbeng." ".$engnam[0];
        $entfeecb = $entfeeob + $entfee1 - $shadeb2;
        insert($heanam,0,$entfeeob,$entfee1,$shadeb2,$entfeecb);

    
        /* $heanam=$sbeng." Misc";
        $heakan=$shakan." Misc"; */
        // $heakan=$shakan." ".$kannam[2];

        $heanam=$Sbeng." ".$engnam[2];
        $miscb = $misob + $mis1 - $shadeb2;
        insert($heanam,0,$misob,$mis1,$shadeb2,$miscb);
    }

    // //////////////////////////Term Deposit///////////////////////////////////////////////
    $sql1 = "SELECT * FROM mastertermdeposite where bracod = '".$_GET['bracod']."'";
    $result1= mysqli_query($con,$sql1);
    $rows1 = mysqli_num_rows($result1);
    if($rows1 > 0){
        while ($array1 =mysqli_fetch_array($result1)) {
            $tdcre1=0;
            $tddeb1=0;
            $tdob=0;
            $tdcb=0;
            $tdwitintamo = 0;
            $tdsbintamo = 0;
            $tdnameng = $array1['terdepnameng'];
            $tdnamkan = $array1['terdepnamkan'];
            $tdcrecash1 = 0;
            $tddebcash1 = 0;

            //////////////////////Term Deposit OB///////////////////////////////
            $sql2="select sum(depamo) from deposittermnew 
            where bracod='".$_GET['bracod']."' and casdat < '".$_GET['dat']."'  and typofterm = '".$tdnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $r2=mysqli_fetch_array($res2);
            if(!$r2[0]==null)
            $tdcrecash1=$r2[0];


            $sql2="select sum(witamo) from deposittermnew 
            where bracod='".$_GET['bracod']."' and witdat < '".$_GET['dat']."'  and typofterm = '".$tdnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $r2=mysqli_fetch_array($res2);
            if(!$r2[0]==null)
            $tddebcash1=$r2[0];
            $tdob = $tdcrecash1-$tddebcash1;
            

            $sql2="select sum(depamo) from deposittermnew 
            where bracod='".$_GET['bracod']."' and casdat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofterm = '".$tdnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $shaeng="Share";
            if($row2>0)
            {
                $r2=mysqli_fetch_array($res2);
                
                if(!$r2[0]==null)
                $tdcre1=$r2[0];
            }

            $sql2="select sum(witamo),sum(witintamo),sum(sbintamo) from deposittermnew 
            where bracod='".$_GET['bracod']."' and witdat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofterm = '".$tdnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $shaeng="Share";
            if($row2>0)
            {
                $r2=mysqli_fetch_array($res2);
                if(!$r2[0]==null)
                $tddeb1=$r2[0];

                if(!$r2[1]==null)
                $tdwitintamo=$r2[1];

                if(!$r2[2]==null)
                $tdsbintamo=$r2[2];

            }

            $tdcb = $tdob + $tdcre1 - $tddeb1;
            insert($tdnameng,0,$tdob,$tdcre1,$tddeb1,$tdcb);


            $intamocas=0;
			$sbintamocas=0;
			$tdob=0;
			$miscob=0;
			$intob=0;
			$sbintob=0;
			////////////////////////CASH//////////////////////
			$sql8="select sum(misamo),sum(witintamo),sum(sbintamo) from deposittermnew where bracod='".$_GET['bracod']."' 
			and witdat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and typofterm='".$tdnameng."' ";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[1]==null)
				$intamocas=$r8[1];
			if(!$r8[2]==null)
				$sbintamocas=$r8[2];
			
			$misob=0;
			$misdeb=0;
			$miscre=0;
			$intcre=0;
			$sbintcre=0;

			$sql9="select sum(traamo) from mistransaction where bracod='".$_GET['bracod']."' and
			casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typofterm='".$tdnameng."'";
			$res9=mysqli_query($con,$sql9);
			$row9=mysqli_num_rows($res9);
			$misamo=0;
			if($row9>0)
			{
				$r9=mysqli_fetch_array($res9);
				if(!$r9[0]==null)
					$misob=$r9[0];
			}

			$sql9="select sum(traamo) from mistransaction where bracod='".$_GET['bracod']."' and
			casdat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofterm='".$tdnameng."'";
			$res9=mysqli_query($con,$sql9);
			$row9=mysqli_num_rows($res9);
			$misamo=0;
			if($row9>0)
			{
				$r9=mysqli_fetch_array($res9);
				if(!$r9[0]==null)
					$misdeb=$r9[0];
			}
			
			//Term Old Balance
			$intob=$intamocas;
			$sbintob=$sbintamocas;
						
			//Inserting Data into profitloss table;

			//MIS
			/* $heanam=$tereng." MIS";
			$heanamkan=$terkan." MIS"; */

			$heanam=$tdnameng." ".$engnam[4];
            $tdmiscb = $misob  + $misdeb ;
            insert($heanam,0,$misob,$misdeb,0,$tdmiscb);

			//Interest Amount 
			/* 	$heanam=$tdnameng." Interest Amount";
			$heanamkan=$terkan." Interest Amount"; */

			$heanam=$tdnameng." ".$engnam[6];
            $tdintcb = $intob + $tdwitintamo;
            insert($heanam,0,$intob,$tdwitintamo,0,$tdintcb);

			//SB Interest AMount
			/* $heanam=$tdnameng." SB Interest Amount";
			$heanamkan=$terkan." SB Interest Amount"; */

			$heanam=$tdnameng." ".$engnam[7];
            $tdsbintcb = $sbintob + $tdsbintamo;
            insert($heanam,0,$sbintob,$tdsbintamo,0,$tdsbintcb);


        }
    }

    ////////////////////////////////////Fixed DEPOSIT ACCOUNT////////////////////////////
    $sql1="SELECT * FROM masterfd where bracod='".$_GET['bracod']."' ";
    $result1=mysqli_query($con,$sql1);
    $rows1=mysqli_num_rows($result1);
    if($rows1>0)
    {
        while ($array1 =mysqli_fetch_array($result1)){
            $fdcre1=0;
            $fddeb1=0;
            $fdob = 0;
            $fdcb = 0;
            $fdnameng = $array1['fixdepnameng'];
            $fdnamkan = $array1['fixdepnamkan'];
            $fdintamo = 0;
            $fdsbintamo = 0;
            $fdcrecash1 = 0;
            $fddebcash1 = 0;


            //////////////////////FIXED DEPOSIT OB///////////////////////////////
            $sql2="select sum(depamo) from depositfdnew where bracod='".$_GET['bracod']."' and casdat < '".$_GET['dat']."'  and typoffd = '".$fdnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $r2=mysqli_fetch_array($res2);
            if(!$r2[0]==null)
            $fdcrecash1=$r2[0];
            
            $sql2="select sum(witamo) from depositfdnew where bracod='".$_GET['bracod']."' and witdat < '".$_GET['dat']."'  and typoffd = '".$fdnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            $r2=mysqli_fetch_array($res2);
            if(!$r2[0]==null)
            $fddebcash1=$r2[0];
            
            $fdob = $fdcrecash1-  $fddebcash1;

            $sql2="select sum(depamo) from depositfdnew 
            where bracod='".$_GET['bracod']."' and casdat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typoffd = '".$fdnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            // $shaeng="Share";
            if($row2>0)
            {
                $r2=mysqli_fetch_array($res2);
                
                if(!$r2[0]==null)
                $fdcre1=$r2[0];
            }

            

            $sql2="select sum(witamo),sum(witintamo),sum(sbintamo) from depositfdnew 
            where bracod='".$_GET['bracod']."' and witdat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typoffd = '".$fdnameng."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            // $shaeng="Share";
            if($row2>0)
            {
                $r2=mysqli_fetch_array($res2);
                
                if(!$r2[0]==null)
                $fddeb1=$r2[0];

                if(!$r2[1]==null)
                $fdintamo=$r2[1];

                if(!$r2[2]==null)
                $fdsbintamo=$r2[2];
            }

        $sql9="select matdat,witdat,witintamo from depositfdnew where witdat between '".$_GET['dat']."' and 
        '".$_GET['enddat']."' and typoffd='".$fdnameng."' and bracod='".$_GET['bracod']."'";
        $result9=mysqli_query($con,$sql9);
        while($r9=mysqli_fetch_array($result9))
        {
            if($r9[1]>=$r9[0])
            {
                //$fdcre=$fdcre+$witintamo1; //wit int amt
                $fdcre1=$fdcre1+$r9[2]; //wit int amt
                //$fddeb=$fddeb+$witintamo1;
                $fddeb1=$fddeb1+$r9[2];
            }
        }

            $fdcb = $fdob + $fdcre1 - $fddeb1;



            insert($fdnameng,0,$fdob,$fdcre1,$fddeb1,$fdcb);


			$fdsbint=0;
			$intamocas3=0;
			$sbintamocas3=0;

			////////////////////////CASH//////////////////////
			$sql8="select sum(witintamo),sum(sbintamo) from depositfdnew where witdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typoffd='".$fdnameng."' and bracod='".$_GET['bracod']."' ";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$intamocas3=$r8[0];
			if(!$r8[1]==null)
				$sbintamocas3=$r8[1];
			
			$provob=0;

			$sql9="select intamo from fdprovision where bracod='".$_GET['bracod']."' and prodat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typoffd='".$fdnameng."'";
			$res9=mysqli_query($con,$sql9);
			$row9=mysqli_num_rows($res9);
			$fdprovamo=0;
			if($row9>0)
			{
				while($r9=mysqli_fetch_array($res9))
				{
					/* if(!$r9[0]==null)
					$provob=$r9[0]; */
					$provob=$provob+$r9[0];
				}
			}

			$sql9="select intamo from fdprovision where bracod='".$_GET['bracod']."' and prodat between '".$_GET['dat']."' and '".$_GET['enddat']."'
			and typoffd='".$fdnameng."'";
			$res9=mysqli_query($con,$sql9);
			$row9=mysqli_num_rows($res9);
			$fdprovamo=0;
            $provcre = 0;
			if($row9>0)
			{
				while($r9=mysqli_fetch_array($res9))
				{
					/* if(!$r9[0]==null)
					$provob=$r9[0]; */
					$provcre=$provob+$r9[0];
				}
			}
			
			//FD Old Balance
			$fdintcr=0;
			$fdintdr=0;
			if($intamocas3>=0)
				$fdintdr=$intamocas3;
			else
				$fdintdr=$intamocas3-$intamocas3*2;

			$fdsbintob=$sbintamocas3;
			$fdprovamo=$provob;
				

			//SB Interest AMount
			/* $heanam=$fdeng." SB Interest Amount";
			$heanamkan=$fdkan." SB Interest Amount"; */
			$heanam=$fdnameng." ".$engnam[7];
            $fdsbintcb = $fdsbintob + $fdsbintamo;
            insert($heanam,0,$fdsbintob,$fdsbintamo,0,$fdsbintcb);

			//Interest Amount 
			/* $heanam=$fdeng." Interest Amount";
			$heanamkan=$fdkan." Interest Amount"; */
			$heanam=$fdnameng." ".$engnam[6];
            $fdintcb = $fdintdr + $fdintamo;
            insert($heanam,0,$fdintdr,$fdintamo,0,$fdintcb);
			
			//FD provision
			/* $heanam=$fdeng." Provision";
			$heanamkan=$fdkan." Provision"; */
			$heanam=$fdnameng." ".$engnam[5];
			$fdprovcb = $fdprovamo + $provcre;
            insert($heanam,0,$fdprovamo,$provcre,0,$fdprovcb);

        }
    }

    ///////////////////////////////PIGMY AGENT POSTING//////////////////////////////////////////////
	//1.Pigmy Agent Posting
	$head="Pigmy";
	$sql1="SELECT * From masterpigmy where bracod='".$_GET['bracod']."'";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  
            //PIGMY Name While
			$pignameng=$r1['pigdepeng'];
			$pignamkan=$r1['pigdepkan'];
            //finding ob/////////////
            $pigageob=0;
            $pigagecb=0;
            $pigagecre=0;
            $pigagedeb=0;
            
            $sql2 = "SELECT * FROM `createpigmyagent` where pigdep='".$pignameng."' and bracod='".$_GET['bracod']."' ";
            $res2 = mysqli_query($con,$sql2);
            while ($array2 = mysqli_fetch_array($res2)) {
                $agenameng = $array2['agenameng'];
                $agenamkan = $array2['agenamkan'];

                $sql8="select sum(credit)-sum(debit) from pigmyagentposting where tradat<'".$_GET['dat']."' and typofpig='".$pignameng."' and bracod='".$_GET['bracod']."' and agenum = '".$array2['agenum']."' ";
                $result8=mysqli_query($con,$sql8);
                $r8=mysqli_fetch_array($result8);
                if(!$r8[0]==null)
                    $pigageob=$r8[0];
                                        
                //1.Pigmy Agent Posting
                $sql14="select sum(credit),sum(debit) from pigmyagentposting where bracod='".$_GET['bracod']."' and 
                tradat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofpig='".$pignameng."' and agenum = '".$array2['agenum']."'";
                $res14=mysqli_query($con,$sql14);
                $r14=mysqli_fetch_array($res14);
                if(!$r14[0]==null)
                    $pigagecre=$r14[0];
                if(!$r14[1]==null)
                    $pigagedeb=$r14[1];
                    
                $pigagecb=$pigageob+$pigagecre-$pigagedeb;
                $pignameng=$agenameng." ".$pignameng." ".$engnam[12];
                insert($pignameng,0,$pigageob,$pigagecre,$pigagedeb,$pigagecb);
            }
		}//End of Name while
        
	}//end of if

    ///////////////////////////////PIGMY ACCOUNT POSTING//////////////////////////////////////////////
	//1.Pigmy ACCOUNT Posting
	$head="Pigmy";
	$sql1="SELECT * From masterpigmy where bracod='".$_GET['bracod']."'";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  
            //PIGMY Name While
			$pignameng=$r1['pigdepeng'];
			$pignamkan=$r1['pigdepkan'];
            //finding ob/////////////
            $pigageob=0;
            $pigagecb=0;
            $pigagecre=0;
            $pigagedeb=0;
            $pigintamo = 0;
            $pigmisamo = 0;
            $pigcomamo = 0;
            $sql2 = "SELECT * FROM `createpigmyagent` where pigdep='".$pignameng."' and bracod='".$_GET['bracod']."' ";
            $res2 = mysqli_query($con,$sql2);
            while ($array2 = mysqli_fetch_array($res2)) {
                $agenameng = $array2['agenameng'];
                $agenamkan = $array2['agenamkan'];
                $sql8="select sum(credit)-sum(debit) from pigmyaccountposting where tradat<'".$_GET['dat']."' and typofpig='".$pignameng."' and bracod='".$_GET['bracod']."' and agenum = '".$array2['agenum']."'  ";
                $result8=mysqli_query($con,$sql8);
                $r8=mysqli_fetch_array($result8);
                if(!$r8[0]==null)
                    $pigageob=$r8[0];
                                        
                //1.Pigmy Agent Posting
                $sql14="select sum(credit),sum(debit) from pigmyaccountposting where bracod='".$_GET['bracod']."' and 
                tradat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofpig='".$pignameng."' and agenum = '".$array2['agenum']."' ";
                $res14=mysqli_query($con,$sql14);
                $r14=mysqli_fetch_array($res14);
                if(!$r14[0]==null)
                    $pigagecre=$r14[0];
                if(!$r14[1]==null)
                    $pigagedeb=$r14[1];
                
                $cloamocas99=0;
                
                $sql44="select sum(cloamo),sum(intamo),sum(misc),sum(comamo) from depositpigmynew where typofpig='".$pignameng."' and clodat between '".$_GET['dat']."' and 
                '".$_GET['enddat']."' and  bracod='".$_GET['bracod']."' and agenum = '".$array2['agenum']."'";
                $result44=mysqli_query($con,$sql44); 
                // echo $sql44;
                $row11=mysqli_num_rows($result44);
                $r44=mysqli_fetch_array($result44);
                if(!$r44[0]==null)
                    $cloamocas99=$r44[0];

                if(!$r44[1]==null)
                    $pigintamo=$r44[1];

                if(!$r44[2]==null)
                    $pigmisamo=$r44[2];

                if(!$r44[3]==null)
                    $pigcomamo=$r44[3];

                    
                $pigagedeb = $pigagedeb + $cloamocas99;
                $pigagecb=$pigageob+$pigagecre-$pigagedeb;
                $pignameng1=$agenameng." ".$pignameng." ".$engnam[11];
                insert($pignameng1,0,$pigageob,$pigagecre,$pigagedeb,$pigagecb);

                $pigob3=0;
                $pigintob=0;
                $pigmisob=0;
                $cloamocas99=0;
                $intamocas99=0;
                $comamocas99=0;
                $misccas99=0;
    
                $sql44="select sum(comamo),sum(intamo),sum(misc) from depositpigmynew where 
                typofpig='".$pignameng."' and clodat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
                and bracod='".$_GET['bracod']."' and agenum = '".$array2['agenum']."'";
                $result44=mysqli_query($con,$sql44); 
                $row11=mysqli_num_rows($result44);
                $r44=mysqli_fetch_array($result44);
                if(!$r44[0]==null)
                    $cloamocas99=$r44[0];
                if(!$r44[1]==null)
                    $intamocas99=$r44[1];
                if(!$r44[2]==null)
                    $misccas99=$r44[2];
                
                //FD Old Balance
                $pigob3=$cloamocas99;
                $pigintob=$intamocas99;
                $pigmisob=$misccas99;
                            
                                
                /* $pigeng1=$pigeng7." Commission Amount";
                $pigeng1kan=$pigkan7." Commission Amount"; */
                // $pigeng1kan=$pigkan7." ".$kannam[9]; 
    
                $pigeng1=$agenameng." ".$pignameng." ".$engnam[9];
                $pigcomcb = $pigob3 +  $pigcomamo;
                insert($pigeng1,0,$pigob3,$pigcomamo,0,$pigcomcb);
                
                
                /* $pigeng1=$agenameng." ".$pignameng."  Interest Amount";
                $pigeng1kan=$pigkan7."  Interest Amount"; */
                // $pigeng1kan=$pigkan7." ".$kannam[6]; 
    
                $pigeng1=$agenameng." ".$pignameng." ".$engnam[6];
                $pigintcb = $pigintob +  $pigintamo;
                insert($pigeng1,0,$pigintob,$pigintamo,0,$pigintcb);
                
                /* $pigeng1=$agenameng." ".$pignameng." Misc";
                $pigeng1kan=$pigkan7." Misc"; */
                // $pigeng1kan=$pigkan7." ".$kannam[2]; 
                $pigeng1=$agenameng." ".$pignameng." ".$engnam[2];
                $pigmiscb = $pigmisob +  $pigmisamo;
                insert($pigeng1,0,$pigmisob,$pigmisamo,0,$pigmiscb);		
            }

            
		}//End of Name while
	}//end of if

    //4.Pigmy Agent Commission
    $sql1="select typofpig from pigmyagentcommision where bracod='".$_GET['bracod']."' group by typofpig";
    $res1=mysqli_query($con,$sql1);
    $row1=mysqli_num_rows($res1);
    if($row1>0)
    {
        $x=0;
        while($r1=mysqli_fetch_array($res1))
        {  
            $pigeng6=$r1[0];
            //fetching Pigmy Kannada Name
                $sql77="select pigdepkan from masterpigmy where 
                bracod='".$_GET['bracod']."' and pigdepeng='".$r1[0]."'";
                $result77=mysqli_query($con,$sql77);
                $row77=mysqli_num_rows($result77);
                if($row77==0)
                    $pigkan6=0;
                else if($row77==1)
                {
                    $r77=mysqli_fetch_array($result77);
                    $pigkan6=$r77[0]; //pigmy Kannada Name
                }
            
                    //finding credit AND Debit On this Date wrt cash and contra
                    $comcrecash6=0;
                    $pigob4=0;
                    $sql8="select sum(comamo) from pigmyagentcommision
                    where tradat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
                    and typofpig='".$r1[0]."'
                    and bracod='".$_GET['bracod']."' ";
                    $result8=mysqli_query($con,$sql8);
                        $r8=mysqli_fetch_array($result8);
                    if(!$r8[0]==null)
                        $comcrecash6=$r8[0];
                        //pigmy Old Balance
                    $pigob4=$comcrecash6;

                    $sql8="select sum(comamo) from pigmyagentcommision
                    where tradat between '".$_GET['dat']."' and '".$_GET['enddat']."'
                    and typofpig='".$r1[0]."'
                    and bracod='".$_GET['bracod']."' ";
                    $result8=mysqli_query($con,$sql8);
                        $r8=mysqli_fetch_array($result8);
                        $comcrecash = 0;
                    if(!$r8[0]==null)
                        $comcrecash=$r8[0];
                    

                    /* $pigeng1=$pigeng6." Agent Commission ";
                    $pigeng1kan=$pigkan6." Agent Commission "; */
                    $pigeng7=$pigeng6." ".$engnam[10];
                    $pigeng1kan=$pigkan6." ".$kannam[10]; 
                    //Inserting Data into generalledger table
                    $pigagecb =  $pigob4 + $comcrecash;
                    insert($pigeng7,0,$pigob4,$comcrecash,0,$pigagecb);
                    

        }//End of Share Name while
        if($x==0)
        {
            $error=mysqli_error($con);
            echo $error;
        }
    }//end of if



    /////////////////////////////////////11.RD Deposit////////////////////////////////////////
	//1.Create new RD
	$head="RD";
	$sql1="SELECT * From masterrd where bracod='".$_GET['bracod']."' ";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  
			$rddepeng=$r1["rddepeng"];
			$rddepkan=$r1["rddepkan"];
            $rdob=0;
            $rdcb=0;
            $rdcre=0;
            $rddeb=0;

            $sql2 = "SELECT * FROM `createrdagent` where rddep='".$rddepeng."' and bracod='".$_GET['bracod']."' ";
            $res2 = mysqli_query($con,$sql2);
            $rows2 = mysqli_num_rows($res2);
            while ($array2 = mysqli_fetch_array($res2)) {
                $agenameng = $array2['agenameng'];
                $agenamkan = $array2['agenamkan'];
                $sql8="select sum(credit) from rddeposit where tradat<'".$_GET['dat']."' and typofrd='".$rddepeng."' and 
                bracod='".$_GET['bracod']."' and agenum = '".$array2['agenum']."'  ";
                $result8=mysqli_query($con,$sql8);
                $r8=mysqli_fetch_array($result8);
                if(!$r8[0]==null)
                    $rdob=$r8[0];
                                        
                //1.Pigmy Agent Posting
                $sql14="select sum(credit) from rddeposit where bracod='".$_GET['bracod']."' and 
                tradat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofrd='".$rddepeng."' and agenum = '".$array2['agenum']."' ";
                $res14=mysqli_query($con,$sql14);
                $r14=mysqli_fetch_array($res14);
                if(!$r14[0]==null)
                    $rdcre=$r14[0];

                $cloamocas99=0;
                $sql44="select sum(cloamo) from depositrdnew where typofrd='".$rddepeng."' and clodat between '".$_GET['dat']."' and 
                '".$_GET['enddat']."' and  bracod='".$_GET['bracod']."' and agenum = '".$array2['agenum']."'";
                $result44=mysqli_query($con,$sql44); 
                // echo $sql44;
                $row11=mysqli_num_rows($result44);
                $r44=mysqli_fetch_array($result44);
                if(!$r44[0]==null)
                    $rddeb=$r44[0];

                $rdcb=$rdob+$rdcre-$rddeb;
                $rddepeng=$agenameng." ".$rddepeng." ".$engnam[11];
                insert($rddepeng,0,$rdob,$rdcre,$rddeb,$rdcb);

                $intamocas9=0;
                $misccas9=0;
                $rdintob=0;
                $rdmisob=0;

                $rdintcre=0;
                $rdmiscre=0;

                $sql44="select sum(intamo),sum(misc) from depositrdnew where clodat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and typofrd='".$rddepeng."' ";
                $result44=mysqli_query($con,$sql44); 
                $row1=mysqli_num_rows($result44);
                $r44=mysqli_fetch_array($result44);
                if(!$r44[0]==null)
                    $intamocas9=$r44[0];
                if(!$r44[1]==null)
                    $misccas9=$r44[1];		
                    
                    $rdintob=$intamocas9;
                    $rdmisob=$misccas9;
                    
                $sql45="select sum(intamo),sum(misc) from depositrdnew where clodat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofrd='".$rddepeng."' ";
                $result45=mysqli_query($con,$sql45); 
                $row1 =mysqli_num_rows($result45);
                $r45=mysqli_fetch_array($result45);
                if(!$r45[0]==null)
                    $rdintcre=$r45[0];
                if(!$r45[1]==null)
                    $rdmiscre=$r45[1];		

                /* $rdeng1=$rdeng7." Interest Amount";
                $rdeng1kan=$rdkan7." Interest Amount"; */
                // $rdeng1kan=$rdkan7." ".$kannam[6];
                $rddeb1 = 0;

                $rdeng1=$rddepeng." ".$engnam[6];
                $rdintcb = $rdintob + $rdintcre - $rddeb1;
                //Inserting Data into profitloss table					
                insert($rdeng1,0,$rdintob,$rdintcre,$rddeb1,$rdintcb);

                /* $rdeng1=$rdeng7. " Miscellaneous";
                $rdeng1kan=$rdkan7. " Miscellaneous"; */
                // $rdeng1kan=$rdkan7." ".$kannam[2];
                $rdeng1=$rddepeng." ".$engnam[2];
                $rdmiscb = $rdmisob + $rdmiscre - $rddeb1;
                //Inserting Data into profitloss table
                insert($rdeng1,0,$rdmisob,$rdmiscre,$rddeb1,$rdmiscb);

            }
            //finding credit AND Debit On this Date wrt cash and contra
            $comcrecash8=0;
            $comcrecre=0;
            $rdob2=0;
            $sql8="select sum(comamo) from rdagentcommision where tradat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and
            typofrd='".$rddepeng."' and bracod='".$_GET['bracod']."'";
            $result8=mysqli_query($con,$sql8);
            $r8=mysqli_fetch_array($result8);
            if(!$r8[0]==null)
                $comcrecash8=$r8[0];

            $rdob2=$comcrecash8;

            $sql8="select sum(comamo) from rdagentcommision where tradat between '".$_GET['dat']."' and '".$_GET['enddat']."' and
            typofrd='".$rddepeng."' and bracod='".$_GET['bracod']."'";
            $result8=mysqli_query($con,$sql8);
            $r8=mysqli_fetch_array($result8);
            if(!$r8[0]==null)
                $comcrecre=$r8[0];
            $rdagedeb = 0;

            /* $rdeng9=$rdeng8." Agent Commission";
            $rdeng9kan=$rdkan8." Agent Commission"; */
            // $rdeng9kan=$rdkan8." ".$kannam[10];

            $rdeng9=$rddepeng." ".$engnam[10];
            $rdagecb = $rdob2 + $comcrecre - $rdagedeb;
            //Inserting Data into generalledger table
            insert($rdeng9,0,$rdob2,$comcrecre,$rdagedeb,$rdagecb);
		}//End of Name while
	}//end of if



    ///////////////////////////////14.Installment Loan///////////////////////////////////////////
	$head="Loan";
	$sql1="SELECT typofloa from instalment_loan_tran where bracod='".$_GET['bracod']."' group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0];
			//fetching kannada name of depotype 
			$typofloa=1;
			$sql4="select loanamkan from loanmaster where loanameng='".$loaeng11."' 
			and bracod='".$_GET['bracod']."' and typofloa='".$typofloa."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				$r4=mysqli_fetch_array($result4);
				$loakan11=$r4[0];
			}
			else if($row4==0)
				$loakan11=0;
			//finding ob
			$loaob=0;
			$sql8="select sum(witamt)-sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc) from instalment_loan_tran 
			where casdat<'".$_GET['dat']."' and typofloa='".$loaeng11."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$loaob=$r8[0];
                

            $sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
            instalment_loan_tran where bracod='".$_GET['bracod']."' and casdat between '".$_GET['dat']."' and '".$_GET['enddat']."'  and 
            typofloa='".$loaeng11."'";
            $res23=mysqli_query($con,$sql23);
            $insloacre2=0;
            $insloadeb2=0;
            $loaint=0;
            $loapanint=0;
            $loamis=0;
            $r23=mysqli_fetch_array($res23);
            if(!$r23[0]==null)
                $insloacre2=$r23[0];
            if(!$r23[1]==null)
                $loaint=$r23[1];
            if(!$r23[2]==null)
                $loapanint=$r23[2];
            if(!$r23[3]==null)
                $loamis=$r23[3];
            if(!$r23[4]==null)
                $insloadeb2=$r23[4];

            $loacb = $loaob - $insloacre2 + $insloadeb2;

            // $rddepeng=$agenameng." ".$rddepeng." ".$engnam[11];
            insert($loaeng11,0,$loaob,$insloacre2,$insloadeb2,$loacb);

            $intcas11=0;
			$panintcas11=0;
			$miscas11=0;
			$insob=0;
			$insintob=0;
			$inspanob=0;
			$insmisob=0;
			$sql8="select sum(intpaid),sum(panintpaid),sum(misc) from  instalment_loan_tran where 
			casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and typofloa='".$r1[0]."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$intcas11=$r8[0];
			if(!$r8[1]==null)
				$panintcas11=$r8[1];
			if(!$r8[2]==null)
				$miscas11=$r8[2];

			//Calculating Old balance
			$insintob=$intcas11;
			$inspanob=$panintcas11;
			$insmisob=$miscas11;
            $insdeb = 0;
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Interest Amount";
			$heanamkan=$loakan11." Interest Amount"; */
			$heanam=$loaeng11." ".$engnam[6];
            $insintcb = $insintob + $loaint - $insdeb;
			insert($heanam,0,$insintob,$loaint,$insdeb,$insintob);

			//Inserting Data into profitloss table
			/* $heanam=$heanam." Panel Interest Amount";
			$heanamkan=$loakan11." Panel Interest Amount"; */
			$heanam=$loaeng11." ".$engnam[8];
            $inspanincb = $inspanob + $loapanint - $insdeb;
		    insert($heanam,0,$inspanob,$loapanint,$insdeb,$inspanincb);

			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Miscellaneous";
			$heanamkan=$loakan11." Miscellaneous"; */
			// $heanamkan=$loakan11." ".$kannam[2];
			
			$heanam=$loaeng11." ".$engnam[2];
            $insmiscb = $insmisob + $loamis - $insdeb;
            insert($heanam,0,$insmisob,$loamis,$insdeb,$insmiscb);
            
		}//End of Name while
	}//end of if

    ///////////////////////////////15.Non-InstallmentLoan////////////////////////////////////////
	$sql1="select typofloa from noninstalment_loan_tran where bracod='".$_GET['bracod']."' group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0];
			//fetching kannada name of depotype 
			$typofloa=2;
			$sql4="select loanamkan from loanmaster where loanameng='".$loaeng11."' and bracod='".$_GET['bracod']."' 
			and typofloa='".$typofloa."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				$r4=mysqli_fetch_array($result4);
				$loakan11=$r4[0];
			}
			else
				$loakan11=0;
			
			//ob
			$noninsob=0;
			$sql8="select sum(witamt)-sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc) from 
			noninstalment_loan_tran where casdat<'".$_GET['dat']."' and typofloa='".$loaeng11."' and
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$noninsob=$r8[0];

			
            $sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
            noninstalment_loan_tran where bracod='".$_GET['bracod']."' and casdat between '".$_GET['dat']."'  and '".$_GET['enddat']."' and typofloa='".$loaeng11."'";
            $res23=mysqli_query($con,$sql23);
            $insloacre3=0;
            $insloadeb3=0;
            $noninsint=0;
            $noninspanint=0;
            $noninsmis=0;
            $r23=mysqli_fetch_array($res23);
            if(!$r23[0]==null)
                $insloacre3=$r23[0];
            if(!$r23[1]==null)
                $noninsint=$r23[1];
            if(!$r23[2]==null)
                $noninspanint=$r23[2];
            if(!$r23[3]==null)
                $noninsmis=$r23[3];
            if(!$r23[4]==null)
                $insloadeb3=$r23[4];


			$noninscb = $noninsob - $insloacre3 + $insloadeb3;
            insert($loaeng11,0,$noninsob,$insloacre3,$insloadeb3,$noninscb);

            $intcas12=0;
			$panintcas12=0;
			$miscas12=0;
			$noninsob=0;
			$noninsintob=0;
			$noninspanob=0;
			$noninsmisob=0;
			$sql8="select sum(intpaid),sum(panintpaid),sum(misc) from  noninstalment_loan_tran where  casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typofloa='".$r1[0]."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$intcas12=$r8[0];
			if(!$r8[1]==null)
				$panintcas12=$r8[1];
			if(!$r8[2]==null)
				$miscas12=$r8[2];

			//Calculating Old balance
			$noninsintob=$intcas12;
			$noninspanob=$panintcas12;
			$noninsmisob=$miscas12;
			$noninsdeb = 0;
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Interest Amount";
			$heanamkan=$loakan11." Interest Amount"; */
			// $heanamkan=$loakan11." ".$kannam[6];

			$heanam=$loaeng11." ".$engnam[6];
            $noninsintcb = $noninsintob + $noninsint - $noninsdeb;
            insert($heanam,0,$noninsintob,$noninsint,$noninsdeb,$noninsintcb);
			
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Panel Interest Amount";
			$heanamkan=$loakan11." Panel Interest Amount"; */
			// $heanamkan=$loakan11." ".$kannam[8];

			$heanam=$loaeng11." ".$engnam[8];
            $noninspanintcb = $noninspanob + $noninspanint - $noninsdeb;
            insert($heanam,0,$noninspanob,$noninspanint,$noninsdeb,$noninspanintcb);
	
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Miscellaneous";
			$heanamkan=$loakan11." Miscellaneous"; */
			// $heanamkan=$loakan11." ".$kannam[2];

			$heanam=$loaeng11." ".$engnam[2];
            $noninsmiscb = $noninsmisob + $noninsmis - $noninsdeb;
            insert($heanam,0,$noninsmisob,$noninsmis,$noninsdeb,$noninsmiscb);
			


		}//End of Loan Name while
	}//end of if


    //////////////////////////////////////16.Deposit Loan//////////////////////////////////////
	$sql1="select typofloa from deposit_loan_tran where bracod='".$_GET['bracod']."' group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0]. " Loan";
			////////Fetching Kannada name
			$sql12="select loahea from depositeloannew where typofloa='".$r1[0]."'";
			$result12=mysqli_query($con,$sql12);
			$r12=mysqli_fetch_array($result12);
			if($r12[0]==1)  //TD
			{
				$sql4="select terdepnamkan from mastertermdeposite where terdepnameng='".$r1[0]."'";
				$result4=mysqli_query($con,$sql4);
				$row4=mysqli_num_rows($result4);
				if($row4>0)
				{
					$r4=mysqli_fetch_array($result4);
					$kan=$r4[0];
				}
				else
					$kan=0;
			}
			else if($r12[0]==2) //FD
			{
				$sql4="select fixdepnamkan from masterfd where fixdepnameng='".$r1[0]."' ";
				$result4=mysqli_query($con,$sql4);
				$row4=mysqli_num_rows($result4);
				if($row4>0)
				{
					$r4=mysqli_fetch_array($result4);
					$kan=$r4[0];
				}
				else
					$kan=0;
			}
			else if($r12[0]==3)  //PD
			{
				$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77>0)
					$kan=0;
				else
				{
					$r77=mysqli_fetch_array($result77);
					$kan=$r77[0]; //pigmy Kannada Name
				}
			}
			else if($r12[0]==4)  //RD
			{
				$sql77="select rddepkan from masterrd where rddepeng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77>0)
					$kan=0;
				else
				{
					$r77=mysqli_fetch_array($result77);
					$kan=$r77[0]; //RD Kannada Name
				}
			}
			$kan=$kan." ಸಾಲ";
			////////////////end of kannada////////////////////////////

			//finding ob//////////////////////////////////////////////
			$crecash13=0;
			$sql8="select sum(witamt)-sum(loapaid) from deposit_loan_tran
			where casdat<'".$_GET['dat']."' and typofloa='".$r1[0]."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash13=$r8[0];
            $ob = $crecash13;

            
        
            $sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
            deposit_loan_tran where bracod='".$_GET['bracod']."' and casdat between '".$_GET['dat']."' and '".$_GET['enddat']."'
            and typofloa='".$r1[0]."'";
            $res23=mysqli_query($con,$sql23);
            $insloacre2=0;
            $insloadeb2=0;
            $loaint=0;
            $loapanint=0;
            $loamis=0;
            $r23=mysqli_fetch_array($res23);
            if(!$r23[0]==null)
                $insloacre2=$r23[0];
            if(!$r23[1]==null)
                $loaint=$r23[1];
            if(!$r23[2]==null)
                $loapanint=$r23[2];
            if(!$r23[3]==null)
                $loamis=$r23[3];
            if(!$r23[4]==null)
                $insloadeb2=$r23[4];


            $cb=$ob - $insloacre2 + $insloadeb2;
            insert($loaeng11,0,$ob,$insloacre2,$insloadeb2,$cb);    


            ////////////////finding ob OF ////////////////////////////
            //finding credit AND Debit On this Date wrt cash and contra

            $intcas13=0;
            $panintcas13=0;
            $miscas13=0;
            $depob=0;
            $depintob=0;
            $deppanob=0;
            $depmisob=0;

            $sql8="select sum(intpaid),sum(panintpaid),sum(misc) from deposit_loan_tran where  casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
            and typofloa='".$r1[0]."' and bracod='".$_GET['bracod']."'";
            $result8=mysqli_query($con,$sql8);
                $r8=mysqli_fetch_array($result8);
            if(!$r8[0]==null)
                $intcas13=$r8[0];
            if(!$r8[1]==null)
                $panintcas13=$r8[1];
            if(!$r8[2]==null)
                $miscas13=$r8[2];

            //Calculating Old balance
            $depintob=$intcas13;
            $deppanob=$panintcas13;
            $depmisob=$miscas13;
            $deploa = 0;
            //Inserting Data into profitloss table
            //$heanam=$loaeng11." Loan Interest Amount";
            // $heanamkan=$kan." ".$kannam[6];

            $heanam=$loaeng11." ".$engnam[6];
            $depintcb = $depintob + $loaint - $deploa;
            insert($heanam,0,$depintob,$loaint,$deploa,$depintcb); 
           
            
            //Inserting Data into profitloss table
            //$heanam=$loaeng11." Loan Panel Interest Amount";
            // $heanamkan=$kan." ".$kannam[8];

            $heanam=$loaeng11." ".$engnam[8];
            $depintcb = $deppanob + $loapanint - $deploa;
            insert($heanam,0,$deppanob,$loapanint,$deploa,$depintcb); 
        
            //Inserting Data into profitloss table
            //$heanam=$loaeng11." Loan Miscellaneous";
            // $heanamkan=$kan." ".$kannam[2];
            $heanam=$loaeng11." ".$engnam[2];
            $depintcb = $depmisob + $loamis - $deploa;
            insert($heanam,0,$depmisob,$loamis,$deploa,$depintcb); 

		}//End of Name while
	}//end of if


    ////////////////////////////////17.Bank Transaction///////////////////////////
	$head="Bank transaction";
	$sql1="select bannameng from banktransaction group by bannameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{ 
			$heaeng44=$r1[0];
			//fetching Other Transaction head Kannada Name
			$sql77="select bannamkan from createbankmaster where bannameng='".$heaeng44."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$heakan44=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$heakan44=$r77[0]; //Head Kannada Name
			}
			$sql2="select acctypeng,accnameng from createbankaccountname  where bannameng='".$heaeng44."' order by acctypeng";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            if($row2>0)
            {
                while($r2=mysqli_fetch_array($res2))
                {
                    //finding ob
                    $crecash44=0;
                    $sql8="select sum(cre)-sum(deb) from banktransaction where casdat<'".$_GET['dat']."' and bannameng='".$heaeng44."' and bracod='".$_GET['bracod']."'
                    and acctypeng='".$r2[0]."' and accnameng = '".$r2[1]."'";
                    $result8=mysqli_query($con,$sql8);
                    $r8=mysqli_fetch_array($result8);
                    if(!$r8[0]==null)
                        $crecash44=$r8[0];

                    $headname =$heaeng44." ".$r2[0];
                    $bankob = $crecash44;

                
                    $sql29="select sum(cre),sum(deb) from banktransaction where bracod='".$_GET['bracod']."' and casdat between '".$_GET['dat']."' and '".$_GET['enddat']."'  and bannameng='".$heaeng44."' and acctypeng='".$r2[0]."' and accnameng = '".$r2[1]."'";
                    $res29=mysqli_query($con,$sql29);
                    $othcre2=0;
                    $othdeb2=0;
                    $r29=mysqli_fetch_array($res29);
                    if(!$r29[0]==null)
                        $othcre2=$r29[0];
                    if(!$r29[1]==null)
                        $othdeb2=$r29[1];
                   

                    $bankcb=$bankob+$othcre2-$othdeb2;
                    insert($headname,0,$bankob,$othcre2,$othdeb2,$bankcb);
                }
            }
		}//End of Name while
	}//end of if

	///////////////////////////////18.Other Transaction///////////////////////////
	$head="Other transaction";
	$sql1="select heanameng from otherstransaction where bracod='".$_GET['bracod']."' group by heanameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{ 
			$heaeng44=$r1[0];
			//finding credit AND Debit On this Date wrt cash and contra
			$sql2="select selheanameng,subnameng,subnamkan,bracod from createothersubhead where bracod='".$_GET['bracod']."' and selheanameng='".$r1[0]."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            if($row2>0)
            {
                while($r2=mysqli_fetch_array($res2))
                {
                    $othob=0;
                    //finding credit AND Debit On this Date wrt cash and contra
                    $sql8="select sum(cre)-sum(deb) from otherstransaction where casdat<'".$_GET['dat']."' and  bracod='".$_GET['bracod']."' and subnameng='".$r2[1]."' and heanameng='".$r1[0]."'";
                    $result8=mysqli_query($con,$sql8);
                    $r8=mysqli_fetch_array($result8);
                    if(!$r8[0]==null)
                        $othob=$r8[0];
                    $headname=$heaeng44." ".$r2[1];
                    $otherob=$othob;
                    $y=0;
                    $totcre2=0;
                    $totdr=0;
                    $totcr=0;

                    $sql29="select sum(cre),sum(deb) from otherstransaction where bracod='".$_GET['bracod']."' and subnameng='".$r2[1]."'
                    and casdat between '".$_GET['dat']."' and '".$_GET['enddat']."' and heanameng='".$r1[0]."'";
                    $res29=mysqli_query($con,$sql29);
                    $r29=mysqli_fetch_array($res29);
                    $othcre2=0;
                    $othdeb2=0;
                    if(!$r29[0]==null)
                        $othcre2=$r29[0];
                    if(!$r29[1]==null)
                        $othdeb2=$r29[1];

                    $othercb=$otherob+$othcre2-$othdeb2;
                    insert($headname,0,$otherob,$othcre2,$othdeb2,$othercb);
            
                }
            }
			
		}//End of Share Name while
	}//end of if


    ////////////////////////////////////19.Income And Expanse///////////////////////////
	$head="Income And Expanse";
	$sql1="select heanameng from incomeexpense where bracod='".$_GET['bracod']."' group by heanameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  
			$heaeng55=$r1[0];
			$sql2="select heanameng,incexpsubnameng,incexpsubnamkan,bracod from incomeexpensesubhead where bracod='".$_GET['bracod']."' and heanameng='".$r1[0]."'";
            $res2=mysqli_query($con,$sql2);
            $row2=mysqli_num_rows($res2);
            if($row2>0)
            {
                while($r2=mysqli_fetch_array($res2))
                {
                    //finding ob
                    $crecash55=0;
                    $sql8="select sum(incom)-sum(expence) from incomeexpense where casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and heanameng='".$r1[0]."' and subnameng='".$r2[1]."' and 
                    bracod='".$_GET['bracod']."'";
                    $result8=mysqli_query($con,$sql8);
                    $r8=mysqli_fetch_array($result8);
                    if(!$r8[0]==null)
                        $crecash55=$r8[0];
                    $headname=$r2[0];
                    $subheadname=$r2[0]."/".$r2[1];
                    $incexpob=$crecash55;

                    $sql31="select sum(incom),sum(expence) from incomeexpense where bracod='".$_GET['bracod']."' and casdat between '".$_GET['dat']."' and '".$_GET['enddat']."' and heanameng='".$r1[0]."' and subnameng='".$r2[1]."'";
                    $res31=mysqli_query($con,$sql31);
                    $inccre7=0;
                    $incdeb7=0;

                    $r31=mysqli_fetch_array($res31);
                    if(!$r31[0]==null)
                        $inccre7=$r31[0];
                    if(!$r31[1]==null)
                        $incdeb7=$r31[1];

                    $incexpcb= $incexpob+$inccre7-$incdeb7;
                    insert($subheadname,0,$incexpob,$inccre7,$incdeb7,$incexpcb);

                }
            }				
		}//End of Name while
	}//end of if


    $sql="select * from trailbalancesheet ";
    $result=mysqli_query($con,$sql);
    $row=mysqli_num_rows($result);
    if($row>0)
        echo "inserted";
    else
    {
        $error=mysqli_error($con);
        echo $error;
    }		






?>