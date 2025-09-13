<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Initialize variables
$succ = $err = "";

// Fetch user details from the database and store them in session variables
$user_query = "SELECT * FROM tms_user WHERE u_id = ?";
$user_stmt = $mysqli->prepare($user_query);
if ($user_stmt) {
    $user_stmt->bind_param('i', $aid); // $aid is the admin ID from the session
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    if ($user_result->num_rows > 0) {
        $user_row = $user_result->fetch_object();
        $_SESSION['u_fname'] = $user_row->u_fname;
        $_SESSION['u_lname'] = $user_row->u_lname;
        $_SESSION['u_phone'] = $user_row->u_phone;
        $_SESSION['u_addr'] = $user_row->u_addr;
        $_SESSION['u_email'] = $user_row->u_email;
    }
}

// Add Booking
if (isset($_POST['book_vehicle'])) {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $booking_date = $_POST['travel_date'];
    $vehicle_category = $_POST['v_category'];

    // Store data in session for use in the next step
    $_SESSION['origin'] = $origin;
    $_SESSION['destination'] = $destination;
    $_SESSION['departure_date'] = $booking_date;
    $_SESSION['v_category'] = $vehicle_category;

    // Redirect to the schedule page
    header("location: admin-view-schedule.php");
    exit();
} else {
    $err = "Please Try Again Later";
}
?>
<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

<body id="page-top">
  <!-- Navigation Bar -->
  <?php include("vendor/inc/nav.php");?>

  <div id="wrapper">
    <!-- Sidebar -->
    <?php include("vendor/inc/sidebar.php");?>

    <div id="content-wrapper">
      <div class="container-fluid">
        <!-- Success/Error Messages -->
        <?php if (isset($succ)) { ?>
          <script>
            setTimeout(function () {
              swal("Success!", "<?php echo $succ; ?>", "success").then(() => {
                window.location.href = "admin-view-booking.php";
              });
            }, 100);
          </script>
        <?php } ?>
        <?php if (isset($err)) { ?>
          <script>
            setTimeout(function () {
              swal("Failed!", "<?php echo $err; ?>", "error");
            }, 100);
          </script>
        <?php } ?>

        <!-- Breadcrumbs -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Bookings</a>
          </li>
          <li class="breadcrumb-item active">Add</li>
        </ol>
        <hr>

        <!-- Add Booking Form -->
        <div class="card">
          <div class="card-header">
            Add Booking
          </div>
          <div class="card-body">
            <?php
            // Fetch vehicle details from the database
            $vid = $_GET['v_id'];
            $ret = "SELECT * FROM tms_vehicle WHERE v_id = ?";
            $stmt = $mysqli->prepare($ret);
            if ($stmt) {
                $stmt->bind_param('i', $vid);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($res->num_rows > 0) {
                    $row = $res->fetch_object();
            ?>
                    <form method="POST" action="admin-add-booking.php">
                        <div class="form-group">
                            <label for="u_fname">First Name</label>
                            <input type="text" value="<?php echo isset($_SESSION['u_fname']) ? $_SESSION['u_fname'] : ''; ?>" readonly class="form-control" id="u_fname" name="u_fname">
                        </div>
                        <div class="form-group">
                            <label for="u_lname">Last Name</label>
                            <input type="text" value="<?php echo isset($_SESSION['u_lname']) ? $_SESSION['u_lname'] : ''; ?>" readonly class="form-control" id="u_lname" name="u_lname">
                        </div>
                        <div class="form-group">
                            <label for="u_phone">Contact</label>
                            <input type="text" value="<?php echo isset($_SESSION['u_phone']) ? $_SESSION['u_phone'] : ''; ?>" readonly class="form-control" id="u_phone" name="u_phone">
                        </div>
                        <div class="form-group">
                            <label for="u_addr">Address</label>
                            <input type="text" value="<?php echo isset($_SESSION['u_addr']) ? $_SESSION['u_addr'] : ''; ?>" readonly class="form-control" id="u_addr" name="u_addr">
                        </div>
                        <div class="form-group">
                            <label for="origin">Origin</label>
                            <select id="origin" name="origin" class="form-control" required>
                                <option value="Kathmandu">Kathmandu</option>
                                <option value="Biratnagar">Biratnagar</option>
                                <option value="Dharan">Dharan</option>
                                <option value="Dhankuta">Dhankuta</option>
                                <option value="Pokhara">Pokhara</option>
                                <option value="Chitwan">Chitwan</option>
                                <option value="Illam">Illam</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="destination">Destination</label>
                            <select id="destination" name="destination" class="form-control" required>
                                <option value="Kathmandu">Kathmandu</option>
                                <option value="Biratnagar">Biratnagar</option>
                                <option value="Dharan">Dharan</option>
                                <option value="Dhankuta">Dhankuta</option>
                                <option value="Pokhara">Pokhara</option>
                                <option value="Chitwan">Chitwan</option>
                                <option value="Illam" selected>Illam</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="v_category">Vehicle Type</label>
                            <select class="form-control" name="v_category" id="v_category" required>
                                <option>Bus</option>
                                <option>Plane</option>
                                <option>Micro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="travel_date">Booking Date</label>
                            <input type="date" class="form-control" id="travel_date" name="travel_date" required>
                        </div>
                        <div class="form-group">
                            <label for="booking_status">Booking Status</label>
                            <select class="form-control" name="booking_status" id="booking_status" required>
                                <option>Approved</option>
                                <option>Pending</option>
                            </select>
                        </div>
                        <button type="submit" name="book_vehicle" class="btn btn-success">Search Schedule</button>
                    </form>
            <?php
                } else {
                    echo "<p>No vehicle found with the provided ID.</p>";
                }
            } else {
                echo "<p>Database Error: " . $mysqli->error . "</p>";
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap and other scripts -->
</body>
</html>