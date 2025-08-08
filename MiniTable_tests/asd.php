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

#inputform {
    border:1px black;
    /* display: none; */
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
        
        <button type="button" id="addform">aggiungi</button>
        <br>
        
        <div id="dropbuttondiv">
            <form action="newRow.php" method="GET">
                <input type="hidden" name="drop" value="true" />
                <button type="submit">Drop Content</button>
            </form>
        </div>
        
        
        <script>
            var modifying_tid = -1;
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
                        <td>`+res.tid+`</td>
                        <td>`+res.name+`</td>
                        <td>`+res.surname+`</td>
                        <td>`+res.email+`</td>
                        <td>`+res.bday+`</td>
                        </tr>`)
                        
                    });
                    posting.fail(function() {
                        alert("Failed");
                    });

                });

                $("#finetable [data-tid]").each(function() {
                    $(this).click(function() {
                        console.log("clicked on");
                        console.log(this);
                        var tr = $(this).closest("tr");
                        console.log(tr);
                        console.log(tr.children("td").eq(0));
                        tr.children("td").eq(0).text("ASASADS");
                    });
                })
            })

        </script>
    </body>
</html>
