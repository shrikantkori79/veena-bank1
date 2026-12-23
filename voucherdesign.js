var watermarkText = "Transfer"; // Global watermark text, can be overridden before calling print functions

function startVoucherPage(mywin)
{
	mywin.document.write('<html><head>');
	mywin.document.write('<style>body{position:relative;-webkit-print-color-adjust:exact;print-color-adjust:exact;}</style>');
	mywin.document.write('</head><body>');
}

function shacrevou()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	startVoucherPage(mywin);
	mywin.document.write(voutit); 
	//mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15 style=" transform: scale(0.7);">');
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15>' );
	//mywin.document.write(' <div class="watermark">'+tratyp+'</div>');
	mywin.document.write('<tr><td colspan=2><center><b>Form-35(RV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Share.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center></td></tr>');
	mywin.document.write('<tr><td style="vertical-align:top"><center><u><b>'+heanam+' '+tratyp+'  CREDIT VOUCHER </u></center>');
	mywin.document.write('<br> Mr/Mrs : '+cusnam+'<br>');
	//mywin.document.write('<table  style=" transform: scale(1.0);" border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<table id="innvou" border=2 cellspacing=0 cellpadding=0 ><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><center><b>Debit</center></td><td colspan=2><center><b>Credit</center></td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td>');
	if(cascon==1)//Cash
		mywin.document.write('<tr><td><b>1</td><td><b>Cash Account</td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	else if(cascon==2)//Contra
		mywin.document.write('<tr><td><b>1</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('<tr><td><b>2</td><td><b>'+heanam+' Amount</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Entrance Fee</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+entfeecas+'</td><td align="right"><b>'+entfeecon+'</td></tr>');
	mywin.document.write('<tr><td><b>4</td><td><b>Service Charge</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+serchacas+'</td><td align="right"><b>'+serchacon+'</td></tr>');
	mywin.document.write('<tr><td><b>5</td><td><b>Miscellaneous</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+miscas+'</td><td align="right"><b>'+miscon+'</td></tr>');
	mywin.document.write('<tr><td><b>6</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' Received /- <br>');
	mywin.document.write(' Narration : '+nar+'.</td>');
	subdiv(mywin);
}
function shadebvou()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	startVoucherPage(mywin);
	mywin.document.write(voutit); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15>');
	mywin.document.write('<tr><td colspan=2><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center></td></tr>');
	mywin.document.write('<tr><td style="vertical-align:top"><center><b><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write('<br><b> Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<table id="innvou" border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><center><b>Debit</center></td><td colspan=2><center><b>Credit</center></td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Amount</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	if(cascon==1)//Cash
		mywin.document.write('<tr><td><b>2</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	else if(cascon==2)//Contra
		mywin.document.write('<tr><td><b>2</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	else
		mywin.document.write('<tr><td><b>2</td><td><b>'+sbaccnam+'</td><td><b>'+sbaccno+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write('<b> In Words : '+wordsname+' Paid /- <br>');
	mywin.document.write('<b> Narration : '+nar+'.</td>');
	subdiv(mywin);
}
function sbtra()
{
	///////////Voucher Design///////////////////////
	var mywin=window.open('');
	startVoucherPage(mywin);
	mywin.document.write(voutit); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15>');
	mywin.document.write('<tr><td colspan=2><center><b>'+fornam+'  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Account.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center></td></tr>');
	mywin.document.write('<tr><td style="vertical-align:top"><center><b><u>'+heanam+'  '+tratyp+'  '+jamkha+' VOUCHER </u></center><br>');
	mywin.document.write('<br>Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write(' <table id="innvou"><tr><td><b> Amount : </td><td><table  border=2 cellspacing=0 cellpadding=0><tr><td><b>'+totvoucas+'</td></tr></table></td></tr></table>  ');
	if(cascon==2)//Contra
	mywin.document.write('Cheque.No : '+chenum+'<br>');
	mywin.document.write('In Words : '+wordsname+' '+paityp+'/- </td>');
	subdiv(mywin);
}
function installmentloancre()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	startVoucherPage(mywin);
	mywin.document.write(voutit); 	
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15>');
	mywin.document.write('<tr><td colspan=2><center><b>Form-44(PIS) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Loan.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center></td></tr>');
	mywin.document.write('<tr><td style="vertical-align:top"><center><u><b>'+heanam+' '+tratyp+'  CREDIT VOUCHER </u></center>');
	mywin.document.write('<br> Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<table id="innvou" border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><center><b>Debit</center></td><td colspan=2><center><b>Credit</center></td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td>');
	if(cascon==1)//Cash
		mywin.document.write('<tr><td><b>1</td><td><b>Cash Account</td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	else if(cascon==2)//Contra
		mywin.document.write('<tr><td><b>1</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('<tr><td><b>2</td><td><b>Principle Amount</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+priamtcas+'</td><td align="right"><b>'+priamtcon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Interest Amount</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+intamtcas+'</td><td align="right"><b>'+intamtcon+'</td></tr>');
	mywin.document.write('<tr><td><b>4</td><td><b>Panel Amount</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+panintcas+'</td><td align="right"><b>'+panintcon+'</td></tr>');
	mywin.document.write('<tr><td><b>5</td><td><b>Miscellaneous</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+miscas+'</td><td align="right"><b>'+miscon+'</td></tr>');
	mywin.document.write('<tr><td><b>6</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' Received /- <br>');
	mywin.document.write(' Narration : '+nar+'.</td>');
	subdiv(mywin);
}
function closetd()
{
	 /////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	startVoucherPage(mywin);
	mywin.document.write(voutit); 	
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15>');
	mywin.document.write('<tr><td colspan=2><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Account.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center></td></tr>');
	mywin.document.write('<tr><td style="vertical-align:top"><center><b><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write('<br><b> Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<table id="innvou" border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><center><b>Debit</center></td><td colspan=2><center><b>Credit</center></td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Amount</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('<tr><td><b>2</td><td><b>Interest Amount</td><td>&nbsp;</td><td align="right"><b>'+intamtcas+'</td><td align="right"><b>'+intamtcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	var no=2;
	if(voutyp==8)
	{
		mywin.document.write('<tr><td><b>'+(no+1)+'</td><td><b>SB Interest Amount</td><td>&nbsp;</td><td align="right"><b>'+sbintcas+'</td><td align="right"><b>'+sbintcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
		no=no+2;
	}
	else if(voutyp==10)
	{
		mywin.document.write('<tr><td><b>'+(no+1)+'</td><td><b>Receivable Commission Amount</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+reccomamtcas+'</td><td align="right"><b>'+reccomamtcon+'</td></tr>');
		mywin.document.write('<tr><td><b>'+(no+2)+'</td><td><b>Miscellaneous</td><td>&nbsp;</td><td align="right"><b>'+miscas+'</td><td align="right"><b>'+miscon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
		no=no+3;
	}
	if(cascon==1)//Cash
		mywin.document.write('<tr><td><b>'+no+'</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	else if(cascon==2)//Contra
		mywin.document.write('<tr><td><b>'+no+'</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	else
		mywin.document.write('<tr><td><b>'+no+'</td><td><b>'+sbaccnam+'</td><td><b>'+sbaccno+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	mywin.document.write('<tr><td><b>'+(no+1)+'</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write('<b> In Words : '+wordsname+' Paid /- <br>');
	mywin.document.write('<b> Narration : '+nar+'.</td>');
	subdiv(mywin);
}
function closefd()
{
	 /////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	startVoucherPage(mywin);
	mywin.document.write(voutit); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15>');
	mywin.document.write('<tr><td colspan=2><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Account.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center></td></tr>');
	mywin.document.write('<tr><td style="vertical-align:top"><center><b><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write('<br><b> Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<table id="innvou" border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><center><b>Debit</center></td><td colspan=2><center><b>Credit</center></td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Amount</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	if(Number(intamtcas)>0 || Number(intamtcon)>0)
		mywin.document.write('<tr><td><b>2</td><td><b>Payable Interest Amount</td><td>&nbsp;</td><td align="right"><b>'+intamtcas+'</td><td align="right"><b>'+intamtcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	else
	{
		if(cascon==1)//Cash
			intamtcas=(intamtcas-(intamtcas*2));
		else //Contra	
			intamtcon=(intamtcon-(intamtcon*2));
		mywin.document.write('<tr><td><b>2</td><td><b>Receivable Interest Amount</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+intamtcas+'</td><td align="right"><b>'+intamtcon+'</td></tr>');
	}
	mywin.document.write('<tr><td><b>3</td><td><b>SB Interest Amount</td><td>&nbsp;</td><td align="right"><b>'+sbintcas+'</td><td align="right"><b>'+sbintcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	if(cascon==1)//Cash
		mywin.document.write('<tr><td><b>2</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	else if(cascon==2)//Contra
		mywin.document.write('<tr><td><b>2</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	else
		mywin.document.write('<tr><td><b>2</td><td><b>'+sbaccnam+'</td><td><b>'+sbaccno+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write('<b> In Words : '+wordsname+' Paid /- <br>');
	mywin.document.write('<b> Narration : '+nar+'.</td>');
	subdiv(mywin);
}
function othertransaction()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	startVoucherPage(mywin);
	mywin.document.write(voutit); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15>');
	mywin.document.write('<tr><td colspan=2><center><b>'+fornam+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center></td></tr>');
	mywin.document.write('<tr><td style="vertical-align:top"><center><b><u>OTHER '+tratyp+' '+jamkha+' VOUCHER </u></center>');
	mywin.document.write('<table id="innvou" border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Head Name</td>');
	mywin.document.write('<td rowspan=2><b>Sub-Head Name</td><td rowspan=2><b>Account Name/<br>Cheque No</td><td colspan=2><b><center>Debit</center></td><td colspan=2><b><center>Credit</center></td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+'</td><td><b>'+subnam+'</td><td><b>'+accnum+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td></tr>');
	if(cascon==1)//Cash
		mywin.document.write('<tr><td><b>2</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	else if(cascon==2)//Contra
		mywin.document.write('<tr><td><b>2</td><td><b>Contra Account</td><td>&nbsp;</td><td><b>'+chenum+'</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	
	mywin.document.write('<tr><td><b>3</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' '+paityp+' /- <br>');
	mywin.document.write(' Narration : '+nar+'.</td>');
	subdiv(mywin);
	///////////////////////////////////////////////////////////////////////////////////////////////////////
}
function incomeexpanses()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	startVoucherPage(mywin);
	mywin.document.write(voutit);
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15>');
	mywin.document.write('<tr><td colspan=2><center><b>'+fornam+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center></td></tr>');
	mywin.document.write('<tr><td style="vertical-align:top"><center><b><u>INCOME & EXPNSES '+tratyp+' '+jamkha+' VOUCHER </u></center>');
	mywin.document.write('<table id="innvou" border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Head Name</td>');
	mywin.document.write('<td rowspan=2><b>Sub-Head Name / <br> Cheque No</td><td colspan=2><b><center>Debit</center></td><td colspan=2><b><center>Credit</center></td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+'</td><td><b>'+subnam+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td></tr>');
	if(cascon==1)//Cash
		mywin.document.write('<tr><td><b>2</td><td><b>Cash Account</td><td>&nbsp;</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	else if(cascon==2)//Contra
		mywin.document.write('<tr><td><b>2</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td><td align="right"><b>'+totkhacas+'</td><td align="right"><b>'+totkhacon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td><td align="right"><b>'+totjamcas+'</td><td align="right"><b>'+totjamcon+'</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' '+paityp+' /- <br>');
	mywin.document.write(' Narration : '+nar+'.</td>');
	subdiv(mywin);
}
function subdiv(mywin)
{
	if(cascon==1)
	{
		var dentable=document.getElementById("table1");
		var rowcount=dentable.rows.length;
		mywin.document.write('<td style="vertical-align:top"><center><b><u>DENOMINATION</u><br><br><table id="voutable1" border=2 cellspacing=0 cellpadding=0><tr><td><b>Denom</td><td><b>No.of</td><td><b>Amt</td></tr>');
		var vouta1=mywin.document.getElementById("voutable1");
		vouta1.style.fontSize=14;
		for(var i=0;i<rowcount-2;i++)
		{
			//if(Number(document.form.cas[i].value)>0)
				mywin.document.write('<tr><td align="right" style="margin-right:10px" ><b>'+document.form.din[i].value+'</td><td align="right" style="margin-right:10px"><b>'+document.form.qua[i].value+'</td><td align="right" style="margin-right:10px"><b>'+document.form.cas[i].value+'</td></tr>');
		}
		mywin.document.write('<tr><td align="right" style="margin-right:10px"><b><u>Total</td><td align="right" style="margin-right:10px"><b>'+document.getElementById('quatot').innerHTML+'</td><td align="right" style="margin-right:10px"><b>'+document.getElementById('castot').innerHTML+'</td></tr>');
		mywin.document.write('</table></td>');
	}
	if(voutyp==11 || voutyp==12)
		mywin.document.write('</tr><tr><td colspan=2><b><center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO');
	else
		mywin.document.write('</tr><tr><td colspan=2><b><center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font>');
	mywin.document.write('</td></tr></table></center></body></html>');
	var vouta=mywin.document.getElementById("voutable");
		vouta.style.position="relative";
		var wm=mywin.document.createElement("div");
		wm.className="voucher-watermark";
		wm.style.position="absolute";
		wm.style.left="50%";
		wm.style.top="90px";
		wm.style.transform="translateX(-50%)";
		wm.style.fontSize="80px";
		wm.style.fontWeight="700";
		wm.style.letterSpacing="6px";
		wm.style.color="rgba(80,80,80,0.22)";
		wm.style.pointerEvents="none";
		wm.style.userSelect="none";
		wm.style.whiteSpace="nowrap";
		wm.style.zIndex="1";
		wm.innerHTML=watermarkText;
		vouta.appendChild(wm);
	vouta.style.fontSize=14;
	var vouta1=mywin.document.getElementById("innvou");
	vouta1.style.fontSize=14;
	 ///////////////////////////////////////////////////////////////////////////////////////////////////////
	//Export To Excel File///////////////////////////////////////////////
	var table=mywin.document.getElementById('voutable');
	var html=voutit+"\n \n"+table.outerHTML;
	//var html=table.outerHTML;
	window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
}
/* function mistransaction()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	mywin.document.write('<html><head>'); //Header File
	mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15 max-width=70%>');
	mywin.document.write('<tr><td><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Account.No: '+shanum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center>');
	mywin.document.write('<hr><center><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write(' Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<stable border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><b>Debit</td><td colspan=2><b>Credit</td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Interest Amount</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	if(traby1==1)//Cash
		mywin.document.write('<tr><td><b>2</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td></tr>');
	else if(traby1==2)//Contra
		mywin.document.write('<tr><td><b>2</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td></tr>');
	else
		mywin.document.write('<tr><td><b>2</td><td><b>'+sbaccnam+'</td><td><b>'+sbaccno+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' Paid /- <br>');
	mywin.document.write(' Narration : '+nar+'.<br><br>');
	mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font>');
	mywin.document.write('</td></tr></table></center></body></html>');
	///////////////////////////////////////////////////////////////////////////////////////////////////////
	//Export To Excel File///////////////////////////////////////////////
	var table=mywin.document.getElementById('voutable');
	var html=table.outerHTML;
	window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
} */
/* function pigmyagentposting()
{
	///////////Voucher Design///////////////////////
						var mywin=window.open('');
						mywin.document.write('<html><head>'); //Header File
						mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
						mywin.document.write('<center><table  border=2 cellspacing=0 cellpadding=0 max-width=70%>');
						mywin.document.write('<tr><td><center><br><b>'+'".$fornam."'+'  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Agent.No: '+shanum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center><br>');
						mywin.document.write('<hr><center><br><u>'+heanam+'  '+tratyp+'  '+'".$jamkha."'+' VOUCHER </u></center><br>');
						mywin.document.write('&nbsp; &nbsp; &nbsp; Mr/Mrs : '+cusnam+'<br><br>');
						mywin.document.write(' <table><tr><td>&nbsp; &nbsp; &nbsp;<b> Amount : </td><td><table  border=2 cellspacing=0 cellpadding=0><tr><td><b>'+traamo2+'</td></tr></table></td></tr></table>  <br>');
						mywin.document.write('&nbsp; &nbsp; &nbsp; In Words : '+wordsname+' /-  '+'".$paityp."'+'.<br><br><br>');
						mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font><br><br><br>');
						mywin.document.write('</td></tr></table></center></body></html>');
						//////////////////////////////////////////////////////////////////
						//Export To Excel File///////////////////////////////////////////////
	var table=mywin.document.getElementById('voutable');
	var html=table.outerHTML;
	window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
} */
/* function pigmyaccountposting()
{
	/////////////Voucher Printing/////////////////////
						var mywin=window.open('');
						mywin.document.write('<html><head>'); //Header File
						mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
						mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=0 max-width=70%>');
						mywin.document.write('<tr><td><center><br><b>Form-43(PIS) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Agent.No: '+shanum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center><br>');
						mywin.document.write('<hr><center><br><u>'+heanam+'  '+tratyp+'  CREDIT VOUCHER </u></center><br>');
						mywin.document.write('&nbsp; &nbsp; &nbsp; Mr/Mrs : '+shaholnam+'<br><br>');
						var traamo2=Number(totjam).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totjam).toFixed(2);
						var wordsname=numbertoword(traamo1);
						mywin.document.write(' <table><tr><td>&nbsp; &nbsp; &nbsp;<b> Amount : </td><td><table  border=2 cellspacing=0 cellpadding=0><tr><td><b>'+traamo2+'</td></tr></table></td></tr></table>  <br>');
						mywin.document.write('&nbsp; &nbsp; &nbsp; In Words : '+wordsname+' /-  Received.<br><br><br>');
						mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+shaholnam+')</font><br><br><br>');
						mywin.document.write('</td></tr></table></center></body></html>');
						//////////////////////////////////////////////////////////////////
						////////Exporting into Excel File/////////////////////////////
						//excel
						var table=mywin.document.getElementById('voutable');
						var html=table.outerHTML;
						window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
} */
/* function pigmypartpayment()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	mywin.document.write('<html><head>'); //Header File
	mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15 max-width=70%>');
	mywin.document.write('<tr><td><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Account.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center>');
	mywin.document.write('<hr><center><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write(' Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<table border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><b>Debit</td><td colspan=2><b>Credit</td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Amount</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	if(traby1==1)//Cash
		mywin.document.write('<tr><td><b>2</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td></tr>');
	else if(traby1==2)//Contra
		mywin.document.write('<tr><td><b>2</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' Paid /- <br><br>');
	mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font>');
	mywin.document.write('</td></tr></table></center></body></html>');
	///////////////////////////////////////////////////////////////////////////////////////////////////////
	//Export To Excel File///////////////////////////////////////////////
					var table=mywin.document.getElementById('voutable');
					var html=table.outerHTML;
					window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
					
} */
/* function pigmyagentcomm()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	mywin.document.write('<html><head>'); //Header File
	mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15 max-width=70%>');
	mywin.document.write('<tr><td><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Agent.No: '+agenum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center>');
	mywin.document.write('<hr><center><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write(' Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<table border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><b>Debit</td><td colspan=2><b>Credit</td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Commission Amount</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	if(traby1==1)//Cash
		mywin.document.write('<tr><td><b>2</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td></tr>');
	else if(traby1==2)//Contra
		mywin.document.write('<tr><td><b>2</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td></tr>');
	else
		mywin.document.write('<tr><td><b>2</td><td><b>'+sbaccnam+'</td><td><b>'+sbaccno+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' Paid /- <br>');
	mywin.document.write(' Narration : '+nar+'.<br><br>');
	mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font>');
	mywin.document.write('</td></tr></table></center></body></html>');
	///////////////////////////////////////////////////////////////////////////////////////////////////////
	//Export To Excel File///////////////////////////////////////////////
	var table=mywin.document.getElementById('voutable');
	var html=table.outerHTML;
	window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
} */
/* function newrd()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	mywin.document.write('<html><head>'); //Header File
	mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=0 max-width=70%>');
	mywin.document.write('<tr><td><center><br><b>Form-43(PIS) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Account.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center>');
	mywin.document.write('<hr><center><u>'+heanam+'  CASH CREDIT VOUCHER </u></center><br>');
	mywin.document.write('&nbsp; &nbsp; &nbsp; Mr/Mrs : '+cusnam+'<br>');
	var traamo2=Number(totjam).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
	var traamo1=Number(totjam).toFixed(2);
	var wordsname=numbertoword(traamo1);
	mywin.document.write(' <table><tr><td>&nbsp; &nbsp; &nbsp;<b> Amount : </td><td><table  border=2 cellspacing=0 cellpadding=0><tr><td><b>'+traamo2+'</td></tr></table></td></tr></table>');
	mywin.document.write('&nbsp; &nbsp; &nbsp; In Words : '+wordsname+' /-  Received.<br><br>');
	mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font><br>');
	mywin.document.write('</td></tr></table></center></body></html>');
	//////////////////////////////////////////////////////////////////
	//Export To Excel File///////////////////////////////////////////////
	var table=mywin.document.getElementById('voutable');
	var html=table.outerHTML;
	window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
} */
/* function rddeposit()
{
	/////////////Voucher Printing/////////////////////
						var mywin=window.open('');
						mywin.document.write('<html><head>'); //Header File
						mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
						mywin.document.write('<center><table  border=2 cellspacing=0 cellpadding=0 max-width=70%>');
						mywin.document.write('<tr><td><center><br><b>Form-43(PIS) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Account.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center><br>');
						mywin.document.write('<hr><center><br><u>'+heanam+' '+tratyp+' CREDIT VOUCHER </u></center><br>');
						mywin.document.write('&nbsp; &nbsp; &nbsp; Mr/Mrs : '+cusnam+'<br><br>');
						var traamo2=Number(totjam).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totjam).toFixed(2);
						var wordsname=numbertoword(traamo1);
						mywin.document.write(' <table><tr><td>&nbsp; &nbsp; &nbsp;<b> Amount : </td><td><table  border=2 cellspacing=0 cellpadding=0><tr><td><b>'+traamo2+'</td></tr></table></td></tr></table>  <br>');
						mywin.document.write('&nbsp; &nbsp; &nbsp; In Words : '+wordsname+' /-  Received.<br><br><br>');
						mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font><br><br><br>');
						mywin.document.write('</td></tr></table></center></body></html>');
						//////////////////////////////////////////////////////////////////
						//Export To Excel File///////////////////////////////////////////////
	var table=mywin.document.getElementById('voutable');
	var html=table.outerHTML;
	window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
} */
/* function installmentloandeb()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	mywin.document.write('<html><head>'); //Header File
	mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
	mywin.document.write('<center><table  border=2 cellspacing=0 cellpadding=15 max-width=70%>');
	mywin.document.write('<tr><td><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Loan.No: '+shanum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center>');
	mywin.document.write('<hr><center><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write(' Mr/Mrs : '+loanernam+'<br>');
	mywin.document.write('<table border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><b>Debit</td><td colspan=2><b>Credit</td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Amount</td><td>&nbsp;</td><td ><b>'+loacas+'</td><td><b>'+loacon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	if(traby1==1)//Cash
		mywin.document.write('<tr><td><b>2</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td ><b>'+loacas+'</td><td ><b>'+loacon+'</td></tr>');
	else if(traby1==2)//Contra
		mywin.document.write('<tr><td><b>2</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td><b>'+loacas+'</td><td><b>'+loacon+'</td></tr>');
	else
		mywin.document.write('<tr><td><b>2</td><td><b>'+sbaccnam+'</td><td><b>'+sbaccno+'</td><td>&nbsp;</td><td>&nbsp;</td><td ><b>'+loacas+'</td><td><b>'+loacon+'</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td><b>'+loacas+'</td><td ><b>'+loacon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' Paid /- <br>');
	mywin.document.write(' Narration : '+nar+'.<br><br>');
	mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+loanernam+')</font>');
	mywin.document.write('</td></tr></table></center></body></html>');
	///////////////////////////////////////////////////////////////////////////////////////////////////////
	//Export To Excel File///////////////////////////////////////////////
	var table=mywin.document.getElementById('voutable');
	var html=table.outerHTML;
	window.location =URL.createObjectURL(new Blob([html], {type:'application/vnd.ms-excel'}));
} */
/* function closepigmy()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	mywin.document.write('<html><head>'); //Header File
	mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15 max-width=70%>');
	mywin.document.write('<tr><td><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Account.No: '+shanum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center>');
	mywin.document.write('<hr><center><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write(' Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<table border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><b>Debit</td><td colspan=2><b>Credit</td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Amount</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('<tr><td><b>2</td><td><b>Interest Amount</td><td>&nbsp;</td><td align="right"><b>'+intcas+'</td><td align="right"><b>'+intcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('<tr><td><b>3</td><td><b>Receivable Interest Amount</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+comcas+'</td><td align="right"><b>'+comcon+'</td></tr>');
	if(traby1==1)//Cash
		mywin.document.write('<tr><td><b>4</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td></tr>');
	else if(traby1==2)//Contra
		mywin.document.write('<tr><td><b>4</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td></tr>');
	else
		mywin.document.write('<tr><td><b>4</td><td><b>'+sbaccnam+'</td><td><b>'+sbaccno+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td></tr>');
	mywin.document.write('<tr><td><b>5</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' Paid /- <br>');
	mywin.document.write(' Narration : '+nar+'.<br><br>');
	mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font>');
	mywin.document.write('</td></tr></table></center></body></html>');
	///////////////////////////////////////////////////////////////////////////////////////////////////////
} */
/* function closerd()
{
	/////////////Voucher Printing/////////////////////
	var mywin=window.open('');
	mywin.document.write('<html><head>'); //Header File
	mywin.document.write('<style>@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}</style></head><body>'); 
	mywin.document.write('<center><table id="voutable" border=2 cellspacing=0 cellpadding=15 max-width=70%>');
	mywin.document.write('<tr><td><center><b>Form-36(PV) &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Voucher.No: '+vounum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  Account.No: '+accnum+' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Date: '+dat+'</center>');
	mywin.document.write('<hr><center><u>'+heanam+' '+tratyp+'  DEBIT VOUCHER </u></center>');
	mywin.document.write(' Mr/Mrs : '+cusnam+'<br>');
	mywin.document.write('<table border=2 cellspacing=0 cellpadding=0><tr><td rowspan=2><b>Sl.No</td><td rowspan=2><b>Calculation Heads</td>');
	mywin.document.write('<td rowspan=2><b>Acc.No/<br>Cheque.No</td><td colspan=2><b>Debit</td><td colspan=2><b>Credit</td></tr>');
	mywin.document.write('<tr><td><b>Cash</td><td><b>Contra</td><td><b>Cash</td><td><b>Contra</td></tr>');
	mywin.document.write('<tr><td><b>1</td><td><b>'+heanam+' Amount</td><td>&nbsp;</td><td align="right"><b>'+witcas+'</td><td align="right"><b>'+witcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('<tr><td><b>2</td><td><b>Interest Amount</td><td>&nbsp;</td><td align="right"><b>'+intcas+'</td><td align="right"><b>'+intcon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	if(traby1==1)//Cash
		mywin.document.write('<tr><td><b>3</td><td><b>Cash Account</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td></tr>');
	else if(traby1==2)//Contra
		mywin.document.write('<tr><td><b>3</td><td><b>Contra Account</td><td><b>'+chenum+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td></tr>');
	else
		mywin.document.write('<tr><td><b>3</td><td><b>'+sbaccnam+'</td><td><b>'+sbaccno+'</td><td>&nbsp;</td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td></tr>');
	mywin.document.write('<tr><td><b>4</td><td><b>Total Voucher Amount </td><td>&nbsp;</td><td align="right"><b>'+totvoucas+'</td><td align="right"><b>'+totvoucon+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>');
	mywin.document.write('</table></center>');
	mywin.document.write(' In Words : '+wordsname+' Paid /- <br>');
	mywin.document.write(' Narration : '+nar+'.<br><br>');
	mywin.document.write('<center>Cashier &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   Accountant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  CEO/Ast CEO &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font size=1>('+cusnam+')</font>');
	mywin.document.write('</td></tr></table></center></body></html>');
	///////////////////////////////////////////////////////////////////////////////////////////////////////
} */