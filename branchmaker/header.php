<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title> Branch Maker</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Fonts and icons -->
  <script src="assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: { families: ["Public Sans:300,400,500,600,700"] },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["assets/css/fonts.min.css"],
      },
      active: function () {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/plugins.min.css" />
  <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link rel="stylesheet" href="assets/css/demo.css" />
</head>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
      <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
          <a href="index.html" class="logo" style="text-decoration: none;">
            <span style="
    font-size: 1.5rem;
    font-weight: bold;
    color: #198754;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    letter-spacing: 1px;
  ">
              Branch Maker
            </span>
          </a>

          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="gg-menu-right"></i>
            </button>
            <button class="btn btn-toggle sidenav-toggler">
              <i class="gg-menu-left"></i>
            </button>
          </div>
          <button class="topbar-toggler more">
            <i class="gg-more-vertical-alt"></i>
          </button>
        </div>
        <!-- End Logo Header -->
      </div>
      <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
          <ul class="nav nav-secondary">
            <li class="nav-item active">
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#dashboardMenu" role="button" aria-expanded="false"
                aria-controls="dashboardMenu">
                <i class="bi bi-house-door-fill"></i>
                <p>
                  Dashboard
                </p>
              </a>
              <div class="collapse ps-3" id="dashboardMenu">
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a href="dashboard1.php" class="nav-link">
                      <i class="bi bi-bar-chart"></i> Dashboard 1
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="dashboard2.php" class="nav-link">
                      <i class="bi bi-graph-up-arrow"></i> Dashboard 2
                    </a>
                  </li>
                </ul>
              </div>
            </li>


            </li>
            <li class="nav-section">
              <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
              </span>
              <h4 class="text-section">Components</h4>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#auctionRequestMenu" role="button"
                aria-expanded="false" aria-controls="auctionRequestMenu">
                <i class="bi bi-journal-plus"></i>
                <p>
                  Auction/Private Sale
                  <br>Request
                </p>
              </a>
              <div class="collapse ps-3" id="auctionRequestMenu">
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a href="auction_request_p1.php" class="nav-link">
                      <i class="bi bi-file-earmark-text"></i> Auction Request Drafted
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="auction_request_p2.php" class="nav-link">
                      <i class="bi bi-send-check"></i> Auction Request Submitted
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="auction_request_p4.php" class="nav-link">
                      <i class="bi bi-question-circle"></i> Auction Request Clarification
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="auction_request_p3.php" class="nav-link">
                      <i class="bi bi-x-circle"></i> Auction Request Rejected
                    </a>
                  </li>

                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#auctionDataMenu" role="button" aria-expanded="false"
                aria-controls="auctionDataMenu">
                <i class="bi bi-pencil-square"></i>
                <p>Auction/Private Sale <br> Data Capture</p>
              </a>
              <div class="collapse ps-3" id="auctionDataMenu">
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a href="auction_data_capture_p2.php" class="nav-link">
                      <i class="bi bi-file-earmark-text"></i> Auction Data Capture Drafted
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="auction_data_capture.php" class="nav-link">
                      <i class="bi bi-send-check"></i> Auction Data Capture Submitted
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="auction_data_capture_p3.php" class="nav-link">
                      <i class="bi bi-question-circle"></i> Auction Data Capture Clarification
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="auction_data_capture_p4.php" class="nav-link">
                      <i class="bi bi-x-circle"></i> Auction Data Capture Rejected
                    </a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a href="view_notice_file_upload.php">
                <i class="bi bi-card-list"></i>
                <p>Notice Tracking Number</p>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#writeOffMenu" role="button" aria-expanded="false"
                aria-controls="writeOffMenu">
                <i class="bi bi-envelope-paper"></i>
                <p>Write Off Request</p>
              </a>
              <div class="collapse ps-3" id="writeOffMenu">
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a href="write_off_request_p2.php" class="nav-link">
                      <i class="bi bi-file-earmark-text"></i> Write Off Request Drafted
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="write_off_request.php" class="nav-link">
                      <i class="bi bi-send-check"></i> Write Off Request Submitted
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="write_off_request_p3.php" class="nav-link">
                      <i class="bi bi-question-circle"></i> Write Off Request Clarification
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="write_off_request_p4.php" class="nav-link">
                      <i class="bi bi-x-circle"></i> Write Off Request Rejected
                    </a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#reportsMenu" role="button" aria-expanded="false"
                aria-controls="reportsMenu">
                <i class="bi bi-bar-chart-line"></i>
                <p>Reports</p>
              </a>
              <div class="collapse ps-3" id="reportsMenu"
                style="transition: all 0.4s ease; opacity: 0; transform: translateX(-15px);">
                <ul class="nav flex-column" style="margin-left: 5px;">
                  <li class="nav-item">
                    <a href="report1.php" class="nav-link">
                      <i class="bi bi-journal-plus me-2"></i> Auction Request
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="report2.php" class="nav-link">
                      <i class="bi bi-clipboard-data me-2"></i> Auction Data Capture
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="report3.php" class="nav-link">
                      <i class="bi bi-file-earmark-minus me-2"></i> Write Off Request Module
                    </a>
                  </li>
                  
                </ul>
              </div>
            </li>

            <script>
              const reportsMenu = document.getElementById('reportsMenu');

              reportsMenu.addEventListener('show.bs.collapse', () => {
                reportsMenu.style.opacity = "1";
                reportsMenu.style.transform = "translateX(0)";
              });

              reportsMenu.addEventListener('hide.bs.collapse', () => {
                reportsMenu.style.opacity = "0";
                reportsMenu.style.transform = "translateX(-15px)";
              });
            </script>

            <!-- <li class="nav-item">
              <a href="adminlogin.php">
                <i class="bi bi-box-arrow-right"></i>
                <p>Sign Out</p>
              </a>
            </li> -->
          </ul>
        </div>
      </div>
    </div>
    <!-- End Sidebar -->

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
              <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-expand-lg border-bottom">
          <div class="container-fluid d-flex justify-content-between align-items-center">

            <!-- Right: Profile -->
            <div class="d-flex justify-content-end w-100">
              <ul class="navbar-nav align-items-center ms-auto">
                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                      
                    </div>
                    <span class="profile-username">
                     
                      <span class="fw-bold">
                        <?php
                        if (session_status() === PHP_SESSION_NONE)
                          session_start();
                        echo isset($_SESSION['branchmaker_name']) ? htmlspecialchars($_SESSION['branchmaker_name']) : 'Guest';
                        ?>
                      </span>
                    </span>
                  </a>

                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          
                          
                        </div>
                      </li>
                      <li>
                       
                        <a class="dropdown-item" href="login_branchmaker.php">Logout</a>
                      </li>
                    </div>
                  </ul>
                </li>
              </ul>
            </div>

          </div>
        </nav>

        <!-- End Navbar -->


      </div>

      <div class="container">
        <div class="page-inner">













          <!-- Custom template | don't include it in your project! -->

          <!-- End Custom template -->
        </div>
        <!--   Core JS Files   -->
        <script src="assets/js/core/jquery-3.7.1.min.js"></script>
        <script src="assets/js/core/popper.min.js"></script>
        <script src="assets/js/core/bootstrap.min.js"></script>

        <!-- jQuery Scrollbar -->
        <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

        <!-- Chart JS -->
        <script src="assets/js/plugin/chart.js/chart.min.js"></script>

        <!-- jQuery Sparkline -->
        <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

        <!-- Chart Circle -->
        <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

        <!-- Datatables -->
        <script src="assets/js/plugin/datatables/datatables.min.js"></script>

        <!-- Bootstrap Notify -->
        <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

        <!-- jQuery Vector Maps -->
        <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
        <script src="assets/js/plugin/jsvectormap/world.js"></script>

        <!-- Sweet Alert -->
        <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

        <!-- Kaiadmin JS -->
        <script src="assets/js/kaiadmin.min.js"></script>

        <!-- Kaiadmin DEMO methods, don't include it in your project! -->
        <script src="assets/js/setting-demo.js"></script>
        <script src="assets/js/demo.js"></script>
        <script>
          $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#177dff",
            fillColor: "rgba(23, 125, 255, 0.14)",
          });

          $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#f3545d",
            fillColor: "rgba(243, 84, 93, .14)",
          });

          $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#ffa534",
            fillColor: "rgba(255, 165, 52, .14)",
          });
        </script>
</body>

</html>