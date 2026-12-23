<?php
include 'inv_connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
////////////////////////////3.CALCULATING STOCK AMOUNT///////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////GENERATING TABLE///////////////////////////////////////////////
////////////////////DELETING SALE_Report/////////////////////
		$sql4="delete from cusdea_report";
		$result4=mysqli_query($con,$sql4);
		$ret=0;
		$purret=0;
		//$frodat=$_GET['frodat'];
		$frodat='1986-01-01';
		$candat="1986-01-01";  //Cancel date
		$retdat="1986-01-01";  //Return date
			////////1.Invoice Purchase//////////////////////////////////////////////////////////////
			$sql4="select * from invoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$frodat."'
			and dat<='".$todat."' and (retdat>'".$todat."' or retdat='".$retdat."') and salret='".$purret."' 
			order by dat,idno";
			$result4=mysqli_query($con,$sql4);
			while($r4=mysqli_fetch_array($result4))
			{
				$puridno="1_".$r4['puridno'];
				$sql="insert into cusdea_report(dat,bilnum,name,itegro,itecod,batnum,qua,uninam,rat,amt,tottax,badagi,
				transport,hamali,disamt,traby,incorexc,pursalidno,prefix,roupre,rouval,cr,dr,type,expdat) values('".$r4['dat']."',
				'".$r4['bilnum']."','".$r4['deanam']."','".$r4['itegro']."','".$r4['itecod']."','".$r4['batnum']."',
				'".$r4['qua']."','".$r4['uninam']."','".$r4['rat']."','".$r4['amt']."','".$r4['tottax']."','".$r4['badagi']."',
				'".$r4['transport']."','".$r4['hamali']."','".$r4['disamt']."','".$r4['traby']."',0,
				'".$puridno."',0,'".$r4['roupre']."','".$r4['rouval']."',0,0,1,'".$r4['expdat']."')";
				$result=mysqli_query($con,$sql);
				if($result)
					$y=1;	
			}
			
			////////2.Non-Invoice Purchase//////////////////////////////////////////////////////////////
			$sql4="select * from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$frodat."'
			and dat<='".$todat."' and (retdat>'".$todat."' or retdat='".$retdat."') and salret='".$purret."' 
			and (candat>'".$todat."' or candat='".$candat."') order by dat,idno";
			$result4=mysqli_query($con,$sql4);
			while($r4=mysqli_fetch_array($result4))
			{
				$puridno="3_".$r4['puridno'];
				$sql="insert into cusdea_report(dat,bilnum,name,itegro,itecod,batnum,qua,uninam,rat,amt,tottax,badagi,
				transport,hamali,disamt,traby,incorexc,pursalidno,prefix,roupre,rouval,cr,dr,type,expdat) values('".$r4['dat']."',
				'".$r4['bilnum']."','".$r4['deanam']."','".$r4['itegro']."','".$r4['itecod']."','".$r4['batnum']."',
				'".$r4['qua']."','".$r4['uninam']."','".$r4['rat']."','".$r4['amt']."','".$r4['tottax']."','".$r4['badagi']."',
				'".$r4['transport']."','".$r4['hamali']."','".$r4['disamt']."','".$r4['traby']."',0,
				'".$puridno."',0,'".$r4['roupre']."','".$r4['rouval']."',0,0,3,'".$r4['expdat']."')";
				$result=mysqli_query($con,$sql);
				if($result)
					$y=1;	
			}
		
			////////2.Sales//////////////////////////////////////////////////////////////
			$sql4="select * from sales where bracod='".$_GET['bracod']."' and dat>='".$frodat."'
			and dat<='".$todat."' and (retdat>'".$todat."' or retdat='".$retdat."') and purret='".$purret."' 
			order by dat,idno";
			$result4=mysqli_query($con,$sql4);
			while($r4=mysqli_fetch_array($result4))
			{
				$salidno="2_".$r4['salidno'];
				$sql="insert into cusdea_report(dat,bilnum,name,itegro,itecod,batnum,qua,uninam,rat,amt,tottax,badagi,
				transport,hamali,disamt,traby,incorexc,pursalidno,prefix,roupre,rouval,cr,dr,type) values('".$r4['dat']."',
				'".$r4['bilnum']."','".$r4['cusnam']."','".$r4['itegro']."','".$r4['itecod']."','".$r4['batnum']."',
				'".$r4['qua']."','".$r4['uninam']."','".$r4['rat']."','".$r4['amt']."','".$r4['tottax']."','".$r4['badagi']."',
				'".$r4['transport']."','".$r4['hamali']."','".$r4['disamt']."','".$r4['traby']."','".$r4['incorexc']."',
				'".$salidno."','".$r4['prefix']."','".$r4['roupre']."','".$r4['rouval']."',0,0,2)";
				$result=mysqli_query($con,$sql);
				if($result)
					$y=1;	
			}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$frodat='1986-01-01';
