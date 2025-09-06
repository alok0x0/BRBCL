<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="css/menustyle1.css" rel="stylesheet" type="text/css">
        <link href="css/responsive.css" rel="stylesheet" type="text/css">
        <link href="css/title_responsive.css" rel="stylesheet" type="text/css">
        <link href="css/footer.css" rel="stylesheet" type="text/css">
        <link href="css/status.css" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="css/webloader.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
        <script type="text/javascript" src="js/javascript.js"></script>
        <script type="text/javascript" src="js/status.js"></script>
        <title>Status</title>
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
        
        <div class="wrapper">
            <div class="container">
                <h2>Check Grievance Status</h2>
                <div class="search-bar">
                <input type="text" id="searchRef" placeholder="Enter Reference Number">
                <button onclick="searchGrievance()">Search</button>
                </div>

                <div class="result" id="resultBox">
                    <div class="field">
                        <label>Reference No:</label>
                        <div id="refNo"></div>
                    </div>
                    <div class="field">
                        <label>Name:</label>
                        <div id="name"></div>
                    </div>
                    <div class="field">
                        <label>Email:</label>
                        <div id="email"></div>
                    </div>
                    <div class="field">
                        <label>Reply Message:</label>
                        <div id="reply"></div>
                    </div>
                    <div id="statusMessage" class="status-box"></div>
                    <div id="timestamp" style="font-size: 14px; color: #666; margin-top: 6px; display: none;"></div>
                </div>
            </div>
        </div>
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
