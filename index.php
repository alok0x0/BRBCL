<?php
require('admin-panel/php_code/db/index_db.php');
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="css/style.css" rel="stylesheet" type="text/css">
        <link href="css/menustyle1.css" rel="stylesheet" type="text/css">
        <link href="css/responsive.css" rel="stylesheet" type="text/css">
        <link href="css/title_responsive.css" rel="stylesheet" type="text/css">
        <link href="css/activities1.css" rel="stylesheet" type="text/css">
        <link href="css/home_gallery.css" rel="stylesheet" type="text/css">
        <link href="css/notice_board_left1.css" rel="stylesheet" type="text/css">
        <link href="css/footer.css" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="css/carousel1.css">
        <link rel="stylesheet" href="css/webloader.css">
        <script src="js/javascript.js" type="text/javascript"></script>
        <script src="js/pop.js" type="text/javascript"></script>
        <title>Home</title>
        <link rel="icon" type="image/x-icon" href="Image/logoico.ico">
    </head>
    <body>
        <div id="loader" class="loader-circle-8">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="5" stroke-miterlimit="10"/>
            </svg>
        </div>
        <header class="container-head">
            <div class="head_main"><!--Head Contant-->
                <div class="left">
                    <a href="index.php"><img class="logo" src="Image/logo.png" alt="logo"></a>
                    <h3 class="cin" style="color:#1c7ec0;">CIN:U40102DL2007GOI170661</h3>
                </div>
                <div class="center">
                    <span id="line1">Bhartiya Rail Bijlee Company Limited </span><br>
                    <span id="line2">(A subsidiary of NTPC Limited in joint venture with Ministry of Railways)</span><br>
                    <hr id="underline">
                    <span class="line3" id="line3">Nabinagar Thermal Power Project(4x250 MW)</span>
                </div>
                <div class="right">
                    <div class="left">
                        <a href="index.php"><img class="logo" src="Image/ntpclogo.svg" alt="logo"></a>
                    </div>
                </div>
            </div>
        </header>
            <nav class="navbar" id="nav"><!--Navbar-->
                <div class="menu-toggle">&#9776;</div>
                <ul class="menu">
                    <li><a class="first" href="index.php">Home</a></li>
                    <li>About Us
                        <ul class="submenu">
                            <li><a href="pages/introduction.php" class="first">Introduction</a></li>
                            <li><a href="pages/mission.php" class="first">Mission and Vision</a></li>
                            <li><a href="pages/boardmembers.php" class="first">Board of Directors</a></li>
                            <li><a href="pages/kmp.php" class="first">KMP</a></li>
                            <li><a href="pages/committees.php" class="first">Composition of Committees</a></li>
                            <li><a href="pages/awards.php" class="first">Awards</a></li>
                        </ul>
                    </li>
                    <li>Important Links
                        <ul class="submenu">
                            <li><a href="https://powermin.gov.in" class="first" target="_blank">Ministry of Power</a></li>
                            <li><a href="https://ntpc.co.in" target="_blank" class="first">NTPC</a></li>  
                        </ul>
                    </li>
                    <li><a class="first" href="pages/gallery.php">BRBCL Gallery</a></li>
                    <li>Investor
                        <ul class="submenu">
                            <li><a class="first" href="pages/annualreport.php">Annual Reports</a></li>
                            <li><a class="first" href="pages/annual_return.php">Annual Return</a></li>
                            <li><a class="first" href="pages/meeting.php">Shareholders Meeting</a></li>
                            <li><a class="first" href="pages/pages/policy.php">Policy</a></li>
                        </ul>
                    </li>
                    <li><a class="first" href="pages/environment.php">Environment</a></li>                    
                    <li><a class="first" href="pages/csr.php">CSR</a></li>
                    <li><a class="first" href="pages/egovernance.php">e-Governance</a></li>
                    <li>
                        Grievance
                        <ul class="submenu">
                            <li><a href="pages/grievance.php" class="first">Grievance Register</a></li>
                            <li><a href="status.php" class="first">Status</a></li>
                        </ul>
                    </li>
                    <li><a class="first" href="pages/contactus.php">Contact Us</a></li>                    
                    <li class="login-item">
                        <!--<img src="login.png" alt="Login Icon" style="width: 20px; height: 20px; margin-right: 5px;">-->
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 24 24" style="margin-right: 7px;">
                            <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>
                        </svg>
                        Log-In
                        <ul class="submenu">
                            <li><a class="first" href="pages/userlogin.php">User Login</a></li>
                        </ul>
                    </li>
                </ul>
            </nav><!--End of navbar-->
        
        <!-- carousel -->
        <div class="carousel-container">
            <div class="carousel-buttons">
                <button id="prevBtn">❮ Prev</button>
                <button id="nextBtn">Next ❯</button>
            </div>
            <div class="carousel-slide" id="carouselSlide">
                <?php
                // Fetch images
                $result = $conn->query("SELECT * FROM index_carousel ORDER BY uploaded_at DESC");
                while ($row = $result->fetch_assoc()):
                ?>
                <div class="carousel-item">
                    <img src="admin-panel/upload/index_carousel/<?= htmlspecialchars(basename($row['image_path'])) ?>" alt="<?= htmlspecialchars($row['description']) ?>">
                    <div class="carousel-caption"><?= htmlspecialchars($row['description']) ?></div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <!-- External JS script -->
        <script src="js/script.js" defer></script>

        <div class="main-container" name="dynamic"><!--main container for notice, carousel, chairman picture-->
            <div class="notice-board">
                <h2> Notice</h2>
                <div class="notices">
                    <?php foreach ($notices as $n): 
                        $isNew = (strtotime($n['date_added']) > strtotime('-5 days'));
                    ?>
                        <div <?= $isNew ? 'style="padding:5px; border-radius:4px;"' : '' ?>>
                            <a href="<?= htmlspecialchars($n['file_path'] ?: '#') ?>" 
                            class="fw-bold text-decoration-none" target="_blank" download>
                                📌 <?= htmlspecialchars($n['title']) ?>
                            <?php if ($isNew): ?>
                                <img src="Image/notice.gif" alt="New" style="height:20px; vertical-align: middle;">
                            <?php endif; ?>
                            </a>
                            <div class="text-muted small"><?= date('d M Y, H:i', strtotime($n['date_added'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="info-container"><!--Front Page Main About BRBCL-->
                <div class="text-section">
                    <h2>
                        Welcome to BRBCL
                    </h2>
                    <p class="para">Bhartiya Rail Bijlee Company Limited (BRBCL) is a subsidiary of NTPC Ltd. 
                        in JV with Indian Railways with equity participation of 74 % and 26 % respectively. 
                        JV Agreement was signed on 06.11.2007 and the company was incorporated on 22.11.2007. 
                        BRBCL is presently setting up a 1000 MW (4 x 250 MW) thermal power plant at Nabinagar 
                        in the name of Nabinagar Thermal Power Project (NTPP), Distt. Aurangabad, Bihar. 
                        Project site is situated on State highway which is 25 km south of NH-2 from Barun, 
                        9 Km from ‘Nabinagar Road’ Railway Station and 100 Km from Gaya Airport. Water requirement 
                        for the project is 60 cusec which is allocated from upper stream of Sone River (Indrapuri Barrage). 
                        Coal requirement for the project is 5 MTPA. The coal linkage of 5 MTPA has been accorded from 
                        Pachra & Pachra south block, North Karnpura coalfields of CCL which is approx. 215km from project site. 
                        The beneficiaries for the power generated from NTPP are : Indian Railways - 90 % and Bihar State - 10 %. 
                        PPA has been signed with both of the beneficiaries.
                    </p>
                </div>
            </div>
            <div class="rightbox">
                <div>
                    Our Chairmain
                </div>
                <img src="<?= $chairman['image'] ?>" alt="Chairman">
                <div class="chair-bottom">
                    <?= $chairman['name'] ?><br>(Chairman)
                </div>
            </div>
        </div>
        <div class="container">
            <div class="left-panel">
            <h2>Our Promoters</h2>
            <div class="promoter">
                <div class="promoter-item">
                    <img src="Image/ntpclogo.png" alt="NTPC Ltd">
                    <div>NTPC Limited</div>
                </div>
                <div class="promoter-item">
                    <img src="Image/mor.png" alt="HPGCL">
                    <div>Ministry of Railways</div>
                </div>
            </div>
            </div>
            <div class="right-panel">
                <h2>BRBCL Share Holding Pattern</h2>
                <img src="Image/Chart.png" alt="Share Holding Chart">
            </div>
        </div>
        <div class="activities">
            <div class="tabs">
                <button class="tab-button active" onclick="showTab('performance')">Performance Highlights</button>
                <button class="tab-button" onclick="showTab('commercial')">Commercial Parameters</button>
                <button class="tab-button" onclick="showTab('environment')">Environment Parameters</button>
            </div>
                          
            <!-- Performance -->
             <div id="performance" class="tab-content active">
                <div class="tab-text">
                    <h2><?= htmlspecialchars($heading) ?></h2>
                    <p><?= nl2br(htmlspecialchars($paragraph)) ?></p>
                </div>
                <div class="tab-image">
                    <img src="Image/powergrid.jpg" alt="Performance">
                </div>
            </div>

            <!-- Commercial -->
            <div id="commercial" class="tab-content">
                <div class="tab-text">
                    <h2>Commercial Highlights</h2>

                    <h3>Monthly Energy Bills and Fuel details (2024)</h3>
                    <table>
                        <tr><th>S. No</th><th>Particulars</th><th>File</th></tr>
                        <?php
                        $i = 1;
                        while ($row = $energyBills->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['particulars']) ?></td>
                            <td>
                                <?php if (!empty($row['file'])): ?>
                                    <a class="view-link" href="<?= $row['file'] ?>" target="_blank" download>📄</a>
                                <?php else: ?>
                                    <span class="no-file">No File</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </table>

                    <h3>Tariff Petition</h3>
                    <table>
                        <tr><th>S. No</th><th>Particulars</th><th>File</th></tr>
                        <?php
                        $i = 1;
                        while ($row = $tariffPetitions->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['particulars']) ?></td>
                            <td>
                                <?php if (!empty($row['file'])): ?>
                                    <a class="view-link" href="<?= $row['file'] ?>" target="_blank" download>📄</a>
                                <?php else: ?>
                                    <span class="no-file">No File</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
                <div class="tab-image">
                <img src="Image/controlroom.jpg" alt="Commercial">
                </div>
            </div>

            <!-- Environment -->
            <div id="environment" class="tab-content">
                <div class="tab-text">
                    <h2>Environment Parameters</h2>
                    <table>
                        <tr>
                            <th>PARAMETER</th>
                            <th>UNIT</th>
                            <th>CURRENT VALUE</th>
                            <th>LIMIT</th>
                        </tr>
                        <?php
                        $query = "SELECT * FROM environment";
                        $result = $conn->query($query);

                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['parameter']) . "</td>
                                    <td>" . htmlspecialchars($row['unit']) . "</td>
                                    <td>" . htmlspecialchars($row['value']) . "</td>
                                    <td>" . htmlspecialchars($row['limit_value']) . "</td>
                                </tr>";
                        }
                        ?>
                    </table>
                </div>
                <div class="tab-image">
                <img src="Image/green.jpg" alt="Environment">
                </div>
            </div>

            <script>
                function showTab(tabId) {
                // Hide all tabs
                const contents = document.querySelectorAll('.tab-content');
                contents.forEach(c => c.classList.remove('active'));

                // Remove active class from all buttons
                const buttons = document.querySelectorAll('.tab-button');
                buttons.forEach(b => b.classList.remove('active'));

                // Show selected tab
                document.getElementById(tabId).classList.add('active');

                // Set active button
                event.currentTarget.classList.add('active');
                }
            </script>
        </div>
       <div class="gallerycontainer">
            <h2 class="headtext">BRBCL Gallery</h2>
            <div class="gallery">
                <?php if (count($images) === 0): ?>
                    <p style="text-align: center;">No gallery images to display.</p>
                <?php else: ?>
                    <?php foreach ($images as $img): ?>
                        <div class="gallery-item">
                            <img src="admin-panel/upload/gallery/<?= htmlspecialchars($img['photo']) ?>" alt="<?= htmlspecialchars($img['description']) ?>" />
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>                
        </div>

        <!-- Remove the container if you want to extend the Footer to full width. -->
        <footer class="footer"><!--Footer of web page-->
           
            <div class="footer-bottom">
                © Copyright 2025, Bhartiya Rail Bijlee Company Limited
            </div>
        </footer>        
    </body>
    <script>
        document.addEventListener('contextmenu', event => event.preventDefault());
    </script>
    <script>
        document.onkeydown = function(e) {
            if (e.keyCode == 123) return false; // F12
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) return false; // Ctrl+Shift+I
            if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) return false; // Ctrl+U
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) return false; // Ctrl+Shift+J
            if (e.ctrlKey && e.keyCode == 'S'.charCodeAt(0)) return false; // Ctrl+S
        };
    </script>
    <script>
        window.addEventListener('load', function () {
        const loader = document.getElementById('loader');
        loader.style.transition = 'opacity 0.5s ease';
        loader.style.opacity = 0;
        setTimeout(() => {
            loader.style.display = 'none';
        }, 500);
        });
    </script>
</html>
