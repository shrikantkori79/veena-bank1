<?php
	include 'session.php';
	include 'connection.php';
	if(!$con)
	{
		echo"Failed to connect the mysql:".mysqli_error();
	}
	else
	{
		if((!empty($_POST["loanamlis"])) && ($_POST["sta"]==1) )
		{
			$clodat="1986-01-01";
			//////////Checking Loan No already Created or not//////////////////////////////
			$sql1="select loanum from installmentloan where bracod='".$_SESSION["branchcode"]."' and typofloa='".$_POST['loanamlis']."'
			and loanum='".$_POST['loanum']."'";
			$result1=mysqli_query($con,$sql1);
			$row=mysqli_num_rows($result1);
			if($row>0)
			{
				$sql2="select max(loanum) from installmentloan where typofloa='".$_POST['loanamlis']."'
					and bracod='".$_SESSION['branchcode']."'";
					$result2=mysqli_query($con,$sql2);
					$rec2=mysqli_fetch_array($result2);
					$loanum=$rec2[0]+1;
					echo "<script> alert('This Loan No is already created so Loan No Has Been Changed to $loanum')</script>";
				$_POST['loanum']=$rec2[0]+1;
			}
			///////////////////////////////////////////////////////////////////////////////////////////
			if(empty($_POST['day']))
				$_POST['day']=0;
			if(empty($_POST['noofgap']))
				$_POST['noofgap']=0;
			$sql3="insert into installmentloan(typofloa,loanum,loadat,cusid,sur1,sur2,sur3,dirnam,sanamo
			,instyp,clodat,noofins,insamo,bracod,noofgap)
			values('".$_POST['loanamlis']."','".$_POST['loanum']."','".$_POST['loadat']."',
			'".$_POST['cusid']."','".$_POST['sur1']."','".$_POST['sur2']."','".$_POST['sur3']."',
			'".$_POST['dirnam']."','".$_POST['sanamo']."','".$_POST['instyp']."','".$clodat."',
			'".$_POST['noofins']."','".$_POST['day']."','".$_SESSION["branchcode"]."','".$_POST['noofgap']."')";
			$result3=mysqli_query($con,$sql3);
			if($result3)
			{
				echo"<script>alert('Installment Loan Created Successfully')</script>";
				//echo "<script> window.location.href='loamas.php';</script>";
			}
			else
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			}
		}
	}
?>

<html>
<head>
	<script src="w3.js"></script>
	<script src="name_idfetch.js"></script>
	<script src="xmlobject.js"></script>
	<script src="directorverify.js"></script>
<script>
window.onload = function (e) {
    window.history.forward(0);
    document.form.loadat.focus();
    document.getElementById("day").style.display = "none";
    document.getElementById("intblo").style.display = "none";
    document.getElementById("table1").style.display = "none";
};
document.onkeydown = function (e) {
    if (e.ctrlKey && e.keyCode === 85) {
        return false;
    }
    if (e.keyCode === 27)
        //Escape
        window.open("empty.php", "blankpage");
};

function printcusnam(cusid) {
    document.form.cusnam.value = "";
    if (cusid) printname(cusid);
}

function printcusid(cusnam) {
    document.form.cusid.value = "";
    if (cusnam) printid(cusnam);
}
var xmlhttp = newobject();
var loanum;
var intper;

function printloanum(loanam) {
    document.form.loanum.value = "";
    document.form.intper.value = "";
    if (xmlhttp && loanam) {
        xmlhttp.open("GET", "loanumfetch.php?loanam=" + loanam, true);
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                var data = xmlhttp.responseText.split("||");
                document.form.loanum.value = data[0];
                document.form.intper.value = data[1];
                loanum = data[0];
                intper = data[1];
            }
        };
        xmlhttp.send(null);
        document.form.loanum.focus();
    }
    document.form.loanum.focus();
}

function checkloanum(lnum) {
    var typofloa = document.form.loanamlis.value;
    if (isNaN(document.form.loanum.value)) {
        alert("Alphabates are not allowed");
        if (loanum && typofloa) document.form.loanum.value = loanum;
        else document.form.loanum.value = "";
        document.form.loanum.focus();
    }
}

