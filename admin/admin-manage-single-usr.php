<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Debugging: Check session variable
//echo "Admin ID (a_id): $aid<br>"; // Debugging output

// Database connection
if ($mysqli->connect_error) {
    die("Database connection failed: " . $mysqli->connect_error);
}

// Fetch all bookings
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
            b.user_id = u.u_id"; // Removed WHERE clause
//echo "SQL Query: $ret<br>"; // Debugging output
$stmt = $mysqli->prepare($ret);
if (!$stmt) {
    die("Error preparing statement: " . $mysqli->error);
}
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows == 0) {
    echo "No bookings found.<br>"; // Debugging output
}
?>
<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

<body id="page-top">

  <?php include("vendor/inc/nav.php");?>

  <div id="wrapper">

    <!-- Sidebar -->
    <?php include('vendor/inc/sidebar.php');?>

    <div id="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Bookings</a>
          </li>
          <li class="breadcrumb-item active">View </li>
        </ol>

        <!--Bookings-->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Bookings
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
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
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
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
                        if ($row->booking_status == "Pending") {
                          echo '<span class="badge badge-warning">' . $row->booking_status . '</span>';
                        } else {
                          echo '<span class="badge badge-success">' . $row->booking_status . '</span>';
                        }
                        ?>
                      </td>
                      <td>
                        <a href="admin-approve-booking.php?u_id=<?php echo $row->u_id; ?>" class="badge badge-success"><i class="fa fa-check"></i> Approve</a>
                        <a href="admin-delete-booking.php?u_id=<?php echo $row->u_id; ?>" class="badge badge-danger"><i class="fa fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted" id="time-container">
            Loading time...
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
  <script src="vendor/datatables/jquery.dataTables.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin.min.js"></script>

  <!-- Demo scripts for this page-->
  <script src="js/demo/datatables-demo.js"></script>

  <!-- AJAX for updating time -->
  <script>
    function updateTime() {
        $.ajax({
            url: 'get_time.php', // The PHP file that returns the time
            method: 'GET',
            success: function(response) {
                $('#time-container').html(response); // Update the time in the container
            },
            error: function() {
                $('#time-container').html('Failed to load time.'); // Handle errors
            }
        });
    }

    // Call updateTime every second (1000 milliseconds)
    setInterval(updateTime, 1000);

    // Call it once immediately when the page loads
    updateTime();
  </script>
</body>
</html>