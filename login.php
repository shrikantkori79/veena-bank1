<html>
  <head>
   <link rel="stylesheet" type="text/css" href="style.css"/>
  </head>

<body bgcolor>
<form name="form1"/><center><br><br><br>
<table border="2" cellpadding="2" cellspacing="2">

<tr>
<td>Login Date:</td>
<td><input type="date" name="logdat"></td>
<td><center>PHOTO</center></td>
</tr>

<tr>
<td>Branch Code:</td>
<td><select name="dropdown" >
</select>
<input type="text" name="branam" size="10" height="30"/></td>
<td rowspan=""><center><img src="" id="pics" height="50"><br><br>
	<input type="file" id="exampleInputFile" name="exampleInputFile"
	    onchange="readurl(this);" required /></center>
</td>
</tr>

<tr>
<td>User Name:</td>
<td><select name="dropdown">
</select></td>
<td rowspan="2"><center><input type="button" name="crenewuse" value="Create New User"/></td></center>
</tr>

<tr>
<td>Password:</td>
<td><input type="text" name="pas"></td>
</tr>

<tr>
<td colspan="3"><center><input type="submit" name="log" value="Login"/>
<input type="button" name="can" value="Cancel"/>
</center>
</td>
</tr>
</table>
</center>
</form>
</body>
</html>