<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>player_injury</title>

        <!-- CSS FILES -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100;300;400;600;700&display=swap" rel="stylesheet">

        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/owl.carousel.min.css" rel="stylesheet">

        <link href="css/owl.theme.default.min.css" rel="stylesheet">

        <link href="css/tooplate-gotto-job.css" rel="stylesheet">

        
        <?php
                function print_result_table($dbconn, $sql)
                {
                    
                    $result = pg_query($dbconn, $sql);
                    if (!$result) {  die("Query failed: " . pg_last_error($dbconn));  }
                    // Display column headers
                    /*echo "<h2>Query Results</h2>";*/
                    
                    echo "<table class='table result-table ' >";
                    echo "<tr>";
                    for ($i = 0; $i < pg_num_fields($result); $i++) {
                        $columnInfo = pg_field_name($result, $i);
                        echo "<th>$columnInfo</th>";
                    }
                    echo "</tr>";

                    // Display rows
                    // design player's name as a link
                    //echo "<a href='player_info.php?player=$playerName'>$playerName</a><br>";

                    while ($row = pg_fetch_row($result)) {
                        echo "<tr>";
                        foreach ($row as $value) {
                            echo "<td>$value</td>";
                        }
                        echo "</tr>";
                    }
                    echo "</table>";
                    pg_close($dbconn);
                }
        ?>
       
        <?php
            function input_validate($pname_f,$pname_l)
            {
            
               

            if ( (!is_string($pname_f)) || (!is_string($pname_l))  ){
                $error_message = "Invalid input type. Please enter a valid string for name searching.";
                echo json_encode(['error' => $error_message]);
                exit(); }
          
            if (strpbrk($pname_f, '0123456789') !== false) {
                $error_message = "Invalid input type. Please enter a valid string for Player's first name searching.";
                echo json_encode(['error' => $error_message]);
                exit(); }
            if (strpbrk($pname_l, '0123456789') !== false) {
                $error_message = "Invalid input type. Please enter a valid string for Player's last name searching.";
                echo json_encode(['error' => $error_message]);
                exit(); }

           
            }
        ?>
        
<!--

Tooplate 2134 Gotto Job

https://www.tooplate.com/view/2134-gotto-job

Bootstrap 5 HTML CSS Template

