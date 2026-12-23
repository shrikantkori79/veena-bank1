var sharename = "Share";
var depositname = "Deposit";
var loanname = "Loan";
var cashinhandname = "Cash in Hand";
var netprofitname = "Net Profit";
var netlossname = "Net Loss";
var oldprofitname = "Old Profit";
var oldlossname = "Old Loss";
var closingbalancename = "Closing Balance";
var balancewithotherbank = "Balance With Other Bank";
var loanfromotherbank = "Loan From Other Bank";
var sharenamekan = "Share";
var depositnamekan = "Deposit";
var loannamekan = "Loan";
var cashinhandnamekan = "Cash in Hand";
var netprofitnamekan = "Net Profit";
var netlossnamekan = "Net Loss";
var oldprofitnamekan = "Old Profit";
var oldlossnamekan = "Old Loss";
var closingbalancenamekan = "Closing Balance";
var balancewithotherbankkan = "Balance With Other Bank";
var loanfromotherbankkan = "Loan From Other Bank";
function gettingheadnames() {
	var xmlhttp = newobject();
	if (xmlhttp) {
		xmlhttp.open("GET", "headname.php?", true);
		xmlhttp.onreadystatechange = function () {
			if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				//alert(xmlhttp.responseText)
				if (xmlhttp.responseText) {
					var headname = xmlhttp.responseText.split("||");
					if (headname[0]) sharename = headname[0];
					if (headname[1]) sharenamekan = headname[1];
					if (headname[2]) depositname = headname[2];
					if (headname[3]) depositnamekan = headname[3];
					if (headname[4]) loanname = headname[4];
					if (headname[5]) loannamekan = headname[5];
					if (headname[6]) cashinhandname = headname[6];
					if (headname[7]) cashinhandnamekan = headname[7];
					if (headname[8]) netprofitname = headname[8];
					if (headname[9]) netprofitnamekan = headname[9];
					if (headname[10]) netlossname = headname[10];
					if (headname[11]) netlossnamekan = headname[11];
					if (headname[12]) oldprofitname = headname[12];
					if (headname[13]) oldprofitnamekan = headname[13];
					if (headname[14]) oldlossname = headname[14];
					if (headname[15]) oldlossnamekan = headname[15];
					if (headname[16]) closingbalancename = headname[16];
					if (headname[17]) closingbalancenamekan = headname[17];

					if (headname[18]) balancewithotherbank = headname[18];
					if (headname[19]) balancewithotherbankkan = headname[19];
					if (headname[20]) loanfromotherbank = headname[20];
					if (headname[21]) loanfromotherbankkan = headname[21];
					////////////////Calling table font size////////////////////
					tablefontsizefun();
				}
			}
		};
		xmlhttp.send(null);
	}
}
var tablefontsize = 12;
function tablefontsizefun() {
	var xmlhttp = newobject();
	if (xmlhttp) {
		xmlhttp.open("GET", "tablefontsize.php?", true);
		xmlhttp.onreadystatechange = function () {
			if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				// alert(xmlhttp.responseText);
				if (!(xmlhttp.responseText == 1))
					tablefontsize = xmlhttp.responseText;
				// alert(tablefontsize)
				//////////////Fetching table font size////////////
				var table = document.getElementById("table");
				table.style.fontSize = tablefontsize;

				var table1 = document.getElementById("table1");
				table1.style.fontSize = tablefontsize;

				var table2 = document.getElementById("table2");
				table2.style.fontSize = tablefontsize;

				var table1 = document.getElementById("table3");
				table1.style.fontSize = tablefontsize;

				var table1 = document.getElementById("table4");
				table1.style.fontSize = tablefontsize;

				var table2 = document.getElementById("table5");
				table2.style.fontSize = tablefontsize;

				var table2 = document.getElementById("table6");
				table2.style.fontSize = tablefontsize;
			}
		};
		xmlhttp.send(null);
	}
}
