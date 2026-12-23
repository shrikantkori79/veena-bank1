function newobject(){
	if (window.XMLHttpRequest) 
	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
		return xmlhttp;
	}
	else 
	{
		// code for IE6, IE5
		xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
		return xmlhttp;
	} 
}

function numbertoword(amount) {
	/* var a = ['','One ','Two ','Three ','Four ', 'Five ','Six ','Seven ','Eight ','Nine ','Ten ','Eleven ','Twelve ','Thirteen ','Fourteen ','Fifteen ','Sixteen ','Seventeen ','Eighteen ','Nineteen '];
		var b = ['', '', 'Twenty','Thirty','Forty','Fifty', 'Sixty','Seventy','Eighty','Ninety'];
	//if ((num = num.toString()).length > 9) return 'overflow';
	n = ('000000000' + num).substr(-9).match(/^(\d{2})(\d{2})(\d{2})(\d{1})(\d{2})$/);
		if (!n) return; var str = '';
		str += (n[1] != 0) ? (a[Number(n[1])] || b[n[1][0]] + ' ' + a[n[1][1]]) + 'Crore ' : '';
		str += (n[2] != 0) ? (a[Number(n[2])] || b[n[2][0]] + ' ' + a[n[2][1]]) + 'Lakh ' : '';
		str += (n[3] != 0) ? (a[Number(n[3])] || b[n[3][0]] + ' ' + a[n[3][1]]) + 'Thousand ' : '';
		str += (n[4] != 0) ? (a[Number(n[4])] || b[n[4][0]] + ' ' + a[n[4][1]]) + 'Hundred ' : '';
		str += (n[5] != 0) ? ((str != '') ? 'and ' : '') + (a[Number(n[5])] || b[n[5][0]] + ' ' + a[n[5][1]]) : '';
		return str; */
	amount = amount.toString();
	var atemp = amount.split(".");
	var number = atemp[0].split(",").join("");
	var n_length = number.length;
	var str1=wordscon(number,n_length);
	var number1 = atemp[1].split(",").join("");
	var n_length1 = number1.length;
	if(atemp[1]>0)
	{
		var str2=wordscon(number1,n_length1);
		var wordval=str1+" and "+str2+" Paise";
	}
	else 
		var wordval=str1;
	return wordval;
}

function wordscon(number,n_length){
	var words = new Array();
	words[0] = '';
	words[1] = 'One';
	words[2] = 'Two';
	words[3] = 'Three';
	words[4] = 'Four';
	words[5] = 'Five';
	words[6] = 'Six';
	words[7] = 'Seven';
	words[8] = 'Eight';
	words[9] = 'Nine';
	words[10] = 'Ten';
	words[11] = 'Eleven';
	words[12] = 'Twelve';
	words[13] = 'Thirteen';
	words[14] = 'Fourteen';
	words[15] = 'Fifteen';
	words[16] = 'Sixteen';
	words[17] = 'Seventeen';
	words[18] = 'Eighteen';
	words[19] = 'Nineteen';
	words[20] = 'Twenty';
	words[30] = 'Thirty';
	words[40] = 'Forty';
	words[50] = 'Fifty';
	words[60] = 'Sixty';
	words[70] = 'Seventy';
	words[80] = 'Eighty';
	words[90] = 'Ninety';
	var words_string = "";
	if (n_length <= 9) 
	{
		var n_array = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0);
		var received_n_array = new Array();
		for (var i = 0; i < n_length; i++) {
			received_n_array[i] = number.substr(i, 1);
		}
		for (var i = 9 - n_length, j = 0; i < 9; i++, j++) {
			n_array[i] = received_n_array[j];
		}
		for (var i = 0, j = 1; i < 9; i++, j++) {
			if (i == 0 || i == 2 || i == 4 || i == 7) {
				if (n_array[i] == 1) {
					n_array[j] = 10 + parseInt(n_array[j]);
					n_array[i] = 0;
				}
			}
		}
		value = "";
		for (var i = 0; i < 9; i++) {
			if (i == 0 || i == 2 || i == 4 || i == 7) {
				value = n_array[i] * 10;
			} else {
				value = n_array[i];
			}
			if (value != 0) {
				words_string += words[value] + " ";
			}
			if ((i == 1 && value != 0) || (i == 0 && value != 0 && n_array[i + 1] == 0)) {
				words_string += "Crores ";
			}
			if ((i == 3 && value != 0) || (i == 2 && value != 0 && n_array[i + 1] == 0)) {
				words_string += "Lakhs ";
			}
			if ((i == 5 && value != 0) || (i == 4 && value != 0 && n_array[i + 1] == 0)) {
				words_string += "Thousand ";
			}
			if (i == 6 && value != 0 && (n_array[i + 1] != 0 && n_array[i + 2] != 0)) {
				words_string += "Hundred and ";
			} else if (i == 6 && value != 0) {
				words_string += "Hundred ";
			}
		}
		words_string = words_string.split("  ").join(" ");
	}
	return words_string;
}

