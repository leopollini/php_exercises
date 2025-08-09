<!-- Base page. (almost) Never changed from Zero verion of MiniTable -->


<?php
	error_reporting(E_ALL);             // Added in Fourth version
	ini_set('display_errors', 1);       // Added in Fourth version
	require_once "MiniTable4.php";
	
	$tabl = new MiniTable(table_id: "finetable");
?>

<!DOCTYPE html>

<style>
table, th {
	border:2px solid black;
}

	td {
	border:1px solid black;
	text-align: center;
}

span {
	border:2px solid black;
	text-align: center;
}

#inputform {
	border:1px black;
	display: none;
}

#dropbuttondiv {
	position:absolute;
	bottom:20px;
	right:30px;
}

</style>

<html>
	<head>
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		<title>PHP Testen</title>
	</head>
	<body>
		<?php
			$tabl->printTable();
		?>
		<br>

		<!-- Form + button style imput field -->
		<form id="inputform" action="newRow.php" method="GET" autocomplete="off">
			<input type="text" id="name" name="name" placeholder="name" reqied="true">
			<br>
			<input type="text" id="surname" name="surname" placeholder="surname">
			<br>
			<input type="text" id="email" name="email" placeholder="email">
			<br>
			<input type="text" id="bday" name="bday" placeholder="bday">
			<br>
			<button type="submit" id="submitbutton">Submit</button>
		</form>
		
		<button type="button" id="addform">add new content</button>
		<button type="button" id="update_row" style="display:none">update content</button>
		<br>
		
		<div id="dropbuttondiv">
			<form action="newRow.php" method="GET">
				<input type="hidden" name="drop" value="true" />
				<button type="submit">Drop Content</button>
			</form>
		</div>
		
		
		<script>

			var modifying_tid = -1; // should always be -1 untill a table row is selected
			var selected_tr;
			
			function restoreRow()
			{
				if (selected_tr)
					selected_tr.find('td:not(.field_tid)').prop('contenteditable', false).css({'background-color':'transparent'});
				selected_tr = null;
				modifying_tid = -1;
				$("#update_row").hide();
			}
			function touchRowTid() {
				if (modifying_tid != -1) restoreRow();
				modifying_tid = parseInt($(this).text());

				$("#update_row").show();

				// console.log("clicked on " + modifying_tid);
				// console.log(this);
				selected_tr = $(this).closest("tr");
				// console.log(selected_tr);

				selected_tr.find('td:not(.field_tid)').prop('contenteditable', true).css({'background-color':'#ccc'});
				
				const namefield = selected_tr.find('.field_name')
				namefield.focus();

				var textLength = namefield.contents()[0].length;
				var range = document.createRange();
				var sel = window.getSelection();
				range.setStart(namefield.contents()[0], textLength);
				range.collapse(true);
				sel.removeAllRanges();
				sel.addRange(range);

				console.log(namefield);
			}

			$(function() {
				$("#addform").click(function() {
					$("#inputform").show();
					$("#addform").hide();
				});
				$("#submitbutton").click(function() {
					$("#inputform").hide();
					$("#addform").show();
				});
				$("#inputform").submit(function() {
					event.preventDefault();
					
					var $form = $(this),
					url = $form.attr('action');

					/* Send the data using post with element id name and name2*/

					var posting = $.get(url, {
						name: $('#name').val(),
						surname: $('#surname').val(),
						email: $('#email').val(),
						bday: $('#bday').val()
					});

					/* Alerts the results */
					posting.done(function(data) {
						// alert("Thank yoo");
						console.log("'"+data.trim()+"'");
						if (data.trim() == "{}")
							return ;
						// console.log(data.trim() == "{}");
						res = JSON.parse(data);
						console.log(res);
						$("#finetable").append(`<tr>
						<td class="field_tid" data-tid=`+res.tid+`>`+res.tid+`</td>
						<td class="field_name">`+res.name+`</td>
						<td class="field_surname">`+res.surname+`</td>
						<td class="field_email">`+res.email+`</td>
						<td class="field_bday">`+res.bday+`</td>
						</tr>`)
						$("#finetable [data-tid="+res.tid+"]").click(touchRowTid);
						
					});
					posting.fail(function() {
						alert("Failed");
					});

				});

				$("#finetable [data-tid]").each(function() {
					$(this).click(touchRowTid);
				})

				$("#update_row").click(function() {
					console.log("updating");

					var send_data = {
						tid: modifying_tid,
						name: selected_tr.find(".field_name").text(),
						surname: selected_tr.find(".field_surname").text(),
						email: selected_tr.find(".field_email").text(),
						bday: selected_tr.find(".field_bday").text()
					};

					console.log(send_data);

					var posting = $.get("updateRow.php", send_data);

					/* Alerts the results */
					posting.done(function(data) {
						alert("Thank yoo");
						console.log("'"+data.trim()+"'");
						if (data.trim() == "{}")
							return ;
						// console.log(data.trim() == "{}");
						res = JSON.parse(data);
						console.log(res);
					});
					posting.fail(function() {
						alert("Failed");
					});

					$(this).hide();
					modifying_tid = -1;
				});
	
				$(document).on("keyup", function (e) {var code = e.keyCode || e.which; if (code == 27) {restoreRow(); }});
			});
		</script>
	</body>
</html>
