<?php
$crycon=odbc_connect("banco","","");
if(!$crycon)
{
	 die("Could not find database file.");
}	

//////////Crystal Report Without ODBC//////////////////////////////////////////////////////
//$crycon = new COM("ADODB.Connection") or die("Cannot start ADO"); 

// Microsoft Access connection string.
//$crycon->Open("Provider=Microsoft.Jet.OLEDB.4.0; Data Source=E:\Crystal_Databse\bank.mdb");

////////copy this php_com_dotnet.dll file to php folder of EXE folder/////////////////////
//extension=php_com_dotnet.dll

//////////////////////////////////////////////////////////////////
/* $database="E:\Crystal_Databse\bank.mdb";
try 
{
    $crycon = new PDO("odbc:Driver={Microsoft Access Driver (*.mdb)};DBq=$database;");    
    $crycon->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e)
{  
    echo $e->getMessage()."\n";
    exit;
} */
?>