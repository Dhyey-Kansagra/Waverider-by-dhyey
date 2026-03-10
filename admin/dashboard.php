<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['odmsaid']==0)) {
  header('location:logout.php');
  } else{

  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>WAVERIDER</title>
  <link rel="icon" type="image/x-icon" href="image/maintitle.png">

  <?php
      include_once ("include/style.php"); 
    ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed" >
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <?php
          include_once ("include/header.php"); 
    ?>

  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <?php
          include_once ("include/sidebar.php"); 
    ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" >
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
          <a class="block" href="unread-queries.php">
            <!-- small box -->
            <div class="small-box " style="background-image:linear-gradient(45deg,skyblue,pink); color:white">
              <div class="inner">
              <?php 
$sql ="SELECT ID from tbluser where IsRead is null ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalunreadquery=$query->rowCount();
?>
                <h3><?php echo htmlentities($totalunreadquery);?></h3>

                <p>Total Unread Queries</p>
              </div>
              <div class="icon">
              </div>
            </div>
            </a>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <a class="block " href="read-queries.php">
            <div class="small-box " style="background-image:linear-gradient(45deg,skyblue,pink); color:white">
              <div class="inner">
              <?php 
$sql ="SELECT ID from tbluser where IsRead='1'";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalreadquery=$query->rowCount();
?>
              <h3><?php echo htmlentities($totalreadquery);?></h3>

                <p>Total Read Queries</p>
              </div>
              <div class="icon">
              </div>
            </div>
            </a>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
          <a class="block " href="new-booking.php">
            <!-- small box -->
            <div class="small-box " style="background-image:linear-gradient(45deg,skyblue,pink); color:white">
              <div class="inner">
              <?php 
$sql ="SELECT ID from tblbooking where Status is null ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalnewbooking=$query->rowCount();
?>
                <h3><?php echo htmlentities($totalnewbooking);?></h3>

                <p>Total New Booking</p>
              </div>
              <div class="icon">
              </div>
            </div>
            </a>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
          <a class="block " href="manage-services.php">
            <!-- small box -->
            <div class="small-box " style="background-image:linear-gradient(45deg,skyblue,pink); color:white">
              <div class="inner">
              <?php 
$sql ="SELECT ID from tblservice";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalserv=$query->rowCount();
?>
                <h3><?php echo htmlentities($totalserv);?></h3>

                <p>Total Services</p>
              </div>
              <div class="icon">
              </div>
            </div>
            </a>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- Main row -->
        
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-4 col-6">
          <a class="block " href="cancelled-booking.php">
            <!-- small box -->
            <div class="small-box" style="background-image:linear-gradient(45deg,skyblue,pink); color:white">
              <div class="inner">
              <?php 
$sql ="SELECT ID from tblbooking where Status='Cancelled' ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalcanbooking=$query->rowCount();
?>
                <h3><?php echo htmlentities($totalcanbooking);?></h3>

                <p>Total Cancelled Booking</p>
              </div>
              <div class="icon">
              </div>
            </div>
            </a>
          </div>
          <!-- ./col -->
          <div class="col-lg-4 col-6">
          <a class="block " href="approved-booking.php">
            <!-- small box -->
            <div class="small-box" style="background-image:linear-gradient(45deg,skyblue,pink); color:white">
              <div class="inner">
              <?php 
$sql ="SELECT ID from tblbooking where Status='Approved' ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totalappbooking=$query->rowCount();
?> 
                <h3><?php echo htmlentities($totalappbooking);?></h3>

                <p>Total Approved Booking</p>
                
              </div>
              <div class="icon">
              </div>
            </div>
            </a>
          </div>
          <!-- ./col -->
          <div class="col-lg-4 col-6">
          <a class="block " href="manage-event-type.php">
            <!-- small box -->
            <div class="small-box " style="background-image:linear-gradient(45deg,skyblue,pink); color:white">
              <div class="inner">
              <?php 
$sql ="SELECT ID from tbleventtype";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totaleventtype=$query->rowCount();
?>
                <h3><?php echo htmlentities($totaleventtype);?></h3>

                <p>Total Event Type</p>
              </div>
              <div class="icon">
              </div>
            </div>
            </a>
          </div>
          <!-- ./col -->
          
          <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- Main row -->
        
      </div><!-- /.container-fluid -->
    </section>
    
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php
         include_once ("include/footer.php"); 

  ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<?php
      include_once ("include/script.php"); 
    ?>
</body>
</html>
<?php }  ?>
