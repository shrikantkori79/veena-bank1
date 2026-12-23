<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{
	if((!empty($_POST['vounum'])) && ($_POST["sta"]==1))
	{
	if(!empty($_POST['nar']))
		$nar=$_POST['nar'];
	else
		$nar=0;
	if(!empty($_POST['chenum']))
		$chenum=$_POST['chenum'];
	else
		$chenum=0;
	
	if(empty($_POST['trato']))
	$trato=0;
	else
	$trato=$_POST['trato'];

	if(empty($_POST['traaccnum']))
	$traaccnum=0;
	else
	$traaccnum=$_POST['traaccnum'];
	
	if($_POST['traby']==3)
	{
	$chenum=0;
	$debit=0;
	$traby=3;
	////////////////////////////////////Passing Officer///////////////////////////////////////
		if($_SESSION["allpasoffper"]==1)
		{
			/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,
			creusenam,bracod)values('".$_POST['trato']."','".$traaccnum."',
			'".$debit."','".$_POST['witamo']."','".$traby."','".$nar."','".$_POST['datofwit']."',
			'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."',
			'".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql); */
		}
		else
		{
			$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,
			creusenam,bracod)values('".$_POST['trato']."','".$traaccnum."',
			'".$debit."','".$_POST['witamo']."','".$traby."','".$nar."','".$_POST['datofwit']."',
			'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."',
			'".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql);
			if($result)
			echo "<script> alert('Transfered Successfully');</script>";
			else
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			}
		}
	}
	
	$sql11="select heanameng,heanamkan from masterhead where idno='3'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
	
	$duedat="1986-01-01";
	$loapaid=0;
	$intpaid=0;
	$panintpai=0;
	$misc=0;
	////////////////////////////////////Passing Officer///////////////////////////////////////
	$ide=0;
		$passta=1;
	if($_SESSION["allpasoffper"]==1)
	{
		$sql1="insert into temp_instalment_loan_tran(typofloa,loanum,casdat,intdat,duedat,
		witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,
		traby,bracod,vounum,trato,traaccnum,cusnam) values('".$_POST['loanamlis']."','".$_POST['loanum']."',
		'".$_POST['datofwit']."','".$_POST['datofwit']."','".$duedat."',
		'".$_POST['witamo']."','".$loapaid."','".$intpaid."','".$panintpai."',
		'".$misc."','".$_POST['intper']."','".$_POST['panint']."','".$nar."',
		'".$_SESSION["username"]."','".$chenum."','".$_POST['traby']."',
		'".$_SESSION["branchcode"]."','".$_POST['vounum']."','".$trato."','".$traaccnum."','".$_POST['loanam']."')";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
		///////////////////Selecting a max idno of passing officer table//////////////////////////
		$sql2="select max(idnum) from temp_instalment_loan_tran where bracod='".$_SESSION['branchcode']."'";
		$result2=mysqli_query($con,$sql2);
		$rec=mysqli_fetch_array($result2);
		if($rec[0]!=null)
			$ide=$rec[0];
		////////////////////////////////////////////////////////////////////////////////////////////
	}
	else
	{
		$passta=3;
		$sql1="insert into instalment_loan_tran(typofloa,loanum,casdat,intdat,duedat,
		witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,
		traby,bracod,vounum,trato,traaccnum) values('".$_POST['loanamlis']."','".$_POST['loanum']."',
		'".$_POST['datofwit']."','".$_POST['datofwit']."','".$duedat."',
		'".$_POST['witamo']."','".$loapaid."','".$intpaid."','".$panintpai."',
		'".$misc."','".$_POST['intper']."','".$_POST['panint']."','".$nar."',
		'".$_SESSION["username"]."','".$chenum."','".$_POST['traby']."',
		'".$_SESSION["branchcode"]."','".$_POST['vounum']."','".$trato."','".$traaccnum."')";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		echo"<script> alert('Installment Loan Withdraw Successfully');</script>";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
	if($result1)
	{
		///////////Inserting into Casher Table//////////////////////////////////
		if($_POST['traby']==1)	//Cash
		{
			$amo=$_POST['witamo'];
			$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['datofwit']."',3,'".$_POST['loanamlis']."',0,'".$_POST['loanum']."','0',2,
			0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['loanam']."','".$nar."'
			,'".$ide."','".$passta."',6)";
			$result1=mysqli_query($con,$sql1);
		}
		else	///////////Inserting into Contra Table//////////////////////////////////
		{
			$amo=$_POST['witamo'];
				$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
				('".$_POST['datofwit']."',3,'".$_POST['loanamlis']."',0,'".$_POST['loanum']."','0',2,
			0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['loanam']."','".$nar."'
				,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$chenum."','".$ide."','".$passta."',6)";
				$result1=mysqli_query($con,$sql1);
		}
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
<script src="xmlobject.js"></script>
<script src="insloafunction.js"></script>
<script>
var xmlhttp = newobject();
//OnWindow Load Check Num Box hidden
window.onload = function(e) {
    var chenum = document.getElementById("chenum");
    chenum.style.visibility = "hidden";
    var tratypdep = document.getElementById("tratypdep");
    tratypdep.style.visibility = "hidden";
    var accno = document.getElementById("accno");
    accno.style.visibility = "hidden";
    var print = document.getElementById("print");
    print.style.visibility = 'hidden';
    window.history.forward(0);
    document.form.datofwit.focus();
    ////Date lock Check
    if (sessionStorage.getItem("datelockstatus") == 1)
        document.getElementById("dat").readOnly = true;
    else if (sessionStorage.getItem("datelockstatus") == 0)
        document.getElementById("dat").readOnly = false;
};

document.onkeydown = function(e) {
    if (e.ctrlKey && (e.keyCode === 85)) {
        return false;
    }
    if (e.keyCode === 27) //Escape 
        window.open("empty.php", "blankpage");
};

function printbox() {
    var chenum = document.getElementById("chenum");
    chenum.style.visibility = "visible";
    var tratypdep = document.getElementById("tratypdep");
    tratypdep.style.visibility = "hidden";
    var accno = document.getElementById("accno");
    accno.style.visibility = "hidden";
}

function hidebox() {
    var chenum = document.getElementById("chenum");
    chenum.style.visibility = "hidden";
    var tratypdep = document.getElementById("tratypdep");
    tratypdep.style.visibility = "hidden";
    var accno = document.getElementById("accno");
    accno.style.visibility = "hidden";
}

function hidebox1() {
    var chenum = document.getElementById("chenum");
    chenum.style.visibility = "hidden";
    var tratypdep = document.getElementById("tratypdep");
    tratypdep.style.visibility = "visible";
    var accno = document.getElementById("accno");
    accno.style.visibility = "visible";
}
var cusid;

function printaccnum() {
    var select3;
    var trato = document.form.trato.value;
    var loanum = document.form.loanum.value;
    var xmlhttp = newobject();
    if (xmlhttp && trato && cusid && loanum) {
        xmlhttp.open("GET", "traaccnumfetch.php?trato=" + trato +
            "&cusid=" + cusid, true);
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                select3 = document.getElementById("traaccnum");
                select3.options.length = 0;
                select3.innerHTML = "";
                //alert(xmlhttp.responseText);
                if (xmlhttp.responseText) {
                    var t = 0;
                    var data = xmlhttp.responseText.split("||");
                    if (data == 0) {} else {
                        for (var i = 0; i <= (data.length) - 2; i = i + 1) {
                            select3.options[select3.options.length] = new Option(data[i]);
                        }
                    }
                }
            }
        }
        xmlhttp.send(null);
    }
}
/////////////////////////////////////////////////////////////////////////////////
var data;

