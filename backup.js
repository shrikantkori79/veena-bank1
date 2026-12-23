function backup()
{
	var xmlhttp=newobject();
	if(xmlhttp)
	{ 
		 xmlhttp.open("GET","checkdayclose1.php?",false);
		 xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText)
				var data=xmlhttp.responseText.split("||");
				if(data[0]==1)
				{
					var msg=confirm("Some Vouchers are remaining to pass.\n Still You Wanted to Logout.");
					if(msg)
						takebackup(); //taking a backup
				}
				else
					takebackup(); //taking a backup
			}
		}
		xmlhttp.send(null);
	}
}
function takebackup()
{
	///////////////////////////////////////////////////////////////////////	
	var xmlhttp=newobject();	
						var msg=confirm("Do You Want Backup?");
						if(msg)
						{
							alert("Backup is Successeful");
							if(xmlhttp)
							{ 
								 xmlhttp.open("GET","databasebackup.php?",false);
								 xmlhttp.onreadystatechange=function()
								{
									if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
									{
										 if(xmlhttp.responseText)
										 {
											//alert("Backup is Successeful");
											window.open("index.php","_parent");
										 }
										//logout();
									}	
								}
								xmlhttp.send(null);
							}
						}
						else
						{
							alert("You have Cancled");
							//window.open("index.php","_parent");
							//logout();
						}
						//window.open("index.php","_parent");
						
					///////////////////////////////////////////////////////////////////////	
}
function logout()
{
	var xmlhttp=newobject();
	var msg=confirm("Do You Want Logout?");
						if(msg)
						{
							alert("Logout Successefully");
							/*  if(xmlhttp)
							{ 
								 xmlhttp.open("GET","logout.php?",false);
								 xmlhttp.onreadystatechange=function()
								{
									if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
									{
										 if(xmlhttp.responseText==1)
											alert("Logout Successefully");
									}	
								}
								xmlhttp.send(null);
							} */
							window.open("index.php","_parent"); 
						}
						else
							alert("You have Cancled");
}