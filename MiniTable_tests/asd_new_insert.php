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
		<!-- <form id="inputform" action="newRow.php" method="GET" autocomplete="off">
			<input type="text" id="name" name="name" placeholder="name" reqied="true">
			<br>
			<input type="text" id="surname" name="surname" placeholder="surname">
			<br>
			<input type="text" id="email" name="email" placeholder="email">
			<br>
			<input type="text" id="bday" name="bday" placeholder="bday">
			<br>
			<button type="submit" id="submitbutton">Submit</button>
		</form> -->
		<button type="button" id="sendnewrow">Submit</button>
		<button type="button" id="newrow">add new content</button>
		<button type="button" id="update_row" style="display:none">update content</button>
		<br>
		
		<div id="dropbuttondiv">
			<form action="newRow.php" method="GET">
				<input type="hidden" name="drop" value="true" />
				<button type="submit">Drop Content</button>
			</form>
		</div>
		
		
		<script src="utils.js"></script>
		<script>


			$(function() {
				$("#newrow").click(function() {
					$("#sendnewrow").show();
					if (new_tr)
						return
					// $("#newrow").hide()
					createNewRow({tid:"#", name:"", surname:"", email:"", bday:""});
					var lel = $("#finetable").find(".field_tid");
					lel = lel.eq(lel.length - 1);
					console.log(lel);
					new_tr = lel;
					selected_tr = new_tr;
					selectRow(lel, false);
				});
				$("#sendnewrow").hide().click(function() {
					var row_content = getRowContent(selected_tr);

					console.log("row content:", row_content);
					bad_msg = isRowContentInvalid(row_content);
					if (bad_msg != "")
					{
						alert(bad_msg);
						return;
					}

					$("#sendnewrow").hide();
					
					modifying_tid = -1;
					
					var $form = $(this);
					url = "newRow.php";

					const db_res = sendRowContent(url, row_content);
					if (db_res)
						createNewRow(db_res);
					restoreRow();
					new_tr = 0;
				});

				$("#finetable [data-tid]").each(function() {
					$(this).click(touchRowTid);
				})

				$("#update_row").click(function() {
					console.log("updating");

					var send_data = getRowContent(selected_tr);

					console.log("row content:", send_data);
					bad_msg = isRowContentInvalid(send_data);
					if (bad_msg != null)
					{
						alert(bad_msg);
						return;
					}

					sendRowContent("updateRow.php", send_data)

					$(this).hide();
					restoreRow();
				});
	
				$(document).on("keyup", function (e) {var code = e.keyCode || e.which; if (code == 27) {restoreRow(); }});
			});
		</script>
	</body>
</html>
