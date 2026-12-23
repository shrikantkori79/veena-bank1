<?php
include 'connection.php';
  //exec("C:\wamp\bin\mysql\mysql5.6.12\bin\bk.bat");
  //exec("start /B C:\wamp\bin\mysql\mysql5.6.12\bin\bk.bat");
  //system("C:\Windows\System32\cmd.exe /c START C:\wamp\bin\mysql\mysql5.6.12\bin\bk.bat");
  //exec('C:\Windows\System32\cmd.exe /c START C:\wamp\bin\mysql\mysql5.6.12\bin\bk.bat');
   date_default_timezone_set("Asia/Kolkata");
   $sql="select plaeng from place";
   $result=mysqli_query($con,$sql);
   $row=mysqli_num_rows($result);
   if($row>0)
   {
		$res1=mysqli_fetch_array($result);
		 $date=$res1[0]."_".date("Y_m_d")."_Time_".date("h_i_sa");
   }
   else
		$date=date("Y_m_d")."_Time_".date("h_i_sa");
	exec('E:\wamp\bin\mysql\mysql'.$mysqlversion.'\bin\mysqldump.exe --add-drop-database --databases  -uroot bankdb > E:\BANK_DATABASE_BACKUP\Backup_From_Software\Bank_'.$date.'.sql');
  //exec('E:\wamp\bin\mysql\mysql5.6.17\bin\mysqldump.exe --add-drop-database --databases  -uroot bankdb > E:\BANK_DATABASE_BACKUP\Backup_From_Software\Bankdb_'.$date.'.sql');
  ?>