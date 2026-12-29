<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>TJS_DB</title>

        <!-- CSS FILES -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100;300;400;600;700&display=swap" rel="stylesheet">

        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/owl.carousel.min.css" rel="stylesheet">

        <link href="css/owl.theme.default.min.css" rel="stylesheet">

        <link href="css/tooplate-gotto-job.css" rel="stylesheet">
        <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">-->

        <?php
                function print_result_table($dbconn, $sql)
                {
                    
                    $result = pg_query($dbconn, $sql);
                    if (!$result) {  die("Query failed: " . pg_last_error($dbconn));  }
                    // Display column headers
                    /*echo "<h2>Query Results</h2>";*/
                    
                    echo "<table class='table result-table' >";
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
            function input_validate($pname_f,$pname_l,$sname_f,$sname_l, $sdate_st,$sdate_en)
            {
       
            if ((!is_string($pname_f)) || (!is_string($pname_l)) || (!is_string($sname_f)) || (!is_string($sname_l)) ){
                $error_message = "Invalid input type. Please enter a valid string for name searching.";
                echo json_encode(['error' => $error_message]);
                exit(); }
            if (strpbrk($sname_f, '0123456789') !== false) {
                $error_message = "Invalid input type. Please enter a valid string for Surgeon's first name searching.";
                echo json_encode(['error' => $error_message]);
                exit(); }
            if (strpbrk($sname_l, '0123456789') !== false) {
                $error_message = "Invalid input type. Please enter a valid string for Surgeon's last name searching.";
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

            if (preg_match('/[a-zA-Z]/', $sdate_st)) {
                // Return an error message to the frontend
                $error_message = "Input date should not include English alphabet characters. Please enter a valid date.";
                echo json_encode(['error' => $error_message]);
                exit(); }
            if (preg_match('/[a-zA-Z]/', $sdate_en)) {
                // Return an error message to the frontend
                $error_message = "Input date should not include English alphabet characters. Please enter a valid date.";
                echo json_encode(['error' => $error_message]);
                exit(); }

            if (((strlen($sdate_st) !== 8)&&(strlen($sdate_st) !== 0)) || ((strlen($sdate_en) !== 8)&&(strlen($sdate_en) !== 0))){
                // Return an error message to the frontend
                $error_message = "Input date should be with a length of 8 characters. Please enter a valid value.";
                echo json_encode(['error' => $error_message]);
                exit();
            }
           
        
            }
        ?>
<!--

Tooplate 2134 Gotto Job

https://www.tooplate.com/view/2134-gotto-job

Bootstrap 5 HTML CSS Template

-->

    </head>
    
    <body class="job-listings-page" id="top">

        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center">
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

                           
                        </div>

                    </div>
                </div>
            </header>

            <section class="section-padding pb-0 d-flex justify-content-center align-items-center">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-12 col-12">
                            <form class="custom-form hero-form" action="major.php" method="GET"> <!-- role="form">-->
                                <h3 class="text-white mb-2">Search your interested case</h3>
                                
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <div class="input-group">                                     
                                                <span class="input-group-text" id="basic-addon1"><i class="bi-person custom-icon"></i></span>
                                                <input type="text" class="form-control" id="pname_f" name="pname_f" placeholder="Enter Player's first name ex: Daniel">
                                                <input type="text" class="form-control" id="pname_l" name="pname_l" placeholder="Enter Player's last name ex: Hudson">                       
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-12">
                                        <!--<label for="s_name">Surgeon</label>-->
                                        <div class="input-group">
                                                <span class="input-group-text" id="basic-addon1"><i class="bi-person custom-icon"></i></span>
                                                <input type="text" class="form-control" id="sname_f" name="sname_f" placeholder="Enter Surgeon's first name ex: Frank">
                                                <input type="text" class="form-control" id="sname_l" name="sname_l" placeholder="Enter Surgeon's last name ex: Jobe">
                                        </div>
                                    </div>

                                    

                                    <!--<div class="col-lg-4 col-md-4 col-12">
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-bar-chart"></i><label for="level">level</label></span>

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="ar_level[]" value="MLB"><label class="form-check-label" for="MLB">MLB</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="ar_level[]" value="AAA"><label class="form-check-label" for="MLB">AAA</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="ar_level[]" value="A"><label class="form-check-label" for="MLB">A</label>
                                            </div>
                                           
                                        </div>
                                    </div>-->

                                    <div class="col-lg-4 col-md-4 col-12">
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-bar-chart"></i></span>
                                            <!-- try using check box -->
                                            <select class="form-select form-control" name="level" id="level" aria-label="Default select example">
                                                <option selected>Level(All)</option>
                                                <option value="MLB">MLB</option>
                                                <option value="AAA">AAA</option>
                                                <option value="AA">AA</option>
                                                <option value="A">A</option>
                                            </select>
                                      
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-4 col-12">
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-grid"></i></span>

                                            <select class="form-select form-control" name="position" id="position" aria-label="Default select example">
                                                <option selected>Position(All)</option>
                                                <option value="P">P</option>
                                                <option value="OF">OF</option>
                                                <option value="IF">IF</option>
                                                <option value="C">C</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-12">
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-calendar-month"></i></span>
                                            <input type="text" class="form-control" id="sdate_st" name="sdate_st" placeholder="surgery date >= ex: 20180101">    
                                                                             
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-12">
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-calendar-month"></i></span>
                                            <input type="text" class="form-control" id="sdate_en" name="sdate_en" placeholder="surgery date <= ex: 20201231">

                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-12">
                                        <div class="input-group">
                                            <!-- <span class="input-group-text" id="basic-addon1"><i class="bi bi-calendar-month"></i></span> -->
                                            <span class="input-group-text" id="basic-addon1"><label for="filter">Display Details</label></span>

                                            <div class="form-control">
                                                <!--<input type="checkbox" class="form-check-input" name="mathCheckbox" id="mathCheckbox">
                                                <label class="form-check-label" for="mathCheckbox">Math</label> -->

                                                <input class="form-check-input" type="checkbox" name="prp" value="prp">
                                                <label class="form-check-label" for="prp">PRP Injection</label>
                                           
                                                <input class="form-check-input" type="checkbox" name="stem" value="stem_cell">
                                                <label class="form-check-label" for="stem">Stem Cell Therapy</label>

                                                <input class="form-check-input" type="checkbox" name="recovery" value="recovery_months">
                                                <label class="form-check-label" for="rehab">TJ surgery recovery months</label>
                                            </div>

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

                        <!--<div class="col-lg-6 col-12"><img src="images/4557388.png" class="hero-image img-fluid" alt=""></div> -->

                    </div>
                </div>
            </section>


            <!--<section class="job-section section-padding">-->
            <!--<div class="container">-->
            <!--<div class="row align-items-center">-->
            
         
          
            <section class="job-section section-padding">
                <div class="container">
                <div class="row">
            
                    
                <div class="col-md-5">
                    <h3>Results of Query</h3>
                </div>

                <div class="col-md-7">

                    <div class="accordion" id="accordionExample">
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <strong>How to read the columns of query result</strong>
                        </button>
                        </h2>

                        <div id="collapseOne" class="accordion-collapse collapse " aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                        
                            <div class="accordion" id="accordionExample3">


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading3One">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3One" aria-expanded="true" aria-controls="collapse3One">
                                        <strong>Player</strong>
                                    </button>
                                    </h2>
                                    <div id="collapse3One" class="accordion-collapse collapse " aria-labelledby="heading3One" data-bs-parent="#accordionExample3">
                                    <div class="accordion-body">
                                        <p>pname: player's name<br>
                                        team: the team that the player is affiliated with on the day of the surgery.<br>
                                        </p>
                                    </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading3Two">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3Two" aria-expanded="false" aria-controls="collapse3Two">
                                        <strong>Surgery</strong>
                                    </button>
                                    </h2>
                                    <div id="collapse3Two" class="accordion-collapse collapse" aria-labelledby="heading3Two" data-bs-parent="#accordionExample3">
                                    <div class="accordion-body">
                                        <p>PRP: Platelet-Rich Plasma injection for ligament tear injury 'Y' is yes, 'N' is no<br>
                                        stem_cell: Stem Cell Therapy for ligament tear injury 'Y' is yes, 'N' is no<br>
                                        arm L: surgery on left arm<br>
                                        arm R: surgery on right arm<br>
                                        arm L*: surgery on left arm, but it's not the throwing-arm of player<br>
                                        arm R*: surgery on right arm, but it's not the throwing-arm of player<br>
                                        sname: surgeon's name<br>
                                        </p>
                                    </div>
                                    </div>
                                </div>                   
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                </div>
            </section>
           
          

            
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
                $sname_f = isset($_GET['sname_f']) ? $_GET['sname_f'] : '';
                $sname_l = isset($_GET['sname_l']) ? $_GET['sname_l'] : '';
                //dropdown menu
                $level = isset($_GET['level']) ? $_GET['level'] : 'Level(All)';
                $position = isset($_GET['position']) ? $_GET['position'] : 'Position(All)';
                //surgery date range
                $sdate_st = isset($_GET['sdate_st']) ? $_GET['sdate_st'] : '';
                $sdate_en = isset($_GET['sdate_en']) ? $_GET['sdate_en'] : '';
                //filter for display columns
                //$clm_ar = isset($_GET['clm_ar']) ? $_GET['clm_ar']: '[]';
                $prp = isset($_GET['prp']) ? $_GET['prp'] : '';
                $stem = isset($_GET['stem']) ? $_GET['stem'] : '';
                $recovery = isset($_GET['recovery']) ? $_GET['recovery'] : '';


                // Validate and sanitize user inputs 
                echo "<table class='table result-table' >";
                echo "<tr>";
                input_validate($pname_f,$pname_l,$sname_f,$sname_l, $sdate_st,$sdate_en);
              
                echo "</tr>";
                echo "</table>";

                //echo "pname_f  ",$pname_f,gettype($pname_f),"pname_l  ",$pname_l,gettype($pname_l),"<br>";
                //echo "pname_f  ",$sname_f,gettype($sname_f),"pname_l  ",$sname_l,gettype($sname_l),"<br>";

                //echo "level  ",$level,"<br>";
                //echo "Position  ",$position,"<br>";
                //echo "sdate_st  ",$sdate_st, "  sdate_en  ",$sdate_en,"<br>";

                //echo "prp  ",$prp, " stem  ",$stem," recovery ",$recovery,"<br>";


              

                
                //assembly SQL for displayed columns
                $sql ="SELECT pl.pname, pl.position, ca.team, ca.level, ca.surgery_date, ca.arm";
                if ($prp) { $sql .= ", ca.prp"; }
                if ($stem) { $sql .= ", ca.stem_cell"; }
                if ($recovery) { $sql .= ", rh.return_date, rh.recovery_months"; }
                $sql .= ", su.sname";

                $sql .= " FROM players pl
                JOIN cases ca  ON pl.pid = ca.pid";

                $pname_f=ucfirst($pname_f);
                $pname_l=ucfirst($pname_l);
                if (($pname_f !='')||($pname_l !='')){ $sql .= " AND pl.pname='$pname_f $pname_l'"; }



                if     ($sdate_st =='' && $sdate_en ==''){}
                elseif ($sdate_st !='' && $sdate_en ==''){ $sql .= (" AND ca.surgery_date >= TO_DATE('$sdate_st', 'YYYYMMDD')"); }
                elseif ($sdate_st =='' && $sdate_en !=''){ $sql .= (" AND ca.surgery_date <= TO_DATE('$sdate_en', 'YYYYMMDD')"); }
                else { $sql .= (" AND ca.surgery_date BETWEEN TO_DATE('$sdate_st', 'YYYYMMDD') AND TO_DATE('$sdate_en', 'YYYYMMDD')") ; }

              
                if ($position !='Position(All)'){ $sql .= " AND pl.position='$position'"; }
                if       ($level !='Level(All)'){ $sql .= " AND ca.level='$level'"; }


                $sql .= " JOIN rehab2 rh ON ca.cid = rh.cid 
                JOIN surgeons su ON ca.sid = su.sid";
                

                $sname_f=ucfirst($sname_f);
                $sname_l=ucfirst($sname_l);
                if (($sname_f !='')||($sname_l !='')){ $sql .= " AND su.sname='$sname_f $sname_l'"; }
                $sql .=" ORDER BY ca.cid DESC".";";
                               
                //ca.level, ca.surgery_date, ca.arm , ca.prp, ca.stem_cell, rh.return_date, rh.recovery_months, su.sname                   
                //echo $sql;
                print_result_table($dbconn, $sql); // Execute the query
                  
            }            
            ?>           
            <!--</div> -->
            <!--</div> -->
            <!--</section>-->
            

        </main>

        <footer class="site-footer">
            
            <div class="site-footer-bottom">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-4 col-12 d-flex align-items-center">
                            <p class="copyright-text">Copyright © TJSDB 2024</p>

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