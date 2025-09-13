<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Initialize variables
$succ = $err = "";

// Approve Booking
if (isset($_POST['approve_booking'])) {
    if (isset($_GET['booking_id'])) {
        $booking_id = intval($_GET['booking_id']); // Sanitize booking ID
        $booking_status = $_POST['booking_status']; // Get booking status

        // Validate booking status
        if ($booking_status == "Approved" || $booking_status == "Pending") {
            // Update booking status in tms_bookings table
            $query = "UPDATE tms_bookings SET booking_status = ? WHERE booking_id = ?";
            $stmt = $mysqli->prepare($query);
            if ($stmt) {
                $stmt->bind_param('si', $booking_status, $booking_id);
                $stmt->execute();
                if ($stmt->affected_rows > 0) {
                    $_SESSION['succ'] = "Booking status updated successfully!";
                } else {
                    $_SESSION['err'] = "No changes made or booking not found.";
                }
            } else {
                $_SESSION['err'] = "Database error: " . $mysqli->error;
            }
        } else {
            $_SESSION['err'] = "Invalid booking status.";
        }
        header("location: admin-manage-booking.php");
        exit();
    } else {
        $_SESSION['err'] = "Invalid booking ID.";
        header("location: admin-manage-booking.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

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
        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION['succ'])) { ?>
          <script>
            setTimeout(function () {
              swal("Success!", "<?php echo htmlspecialchars($_SESSION['succ']); ?>", "success");
            }, 100);
          </script>
        <?php unset($_SESSION['succ']); } ?>
        <?php if (isset($_SESSION['err'])) { ?>
          <script>
            setTimeout(function () {
              swal("Failed!", "<?php echo htmlspecialchars($_SESSION['err']); ?>", "error");
            }, 100);
          </script>
        <?php unset($_SESSION['err']); } ?>

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Bookings</a>
          </li>
          <li class="breadcrumb-item active">Approve</li>
        </ol>
        <hr>

        <!-- Approve Booking Form -->
        <div class="card">
          <div class="card-header">
            Approve Booking
          </div>
          <div class="card-body">
            <?php
            if (isset($_GET['booking_id'])) {
                $booking_id = intval($_GET['booking_id']);
                // Fetch booking details from tms_bookings table
                $ret = "SELECT b.*, u.u_fname, u.u_lname, u.u_phone 
                        FROM tms_bookings b 
                        JOIN tms_user u ON b.user_id = u.u_id 
                        WHERE b.booking_id = ?";
                $stmt = $mysqli->prepare($ret);
                if ($stmt) {
                    $stmt->bind_param('i', $booking_id);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    if ($res->num_rows > 0) {
                        $row = $res->fetch_object();
            ?>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to update the booking status?');">
                            <div class="form-group">
                                <label for="u_fname">First Name</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->u_fname); ?>" class="form-control" id="u_fname" name="u_fname">
                            </div>
                            <div class="form-group">
                                <label for="u_lname">Last Name</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->u_lname); ?>" class="form-control" id="u_lname" name="u_lname">
                            </div>
                            <div class="form-group">
                                <label for="u_phone">Contact</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->u_phone); ?>" class="form-control" id="u_phone" name="u_phone">
                            </div>
                            <div class="form-group">
                                <label for="vehicle_type">Vehicle Type</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->vehicle_type); ?>" class="form-control" id="vehicle_type" name="vehicle_type">
                            </div>
                            <div class="form-group">
                                <label for="vehicle_regno">Vehicle Registration Number</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->vehicle_regno); ?>" class="form-control" id="vehicle_regno" name="vehicle_regno">
                            </div>
                            <div class="form-group">
                                <label for="travel_date">Travel Date</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->travel_date); ?>" class="form-control" id="travel_date" name="travel_date">
                            </div>
                            <div class="form-group">
                                <label for="travel_time">Travel Time</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->travel_time); ?>" class="form-control" id="travel_time" name="travel_time">
                            </div>
                            <div class="form-group">
                                <label for="origin">Origin</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->origin); ?>" class="form-control" id="origin" name="origin">
                            </div>
                            <div class="form-group">
                                <label for="destination">Destination</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->destination); ?>" class="form-control" id="destination" name="destination">
                            </div>
                            <div class="form-group">
                                <label for="seat_no">Seat Number</label>
                                <input type="text" readonly value="<?php echo htmlspecialchars($row->seat_no); ?>" class="form-control" id="seat_no" name="seat_no">
                            </div>
                            <div class="form-group">
                                <label for="booking_status">Booking Status</label>
                                <select class="form-control" id="booking_status" name="booking_status" required>
                                    <option value="Approved" <?php echo ($row->booking_status == "Approved") ? "selected" : ""; ?>>Approved</option>
                                    <option value="Pending" <?php echo ($row->booking_status == "Pending") ? "selected" : ""; ?>>Pending</option>
                                </select>
                            </div>
                            <button type="submit" name="approve_booking" class="btn btn-success">Update Booking Status</button>
                        </form>
            <?php
                    } else {
                        echo "<p>No booking found with the provided ID.</p>";
                    }
                } else {
                    echo "<p>Database error: " . htmlspecialchars($mysqli->error) . "</p>";
                }
            } else {
                echo "<p>Invalid request. No booking ID provided.</p>";
            }
            ?>
          </div>
        </div>
        <hr>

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

    <!-- SweetAlert JS -->
    <script src="vendor/js/swal.js"></script>
  </div>
</body>

</html>