function displayname(name){
	document.getElementById('cusnam').setAttribute('title',name);
}

function printloanpassbook(){
	//////////////Printing///////////////////////////
	var sl1=document.form.slnofro.value;
	var sl2=document.form.slnoto.value;
	var mywin=window.open("");
	var table=document.getElementById("table2");
	var blanks=0;
	blanks=(sl1%Number(noofrow));
	////////DELETING A HEADING OF TABLE/////////////////////
	//table.deleteRow(0);
	//////////////ADDING A BLANK LINES TO THE TABLE//////////////
	for(i=0;i<blanks;i++)
	{
		var row=table.insertRow(i);
		row.style.textAlign='center';
		for(j=0;j<5;j++) //5 is the No.of Columns of table
		{
			var cell1=row.insertCell(j);
			cell1.innerHTML="&nbsp;";
		}
	}
	/////Coping a data from actuall table to passbook table
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var table2=document.getElementById("table2");
	var cnt1=1;
	var cnt2=1;
	for(var i=2;i<=rowcount1-2;i++){
		if(cnt2>=sl1 && cnt2<=sl2){
			var rowcount2=table2.rows.length;
			var row=table2.insertRow(rowcount2);
				row.style.textAlign='left';
			var cell1=row.insertCell(0);//Cash date
			//cell1.innerHTML=rowcount2;
			cell1.style.width="2%";
			cell1.innerHTML=table1.rows[i].cells[1].innerHTML;
			var cell1=row.insertCell(1);//Interest date
			//cell1.innerHTML=rowcount2;
			cell1.style.width="2%";
			cell1.innerHTML=table1.rows[i].cells[2].innerHTML;
			var cell3=row.insertCell(2);//debit
			//cell3.style.marginLeft='5%';
			cell3.style.textAlign='right';
			cell3.style.width="7%";
			cell3.innerHTML=table1.rows[i].cells[3].innerHTML;
			var cell4=row.insertCell(3);//credit
			cell4.style.textAlign='right';
			//cell4.style.marginLeft='5%';
			cell4.style.width="9%";
			cell4.innerHTML=table1.rows[i].cells[4].innerHTML;
			var cell5=row.insertCell(4);//balance
			cell5.style.textAlign='right';
			cell5.style.width="10%";
			cell5.innerHTML=table1.rows[i].cells[5].innerHTML;
			var cell2=row.insertCell(5);//NAR
			cell2.style.width="25%";
			cell2.style.textAlign='left';
			cell2.style.marginLeft='2%';
			cell2.style.fontSize='11';
			var str=table1.rows[i].cells[9].innerHTML;
			var nar="&nbsp; &nbsp; &nbsp;"+str.substring(0,30);
			cell2.innerHTML=nar;
		}
		cnt2++;
		cnt1++;
	}
	mywin.document.write(table2.outerHTML);
	//Clearing the Table Values
	var table1=document.getElementById("table2");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1;i++)
	{
		table1.deleteRow(j);
	} 
}