function verify(lnum) {
    var typofloa = document.form.loanamlis.value;
    if (xmlhttp && typofloa && lnum) {
        xmlhttp.open("GET", "insloanumverify.php?lnum=" + lnum + "&typofloa=" + typofloa, true);
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                if (xmlhttp.responseText == "match") {
                    alert("Loan Number Already Created");
                    document.form.loanum.value = loanum;
                    document.form.loanum.focus();
                }
            }
        };
        xmlhttp.send(null);
    }
}

function calculateinsamo() {
    //Clearing the Table Values
    var table1 = document.getElementById("table");
    var rowcount1 = table1.rows.length;
    var j = 1;
    for (var i = 1; i <= rowcount1 - 1; i++) {
        table1.deleteRow(j);
    }
    var table1 = document.getElementById("table1");
    var rowcount1 = table1.rows.length;
    var j = 1;
    for (var i = 1; i <= rowcount1 - 1; i++) {
        table1.deleteRow(j);
    }
    ///////////////////////////////////////////
    var sanamo = Number(document.form.sanamo.value);
    var noofins = Number(document.form.noofins.value);
    var instyp = Number(document.form.instyp.value);
    var noofgap = Number(document.form.noofgap.value);
    if (instyp == 2) {
        document.getElementById("day").style.display = "block";
        document.form.day.required = true;
    } else {
        document.getElementById("day").style.display = "none";
        document.form.day.required = false;
    }

    if (noofins) document.form.insamo.value = Math.round(sanamo / noofins);
    var insamo = Number(document.form.insamo.value);
    if (sanamo && instyp && noofins) {
        var loadat;
        var totday = 0;
        var totintamt = 0;
        var gratot = 0;
        for (var j = 1; j <= noofins + noofgap; j++) {
            var mydate = new Date(document.form.loadat.value);
            if (instyp == 2) {
                var date = mydate.getUTCDate();
                var day = document.form.day.value;
                mydate.setUTCDate(date + day * j);
            } else if (instyp == 0.5) {
                var date = mydate.getUTCDate();
                mydate.setUTCDate(date + 15 * j);
            } else {
                var date = mydate.getUTCDate();
                var month = mydate.getUTCMonth();
                var year = mydate.getUTCFullYear();
                //alert(date)
                //alert(month)
                //alert(year)
                if (instyp == 12) {
                    if (month == 1 && year % 4 == 0) {
                        var da = mydate.getUTCDate();
                        mydate.setUTCMonth(month + instyp * j);
                        var ye = mydate.getUTCFullYear();
                        //alert(da)
                        if (!(ye % 4 == 0) && da == 29) {
                            mydate.setUTCDate(da - 1);
                            mydate.setUTCMonth(1);
                        } else mydate.setUTCDate(da);
                    } else {
                        mydate.setUTCFullYear(year + j);
                    }
                } else {
                    var da1 = mydate.getUTCDate();
                    if (da1 == 31) {
                        mydate.setUTCDate(da1 - 3);
                        mydate.setUTCMonth(month + instyp * j);
                        var mon = mydate.getUTCMonth();
                        var yea = mydate.getUTCFullYear();
                        if (mon == 0) mydate.setUTCDate(31);
                        else if (mon == 1) {
                            if (yea % 4 == 0) mydate.setUTCDate(29);
                            else mydate.setUTCDate(28);
                        } else if (mon == 2) mydate.setUTCDate(31);
                        else if (mon == 3) mydate.setUTCDate(30);
                        else if (mon == 4) mydate.setUTCDate(31);
                        else if (mon == 5) mydate.setUTCDate(30);
                        else if (mon == 6) mydate.setUTCDate(31);
                        else if (mon == 7) mydate.setUTCDate(31);
                        else if (mon == 8) mydate.setUTCDate(30);
                        else if (mon == 9) mydate.setUTCDate(31);
                        else if (mon == 10) mydate.setUTCDate(30);
                        else if (mon == 11) mydate.setUTCDate(31);
                    } else if (da1 == 30 || da1 == 29) {
                        mydate.setUTCDate(da1 - 3);
                        mydate.setUTCMonth(month + instyp * j);
                        var mon = mydate.getUTCMonth();
                        if (mon == 1) {
                            var yea = mydate.getUTCFullYear();
                            if (yea % 4 == 0) var date1 = mydate.setUTCDate(29);
                            else var date1 = mydate.setUTCDate(28);
                        } else mydate.setUTCDate(da1);
                    } else mydate.setUTCMonth(month + instyp * j);
                }
            }
            var dd = mydate.getUTCDate();
            var mm = mydate.getUTCMonth() + 1;
            var yyyy = mydate.getUTCFullYear();
            if (dd < 10) dd = "0" + dd;
            if (mm < 10) mm = "0" + mm;
            var dt = dd + "/" + mm + "/" + yyyy;

            var table = document.getElementById("table");
            var rowcount = table.rows.length;
            var row = table.insertRow(rowcount);
            var cell1 = row.insertCell(0);
            cell1.innerHTML = j;
            var cell2 = row.insertCell(1);
            cell2.innerHTML = dt;
            var cell3 = row.insertCell(2);
            cell3.style.textAlign = "right";
            var insamt = 0;
            if (j <= noofgap) cell3.innerHTML = 0;
            else {
                if (j == noofins + noofgap) {
                    var lasinsamo = insamo + (sanamo - insamo * noofins);
                    cell3.innerHTML = lasinsamo
                        .toFixed(2)
                        .toString()
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    insamt = lasinsamo.toFixed(2);
                } else {
                    cell3.innerHTML = insamo
                        .toFixed(2)
                        .toString()
                        .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    insamt = insamo.toFixed(2);
                }
            }
            if (j == 1) loadat = new Date(document.form.loadat.value);
            var insdat = mydate;
            var intday = Math.round((insdat - loadat) / (1000 * 60 * 60 * 24));
            totday = totday + intday;
            var cell3 = row.insertCell(3);
            cell3.style.textAlign = "right";
            cell3.innerHTML = intday;
            loadat = mydate;
        } //////End of No of Installments////////////////
        //////////Calculating Interest Amoutnt///////////
        var intper = document.form.intper.value;
        var totintamt = (sanamo * intper * totday) / 36500;
        var intamt = totintamt / (noofins + noofgap);
        ////////////////////////////////////////////////
        for (var j = 1; j <= noofins + noofgap; j++) {
            var table = document.getElementById("table1");
            var row = table.insertRow(j);
            var cell3 = row.insertCell(0);
            cell3.style.textAlign = "right";
            cell3.innerHTML = Number(intamt)
                .toFixed(2)
                .toString()
                .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            var cell3 = row.insertCell(1);
            cell3.style.textAlign = "right";
            var totamt = parseFloat(insamt) + parseFloat(intamt.toFixed(2));
            gratot = gratot + totamt;
            cell3.innerHTML = Number(totamt)
                .toFixed(2)
                .toString()
                .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
        ////////////Adding Total row at the end of table///////////////////////
        var table = document.getElementById("table");
        var rowcount = table.rows.length;
        var row = table.insertRow(rowcount);
        row.style.textAlign = "right";
        var cell1 = row.insertCell(0);
        cell1.setAttribute("colspan", 2);
        cell1.innerHTML = "<b>Total";
        var cell2 = row.insertCell(1);
        cell2.innerHTML =
            "<b>" +
            Number(document.form.sanamo.value)
                .toFixed(2)
                .toString()
                .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        var cell2 = row.insertCell(2);
        cell2.innerHTML = "<b>" + totday;

        var table = document.getElementById("table1");
        var rowcount = table.rows.length;
        var row = table.insertRow(rowcount);
        var cell2 = row.insertCell(0);
        cell2.innerHTML =
            "<b>" +
            Number(totintamt)
                .toFixed(2)
                .toString()
                .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        var cell2 = row.insertCell(1);
        cell2.innerHTML =
            "<b>" +
            Number(gratot)
                .toFixed(2)
                .toString()
                .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
}

function printsur1(cusnam) {
    if (xmlhttp) {
        xmlhttp.open("GET", "intnumfetch.php?intnam=" + cusnam, true);
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                if (xmlhttp.responseText) {
                    var data = xmlhttp.responseText.split("||");
                    document.form.sur1.value = data[0];
                } else {
                    //alert("No Such Surity Name Found");
                    document.form.surnam1.focus();
                    document.form.surnam1.value = "";
                    document.form.sur1.value = "";
                }
            }
        };
        xmlhttp.send(null);
    }
}

