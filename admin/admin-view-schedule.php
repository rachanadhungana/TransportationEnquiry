<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Debug: Check session variables
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

// Check if session variables are set
if (!isset($_SESSION['origin']) || !isset($_SESSION['destination']) || !isset($_SESSION['departure_date']) || !isset($_SESSION['v_category'])) {
    die("Error: Required session variables are not set. Please go back and fill out the form.");
}

// Fetch origin, destination, booking_date, and vehicle_category from session
$origin = $_SESSION['origin'];
$destination = $_SESSION['destination'];
$booking_date = $_SESSION['departure_date'];
$vehicle_category = $_SESSION['v_category']; // Vehicle category from session

if (isset($_POST['reserve_seat'])) {
    // Debug: Check form submission data
    $departure_time = $_POST['departure_time'];
    $v_reg_no = $_POST['v_reg_no'];
    $vehicle_category = $_POST['vehicle_category'];

    // Store data in session for use in the next step
    $_SESSION['departure_time'] = $departure_time;
    $_SESSION['v_reg_no'] = $v_reg_no;
    $_SESSION['v_category'] = $vehicle_category;

    // Redirect to the seat reservation page
    header("location: admin-reserve-seat.php");
    exit();
} else {
    $error = "No vehicle available for the selected route and date.";
}

// Debug: Print query and parameters
$query = "SELECT tms_route.*, tms_vehicle.v_reg_no, tms_vehicle.v_category, tms_vehicle.capacity, tms_vehicle.v_status 
          FROM tms_route 
          JOIN tms_vehicle ON tms_route.bus_id = tms_vehicle.v_id 
          WHERE TRIM(LOWER(origin)) = TRIM(LOWER(?)) 
          AND TRIM(LOWER(destination)) = TRIM(LOWER(?)) 
          AND departure_date = ? 
          AND TRIM(LOWER(v_category)) = TRIM(LOWER(?)) 
          AND available_seats > 0";
// echo "Query: $query<br>";
// echo "Parameters: $origin, $destination, $booking_date, $vehicle_category<br>";

// Prepare and execute the query
$stmt = $mysqli->prepare($query);
if (!$stmt) {
    die("Query preparation failed: " . $mysqli->error);
}
$stmt->bind_param('ssss', $origin, $destination, $booking_date, $vehicle_category);
if (!$stmt->execute()) {
    die("Query execution failed: " . $stmt->error);
}
$result = $stmt->get_result();

// Debug: Check number of rows returned
// echo "Number of rows: " . $result->num_rows . "<br>";
?>

<!DOCTYPE html>
<html lang="en">
<?php include("vendor/inc/head.php");?>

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
            <a href="user-dashboard.php">Dashboard</a>
          </li>
          <li class="breadcrumb-item">Booking</li>
          <li class="breadcrumb-item ">View Schedule</li>
        </ol>

        <!-- My Bookings-->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Available Vehicles
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Bus ID</th>
                    <th>Registration Number</th>
                    <th>Vehicle Category</th>
                    <th>Departure Time</th>
                    <th>Available Seats</th>
                    <th>Cost</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if ($result->num_rows > 0) {
                      while ($row = $result->fetch_object()) {
                  ?>
                        <tr>
                          <td><?php echo $row->bus_id; ?></td>
                          <td><?php echo $row->v_reg_no; ?></td>
                          <td><?php echo $row->v_category; ?></td>
                          <td><?php echo $row->departure_time; ?></td>
                          <td><?php echo $row->available_seats; ?></td>
                          <td><?php echo $row->route_step_cost; ?></td>
                          <td>
                            <form method="POST" action="">
                              <input type="hidden" name="v_reg_no" value="<?php echo $row->v_reg_no; ?>">
                              <input type="hidden" name="vehicle_category" value="<?php echo $row->v_category; ?>">
                              <input type="hidden" name="departure_time" value="<?php echo $row->departure_time; ?>">
                              <button type="submit" name="reserve_seat" class="btn btn-success">Reserve Seat</button>
                            </form>
                          </td>
                        </tr>
                  <?php
                      }
                  } else {
                      echo "<tr><td colspan='7'>No vehicles available for the selected criteria.</td></tr>";
                  }
                  ?>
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
          <a class="btn btn-danger" href="user-logout.php">Logout</a>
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