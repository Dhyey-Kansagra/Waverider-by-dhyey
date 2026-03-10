<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
// if (strlen($_SESSION['odmsaid']==0)) {
  // header('location:contact.php');
  // } else{
    // if(isset($_POST['view']))
  // {


// $eid=$_GET['editid'];
//     $bookingid=$_GET['bookingid'];
//     $status=$_POST['status'];
//    $remark=$_POST['remark'];
  

// $sql= "update tblbooking set Status=:status,Remark=:remark where ID=:eid";
// $query=$dbh->prepare($sql);
// $query->bindParam(':status',$status,PDO::PARAM_STR);
// $query->bindParam(':remark',$remark,PDO::PARAM_STR);
// $query->bindParam(':eid',$eid,PDO::PARAM_STR);

//  $query->execute();

//   echo '<script>alert("Remark has been updated")</script>';
//  echo "<script>window.location.href ='n ew-booking.php'</script>";
// }

?>
<!doctype html>
 <html lang="en" class="no-focus"> <!--<![endif]-->
    <head>
 <title>View page</title>
 <link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<!-- jQuery (Bootstrap's JavaScript plugins) -->
<script src="js/jquery.min.js"></script>
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link rel="stylesheet" id="css-main" href="css/codebase.min.css">
<link href="css/style.css" rel="stylesheet" type="text/css"/>

<link href='http://fonts.googleapis.com/css?family=Monoton' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Raleway' rel='stylesheet' type='text/css'>
<!-- <style>
	.imo{
		width:90px;
		height:60px;
	}
	.imo img{
		width: 100%;
		height:100%;
	}
	.imbig{
		width:430px;
		height:430px;
	}
	.imbig img{
		width: 100%;
		height:100%;
	}
</style> -->
<script src="js/responsiveslides.min.js"></script>

</head>
    <body    >
      

<?php include_once('includes/header.php');?>
<div class="content">     


            <!-- Main Container -->
            <main id="main-container p-0" >
                <!-- Page Content -->
                <div  style="padding-left:50px; padding-right:50px;">
                <ol class="breadcrumb">
		                    <li><a href="index.php">Home</a></li>
		                    <li class="active">View</li>	  
		                 </ol>
                    <!-- Register Forms -->
                    <h1 class="content-heading p-4" style="color:white;"><b>View page</b></h1>
                    <div class="row pt-4" >
                        <div class="col-md-12" >
                            <!-- Bootstrap Register -->
                            <div class="block block-themed" style="border-radius: 10px;">
                                <div class="block-header bg-gd-emerald">
                                    <h3 class="block-title">View Booking</h3>
                                   
                                </div>
                                <div class="block-content" >
                                   
                                    <?php
                  $eid=$_GET['editid'];

$sql="SELECT tblbooking.BookingID,tblbooking.Name,tblbooking.MobileNumber,tblbooking.Email,tblbooking.EventDate,tblbooking.EventStartingtime,tblbooking.EventEndingtime,tblbooking.VenueAddress,tblbooking.EventType,tblbooking.AdditionalInformation,tblbooking.BookingDate,tblbooking.Remark,tblbooking.Status,tblbooking.UpdationDate,tblservice.ServiceName,tblservice.SerDes,tblservice.ServicePrice from tblbooking join tblservice on tblbooking.ServiceID=tblservice.ID  where tblbooking.ID=:eid";
$query = $dbh -> prepare($sql);
$query-> bindParam(':eid', $eid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                            <table border="1" class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination">
                                            <tr>
    <th>Booking Number</th>
    <td><?php  echo $row->BookingID;?></td>
    <th>Client Name</th>
    <td><?php  echo $row->Name;?></td>
  </tr>
  

  <tr>
    <th>Mobile Number</th>
    <td><?php  echo $row->MobileNumber;?></td>
   <th>Email</th>
    <td><?php  echo $row->Email;?></td>
  </tr>
  <tr>
    
    <th>Event Date</th>
    <td><?php  echo $row->EventDate;?></td>
    <th>Event Starting Time</th>
    <td><?php  echo $row->EventStartingtime;?></td>
  </tr>
   <tr>
    
    <th>Event Ending Time</th>
    <td><?php  echo $row->EventEndingtime;?></td>
    <th>Venue Address</th>
    <td><?php  echo $row->VenueAddress;?></td>
  </tr>
  <tr>
    
    <th>Event Type</th>
    <td><?php  echo $row->EventType;?></td>
    <th>AdditionalInformation</th>
    <td><?php  echo $row->AdditionalInformation;?></td>
  </tr>
  <tr>
    
    <th>Service Name</th>
    <td><?php  echo $row->ServiceName;?></td>
    <th>Service Description</th>
    <td><?php  echo $row->SerDes;?></td>
  </tr>
   <tr>
    <th>Service Price</th>
    <td> ₹<?php  echo $row->ServicePrice;?></td>
    <th>Apply Date</th>
    <td><?php  echo $row->BookingDate;?></td>
  </tr>

  <tr>
    
     <th>Order Final Status</th>

    <td> <?php  $status=$row->Status;
    
if($row->Status=="Approved")
{
  echo "Your Booking has been approved";
}

if($row->Status=="Cancelled")
{
 echo "Your Booking has been cancelled";
}


if($row->Status=="")
{
  echo "Not Response Yet";
}


     ;?></td>
     <th >Admin Remark</th>
    <?php if($row->Status==""){ ?>

                     <td><?php echo "Not Updated Yet"; ?></td>
<?php } else { ?>                  <td><?php  echo htmlentities($row->Status);?>
                  </td>
                  <?php } ?>
  </tr>
  
 
<?php $cnt=$cnt+1;}} ?>

</table> 

                            </div>
                            <!-- END Bootstrap Register -->
                        </div>
                        
                       </div>
                </div>
                

                <!-- END Page Content -->
            </main>
            <!-- END Main Container -->
            <?php include_once('includes/footer.php');?>


        </div>  
        <!-- END Page Container -->

        <!-- Codebase Core JS -->
        <script src="assets/js/core/jquery.min.js"></script>
        <script src="assets/js/core/popper.min.js"></script>
        <script src="assets/js/core/bootstrap.min.js"></script>
        <script src="assets/js/core/jquery.slimscroll.min.js"></script>
        <script src="assets/js/core/jquery.scrollLock.min.js"></script>
        <script src="assets/js/core/jquery.appear.min.js"></script>
        <script src="assets/js/core/jquery.countTo.min.js"></script>
        <script src="assets/js/core/js.cookie.min.js"></script>
        <script src="assets/js/codebase.js"></script>
        <?php include_once('include/script.php');?>

        </body>
</html>
<?php // }  ?>