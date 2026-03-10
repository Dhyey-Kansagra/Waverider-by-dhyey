<?php
session_start();
error_reporting(0);
include ('includes/dbconnection.php');
if (strlen($_SESSION['odmsaid'] == 0)) {
  header('location:logout.php');
} else {

  $vid = $_GET['viewid'];
  $isread = 1;
  $sql = "update tbluser set IsRead=:isread where ID=:vid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':isread', $isread, PDO::PARAM_STR);
  $query->bindParam(':vid', $vid, PDO::PARAM_STR);
  $query->execute();

  ?>
  <!doctype html>
  <html lang="en" class="no-focus"> <!--<![endif]-->

  <head>
    <title>View Queries</title>

    <link rel="stylesheet" href="assets/js/plugins/datatables/dataTables.bootstrap4.min.css">

    <link rel="stylesheet" id="css-main" href="assets/css/codebase.min.css">
    <?php include_once ('include/style.php'); ?>

  </head>

  <body>
    <?php include_once ('include/sidebar.php'); ?>

    <?php include_once ('include/header.php'); ?>
    <div id="page-container" class="sidebar-o sidebar-inverse side-scroll page-header-fixed main-content-narrow"
      style="margin-left:10px;">
      <!-- Main Container -->
      <main id="main-container p-0">
        <!-- Page Content -->
        <div class="content">
          <h2 class="content-heading p-0">View Queries</h2>
          <!-- Dynamic Table Full Pagination -->
          <div class="block">
            <div class="block-header block-header-default">
              <h3 class="block-title">View Queries</h3>
            </div>
            <div class="block-content block-content-full">
              <!-- DataTables init on table by adding .js-dataTable-full-pagination class, functionality initialized in js/pages/be_tables_datatables.js -->
              <!-- bhaevsh -->
              <?php
              $sql = "SELECT * from  tbluser where ID=$vid";             
              $query = $dbh->prepare($sql);
             
              $query->execute();
              $results = $query->fetchAll(PDO::FETCH_OBJ);
              $cnt = 1;
             
              if ($query->rowCount() > 0) {
                foreach ($results as $row) { ?>

                  <table class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination">
                    <tr align="center">
                      <td colspan="4" style="font-size:20px;color:blue">
                        View Queries</td>
                    </tr>

                    <tr>
                      <th scope>Name</th>
                      <td><?php echo ($row->Name); ?></td>
                      <th scope>Mobile Number</th>
                      <td><?php echo ($row->MobileNumber); ?></td>
                    </tr>
                    <tr>
                      <th scope>Email</th>
                      <td><?php echo ($row->Email); ?></td>
                      <th>Message</th>
                      <td colspan="3"><?php echo ($row->Message); ?></td>
                    </tr>
                    <?php $cnt = $cnt + 1;
                }
              } ?>
              </table>
            </div>
          </div>
          <!-- END Dynamic Table Full Pagination -->
          <!-- END Dynamic Table Simple -->
        </div>
        <!-- END Page Content -->
      </main>
      <!-- END Main Container -->
      <?php include_once ('includes/footer.php'); ?>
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

    <!-- Page JS Plugins -->
    <script src="assets/js/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/js/plugins/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page JS Code -->
    <script src="assets/js/pages/be_tables_datatables.js"></script>
    <?php
    include_once ('include/script.php');
    ?>


  </body>

  </html>
<?php } ?>