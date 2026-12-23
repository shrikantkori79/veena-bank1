<?php 

    include 'connection.php';
	$sql="select * from trailbalancesheet where (credit<>0 or debit<>0)";
	$result=mysqli_query($con,$sql);
	$row = mysqli_num_rows($result);
    $fie=mysqli_num_fields($result);
    $tn=array(array($fie));
	if($row > 0){
        $x=0;
        while ($array = mysqli_fetch_array($result)) {
            for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $array[$j];	
			}
            $x=$x+1;
        }
        $tn1=json_encode($tn);
        echo $tn1;
        echo "||";	
    }
    else
    {
        echo "incorrect";
    }


?>