function printdetail() {
    var instyploa = document.form.loanamlis.value;
    var loanum = document.form.loanum.value;
    if (xmlhttp && loanum && instyploa) {
        xmlhttp.open("GET", "insloadebdetfetch.php?instyploa=" + instyploa +
            "&loanum=" + loanum, true);
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) { //alert(xmlhttp.responseText)
                if (xmlhttp.responseText) {
                    document.getElementById('balamo').innerHTML = 0;
                    document.form.totbal.value = 0;
                    data = xmlhttp.responseText.split("||");
                    document.getElementById('totsanamo').innerHTML = data[0];
                    if (data[1] == "null")
                        document.getElementById('totloawit').innerHTML = 0;
                    else
                        document.getElementById('totloawit').innerHTML = data[1];
                    document.getElementById('balamo').innerHTML = Number(data[0]) - Number(document.getElementById('totloawit').innerHTML);
                    document.form.witamo.value = document.getElementById('balamo').innerHTML;
                    /////////Printing int% and panel int%
                    //alert(data[7])
                    if (data[8] == "no") {
                        document.form.intper.value = masintper;
                        document.form.panint.value = maspanper;
                        if (data[12] == 1) {
                            document.getElementById('intper').readOnly = false;
                            document.getElementById('panint').readOnly = false;
                        }
                    } else {
                        document.form.intper.value = data[8];
                        document.form.panint.value = data[9];
                        document.getElementById('intper').readOnly = true;
                        document.getElementById('panint').readOnly = true;
                    }
                }
            }
        }
        xmlhttp.send(null);
    }
}

