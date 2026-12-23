<?php
$usenam = $_GET['usenam'];

include('connection.php'); // Ensure this connects to your DB

$password = "";

$stmt = $con->prepare("SELECT pas FROM userlogin WHERE lognam = ?");
$stmt->bind_param("s", $usenam);
$stmt->execute();
$stmt->bind_result($password);
$stmt->fetch();
$stmt->close();

echo $password;
?>