function printsurnam1(cusid) {
    document.form.surnam1.value = "";
    if (xmlhttp) {
        xmlhttp.open("GET", "intnamfetch.php?cusid=" + cusid, true);
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                if (xmlhttp.responseText) {
                    var data = xmlhttp.responseText.split("||");
                    document.form.surnam1.value = data[0];
                } else {
                    //alert("No Such Surity Id Found");
                    document.form.sur1.value = "";
                    document.form.sur1.focus();
                }
            }
        };
        xmlhttp.send(null);
    }
}

function printsur2(cusnam) {
    if (xmlhttp) {
        xmlhttp.open("GET", "intnumfetch.php?intnam=" + cusnam, true);
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                if (xmlhttp.responseText) {
                    var data = xmlhttp.responseText.split("||");
                    document.form.sur2.value = data[0];
                } else {
                    //alert("No Such Surity Name Found");
                    document.form.sur2.value = "";
                    document.form.surnam2.focus();
                    document.form.surnam2.value = "";
                }
            }
        };
        xmlhttp.send(null);
    }
}

function printsurnam2(cusid) {
    document.form.surnam2.value = "";
    if (xmlhttp) {
        xmlhttp.open("GET", "intnamfetch.php?cusid=" + cusid, true);
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                if (xmlhttp.responseText) {
                    var data = xmlhttp.responseText.split("||");
                    document.form.surnam2.value = data[0];
                } else {
                    //alert("No Such Surity Id Found");
                    document.form.sur2.value = "";
                    document.form.sur2.focus();
                }
            }
        };
        xmlhttp.send(null);
    }
}

