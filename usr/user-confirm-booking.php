<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();

if (isset($_POST['search'])) {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $booking_date = $_POST['departure_date'];
    $vehicle_category = $_POST['v_category'];

    // Server-side validation for date
    $current_date = date('Y-m-d');
    if ($booking_date < $current_date) {
        $error = "Please select a future date.";
    } else {
        // Set session variables and redirect
        $_SESSION['origin'] = $origin;
        $_SESSION['destination'] = $destination;
        $_SESSION['departure_date'] = $booking_date;
        $_SESSION['v_category'] = $vehicle_category;
        header("location: user-view-schedule.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>

<body id="page-top">
    <!--Start Navigation Bar-->
    <?php include("vendor/inc/nav.php"); ?>
    <!--Navigation Bar-->

    <div id="wrapper">
        <!-- Sidebar -->
        <?php include("vendor/inc/sidebar.php"); ?>
        <!--End Sidebar-->
        <div id="content-wrapper">
            <div class="container-fluid">
                <?php if (isset($error)) { ?>
                    <script>
                        setTimeout(function() {
                            swal("Failed!", "<?php echo $error; ?>!", "error");
                        }, 100);
                    </script>
                <?php } ?>

                <!-- Breadcrumbs-->
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="user-dashboard.php">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">Vehicle</li>
                    <li class="breadcrumb-item ">Book Vehicle</li>
                    <li class="breadcrumb-item active">Confirm Booking</li>
                </ol>
                <hr>
                <div class="card">
                    <div class="card-header">
                        Confirm Booking
                    </div>
                    <div class="card-body">
                        <?php
                        $aid = $_GET['v_id'];
                        $ret = "SELECT * FROM tms_vehicle WHERE v_id=?";
                        $stmt = $mysqli->prepare($ret);
                        $stmt->bind_param('i', $aid);
                        $stmt->execute();
                        $res = $stmt->get_result();

                        while ($row = $res->fetch_object()) {
                        ?>
                            <form method="POST">
                                <div class="form-group">
                                    <label for="v_category">Vehicle Category</label>
                                    <input type="text" value="<?php echo $row->v_category; ?>" readonly class="form-control" name="v_category">
                                </div>
                                <div class="form-group">
                                    <label for="departure_date">Booking Date</label>
                                    <input type="date" class="form-control" id="departure_date" name="departure_date" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="origin">Choose Origin</label>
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
                                    <label for="destination">Choose Destination</label>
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
                                <div class="form-group" style="display:none">
                                    <label for="u_car_book_status">Book Status</label>
                                    <input type="text" value="pending" class="form-control" id="u_car_book_status" name="u_car_book_status">
                                </div>
                                <button type="submit" name="search" class="btn btn-success">Search</button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
                <hr>

                <!-- Sticky Footer -->
                <?php include("vendor/inc/footer.php"); ?>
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
        <!-- Inject Sweet alert js -->
        <script src="vendor/js/swal.js"></script>

        <!-- JavaScript for Date Validation -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const departureDateInput = document.getElementById('departure_date');
                const form = document.querySelector('form');

                form.addEventListener('submit', function(event) {
                    const selectedDate = new Date(departureDateInput.value);
                    const currentDate = new Date();

                    // Check if the selected date is in the past
                    if (selectedDate < currentDate) {
                        alert('Please select a future date and time.');
                        event.preventDefault(); // Prevent form submission
                    }
                });
            });
        </script>
    </body>
</html>