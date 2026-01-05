<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Home | EA Mobile Hosting</title>
  <link rel="stylesheet" href="styles.css">
  <!-- plugins:css -->
  <link rel="stylesheet" href="vendors/feather/feather.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="./images/logo.png" />
  <link rel=" icon" href="./images/logo.png" />
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
         
       
    
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        
        <ul class="navbar-nav navbar-nav-right">
          
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src='../uploads/67d705c13ab754.90778070.jpg' alt="Menu"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
            <a class="dropdown-item" href="./profile.php">
                <i class="ti-user text-primary"></i>
                Profile
              </a>
              <a class="dropdown-item" href="../php-includes/logout.php">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="key.php">
              <i class="ti-key menu-icon"></i>
              <span class="menu-title">Generate key</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="ea.php">
              <i class="ti-comments-smiley menu-icon"></i>
              <span class="menu-title">Manage EAs</span>
            </a>
          </li>
          
                       
                    
                            
                                
              
                            
              
              
              
              
              
              
                         
                
                         
              
              
                                 
              
                            
                             
              
		  <li class="nav-item">
            <a class="nav-link" href="stats.php">
              <i class="ti-stats-up menu-icon"></i>
              <span class="menu-title">Key Stats</span></span>
            </a>
          </li>
                          <li class="nav-item">
            <a class="nav-link" href="../info">
              <i class="ti-help menu-icon"></i>
              <span class="menu-title">Help</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../php-includes/logout.php">
              <i class="ti-power-off menu-icon"></i>
              <span class="menu-title">Logout</span>
            </a>
          </li>
        </ul>
      </nav>
	  <div class="main-panel">
        <div class="content-wrapper">
		
		
		
<div class="row">
	<div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">ALL LICENCE KEYs</h4>
                  <p class="card-description">
                    Total licence keys 
                  </p>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>
                            User
                          </th>
                          <th>
                            KEY
                          </th>
                          <th>
                            EA_
                          </th>
                          <th>
                            Status
                          </th>
                          <th>
                            Creadted
                          </th>
                           <th>
                          </th>
                        </tr>
                      </thead>
                      <tbody>
					                          <tr>
                          <td>
                            Spencer                           </td>
                          <td>
						  <a href="key-info.php?key=B3F-FCB-B74-DAE">B3F-FCB-B74-DAE</a>
                          </td>
                          <td><a href=ea.html?ea=176>
                            AUTOPROSNIPER                          </a></td>
						                            <td><label class="badge badge-success">Active</label></td>
														                          <td>
                            26-Mar-2025                          </td>
                           <td>
                            <form action="delete.php" method="post">   
                            <input hidden name="key" value="3397" />
                            
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
							                            
                            </form>
                          </td>
                        </tr>
						
					                          <tr>
                          <td>
                            Katlego                          </td>
                          <td>
						  <a href="key-info.php?key=454-350-248-C4C">454-350-248-C4C</a>
                          </td>
                          <td><a href=EA.php?ea=176>
                            AUTOPROSNIPER                          </a></td>
						                            <td><label class="badge badge-success">Active</label></td>
														                          <td>
                            26-Mar-2025                          </td>
                           <td>
                            <form action="delete.php" method="post">   
                            <input hidden name="key" value="3385" />
                            
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
							                            
                            </form>
                          </td>
                        </tr>
						
					                          <tr>
                          <td>
                            Spencer                           </td>
                          <td>
						  <a href="key-info.php?key=D3E-BDF-722-6E1">D3E-BDF-722-6E1</a>
                          </td>
                          <td><a href="ea..html"
                            AUTOPROSNIPER                          </a></td>
						                            <td><label class="badge badge-success">Active</label></td>
														                          <td>
                            26-Mar-2025                          </td>
                           <td>
                            <form action="delete.php" method="post">   
                            <input hidden name="key" value="3382" />
                            
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
							                            
                            </form>
                          </td>
                        </tr>
						
					                          <tr>
                          <td>
                            Katlego                          </td>
                          <td>
						  <a href="key-info.php?key=339-295-638-7C0">339-295-638-7C0</a>
                          </td>
                          <td><a href=ea..html>
                            AUTOPROSNIPER                          </a></td>
						  							                          <td><label class="badge badge-danger">Expired</label></td>
							                          <td>
                            26-Mar-2025                          </td>
                           <td>
                            <form action="delete.php" method="post">   
                            <input hidden name="key" value="3365" />
                            
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
							                            
                            </form>
                          </td>
                        </tr>
						
					                          <tr>
                          <td>
                            Boitumelo Tamako                           </td>
                          <td>
						  <a href="key-info.php?key=6A1-440-FE5-902">6A1-440-FE5-902</a>
                          </td>
                          <td><a href=EA.php?ea=176>
                            AUTOPROSNIPER                          </a></td>
						                            <td><label class="badge badge-success">Active</label></td>
														                          <td>
                            25-Mar-2025                          </td>
                           <td>
                            <form action="delete.php" method="post">   
                            <input hidden name="key" value="3318" />
                            
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
							                            
                            </form>
                          </td>
                        </tr>
						
					                          <tr>
                          <td>
                            Spencer                           </td>
                          <td>
						  <a href="key-info.php?key=FF0-3C0-EF8-73B">FF0-3C0-EF8-73B</a>
                          </td>
                          <td><a href=EA.php?ea=176>
                            AUTOPROSNIPER                          </a></td>
						                            <td><label class="badge badge-success">Active</label></td>
														                          <td>
                            20-Mar-2025                          </td>
                           <td>
                            <form action="delete.php" method="post">   
                            <input hidden name="key" value="2911" />
                            
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
							                            
                            </form>
                          </td>
                        </tr>
						
					                        </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
</div>
			
		</div>
		<footer class="footer">
			<div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2025.  </span>
            <!--<span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"><a href="https://peacetheecoder.com/" target="_blank">Peace TheeCoder</a> & made with <i class="ti-heart text-danger ml-1"></i></span>-->
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="vendors/chart.js/Chart.min.js"></script>
  <script src="vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="dataTables.select.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="off-canvas.js"></script>
  <script src="hoverable-collapse.js"></script>
  <script src="template.js"></script>
  <script src="settings.js"></script>
  <script src="todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="js/dashboard.js"></script>
  <script src="Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
</body>

</html>

	