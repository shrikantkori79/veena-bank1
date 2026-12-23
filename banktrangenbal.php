<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

    if(!($_GET['bracod']==-1))
    {
        /////////////////////////Fetching Cashinhand Title///////////////////////////////////
        $sql="select heanameng,heanamkan from masterhead where idno=4";
        $result=mysqli_query($con,$sql);
        $rec1=mysqli_fetch_array($result);
        $cashinhandhead=$rec1[0];
        $cashinhandheadkan=$rec1[1];
                            
        $cash=0;
        $cashinhand=0;
        //fetching the cash in hand(OPENING BALANCE) 
        $sql6="select max(date) from cashinhand where bracod='".$_GET['bracod']."'";
        $result6=mysqli_query($con,$sql6);
        $r6=mysqli_fetch_array($result6);
        if(!$r6[0]==null)
        {
            if($_GET['dat']==$r6[0])
            {
                $sql7="select cash from cashinhand where bracod='".$_GET['bracod']."' 
                and date='".$r6[0]."'";
                $result7=mysqli_query($con,$sql7);
                $r7=mysqli_fetch_array($result7);
                $cashinhand=$r7[0];
            }
            else if($_GET['dat']<$r6[0])
                $cashinhand=0;
            else if($_GET['dat']>$r6[0])
            {
                $sql7="select cash from cashinhand where bracod='".$_GET['bracod']."' 
                and date='".$r6[0]."'";
                $result7=mysqli_query($con,$sql7);
                $r7=mysqli_fetch_array($result7);
                $cash=$r7[0];
                $sql33="select sum(credit),sum(debit) from openingbalance";
                $result33=mysqli_query($con,$sql33);
                $row33=mysqli_num_rows($result33);
                $credit=0;
                $debit=0;
                if($result33)
                {
                    if($row33>0)
                    {
                        $r33=mysqli_fetch_array($result33);
                    if(!$r33[0]==null)
                        $credit=$r33[0];
                    if(!$r33[1]==null)
                        $debit=$r33[1];
                    }
                }
                $cashinhand=($cash+$credit)-$debit; 
            }
        }
        else
        {
            $sql33="select sum(credit),sum(debit) from openingbalance";
            $result33=mysqli_query($con,$sql33);
            $row33=mysqli_num_rows($result33);
            $credit=0;
            $debit=0;
            if($result33)
            {
                if($row33>0)
                {
                    $r33=mysqli_fetch_array($result33);
                if(!$r33[0]==null)
                    $credit=$r33[0];
                if(!$r33[1]==null)
                    $debit=$r33[1];
                }
            }
            $cashinhand=$credit-$debit; 
        }
        //Inserting Data into balancesheet table
        $ide="cashinhan";
        $sql8="delete from balancesheet where identity='".$ide."'";
        $result8=mysqli_query($con,$sql8);

        $sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
                values('".$cashinhandhead."','".$cashinhandhead."','".$cashinhandheadkan."',
                '".$cashinhand."','".$ide."','".$cashinhandheadkan."')";
        $result55=mysqli_query($con,$sql55);
        if(!$result55)
        {
            $error=mysqli_error($con);
            echo $error;
        } 
    }

    /////////////////////////////////////Displaying Data///////////////////////
	$sql5="select head,heanameng,ob,identity,heanamkan,heakan from otherbankbalance where
	ob<>0  order by idnum ";
	$result5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($result5);
	if($result5)
	{
		$a=0;
		while($r5=mysqli_fetch_array($result5))
		{				
            $rec[$a][0]=$r5[0]; 	//Head name
            $rec[$a][1]=$r5[1];		//Heanameng
            $rec[$a][2]=$r5[2];		//OB
            $rec[$a][3]=$r5[3];		//Identity
            $rec[$a][4]=$r5[4];		//Heanamkan
            $rec[$a][5]=$r5[5];		//Heakan
			$a++;
		}						
	}
	

	
	$sql5="select head,heakan from otherbankbalance group by head order by idnum ";
	$result5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($result5);
	if($result5)
	{
		$d=0;
		while($r5=mysqli_fetch_array($result5))
		{				
            $tabhead[$d]=$r5[0];
            $tabheadkan[$d]=$r5[1];
			$d++;
		}						
	}
	
    $rec1=json_encode($rec);
    echo $rec1;          //0.Record
    echo "||";
    echo (json_encode($tabhead));
    echo "||";           //1.Liabilities order head
    echo (json_encode($tabheadkan));
    echo "||";           //1.Liabilities order head
    mysqli_close($con);		
?>