$newamt=0;
////////////////////////Fetching the batch yes or not////////////////////////////////////////
$sql="select batyesorno from salpur_master";
$result=mysqli_query($con,$sql);
$rec=mysqli_fetch_array($result);
if($rec[0]==1)     ///////////////BATCH-WISE//////////////////////////////////////////////
{
	$sql2="select itegro from cusdea_report group by itegro order by itegro";
	$result2=mysqli_query($con,$sql2);
	while($r2=mysqli_fetch_array($result2))
	{
		$profit=0;
		$loss=0;
		$sql6="select itecod from cusdea_report where itegro='".$r2[0]."' group by itecod order by itecod";
		$result6=mysqli_query($con,$sql6);
		while($r6=mysqli_fetch_array($result6))
		{
			$sql8="select batnum from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."' group by batnum order by batnum";
			$result8=mysqli_query($con,$sql8);
			while($r8=mysqli_fetch_array($result8))
			{
				$sql1="select itenam,uni,purrat,salrat from item_list where itecod='".$r6[0]."' and gronam='".$r2[0]."'";
				$result1=mysqli_query($con,$sql1);
				$r11=mysqli_fetch_array($result1);
				$iteuninam=$r11[1];  //Unit name       
				$itemname= $r11[0]; //Item Name
				//////////////Stock means Total quantity/////////////////////////////////
				//////////////////Finding New purchase quantity and sales Quantity/////////////////
				/////////////1.Purchase//////////////////////////////////////////////////
				$sql4="select uninam from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
				  and (type=1 or type=3) and dat>='".$frodat."' and dat<='".$todat."' and batnum='".$r8[0]."' group by uninam";
				$result4=mysqli_query($con,$sql4);
				$row4=mysqli_num_rows($result4);
				if($row4==0)
					$purtotqua=0;/////Zero stock
				else
				{
					$purtotqua=0;
					while($r4=mysqli_fetch_array($result4))
					{
						$sql3="select sum(qua) from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
							 and (type=1 or type=3) and uninam='".$r4[0]."' and dat>='".$frodat."' and batnum='".$r8[0]."'
							and dat<='".$todat."' ";
						$result3=mysqli_query($con,$sql3);
						$r3=mysqli_fetch_array($result3);
						
						if($iteuninam==$r4[0])
							$purtotqua=$purtotqua+$r3[0];
						else
						{			
							$sql45="select val from unit_list where comuni='".$r4[0]."' and simuni='".$iteuninam."'";
							$result45=mysqli_query($con,$sql45);
							$row45=mysqli_num_rows($result45);
							if($row45!=0)
							{
								$r45=mysqli_fetch_array($result45);
								$qua=$r3[0]/$r45[0];
							}
							else if($row45==0)
							{
								$sql455="select val from unit_list where comuni='".$iteuninam."' and simuni='".$r4[0]."'";
								$result455=mysqli_query($con,$sql455);
								$row455=mysqli_num_rows($result455);
								if($row455!=0)
								{
									$r455=mysqli_fetch_array($result455);
									$qua=$r3[0]*$r455[0];
								}
							}
							$purtotqua=$purtotqua+$qua;
						}	
					}/////////////End of While/////////////////////
				}
				///////2.sales/////////////////////////////////////////////////////////////////////
				 $sql23="select uninam from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
				 and type=2 and dat>='".$frodat."' and dat<='".$todat."' and batnum='".$r8[0]."' group by uninam";
				$result23=mysqli_query($con,$sql23);
				$row23=mysqli_num_rows($result23);
				if($row23==0)
					$saltotqua=0;/////Zero stock
				else
				{
					$saltotqua=0;
					while($r23=mysqli_fetch_array($result23))
					{
						$sql3="select sum(qua) from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
							 and type=2 and uninam='".$r23[0]."' and dat>='".$frodat."' and batnum='".$r8[0]."'
							and dat<='".$todat."'";
						$result3=mysqli_query($con,$sql3);
						$r3=mysqli_fetch_array($result3);
						
						if($iteuninam==$r23[0])
							$saltotqua=$saltotqua+$r3[0];
						else
						{			
							$sql4="select val from unit_list where comuni='".$r23[0]."' and simuni='".$iteuninam."'";
							$result4=mysqli_query($con,$sql4);
							$row4=mysqli_num_rows($result4);
							if($row4!=0)
							{
								$r4=mysqli_fetch_array($result4);
								$qua=$r3[0]/$r4[0];
							}
							else if($row4==0)
							{
								$sql4="select val from unit_list where comuni='".$iteuninam."' and simuni='".$r23[0]."'";
								$result4=mysqli_query($con,$sql4);
								$row4=mysqli_num_rows($result4);
								if($row4!=0)
								{
									$r4=mysqli_fetch_array($result4);
									$qua=$r3[0]*$r4[0];
								}
							}
							$saltotqua=$saltotqua+$qua;
						}
					}
				}
				///////////////////////////////////////////////////////////
				$netqua=0; 
				$netqua=$purtotqua-$saltotqua;
				//////////////////finding NEW Purcahse Rate////////////////////
				$sql9=" SELECT MAX( dat ) FROM  cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
							 and type=1 and dat<='".$todat."' and batnum='".$r8[0]."' ";
				$result9=mysqli_query($con,$sql9);
				$r9=mysqli_fetch_array($result9);
				$purrat=0;
				if($r9[0]!=null)
				{
					$sql10="select max(idno) from cusdea_report WHERE  dat='".$r9[0]."' and itegro='".$r2[0]."' and 
					itecod='".$r6[0]."'  and type=1 and batnum='".$r8[0]."' ";
					$result10=mysqli_query($con,$sql10);
					$r10=mysqli_fetch_array($result10);

					$sql11="select uninam,rat from cusdea_report WHERE idno='".$r10[0]."' and itegro='".$r2[0]."' and 
					itecod='".$r6[0]."'  and type=1 and dat='".$r9[0]."' and batnum='".$r8[0]."'";
					$result11=mysqli_query($con,$sql11);
					$r11=mysqli_fetch_array($result11);
					
					if($iteuninam==$r11[0])
						$purrat=$r11[1];
					else
					{			
						$sql4="select val from unit_list where comuni='".$r11[0]."' and simuni='".$iteuninam."'";
						$result4=mysqli_query($con,$sql4);
						$row4=mysqli_num_rows($result4);
						if($row4!=0)
						{
							$r4=mysqli_fetch_array($result4);
							$purrat=$r11[1]*$r4[0];
						}
						else if($row4==0)
						{
							$sql4="select val from unit_list where comuni='".$iteuninam."' and simuni='".$r11[0]."'";
							$result4=mysqli_query($con,$sql4);
							$row4=mysqli_num_rows($result4);
							if($row4!=0)
							{
								$r4=mysqli_fetch_array($result4);
								$purrat=$r11[1]/$r4[0];
							}
						}
					}
					
				}
	//////////If not invoice rate than take non-invoice rate
				if($r9[0]==null)
				{
					$sql9=" SELECT MAX( dat ) FROM  cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
							and  type=3 and dat<='".$todat."' and batnum='".$r8[0]."'";
						$result9=mysqli_query($con,$sql9);
						$r9=mysqli_fetch_array($result9);
						
						$sql10="select max(idno) from cusdea_report WHERE  dat='".$r9[0]."' and itegro='".$r2[0]."' and 
					itecod='".$r6[0]."' and type=3 and batnum='".$r8[0]."'";
					$result10=mysqli_query($con,$sql10);
					$r10=mysqli_fetch_array($result10);

					$sql11="select uninam,rat from cusdea_report WHERE idno='".$r10[0]."' and itegro='".$r2[0]."' and 
					itecod='".$r6[0]."' and type=3 and dat='".$r9[0]."' and batnum='".$r8[0]."'";
					$result11=mysqli_query($con,$sql11);
					$r11=mysqli_fetch_array($result11);
					
					if($iteuninam==$r11[0])
						$purrat=$r11[1];
					else
					{			
						$sql4="select val from unit_list where comuni='".$r11[0]."' and simuni='".$iteuninam."'";
						$result4=mysqli_query($con,$sql4);
						$row4=mysqli_num_rows($result4);
						if($row4!=0)
						{
							$r4=mysqli_fetch_array($result4);
							$purrat=$r11[1]*$r4[0];
						}
						else if($row4==0)
						{
							$sql4="select val from unit_list where comuni='".$iteuninam."' and simuni='".$r11[0]."'";
							$result4=mysqli_query($con,$sql4);
							$row4=mysqli_num_rows($result4);
							if($row4!=0)
							{
								$r4=mysqli_fetch_array($result4);
								$purrat=$r11[1]/$r4[0];
							}
						}
					}
				}			
				$newamt=$newamt+($netqua*$purrat);	
			}////////////End of Batch loop/////////////////			
		}///////////////////end of item loop ///////////////////////////
	}////////////////////end of item group loop////////////////////////////
}
else
{
	$sql2="select itegro from cusdea_report group by itegro order by itegro";
	$result2=mysqli_query($con,$sql2);
	while($r2=mysqli_fetch_array($result2))
	{
		$profit=0;
		$loss=0;
		$sql6="select itecod from cusdea_report where itegro='".$r2[0]."' group by itecod order by itecod";
		$result6=mysqli_query($con,$sql6);
		while($r6=mysqli_fetch_array($result6))
		{
				$sql1="select itenam,uni,purrat,salrat from item_list where itecod='".$r6[0]."' and gronam='".$r2[0]."'";
				$result1=mysqli_query($con,$sql1);
				$r11=mysqli_fetch_array($result1);
				$iteuninam=$r11[1];  //Unit name       
				$itemname= $r11[0]; //Item Name
				//////////////Stock means Total quantity/////////////////////////////////
				//////////////////Finding New purchase quantity and sales Quantity/////////////////
				/////////////1.Purchase//////////////////////////////////////////////////
				$sql4="select uninam from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
				  and (type=1 or type=3) and dat>='".$frodat."' and dat<='".$todat."' group by uninam";
				$result4=mysqli_query($con,$sql4);
				$row4=mysqli_num_rows($result4);
				if($row4==0)
					$purtotqua=0;/////Zero stock
				else
				{
					$purtotqua=0;
					while($r4=mysqli_fetch_array($result4))
					{
						$sql3="select sum(qua) from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
							 and (type=1 or type=3) and uninam='".$r4[0]."' and dat>='".$frodat."'
							and dat<='".$todat."' ";
						
						$result3=mysqli_query($con,$sql3);
						$r3=mysqli_fetch_array($result3);
						//echo $iteuninam."==".$r4[0]."+++++++";
						if($iteuninam==$r4[0])
							$purtotqua=$purtotqua+$r3[0];
						else
						{			
							$sql45="select val from unit_list where comuni='".$r4[0]."' and simuni='".$iteuninam."'";
							$result45=mysqli_query($con,$sql45);
							$row45=mysqli_num_rows($result45);
							if($row45!=0)
							{
								$r45=mysqli_fetch_array($result45);
								$qua=$r3[0]/$r45[0];
							}
							else if($row45==0)
							{
								$sql455="select val from unit_list where comuni='".$iteuninam."' and simuni='".$r4[0]."'";
								$result455=mysqli_query($con,$sql455);
								$row455=mysqli_num_rows($result455);
								if($row455!=0)
								{
									$r455=mysqli_fetch_array($result455);
									$qua=$r3[0]*$r455[0];
								}
							}
							//echo $qua."||";
							$purtotqua=$purtotqua+$qua;
						}	
					}/////////////End of While/////////////////////
				}
				///////2.sales/////////////////////////////////////////////////////////////////////
				 $sql23="select uninam from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
				 and type=2 and dat>='".$frodat."' and dat<='".$todat."' group by uninam";
				$result23=mysqli_query($con,$sql23);
				$row23=mysqli_num_rows($result23);
				if($row23==0)
					$saltotqua=0;/////Zero stock
				else
				{
					$saltotqua=0;
					while($r23=mysqli_fetch_array($result23))
					{
						$sql3="select sum(qua) from cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
							 and type=2 and uninam='".$r23[0]."' and dat>='".$frodat."'
							and dat<='".$todat."'";
						$result3=mysqli_query($con,$sql3);
						$r3=mysqli_fetch_array($result3);
						
						if($iteuninam==$r23[0])
							$saltotqua=$saltotqua+$r3[0];
						else
						{			
							$sql4="select val from unit_list where comuni='".$r23[0]."' and simuni='".$iteuninam."'";
							$result4=mysqli_query($con,$sql4);
							$row4=mysqli_num_rows($result4);
							if($row4!=0)
							{
								$r4=mysqli_fetch_array($result4);
								$qua=$r3[0]/$r4[0];
							}
							else if($row4==0)
							{
								$sql4="select val from unit_list where comuni='".$iteuninam."' and simuni='".$r23[0]."'";
								$result4=mysqli_query($con,$sql4);
								$row4=mysqli_num_rows($result4);
								if($row4!=0)
								{
									$r4=mysqli_fetch_array($result4);
									$qua=$r3[0]*$r4[0];
								}
							}
							$saltotqua=$saltotqua+$qua;
						}
					}
				}
				///////////////////////////////////////////////////////////
				$netqua=0; 
				$netqua=$purtotqua-$saltotqua;
				//////////////////finding NEW Purcahse Rate////////////////////
				$sql9=" SELECT MAX( dat ) FROM  cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
							 and type=1 and dat<='".$todat."'";
				$result9=mysqli_query($con,$sql9);
				$r9=mysqli_fetch_array($result9);
				$purrat=0;
				if($r9[0]!=null)
				{
					$sql10="select max(idno) from cusdea_report WHERE  dat='".$r9[0]."' and itegro='".$r2[0]."' and 
					itecod='".$r6[0]."'  and type=1";
					$result10=mysqli_query($con,$sql10);
					$r10=mysqli_fetch_array($result10);

					$sql11="select uninam,rat from cusdea_report WHERE idno='".$r10[0]."' and itegro='".$r2[0]."' and 
					itecod='".$r6[0]."'  and type=1 and dat='".$r9[0]."'";
					$result11=mysqli_query($con,$sql11);
					$r11=mysqli_fetch_array($result11);
					
					if($iteuninam==$r11[0])
						$purrat=$r11[1];
					else
					{			
						$sql4="select val from unit_list where comuni='".$r11[0]."' and simuni='".$iteuninam."'";
						$result4=mysqli_query($con,$sql4);
						$row4=mysqli_num_rows($result4);
						if($row4!=0)
						{
							$r4=mysqli_fetch_array($result4);
							$purrat=$r11[1]*$r4[0];
						}
						else if($row4==0)
						{
							$sql4="select val from unit_list where comuni='".$iteuninam."' and simuni='".$r11[0]."'";
							$result4=mysqli_query($con,$sql4);
							$row4=mysqli_num_rows($result4);
							if($row4!=0)
							{
								$r4=mysqli_fetch_array($result4);
								$purrat=$r11[1]/$r4[0];
							}
						}
					}
					
				}
	//////////If not invoice rate than take non-invoice rate
				if($r9[0]==null)
				{
					$sql9=" SELECT MAX( dat ) FROM  cusdea_report where itegro='".$r2[0]."' and itecod='".$r6[0]."'
							and  type=3 and dat<='".$todat."'";
						$result9=mysqli_query($con,$sql9);
						$r9=mysqli_fetch_array($result9);
						
						$sql10="select max(idno) from cusdea_report WHERE  dat='".$r9[0]."' and itegro='".$r2[0]."' and 
					itecod='".$r6[0]."' and type=3";
					$result10=mysqli_query($con,$sql10);
					$r10=mysqli_fetch_array($result10);

					$sql11="select uninam,rat from cusdea_report WHERE idno='".$r10[0]."' and itegro='".$r2[0]."' and 
					itecod='".$r6[0]."' and type=3 and dat='".$r9[0]."'";
					$result11=mysqli_query($con,$sql11);
					$r11=mysqli_fetch_array($result11);
					
					if($iteuninam==$r11[0])
						$purrat=$r11[1];
					else
					{			
						$sql4="select val from unit_list where comuni='".$r11[0]."' and simuni='".$iteuninam."'";
						$result4=mysqli_query($con,$sql4);
						$row4=mysqli_num_rows($result4);
						if($row4!=0)
						{
							$r4=mysqli_fetch_array($result4);
							$purrat=$r11[1]*$r4[0];
						}
						else if($row4==0)
						{
							$sql4="select val from unit_list where comuni='".$iteuninam."' and simuni='".$r11[0]."'";
							$result4=mysqli_query($con,$sql4);
							$row4=mysqli_num_rows($result4);
							if($row4!=0)
							{
								$r4=mysqli_fetch_array($result4);
								$purrat=$r11[1]/$r4[0];
							}
						}
					}
				}			
				$newamt=$newamt+($netqua*$purrat);			
		}///////////////////end of item loop ///////////////////////////
	}////////////////////end of item group loop////////////////////////////
}
//mysqli_close($con);
$cb=$newamt;
?>