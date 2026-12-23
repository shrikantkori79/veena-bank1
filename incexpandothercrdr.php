<?php 
    include 'connection.php';
    if(mysqli_connect_errno())
    {
        echo "Failed to connect to mysqli:".mysqli_connect_error();
    }

    // if($_GET["ref"] == 1){
    //     $head="Income And Expanse";
    // }else{
    //     $head="Other Transaction";
    // }
    
    $head="Other Transaction";
    $sql1 = "SELECT `heanameng`, `heanamkan` FROM `generalledger` WHERE head = '$head' group by subheanameng";
    $res1 = mysqli_query($con,$sql1);
    $rows1 = mysqli_num_rows($res1);
    if($res1){
        $a = 0;
        while($array1 = mysqli_fetch_array($res1)){
            $sql6 = "SELECT subheanameng,subheanamkan FROM `generalledger` WHERE head = '$head' and  heanameng = '$array1[0]' group by subheanameng";
            $res6 = mysqli_query($con,$sql6);
            $rows6 = mysqli_num_rows($res6);
            if($rows6 > 0){
                while ($array6 = mysqli_fetch_array($res6)) {
                    # code...
                    $sql2 = "SELECT `heanameng`,`dat`, `ob`, `cr`, `dr`, `cb`,`subheanameng` FROM `generalledger` WHERE 
                    heanameng = '$array1[0]' and subheanameng = '$array6[0]' group by subheanameng  order by idnum";
                    $res2 = mysqli_query($con,$sql2);
                    // echo $sql2;
                    $rows2 = mysqli_num_rows($res2);
                    if($res2){
                        while ($array2 = mysqli_fetch_array($res2)){
                            $rec[$a][0]=$array2[0];
                            $rec[$a][1]=$array2[1];
                            $rec[$a][2]=$array2[2];
                            $rec[$a][3]=$array2[3];
                            $rec[$a][4]=$array2[4];
                            $rec[$a][5]=$array2[5];
                            $rec[$a][6]=$array2[6];
                            $a++;
                        }
                    }
                }
            }
        }
    }

    // Fetching Dates
    $sql3="select dat from generalledger group by dat";
    $result3=mysqli_query($con,$sql3);
    $row3=mysqli_num_rows($result3);
    if($result3)
    {
        $d=0;
        while($r3=mysqli_fetch_array($result3))
        {				
            $dat[$d]=$r3[0];
            $d++;
        }						
    }

    //Fetching Head names
	$sql4="select heanameng,heanamkan from generalledger where head='".$head."' group by heanameng order by idnum";
	$result4=mysqli_query($con,$sql4);
	$row4=mysqli_num_rows($result4);
	if($result4)
	{
        $c=0;
		while($r4=mysqli_fetch_array($result4))
		{				
            //Fetching Head names
            $sql5="select subheanameng,subheanamkan from generalledger where head='".$head."' and heanameng = '$r4[0]' group by subheanameng order by idnum";
            $result5=mysqli_query($con,$sql5);
            $row5=mysqli_num_rows($result5);
            if($result5)
            {
                
                while($r5=mysqli_fetch_array($result5))
                {				
                    $subheanam[$c]=$r5[0];
                    $subheanamkan[$c]=$r5[1];
                    $c++;
                }						
            }
		}						
	}

	//Fetching Head names
	$sql4="select heanameng,heanamkan from generalledger where head='".$head."' group by heanameng order by idnum";
	$result4=mysqli_query($con,$sql4);
	$row4=mysqli_num_rows($result4);
	if($result4)
	{
		$b=0;
		while($r4=mysqli_fetch_array($result4))
		{				
			$heanam[$b]=$r4[0];
			$heanamkan[$b]=$r4[1];
			$b++;
		}						
	}


    $rec1=json_encode($rec);
    echo $rec1;
    echo "||"; 
    $dat1=json_encode($dat);
    echo $dat1;
    echo "||"; 
    $heanam1=json_encode($heanam);
    echo $heanam1;
    echo "||";
    echo json_encode($heanamkan);
    echo "||";
    $subheanameng1=json_encode($subheanam);
    echo $subheanameng1;
    echo "||";
    echo json_encode($subheanamkan);
    echo "||";