-->
</head>
    
    <body id="top">

    <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" >
                    <img src="images/TJSDBlogo.JPG" class="img-fluid logo-image">

                    <div class="d-flex flex-column">
                        <strong class="logo-text">TJSDB</strong>
                        <small class="logo-slogan">medical database</small>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav align-items-center ms-lg-5">
                        <li class="nav-item">
                            <a class="nav-link" href="major.php">Homepage</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="about.php">About TJSDB</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pages</a>

                            <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                                <li><a class="dropdown-item active" href="player_injury.php">Player Injury Record</a></li>

                                <li><a class="dropdown-item" href="surgeon_info.php">Surgeon Information</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact</a>
                        </li>

                       
                    </ul>
                </div>
            </div>
        </nav>

        <main>

            <header class="site-header">
                <div class="section-overlay"></div>

                <div class="container">
                    <div class="row">
                        
                        <div class="col-lg-12 col-12 text-center">
                            <h1 class="text-white">Tommy John Surgery Medical Database</h1>
                            <p class="text-white">An epochal surgery saved the careers of countless baseball pitchers</p>

                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center">
                                    <li class="breadcrumb-item"><a href="major.php">Home</a></li>

                                    <li class="breadcrumb-item active" aria-current="page">Player Injured History Searching</li>
                                </ol>
                            </nav>
                        </div>

                    </div>
                </div>
            </header>

            <section class="section-padding pb-0 d-flex justify-content-center align-items-center">
            <div class="container">
                    <div class="row">

                        <div class="col-lg-12 col-12">
                            <form class="custom-form hero-form" action="player_injury.php" method="GET"> <!-- role="form">-->
                                <h3 class="text-white mb-2">Search Player's Injured History</h3>
                                
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="input-group">                                     
                                                <span class="input-group-text" id="basic-addon1"><i class="bi-person custom-icon"></i></span>
                                                <input type="text" class="form-control" id="pname_f" name="pname_f" placeholder="Enter Player's first name ex: Daniel">
                                                <input type="text" class="form-control" id="pname_l" name="pname_l" placeholder="Enter Player's last name ex: Hudson">                       
                                        </div>
                                    </div>


                                    <div class="col-lg-12 col-12">
                                        <button type="submit" class="form-control">
                                            Search Case
                                        </button>
                                    </div>

                                    <div class="col-12">
                                        
                                    </div>
                                </div>
                            </form>
                        </div>

                       

                    </div>
                </div>
               
            </section>


            <section class="job-section section-padding">
                <div class="container">
                    <div class="row align-items-center">

                        <div class="col-lg-6 col-12 mb-lg-4">
                            <h3>Results of Query</h3>
                        </div>
                    </div>
                       
                    <?php
                    // DB connect
                    $dbconn = pg_connect("host=127.0.0.1 dbname=testdb user=postgres password=YOUR_PASSWORD port=5432")
                    or die('Could not connect: ' . pg_last_error());
                    //if($dbconn){    echo "== DB connected  ==<br>"; }
                    //else{           echo "== DB disconnected ! ==<br>";} 

                    // Collect user inputs from the form
                    if ($_SERVER["REQUEST_METHOD"] == "GET") {
                    //pname sname
                    $pname_f = isset($_GET['pname_f']) ? $_GET['pname_f'] : '';
                    $pname_l = isset($_GET['pname_l']) ? $_GET['pname_l'] : '';
                    

                    // Validate and sanitize user inputs 
                    input_validate($pname_f,$pname_l);
                    //assembly SQL for displayed columns
                    $sql = "SELECT pl.pname, inj.team, inj.injury_date, inj.injured_list, inj.reason
                    FROM injury inj
                    JOIN players pl ON pl.pid=inj.pid";

                    $pname_f=ucfirst($pname_f);
                    $pname_l=ucfirst($pname_l);
                    if (($pname_f !='')||($pname_l !='')){ $sql .= " AND pl.pname='$pname_f $pname_l'"; }

                    $sql .= " ORDER BY inj.injury_date DESC".";";
                    //echo $sql;
                    if ( ($pname_f=='')&&($pname_l=='')  ){
                    }
                    else{
                    print_result_table($dbconn, $sql); // Execute the query
                    }

                    }
                    ?>   

                    
                </div>
            </section>


     
        </main>

        <footer class="site-footer">
            <div class="container">
                
            </div>

            <div class="site-footer-bottom">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-4 col-12 d-flex align-items-center">
                            <p class="copyright-text">Copyright ©  TJSDB 2024</p>

                            <ul class="footer-menu d-flex">
                                <li class="footer-menu-item"><a href="#" class="footer-menu-link">Privacy Policy</a></li>

                                <li class="footer-menu-item"><a href="#" class="footer-menu-link">Terms</a></li>
                            </ul>
                        </div>

                        <div class="col-lg-5 col-12 mt-2 mt-lg-0">
                            <ul class="social-icon">
                                <li class="social-icon-item">
                                    <a href="#" class="social-icon-link bi-twitter"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a href="#" class="social-icon-link bi-facebook"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a href="#" class="social-icon-link bi-linkedin"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a href="#" class="social-icon-link bi-instagram"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a href="#" class="social-icon-link bi-youtube"></a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-3 col-12 mt-2 d-flex align-items-center mt-lg-0">
                            <p>Design: <a class="sponsored-link" rel="sponsored" href="https://www.tooplate.com" target="_blank">Tooplate</a></p>
                        </div>

                        <a class="back-top-icon bi-arrow-up smoothscroll d-flex justify-content-center align-items-center" href="#top"></a>

                    </div>
                </div>
            </div>
        </footer>

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/owl.carousel.min.js"></script>
        <script src="js/counter.js"></script>
        <script src="js/custom.js"></script>

    </body>
</html>