function printsur3(cusnam) {
    if (xmlhttp) {
        xmlhttp.open("GET", "intnumfetch.php?intnam=" + cusnam, true);
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                if (xmlhttp.responseText) {
                    var data = xmlhttp.responseText.split("||");
                    document.form.sur3.value = data[0];
                } else {
                    //alert("No Such Surity Name Found");
                    document.form.sur3.value = "";
                    document.form.surnam3.focus();
                    document.form.surnam3.value = "";
                }
            }
        };
        xmlhttp.send(null);
    }
}

function printsurnam3(cusid) {
    document.form.surnam3.value = "";
    if (xmlhttp) {
        xmlhttp.open("GET", "intnamfetch.php?cusid=" + cusid, true);
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                if (xmlhttp.responseText) {
                    var data = xmlhttp.responseText.split("||");
                    document.form.surnam3.value = data[0];
                } else {
                    //alert("No Such Surity Id Found");
                    document.form.sur3.value = "";
                    document.form.sur3.focus();
                    document.form.surnam3.value = "";
                }
            }
        };
        xmlhttp.send(null);
    }
}

function printnumber(num) {
    if (!num.value == "") {
        if (isNaN(num.value)) {
            alert("Please provide  Numbers only");
            num.value = "";
            num.focus();
        }
    }
}

function message() {
    var val = 0;
    var list = document.getElementsByTagName("select");
    for (var i = 0; i < list.length; i = i + 2) {
        //alert(list[i].value)
        if (list[i].value == 0) {
            alert("Some fields Are empty");
            var name1 = list[i].name;
            document.getElementById(name1).focus();
            val = 1;
            break;
        }
    }
    if (val == 0) {
        var msg = confirm("Do You Want To Save?");
        if (msg) document.form.sta.value = 1;
        else {
            alert("You Have Cancled");
            document.form.sta.value = 2;
        }
    }
}

</script>
</head>
<body oncontextmenu="return false">
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>
<?php include "formhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
						<h3 class="panel-title">
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">NEW INSTALLMENT LOAN</font>
					</td>
					<td align="right">
						<font color="#feb588" size="4">Branch Name : </font>
						<font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	
				  