function validate(witamo) {
    if (isNaN(witamo)) {
        alert("Only Numbers are allowed");
        document.form.witamo.value = 0;
        document.form.witamo.focus();
    } else if (witamo > Number(document.getElementById('balamo').innerHTML)) {
        alert("Insuffient Balance");
        document.form.witamo.value = 0;
        document.form.totbal.value = 0;
        document.form.witamo.focus();
    } else
        document.form.totbal.value = Number(document.getElementById('balamo').innerHTML) -
        Number(witamo);
}

function printinstallment() {
    if (data[1] == "null")
        alert("Not Yet Withdrawal");
    else if (document.form.loanum.value) {
        //Table Display
        //Clearing the Table Values
        var table1 = document.getElementById("table");
        var rowcount1 = table1.rows.length;
        var j = 1;
        for (var i = 1; i <= rowcount1 - 1; i++) {
            table1.deleteRow(j);
        }
        //Inserting headlines
        var table = document.getElementById("table");
        var rowcount = table.rows.length;
        var row = table.insertRow(rowcount);
        var sanamo = Number(document.getElementById('totsanamo').innerHTML);
        var sanamo1 = Number(document.getElementById('totsanamo').innerHTML);
        var noofins = Number(data[5]);
        var noofgap = Number(data[14]);
        var instyp = Number(data[6]);
        var stadat = new Date(data[4]);
        var insamo = Number(Math.round(sanamo / noofins));
        var insamosum = 0;
        var intamosum = 0;
        var totamosum = 0;
        var daysum = 0;
        for (var j = 1; j <= (noofins + noofgap); j++) {
            var mydate = new Date(data[4]);
            if (instyp == 2) {
                var date = mydate.getUTCDate();
                var day = Number(data[13]);
                mydate.setUTCDate(date + day * j);
            } else if (instyp == 0.5) {
                var date = mydate.getUTCDate();
                mydate.setUTCDate(date + 15 * j);
            } else {
                var date = mydate.getUTCDate();
                var month = mydate.getUTCMonth();
                var year = mydate.getUTCFullYear();
                if (instyp == 12) {
                    if (month == 1 && (year % 4 == 0)) {
                        var da = mydate.getUTCDate();
                        mydate.setUTCMonth(month + (instyp * j));
                        var ye = mydate.getUTCFullYear();
                        //alert(da)
                        if (!(ye % 4 == 0) && da == 29) {
                            mydate.setUTCDate(da - 1);
                            mydate.setUTCMonth(1);
                        } else
                            mydate.setUTCDate(da);
                    } else {
                        mydate.setUTCFullYear(year + j);
                    }
                }
				else {
                    var da1 = mydate.getUTCDate();
                    if (da1 == 31) {
                        mydate.setUTCDate(da1 - 3);
                        mydate.setUTCMonth(month + (instyp * j));
                        var mon = mydate.getUTCMonth();
                        var yea = mydate.getUTCFullYear();
                        if (mon == 0)
                            mydate.setUTCDate(31);
                        else if (mon == 1) {
                            if (yea % 4 == 0)
                                mydate.setUTCDate(29);
                            else
                                mydate.setUTCDate(28);
                        } else if (mon == 2)
                            mydate.setUTCDate(31);
                        else if (mon == 3)
                            mydate.setUTCDate(30);
                        else if (mon == 4)
                            mydate.setUTCDate(31);
                        else if (mon == 5)
                            mydate.setUTCDate(30);
                        else if (mon == 6)
                            mydate.setUTCDate(31);
                        else if (mon == 7)
                            mydate.setUTCDate(31);
                        else if (mon == 8)
                            mydate.setUTCDate(30);
                        else if (mon == 9)
                            mydate.setUTCDate(31);
                        else if (mon == 10)
                            mydate.setUTCDate(30);
                        else if (mon == 11)
                            mydate.setUTCDate(31);
                    } else if (da1 == 30 || da1 == 29) {
                        mydate.setUTCDate(da1 - 3);
                        mydate.setUTCMonth(month + (instyp * j));
                        var mon = mydate.getUTCMonth();
                        if (mon == 1) {
                            var yea = mydate.getUTCFullYear();
                            if (yea % 4 == 0)
                                var date1 = mydate.setUTCDate(29);
                            else
                                var date1 = mydate.setUTCDate(28);
                        } else
                            mydate.setUTCDate(da1);
                    } else
                        mydate.setUTCMonth(month + (instyp * j));
                }
            }
            var dd = mydate.getUTCDate();
            var mm = mydate.getUTCMonth() + 1;
            var yyyy = mydate.getUTCFullYear();
            if (dd < 10)
                dd = "0" + dd;
            if (mm < 10)
                mm = "0" + mm;
            var dt = dd + '/' + mm + '/' + yyyy;
            var table = document.getElementById("table");
            var rowcount = table.rows.length;
            var row = table.insertRow(rowcount);
            row.style.textAlign = "right";
            var cell1 = row.insertCell(0);
            cell1.innerHTML = j;
            //Displaying Installment Date
            var cell2 = row.insertCell(1);
            //var insdat=mydate.toISOString().split('T')[0];
            //cell2.innerHTML=insdat;
            cell2.innerHTML = dt;
            //Displaying Balance Amount
            var cell3 = row.insertCell(2);
            cell3.style.textAlign = "right";
            var insamo1 = 0;
            if (j <= noofgap)
                cell3.innerHTML = 0;
            else {
                if (j == (noofins + noofgap)) {
                    var lasinsamo = insamo + (sanamo1 - (insamo * noofins));
                    cell3.innerHTML = lasinsamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    insamo1 = lasinsamo;
                } else if (j == (1 + noofgap)) {
                    var firinsamo = sanamo1;
                    cell3.innerHTML = firinsamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    insamo1 = firinsamo;
                } else {
                    sanamo = sanamo - insamo;
                    cell3.innerHTML = sanamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    insamo1 = sanamo;
                }
            }
            //Displaying Installment amount
            var cell3 = row.insertCell(3);
            cell3.style.textAlign = "right";
            if (j <= noofgap)
                cell3.innerHTML = 0;
            else {
                if (j == (noofins + noofgap)) {
                    var lasinsamo = insamo + (sanamo1 - (insamo * noofins));
                    cell3.innerHTML = lasinsamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    insamosum = insamosum + lasinsamo;
                } else {
                    insamosum = insamosum + insamo;
                    cell3.innerHTML = insamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }
            }
            //Displaying No.of Days
            var day = 0;
            var cell4 = row.insertCell(4);
            day = Math.round((mydate - stadat) / (1000 * 60 * 60 * 24));
            stadat = mydate;
            cell4.innerHTML = day;
            daysum = daysum + day;
            //Displaying Interest
            var cell5 = row.insertCell(5);
            var intper = document.form.intper.value;
            cell5.innerHTML = intper;
            //Interest amount
            var cell6 = row.insertCell(6);
            cell6.style.textAlign = "right";
            var intamo = (day * insamo1 * intper) / 36500;
            cell6.innerHTML = intamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            intamosum = intamosum + Number(intamo.toFixed(2));
			var cell7 = row.insertCell(7)
			var totamt = Number(insamo) + Number(intamo)
			totamosum = totamosum + totamt
			cell7.innerHTML = totamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
        var table = document.getElementById("table");
        var rowcount = table.rows.length;
        var row = table.insertRow(rowcount);
        row.style.textAlign = "right";
        var cell1 = row.insertCell(0);
        cell1.innerHTML = "";
        var cell1 = row.insertCell(1);
        cell1.innerHTML = "";
        var cell1 = row.insertCell(2);
        cell1.innerHTML = '<b>Total';
        var cell1 = row.insertCell(3);
        cell1.innerHTML = '<b>' + insamosum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        var cell1 = row.insertCell(4);
        cell1.innerHTML = '<b>' + daysum;
        var cell1 = row.insertCell(5);
        cell1.innerHTML = "";
        var cell1 = row.insertCell(6);
        cell1.style.textAlign = "right";
        cell1.innerHTML = '<b>' + Math.round(intamosum).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        var cell1 = row.insertCell(7);
        cell1.style.textAlign = "right";
        cell1.innerHTML = '<b>' + Math.round(totamosum).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        /* Writing tag in Javascript
        var btn=document.createElement("BUTTON");
        var name=document.createTextNode("Print");
        btn.appendChild(name);
        document.body.appendChild(btn); */
        var print = document.getElementById("print");
        print.style.visibility = 'visible';
    }
}

function printtable() {
    var divToPrint = document.getElementById("table");
    var instyploa = document.form.loanamlis.value;
    var name = document.getElementById("loanam").value;
    var cusid = document.form.cusid.value;
    var no = document.form.loanum.value;
    var newWin = window.open("");
    newWin.document.write("Loaner Name:" + name);
    newWin.document.write("<br>Loan Name:" + instyploa);
    newWin.document.write("<br>Loan No:" + no);
    newWin.document.write("<br>Customer ID:" + cusid);
    newWin.document.write("<br><br> " + divToPrint.outerHTML);
    newWin.document.title = "Installment Detail";
}


function empty() {
    document.form.trato.value = "";
    var acc = document.getElementById("traaccnum");
    acc.options.length = 0;
    var list = document.getElementsByClassName("border");
    for (var i = 0; i < list.length; i++) {
        list[i].innerHTML = "";
    }
    var list1 = document.getElementsByClassName("tradet");
    for (var i = 0; i < list1.length; i++) {
        list1[i].value = "";
    }
}

function message() {
    var sta = 0;
    if (document.getElementById('balamo').innerHTML == 0) {
        alert("Can Not Be Debit with Zero Balance");
        sta = 1;
    }
    if (document.form.traby.value == 3) {
        if (!(document.form.trato.value)) {
            alert('Choose Transfer Deposit Type');
            sta = 1;
        } else if (!document.form.traaccnum.value) {
            alert('Choose Accout.No');
            sta = 1;
        }
    }
    if (sta == 0) {
        var msg = confirm('Do You Want To Debit?');
        if (msg)
            document.form.sta.value = 1;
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
					<font color="white" size="5">INSTALLMENT LOAN DEBIT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">
<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST"
onsubmit="return message();">
<table style="width:10%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Date of Withdrawal</font><br>
<input type="date" name="datofwit" value="<?php echo $_SESSION['logdate'];?>" required id="dat"
style="width:180px">
</td>
<td >
<font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" required autocomplete="off" size="15">
<input type="hidden" name="sta"/>
</td>
<td><font color="red">*</font><font color="white">Loan Type In Eng</font><br>
<?php
$sql="select loanameng from loanmaster where typofloa='1' order by loanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="loanamlis" id="loanamlis" onfocusout="printintperandpanint(this.value)"
	style="width:200px;height:28" required>';
	echo'<option> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td><!---<font color="red">*</font>Kannada Name<br>
<div style="width:200px;background-color:white" id="typofloakan">&nbsp; </div>---></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<!---<td>Loaner List<br>
<select name="loalis" id="loalis" multiple onfocusout="printnamandnum(this.value)"
size="3" ></select></td>-->
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name / ID</font><br>
<?php
include 'cusnam2.php';
?>
</td>
<td style="vertical-align:top">
<font color="red">*</font><font color="white">Loan No</font><br>
<select name="loanum" id="loanum" required onfocusout="printloanam(this.value)" style="height:28;width:200"/>
<option></option></select>
</td>
<td></td></tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><fieldset style="width:180px">
<legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked onclick="hidebox()" > Cash &nbsp; 
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
 <input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
 </fieldset>
 </td>
 <td>
 <font color="black" id="chenum"><font color="white">Cheque No</font><br>
 <input type="text" name="chenum"  size="10" placeholder="Cheque.No" />
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato" onfocusout="printaccnum(this.value)" style="width:200px;height:28">';
	echo'<option value=0> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
	?>
</font>
 </td>
 <td><br><br>
 <font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<select name="traaccnum" id="traaccnum" style="width:200px;height:28" onfocusout="
if( !(document.form.trato.value))
{
	alert('Choose Transfer Deposit Type');
	document.form.trato.focus();
}
else if(!document.form.traaccnum.value)
{
	alert('Choose Accout.No');
	document.form.trato.focus();
}" /></select>
</font></td><td></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr >
<td colspan="2" style="vertical-align:top">
<fieldset style="width:350px;margin:5px">
<legend align="center" style="font-size:15px;font-weight:bold">Loan Debit Description</legend>
<table  style="width:100%;align:left">
<tr>
<td><font color="red">*</font>Withdrawal Amt <br>
<input type="text" class="tradet" name="witamo" onkeyup="validate(this.value)" required size="13"></td>
<td><font color="red">*</font>Balance Amt <br>
<input type="text" class="tradet" name="totbal" readonly  size="10"></td>
</tr>

<tr>
<td><font color="red">*</font>Int%<br>
<input type="text" class="tradet" name="intper" id="intper" size="13" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
<td><font color="red">*</font>Panel Int%<br>
<input type="text" class="tradet" name="panint" id="panint" size="10" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
</tr>

<tr>
<td><font color="red">*</font>Narration<br>
<textarea cols="15" class="tradet" rows="1" name="nar"></textarea></td>
</tr>
</table>
</fieldset>
</td>

 <td colspan="2" style="vertical-align:top">
<fieldset style="width:250px;margin:0px">
<legend align="center" style="font-size:15px;font-weight:bold">Loan Detail</legend>
<table style="width:70%;align:left">
<tr>
<td><font color="red">*</font>Tot San Amt <br>
<div class="border" name="totsanamo" id="totsanamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Tot Loan With <br>
<div class="border" name="totloawit" id="totloawit" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td ><font color="red">*</font>Balance Amt<br>
<div class="border" name="balamo" id="balamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>
</table>
</fieldset>
</td>
</tr>

<tr><td colspan="5">
<br><center>
<button class="btn btn-info btn-lg" style="font-size:16px;width:100px;height:45px" type="submit" name="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button"  class="btn btn-info btn-lg" style="font-size:16px;width:140px;height:45px" 
onclick=" document.getElementById('form').reset();
empty();
/* var select1= document.getElementById('loalis');
						select1.options.length=0; */						
	document.form.datofwit.focus();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden';
	var print= document.getElementById('print');
	print.style.visibility = 'hidden';
	//Clearing the Table Values
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	//document.getElementById('typofloakan').innerHTML='&nbsp;';
	var select2=document.getElementById('loanum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:18px;width:100px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br>
</td>
</tr>

<tr bgcolor="gray">
<td colspan="5"><br>
<center><input type="button" class="btn btn-info btn-lg" value="Show Installment" style="font-weight:bold"
onclick="printinstallment()"><br><br>
<table  border="1" id="table" cellspacing="0" cellpadding="2" class="Blanktable" style="width:100%">
<tr align="center" bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td style="width:15%"><b>Ins Date</td>
<td><b>Bal Amo</td>
<td style="width:15%"><b>Ins Amo</td>
<td><b>Days</td>
<td><b>Int%</td>
<td><b>Int Amt</td>
<td><b>Tot Amt</td>
</tr> 
<!----<tr>
<td>&nbsp; </td>
<td>&nbsp; </td>
<td>&nbsp; </td>
<td>&nbsp; </td>
<td>&nbsp; </td>
<td>&nbsp; </td>
<td>&nbsp; </td>
</tr>--->
<tr>
</tr>
</table>
</center>
<br><center><input type="button" id="print" class="btn btn-info" value="Print" 
onclick="printtable()"></button></center></td>
</tr>

<tr><td colspan="5" bgcolor="navy">
</td>
</tr>

</table>
</form>
</div>
</div>
</div>
</body>
</html>