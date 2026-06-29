<?php
ob_start();
session_start();

if(isset($_GET['action']) && $_GET['action'] == 'logout'){
	
	session_destroy();
	header('location: index.php');
	exit;
}


if(!isset($_SESSION['username'])){
	
	header('location: index.php');
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
		<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" />
		
		<!-- ===== BASE TAG  ===== -->
		
        <base href="http://localhost/cow/"/>
		
		<title>Cattle Research & Development Centre, RDA</title>
		
		<link href="css/styles.css" rel="stylesheet" />
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
		<link href="//netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css" rel="stylesheet">
        
        <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" />
		
		
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
	
		<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js" ></script>
		<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js" ></script>
		<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js" ></script>
		<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js" ></script>
		
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" ></script>
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" ></script>
		<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js" ></script>
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" ></script>
		
		
		
		<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
		<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script> 
		<script type="text/javascript" src="	https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script> 
		<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
		
		
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="dashboard.php">CRDC</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
			  
            <!-- Navbar-->
			
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
					
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
					<span><?php  if(isset($_SESSION['username'])){echo $_SESSION['username'] ; } ?></span>
					<i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
						<?php if (isset($_SESSION['loginas']) && $_SESSION['loginas'] == 'Admin'){?>
						
                        <li><a class="dropdown-item" href="/cow/users/editprofile.php?id=<?php echo $_SESSION['id']; ?>">Profile</a></li>
                        <li><a class="dropdown-item" href="/cow/users/alluser.php">All User</a></li>
                        <li><a class="dropdown-item" href="/cow/users/adduser.php">Add User</a></li>
						<?php } ?>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="?action=logout">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading"></div>
                            <a class="nav-link" href="dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Interface</div>
							<!--start menu -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapsefarms" aria-expanded="false" aria-controls="pagesCollapseError">
									 <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                        Farms
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapsefarms" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
											<a class="nav-link" href="/cow/farms/addfarm.php">Add Farm</a>
                                            <a class="nav-link" href="/cow/farms/allfarms.php">All Farms</a>
                                        </nav>
                                    </div>
							<!--End menu -->
							<!--start menu -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapsecows" aria-expanded="false" aria-controls="pagesCollapseError">
									 <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                        Cows
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapsecows" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="/cow/cows/addcow.php">Add Cow</a>
                                            <a class="nav-link" href="/cow/cows/allcows.php">All Cows</a>
                                        </nav>
                                    </div>
							<!--End menu -->
								<!--start menu -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseservices" aria-expanded="false" aria-controls="pagesCollapseError">
									 <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                        Services
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseservices" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
											<a class="nav-link" href="/cow/services/addservice.php">Add Service</a>
                                            <a class="nav-link" href="/cow/services/allservices.php">All Services</a>
                                        </nav>
                                    </div>
							<!--End menu -->
							<!--start menu -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapsepregnancy" aria-expanded="false" aria-controls="pagesCollapseError">
									 <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                        Pregnancy 
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapsepregnancy" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
											<a class="nav-link" href="/cow/pregnancy/addpregnancy.php">Add Pregnancy</a>
                                            <a class="nav-link" href="/cow/pregnancy/allpregnancy.php">All Pregnancy</a>
                                        </nav>
                                    </div>
							<!--End menu -->
							<!--start menu -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapsecalving" aria-expanded="false" aria-controls="pagesCollapseError">
									 <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                        Calving
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapsecalving" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="/cow/calving/addcalving.php">Add Calving</a>
                                            <a class="nav-link" href="/cow/calving/allcalving.php">All Calving</a>
                                        </nav>
                                    </div>
							<!--End menu -->
							<!--start menu -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapsemilk" aria-expanded="false" aria-controls="pagesCollapseError">
									 <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                        Milk Production
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapsemilk" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
											<a class="nav-link" href="/cow/milkproduction/addmilkproduction.php">Add Milk Production</a>
                                            <a class="nav-link" href="/cow/milkproduction/allmilkproduction.php">All Milk Production</a>
                                        </nav>
                                    </div>
							<!--End menu -->
										<!--start menu -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseculling" aria-expanded="false" aria-controls="pagesCollapseError">
									 <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                        Culling
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseculling" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="/cow/culling/addculling.php">Add Culling</a>
                                            <a class="nav-link" href="/cow/culling/allculling.php">All Culling</a>
                                        </nav>
                                    </div>
							<!--End menu -->

							
							<a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsereportPages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                               Reports
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
							<div class="collapse" id="collapsereportPages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                 
                                    <div class="collapse" id="collapsereportPages" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">

                                            <a class="nav-link" href="reportPage.php">Cow-Reports</a>
  
											 
                                        </nav>
                                    </div>

                                </nav>
                            </div>
							
							
							
							
							
                            
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        <span><?php  if(isset($_SESSION['loginas'])){echo $_SESSION['loginas'] ; } ?></span>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <!--<h1 class="mt-4">Dashboard</h1>-->
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>