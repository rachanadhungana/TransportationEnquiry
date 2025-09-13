<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['u_id'];

// Debug: Check database connection
if ($mysqli->connect_error) {
    die("Database connection failed: " . $mysqli->connect_error);
}

// Check if booking_id is passed in the URL
if (!isset($_GET['booking_id'])) {
    echo "<div class='alert alert-danger'>Booking ID is missing in the URL. <a href='user-dashboard.php'>Go back</a></div>";
    exit;
}

$booking_id = $_GET['booking_id']; // Get booking_id from the URL

// Cancel Booking
if (isset($_POST['delete_booking'])) {
    echo "Form submitted!<br>"; // Debug: Check if form is submitted
    $v_id = $_POST['booking_id'];
   // echo "Booking ID: $v_id<br>"; // Debug: Check if booking_id is correct

    // Update the booking status to "cancelled"
    $query = "UPDATE tms_bookings SET booking_status='cancelled' WHERE booking_id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $v_id);
    $stmt->execute();

    if ($stmt) {
        echo "Booking cancelled successfully!<br>"; // Debug: Check if query executed
        $succ = "Booking Cancelled";
        header("location:user-manage-booking.php");
    } else {
        echo "Failed to cancel booking.<br>"; // Debug: Check for errors
        $err = "Please Try Again Later";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>

<body id="page-top">
    <!-- Navigation Bar -->
    <?php include("vendor/inc/nav.php"); ?>
    <!-- Navigation Bar -->

    <div id="wrapper">
        <!-- Sidebar -->
        <?php include("vendor/inc/sidebar.php"); ?>
        <!-- End Sidebar -->

        <div id="content-wrapper">
            <div class="container-fluid">
                <!-- Success/Error Messages -->
                <?php if (isset($succ)) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Success!", "<?php echo $succ; ?>!", "success");
                        }, 100);
                    </script>
                <?php } ?>
                <?php if (isset($err)) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Failed!", "<?php echo $err; ?>!", "error");
                        }, 100);
                    </script>
                <?php } ?>

                <!-- Breadcrumbs -->
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="user-dashboard.php">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">Booking</li>
                    <li class="breadcrumb-item">Cancel My Booking</li>
                </ol>
                <hr>

                <!-- Cancel Booking Form -->
                <div class="card">
                    <div class="card-header">
                        Cancel Booking
                    </div>
                    <div class="card-body">
                        <?php
                        // Fetch booking details
                        $ret = "SELECT 
                                    u.u_fname, 
                                    u.u_lname, 
                                    u.u_phone, 
                                    u.u_addr,
                                    u.u_email,
                                    b.vehicle_type, 
                                    b.vehicle_regno, 
                                    b.travel_date, 
                                    b.travel_time, 
                                    b.origin, 
                                    b.destination, 
                                    b.seat_no, 
                                    b.booking_status,
                                    b.booking_id
                                FROM 
                                    tms_bookings b 
                                JOIN 
                                    tms_user u 
                                ON 
                                    b.user_id = u.u_id 
                                WHERE 
                                    b.booking_id = ?";
                        $stmt = $mysqli->prepare($ret);
                        $stmt->bind_param('i', $booking_id);
                        $stmt->execute();
                        $res = $stmt->get_result();

                        // Debug: Check if any rows are returned
                        if ($res->num_rows === 0) {
                            echo "<div class='alert alert-danger'>No booking found with the provided ID. <a href='user-dashboard.php'>Go back</a></div>";
                        } else {
                            while ($row = $res->fetch_object()) {
                                // echo "<pre>";
                                // print_r($row); // Debug: Display all fetched data
                                // echo "</pre>";
                        ?>
                                <form method="POST">
                                    <input type="hidden" name="booking_id" value="<?php echo $row->booking_id; ?>">
                                    <!-- Display form fields -->
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">First Name</label>
                                        <input type="text" readonly value="<?php echo $row->u_fname; ?>" class="form-control" name="u_fname">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Last Name</label>
                                        <input type="text" readonly value="<?php echo $row->u_lname; ?>" class="form-control" name="u_lname">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Contact</label>
                                        <input type="text" readonly value="<?php echo $row->u_phone; ?>" class="form-control" name="u_phone">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Address</label>
                                        <input type="text" readonly value="<?php echo $row->u_addr; ?>" class="form-control" name="u_addr">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Email</label>
                                        <input type="text" readonly value="<?php echo $row->u_email; ?>" class="form-control" name="u_email">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Vehicle Type</label>
                                        <input type="text" readonly value="<?php echo $row->vehicle_type; ?>" class="form-control" name="u_car_type">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Vehicle Registration Number</label>
                                        <input type="text" readonly value="<?php echo $row->vehicle_regno; ?>" class="form-control" name="u_car_regno">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Travel Date</label>
                                        <input type="text" readonly value="<?php echo $row->travel_date; ?>" class="form-control" name="u_car_bookdate">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Booking Status</label>
                                        <input type="text" readonly value="<?php echo $row->booking_status; ?>" class="form-control" name="u_car_book_status">
                                    </div>
                                    <button type="submit" name="delete_booking" class="btn btn-danger">Cancel Booking</button>

                                </form>
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
                <hr>

                <!-- Sticky Footer -->
                <?php include("vendor/inc/footer.php"); ?>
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