<form name="form" method="POST" action="<?php $_PHP_SELF?>" onsubmit="return message();"
id="form"> 
<table style="width:90%">
    <tr>
            <td>
                <font color="red">*</font><font color="white">Loan Date</font><br>
                <input type="date" name="loadat" value="<?php echo $_SESSION["logdate"];?>" readonly onfocusout="calculateinsamo()" 
                style="width:220px"/>
            </td>
            <td>
                <input type="hidden" name="sta" />
                <font color="red">*</font><font color="white">Type of Loans</font><br>
                <?php
                $sql="select loanameng from loanmaster where typofloa='1' order by loanameng";
                $result=mysqli_query($con,$sql);
                if($result)
                {
                    echo'<select name="loanamlis" id="loanamlis" onfocusout="printloanum(this.value)"
                    required style="width:220;height:30">';
                    echo'<option> </option>';
                    while($res=mysqli_fetch_array($result))
                    {
                        echo'<option>'.$res[0].'</option>';
                    }
                    echo'</select>';
                }
                ?>
            </td>
            <td>
                <font color="red">*</font><font color="white">Loan Number</font><br>
                <input type="text" name="loanum" onchange="verify(this.value)" autocomplete="off" required
                onkeyup="checkloanum(this.value)" />
            </td>

            <td >
                <font color="red">*</font><font color="white">Director Name</font><br>
                <?php
                    $enddat="1980-01-01";
                    $sql2="select dirnameng from masterdirector where bracod='".$_SESSION["branchcode"]."'
                    and enddat='".$enddat."' order by dirnameng";
                    $result2=mysqli_query($con,$sql2);
                    $row=mysqli_num_rows($result2);
                    if($result2)
                    {
                        echo'<select name="dirnam" id="dirnam" required style="height:30;width:220">';
                        echo '<option></option>';
                            while($res2=mysqli_fetch_array($result2))
                            {
                                echo'<option>'.$res2[0].'</option>';
                            }
                            echo'</select>';
                    }
                ?>
            </td>
        </fieldset>
        </td>
    </tr>

    <tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2"><font color="red">*</font><font color="white">Customer Id/Name</font><br>
