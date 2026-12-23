/* mywin.document.body.appendChild(table2);
						//1st Row
						var y=mywin.document.createElement('TR');
						y.setAttribute('id','mytr');
						mywin.document.getElementById('mytable').appendChild(y);
						var z=mywin.document.createElement('TD');
						var t1=mywin.document.createTextNode('JAMA');
						z.appendChild(t1);
						mywin.document.getElementById('mytr').appendChild(z);
						var t2=mywin.document.createTextNode('KARCH');
						z.appendChild(t2);
						mywin.document.getElementById('mytr').appendChild(z);
						//2nd Row
						var y=mywin.document.createElement('TR');
						y.setAttribute('id','mytr1');
						mywin.document.getElementById('mytable').appendChild(y);
						var z=mywin.document.createElement('TD');
						var t1=mywin.document.createTextNode('close Amount: '+'".$_POST['totamo']."');
						z.appendChild(t1);
						mywin.document.getElementById('mytr1').appendChild(z);
						var t2=mywin.document.createTextNode('Comm Amount: '+'".$_POST['com']."');
						z.appendChild(t2);
						mywin.document.getElementById('mytr1').appendChild(z);
						//3rd Row
						var y=mywin.document.createElement('TR');
						y.setAttribute('id','mytr2');
						mywin.document.getElementById('mytable').appendChild(y);
						var z=mywin.document.createElement('TD');
						var t1=mywin.document.createTextNode('Miscellaneous: '+'".$_POST['mis']."');
						z.appendChild(t1);
						mywin.document.getElementById('mytr2').appendChild(z);
						var t2=mywin.document.createTextNode('');
						z.appendChild(t2);
						mywin.document.getElementById('mytr2').appendChild(z);
						//4th Row
						var y=mywin.document.createElement('TR');
						y.setAttribute('id','mytr3');
						mywin.document.getElementById('mytable').appendChild(y);
						var z=mywin.document.createElement('TD');
						var t1=mywin.document.createTextNode('Int Amount: '+'".$_POST['intamo']."');
						z.appendChild(t1);
						mywin.document.getElementById('mytr3').appendChild(z);
						var t2=mywin.document.createTextNode('');
						z.appendChild(t2);
						mywin.document.getElementById('mytr3').appendChild(z); */
						
						
						
							var mywin=window.open('');
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><h3>'+tratyp+' Voucher </h3></center>');
						mywin.document.write('<center><h4>Head Name: '+heanam+'</h4></center>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Pigmy Deposit Name: </b>'+shanameng+'<br>');
						mywin.document.write('<b>Voucher No: </b>'+vounum+'<br>');
						mywin.document.write('<b>Account Holder Name: </b>'+'".$_POST['cusnam']."'+'<br>');
						mywin.document.write('<b>Account No: </b>'+'".$_POST['accnum']."'+'<br>');
						mywin.document.write('<b>Tra Date: </b>'+datoftra+'<br>');

						var table2=document.createElement('TABLE');
						table2.setAttribute('id','mytable');
						var ta=document.getElementById('mytable');
						var rowcount1=table2.rows.length;
						var row=table2.insertRow(rowcount1);
						var tit1=row.insertCell(0);
						tit1.innerHTML='<b>close Amount: </b>'+'".$_POST['totamo']."';
						var tit1=row.insertCell(1);
						tit1.innerHTML='<b>Comm Amount: </b>'+'".$_POST['com']."';
						var rowcount2=table2.rows.length;
						var row=table2.insertRow(rowcount2);
						var tit1=row.insertCell(0);
						tit1.innerHTML='<b>Miscellaneous: </b>'+'".$_POST['mis']."';
						var tit1=row.insertCell(1);
						tit1.innerHTML='';
						var rowcount2=table2.rows.length;
						var row=table2.insertRow(rowcount2);
						var tit1=row.insertCell(0);
						tit1.innerHTML='<b>Int Amount: </b>'+'".$_POST['intamo']."';
						var tit1=row.insertCell(1);
						tit1.innerHTML='';
						
						
						mywin.document.write('<p >'+ta.outerHTML+'</p>'); 
						mywin.document.write('<hr>');
						mywin.document.write('<b>Total Voucher Amount: '+totkar+'<br>');
						mywin.print();
						mywin.close();