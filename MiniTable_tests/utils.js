
var modifying_tid = -1; // should always be -1 untill a table row is selected
var selected_tr;
var new_tr;

function isBlank(str)
{
	return /^[\s]+$/.test(str);
}
function isAlphaWithSpaces(str)
{
	return /^[A-Za-z\s]+$/.test(str);
}
function isValidEmail(email)
{
  return /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email);
}
function isValidDate(str)
{
	console.log("DATEING", str);
	var slash1 = str.indexOf('/');
	var slash2 = str.substring(slash1 + 1).indexOf('/') + slash1 + 1;
	console.log("indexes:",slash1, slash2);
	console.log("lols:");
	console.log(str.substring(0, slash1));
	console.log(str.substring(slash1 + 1, slash2));
	console.log(str.substring(slash2 + 1));
	const d = parseInt(str.substring(0, slash1), 10);
	const m = parseInt(str.substr(slash1 + 1, slash2), 10) - 1; // Month is 0-indexed
	const y = parseInt(str.substring(slash2 + 1), 10);

	console.log("d/m/y0", d, m, y);
	// Step 2: Create a Date object
	const date = new Date(y, m, d);

	// Step 3: Check if the components match (to catch invalid dates like 31/02/2020)
	if (
		date.getFullYear() === y &&
		date.getMonth() === m &&
		date.getDate() === d)
		return true;
	return false;
}
function isRowContentInvalid(data)
{
	if (!isAlphaWithSpaces(data.name) || isBlank(data.name))
		return "Bad name";
	if (!isAlphaWithSpaces(data.surname) || isBlank(data.surname))
		return "Bad surname";
	if (!isValidEmail(data.email))
		return "Bad email";
	if (!isValidDate(data.bday))
		return "Bad birthday date";
	return "";
}
function deleteNewTr()
{
	console.log("deleting inserted row");
	if (new_tr) new_tr.parent().remove();
	$("#sendnewrow").hide();
	new_tr = null;
}
function restoreRow()
{
	if (selected_tr)
		selected_tr.find('td:not(.field_tid)').prop('contenteditable', false).css({'background-color':'transparent'});
	selected_tr = null;
	modifying_tid = -1;
	$("#update_row").hide();
}
function touchRowTid()
{
	selectRow($(this));
}
function selectRow(tid_cell, show_update_button = true) {
	if (modifying_tid != -1) restoreRow();
	modifying_tid = parseInt(tid_cell.text());

	if (show_update_button) $("#update_row").show();
	if (new_tr != selected_tr) deleteNewTr();

	console.log("clicked on " + modifying_tid);
	// console.log(row);
	selected_tr = tid_cell.closest("tr");
	// console.log(selected_tr);

	selected_tr.find('td:not(.field_tid)').prop('contenteditable', true).css({'background-color':'#ccc'});
	
	const namefield = selected_tr.find('.field_name')
	namefield.focus();

	if (namefield.contents()[0])
	{	
		var textLength = namefield.contents()[0].length;
		var range = document.createRange();
		var sel = window.getSelection();
		range.setStart(namefield.contents()[0], textLength);
		range.collapse(true);
		sel.removeAllRanges();
		sel.addRange(range);
	}

	console.log(namefield);
}
function createNewRow(data)
{
	$("#finetable").append(`<tr>
	<td class="field_tid" data-tid="`+data.tid+`">`+data.tid+`</td>
	<td class="field_name">`+data.name+`</td>
	<td class="field_surname">`+data.surname+`</td>
	<td class="field_email">`+data.email+`</td>
	<td class="field_bday">`+data.bday+`</td>
	</tr>`)
	$("#finetable [data-tid='"+data.tid+"']").click(touchRowTid);
}
function fillRow(row, content)
{
	row.find(".field_tid").text(content.name);
	row.find(".field_name").text(content.name);
	row.find(".field_surname").text(content.name);
	row.find(".field_email").text(content.name);
	row.find(".field_bday").text(content.name);
}
function getRowContent(row)
{
	return {
		tid: row.find(".field_tid").text(),
		name: row.find(".field_name").text(),
		surname: row.find(".field_surname").text(),
		email: row.find(".field_email").text(),
		bday: row.find(".field_bday").text()
	};
}
function sendRowContent(url, data)
{
	var posting = $.get(url, data);

	/* Alerts the dataults */
	posting.done(function(res) {
		// alert("Thank yoo");
		console.log("'"+res.trim()+"'");
		if (res.trim() == "{}")
			return ;
		// console.log(res.trim() == "{}");
		json_res = JSON.parse(res);
		console.log(json_res);
		
		return json_res;
	});

	posting.fail(function() {
		alert("Failed");
	});
	return null;
}