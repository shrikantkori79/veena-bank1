<?php
include 'connection.php';
  //exec("C:\wamp\bin\mysql\mysql5.6.12\bin\bk.bat");
  //exec("start /B C:\wamp\bin\mysql\mysql5.6.12\bin\bk.bat");
  //system("C:\Windows\System32\cmd.exe /c START C:\wamp\bin\mysql\mysql5.6.12\bin\bk.bat");
  //exec('C:\Windows\System32\cmd.exe /c START C:\wamp\bin\mysql\mysql5.6.12\bin\bk.bat');
   date_default_timezone_set("Asia/Kolkata");
  $date=date("Y_m_d")."_Time_".date("h_i_sa");
  //exec('E:\wamp\bin\mysql\mysql5.6.12\bin\mysqldump.exe --add-drop-database --databases  -uadmin -padmin bankdb > E:\BANK_DATABASE_BACKUP\AUTO_BACKUP\Bankdb_'.$date.'.sql');
  exec('E:\wamp\bin\mysql\mysql'.$mysqlversion.'\bin\mysqldump.exe --add-drop-database --databases  -uroot bankdb > E:\BANK_DATABASE_BACKUP\AUTO_BACKUP\Bankdb_'.$date.'.sql');
?>