<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
</td>
<td><font color="red">*</font><font color="white">1st Surety ID</font><br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select  name="sur1" id="cusidlist" onchange="printsurnam1(this.value)" required style="height:30;width:220">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res12=mysqli_fetch_array($result12))
		{
			echo'<option>'.$res12[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
<td><font color="red">*</font><font color="white">1st Surety Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select  name="surnam1" id="cusnamlist" onchange="printsur1(this.value)" required style="height:30;width:220">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">2nd Surety ID</font><br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select  name="sur2" id="cusidlist" onchange="printsurnam2(this.value)" required style="height:30;width:220">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res12=mysqli_fetch_array($result12))
		{
			echo'<option>'.$res12[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
<td><font color="red">*</font><font color="white">2nd Surety Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select  name="surnam2" id="cusnamlist" onchange="printsur2(this.value)" required style="height:30;width:220">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
<td>
    <font color="red">*</font><font color="white">3rd Surety ID</font><br>
    <?php
        $sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
        $result12=mysqli_query($con,$sql12);
        $row=mysqli_num_rows($result12);
        if($result12)
        {
            echo '<select name="sur3" id="cusidlist" onchange="printsurnam3(this.value)" required style="height:30;width:220">';
            echo'<option></option>';
            if ($row>0)
        {
                while($res12=mysqli_fetch_array($result12))
                {
                    echo'<option>'.$res12[0].'</option>';
                }
                echo'</select>';
        }
        }
    ?>
</td>
<td><font color="red">*</font><font color="white">3rd Surety Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select name="surnam3" id="cusnamlist" onchange="printsur3(this.value)" required style="height:30;width:220">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</datalist>';
   }
}
?></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><fieldset>
<legend align="center" style="font-size:18px;">Loan Detail</legend>
<table class="table" style="width:100%" bgcolor="#E0E0E0">
<tr>
<td>
<font color="red">*</font>Sanction Amount<br>
<input type="text" name="sanamo" size="15" onkeyup="printnumber(this)" required
onfocusout="calculateinsamo()" autocomplete="off"/>
</td>
<td><font color="red">*</font>Inst Type <br>
<select name="instyp" onfocusout="calculateinsamo()" style="width:200;height:30" required>
<option></option>
<option value="2">Days</option>
<!---<option value="0.5">Half Monthly</option>--->
<option value="1">Monthly</option>
<option value="3">Quarterly</option>
<option value="6">Half Yearly</option>
<option value="12">Yearly</option>
</select></td>
<td>
<div id="day"><font color="red">*</font>No.of Days<br>
<input type="text" name="day"  onkeyup="printnumber(this)" autocomplete="off"  
onfocusout="calculateinsamo()" size="15"/></div>
<font color="red">*</font>No.of Installment<br>
<?php
 echo'<select name="noofins" id="noofins" required onfocusout="calculateinsamo()" style="height:30;width:170">';
echo '<option></option>';
 for($i=1;$i<=250;$i++)
 {
	echo'<option>'.$i.'</option>';
 }
 echo'</select>';
?></td>
</tr>

<tr>
<td>
<font color="red">*</font>Installment Amount<br>
<input type="text" name="insamo" autocomplete="off" readonly size="15"/>
</td>
<td>
<font color="red">*</font>No.of Gaps<br>
<input type="text" name="noofgap" size="18" onkeyup="printnumber(this);calculateinsamo()"  value=0 autocomplete="off"/>
</td>
<td >
<!----<fieldset><legend><center>Interest Calculation</center></legend>
<input type="radio" name="intcal" value="1" checked onclick="
document.getElementById('intblo').style.display='none';
	document.form.intamt.required=false;
	document.form.intper.required=false;
	" /> Reduced Interest &nbsp; &nbsp;
<input type="radio" name="intcal" value="2" onclick="
	document.getElementById('intblo').style.display='block';
	document.form.intamt.required=true;
	document.form.intper.required=true;
"/> Flat Interest
</fieldset>-->
<div id="intblo"><font color="red">*</font>Interest %  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font color="red">*</font>Interest Amt <br>
<input type="text" name="intper"  onkeyup="printnumber(this)" autocomplete="off" size="9"/>&nbsp; &nbsp; 
<input type="text" name="intamt"  onkeyup="printnumber(this)" autocomplete="off" size="9"/></div>
</td>
</tr>

<tr>
<td colspan="3"><center>
<b>INSTALLMENT &nbsp; DETAIL
<table>
<tr>
<td>
<table border="2" class="blanktable1" id="table" style="width:100%">
<tr>
<td><b>Installment No</td>
<td><b>Installment Date</td>
<td><b>Installment Amt</td>
<td><b>Days</td>
</tr>
</table>
</td>
<td style="vertical-align:top">
<table border="2" class="blanktable1" id="table1" style="width:100%">
<tr>
<td><b>Interest Amt</td>
<td><b>Total Amt</td>
</tr>
</table>
</td>
</tr>
</table>
</center>
</td>
</tr>

<tr>
<td colspan="3"><center><br>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp; 
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	document.form.loadat.focus();	 
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a><br>
</td>
</tr>

</table>
</fieldset>
</td>

<td style="vertical-align:top">
<fieldset style="height:350px">
<legend align="center" style="font-size:18px;">Fledge Details</legend>
<a href="landet.php" class="btn btn-info" style="width:200px;font-size:18px"><span>Land Detail</span></a><br><br>
<a href="houdet.php" class="btn btn-info" style="width:200px;font-size:18px"><span>House Detail</span></a><br><br>
<a href="goldet.php" class="btn btn-info" style="width:200px;font-size:18px"><span>Gold Detail</span></a><br><br>
<a href="vehdet.php" class="btn btn-info" style="width:200px;font-size:18px"><span>Vehicle Detail</span></a><br><br>
<a href="#" class="btn btn-info" style="width:200px;font-size:18px"><span >Pay Securities Detail</span></a><br><br>
</td>

</tr>
</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>