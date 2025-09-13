<?php
// Ensure the session is started
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Debugging: Print all session variables
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

// Check if 'a_id' is set in the session
if (isset($_SESSION['a_id'])) {
    $aid = $_SESSION['a_id'];
} else {
    // Handle the case where 'a_id' is not set
    echo "Session variable 'a_id' is not set. Please log in again.";
    exit(); // Stop further execution
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Vehicle Booking System Transport Saccos, Matatu Industry">
  <meta name="author" content="MartDevelopers">

  <title>Vehicle Booking System - Admin Dashboard</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Page level plugin CSS-->
  <link href="vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="vendor/css/sb-admin.css" rel="stylesheet">
</head>

<body id="page-top">
  <!--Start Navigation Bar-->
  <?php include("vendor/inc/nav.php");?>
  <!--Navigation Bar-->

  <div id="wrapper">
    <!-- Sidebar -->
    <?php include("vendor/inc/sidebar.php");?>
    <!--End Sidebar-->

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Dashboard</a>
          </li>
          <li class="breadcrumb-item active">Overview</li>
        </ol>

        <!-- Icon Cards-->
        <div class="row">
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa-users"></i>
                </div>
                <?php
                  // Code for summing up number of users 
                  $result = "SELECT count(*) FROM tms_user WHERE u_category = 'User'";
                  $stmt = $mysqli->prepare($result);
                  $stmt->execute();
                  $stmt->bind_result($user);
                  $stmt->fetch();
                  $stmt->close();
                ?>
                <div class="mr-5"><span class="badge badge-danger"><?php echo $user; ?></span> Users</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="admin-view-user.php">
                <span class="float-left">View Details</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa fa-id-card"></i>
                </div>
                <?php
                  // Code for summing up number of drivers
                  $result = "SELECT count(*) FROM tms_route";
                  $stmt = $mysqli->prepare($result);
                  $stmt->execute();
                  $stmt->bind_result($driver);
                  $stmt->fetch();
                  $stmt->close();
                ?>
                <div class="mr-5"><span class="badge badge-danger"><?php echo $driver; ?></span> Routes</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="admin-view-route.php">
                <span class="float-left">View Details</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa fa-bus"></i>
                </div>
                <?php
                  // Code for summing up number of vehicles
                  $result = "SELECT count(*) FROM tms_vehicle";
                  $stmt = $mysqli->prepare($result);
                  $stmt->execute();
                  $stmt->bind_result($vehicle);
                  $stmt->fetch();
                  $stmt->close();
                ?>
                <div class="mr-5"><span class="badge badge-danger"><?php echo $vehicle; ?></span> Vehicles</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="admin-view-vehicle.php">
                <span class="float-left">View Details</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa fa-address-book"></i>
                </div>
                <?php
                  // Code for summing up number of bookings
                  $result = "SELECT count(*) FROM tms_bookings WHERE booking_status = 'approved' OR booking_status = 'pending'";
                  $stmt = $mysqli->prepare($result);
                  $stmt->execute();
                  $stmt->bind_result($book);
                  $stmt->fetch();
                  $stmt->close();
                ?>
                <div class="mr-5"><span class="badge badge-danger"><?php echo $book; ?></span> Bookings</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="admin-view-booking.php">
                <span class="float-left">View Details</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>
        </div>

        <!-- Bookings -->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Bookings
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Vehicle Type</th>
                    <th>Reg No.</th>
                    <th>Booking Date</th>
                    <th>Travel Time</th>
                    <th>Origin</th>
                    <th>Destination</th>
                    <th>Seat Number</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  // Fetch all bookings with status 'pending' or 'approved'
                  $ret = "SELECT 
                              u.u_fname, 
                              u.u_lname, 
                              u.u_phone, 
                              b.vehicle_type, 
                              b.vehicle_regno, 
                              b.travel_date, 
                              b.travel_time, 
                              b.origin, 
                              b.destination, 
                              b.seat_no, 
                              b.booking_status 
                          FROM 
                              tms_bookings b 
                          JOIN 
                              tms_user u 
                          ON 
                              b.user_id = u.u_id 
                          WHERE 
                              b.booking_status = 'pending' OR b.booking_status = 'approved'";

                  $stmt = $mysqli->prepare($ret);
                  $stmt->execute();
                  $res = $stmt->get_result();

                  while ($row = $res->fetch_object()) {
                  ?>
                    <tr>
                      <td><?php echo $row->u_fname; ?> <?php echo $row->u_lname; ?></td>
                      <td><?php echo $row->u_phone; ?></td>
                      <td><?php echo $row->vehicle_type; ?></td>
                      <td><?php echo $row->vehicle_regno; ?></td>
                      <td><?php echo $row->travel_date; ?></td>
                      <td><?php echo $row->travel_time; ?></td>
                      <td><?php echo $row->origin; ?></td>
                      <td><?php echo $row->destination; ?></td>
                      <td><?php echo $row->seat_no; ?></td>
                      <td>
                        <?php
                        if ($row->booking_status == "pending") {
                          echo '<span class="badge badge-warning">' . $row->booking_status . '</span>';
                        } else {
                          echo '<span class="badge badge-success">' . $row->booking_status . '</span>';
                        }
                        ?>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted">
            <?php
            date_default_timezone_set("Asia/Kathmandu");
            echo "Generated: " . date("h:i:sa");
            ?>
          </div>
        </div>
      </div>
      <!-- /.container-fluid -->

      <!-- Sticky Footer -->
      <?php include("vendor/inc/footer.php");?>
    </div>
    <!-- /.content-wrapper -->
  </div>
  <!-- /#wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-danger" href="admin-logout.php">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Page level plugin JavaScript-->
  <script src="vendor/chart.js/Chart.min.js"></script>
  <script src="vendor/datatables/jquery.dataTables.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="vendor/js/sb-admin.min.js"></script>

  <!-- Demo scripts for this page-->
  <script src="vendor/js/demo/datatables-demo.js"></script>
  <script src="vendor/js/demo/chart-area-demo.js"></script>
</body>
</html>