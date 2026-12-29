<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>tj_query</title>

        <!-- CSS FILES -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100;300;400;600;700&display=swap" rel="stylesheet">

        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/owl.carousel.min.css" rel="stylesheet">

        <link href="css/owl.theme.default.min.css" rel="stylesheet">

        <link href="css/tooplate-gotto-job.css" rel="stylesheet">
    </head>



<?php
    // DB connect
    $dbconn = pg_connect("host=127.0.0.1 dbname=testdb user=postgres password=YOUR_PASSWORD ")
    or die('Could not connect: ' . pg_last_error());
    if($dbconn){    echo "== DB connected  ==<br>"; }
    else{           echo "== DB disconnected ! ==<br>";}

    /*
    $sql="SELECT * 
    FROM cases".";";
    $result = pg_query($dbconn, $sql);
    echo $sql;
    if (!$result) {  die("Query failed: " . pg_last_error($dbconn));  }
    echo "<table class='table result-table' ><tr>"; //echo "<table border='1'><tr>";

    for ($i = 0; $i < pg_num_fields($result); $i++) {
        $columnInfo = pg_field_name($result, $i);
        echo "<th>$columnInfo</th>";
    }
    echo "</tr>";

    // Display rows
    while ($row = pg_fetch_row($result)) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>$value</td>";
        }
        echo "</tr>";
    }

    echo "</table>";

    // Close the connection
    pg_close($dbconn);
    */




            
    // Collect user inputs from the form
    if ($_SERVER["REQUEST_METHOD"] == "post"){
            echo "post method <br>";
        

        $pname_f = isset($_POST['pname_f']) ? $_POST['pname_f'] : '';
        $pname_l = isset($_POST['pname_l']) ? $_POST['pname_l'] : '';
        $sname_f = isset($_POST['sname_f']) ? $_POST['sname_f'] : '';
        $sname_l = isset($_POST['sname_l']) ? $_POST['sname_l'] : '';
        $level = isset($_POST['level']) ? $_POST['level'] : '';
        $position = isset($_POST['position']) ? $_POST['position'] : '';

        echo "pname_f",$pname_f,"<br>";
        echo "sname_l",$sname_l,"<br>";
        echo "pname_l",$pname_l,"<br>";
        echo "level",$level,"<br>";
        
        // Validate and sanitize user inputs if needed

        // Construct and execute the SQL command based on the collected inputs

        if ($level != '' || $position != ''){
            $sql ="SELECT pl.pname, pl.position, ca.level, ca.surgery_date, ca.sid
            FROM cases ca, players pl
            WHERE pl.position='$position' and ca.level='$level'
            and ca.pid=pl.pid ".";";

        } else{
            $sql="SELECT * 
            FROM players pl".";";
        }

    
        echo $sql; 
    
        /*$sql="SELECT * 
        FROM players pl".";";*/

        $result = pg_query($dbconn, $sql);
        echo $sql;

        if (!$result) {  die("Query failed: " . pg_last_error($dbconn));  }

        
        // Display column headers
        /*echo "<h2>Query Results</h2>";*/

        echo "<table class='table result-table' ><tr>"; //echo "<table border='1'><tr>";
    
        for ($i = 0; $i < pg_num_fields($result); $i++) {
            $columnInfo = pg_field_name($result, $i);
            echo "<th>$columnInfo</th>";
        }
        echo "</tr>";

        // Display rows
        while ($row = pg_fetch_row($result)) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>$value</td>";
            }
            echo "</tr>";
        }

        echo "</table>";

        // Close the connection
        pg_close($dbconn);
    }            
?>
</html>