<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Update Route
if (isset($_POST['update_route'])) {
    $route_id = $_GET['route_id']; // Get the route ID from the URL
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $bus_id = $_POST['bus_id'];
    $departure_date = $_POST['departure_date'];
    $departure_time = $_POST['departure_time'];

    // Update query for tms_route
    $query = "UPDATE tms_route SET origin=?, destination=?, bus_id=?, departure_date=?, departure_time=? WHERE route_id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssssi', $origin, $destination, $bus_id, $departure_date, $departure_time, $route_id);
    
    if ($stmt->execute()) {
        $succ = "Route Updated Successfully!";
    } else {
        $err = "Failed to Update Route. Please Try Again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php'); ?>

<body id="page-top">
    <!-- Start Navigation Bar -->
    <?php include("vendor/inc/nav.php"); ?>
    <!-- End Navigation Bar -->

    <div id="wrapper">
        <!-- Sidebar -->
        <?php include("vendor/inc/sidebar.php"); ?>
        <!-- End Sidebar -->

        <div id="content-wrapper">
            <div class="container-fluid">
                <!-- Display Success or Error Messages -->
                <?php if (isset($succ)) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Success!", "<?php echo $succ; ?>", "success").then(() => {
                                window.location.href = "admin-view-route.php"; // Redirect after success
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
                        <a href="#">Routes</a>
                    </li>
                    <li class="breadcrumb-item active">Update Route</li>
                </ol>
                <hr>

                <!-- Update Route Form -->
                <div class="card">
                    <div class="card-header">
                        Update Route
                    </div>
                    <div class="card-body">
                        <?php
                        // Fetch route details for pre-filling the form
                        $route_id = $_GET['route_id'];
                        $ret = "SELECT * FROM tms_route WHERE route_id=?";
                        $stmt = $mysqli->prepare($ret);
                        $stmt->bind_param('i', $route_id);
                        $stmt->execute();
                        $res = $stmt->get_result();
                        while ($row = $res->fetch_object()) {
                        ?>
                            <form method="POST">
                                <div class="form-group">
                                    <label for="origin">Origin</label>
                                    <select id="origin" name="origin" class="form-control" required>
                                        <option value="Kathmandu" <?php echo ($row->origin == 'Kathmandu') ? 'selected' : ''; ?>>Kathmandu</option>
                                        <option value="Biratnagar" <?php echo ($row->origin == 'Biratnagar') ? 'selected' : ''; ?>>Biratnagar</option>
                                        <option value="Dharan" <?php echo ($row->origin == 'Dharan') ? 'selected' : ''; ?>>Dharan</option>
                                        <option value="Dhankuta" <?php echo ($row->origin == 'Dhankuta') ? 'selected' : ''; ?>>Dhankuta</option>
                                        <option value="Pokhara" <?php echo ($row->origin == 'Pokhara') ? 'selected' : ''; ?>>Pokhara</option>
                                        <option value="Chitwan" <?php echo ($row->origin == 'Chitwan') ? 'selected' : ''; ?>>Chitwan</option>
                                        <option value="Illam" <?php echo ($row->origin == 'Illam') ? 'selected' : ''; ?>>Illam</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="destination">Destination</label>
                                    <select id="destination" name="destination" class="form-control" required>
                                        <option value="Kathmandu" <?php echo ($row->destination == 'Kathmandu') ? 'selected' : ''; ?>>Kathmandu</option>
                                        <option value="Biratnagar" <?php echo ($row->destination == 'Biratnagar') ? 'selected' : ''; ?>>Biratnagar</option>
                                        <option value="Dharan" <?php echo ($row->destination == 'Dharan') ? 'selected' : ''; ?>>Dharan</option>
                                        <option value="Dhankuta" <?php echo ($row->destination == 'Dhankuta') ? 'selected' : ''; ?>>Dhankuta</option>
                                        <option value="Pokhara" <?php echo ($row->destination == 'Pokhara') ? 'selected' : ''; ?>>Pokhara</option>
                                        <option value="Chitwan" <?php echo ($row->destination == 'Chitwan') ? 'selected' : ''; ?>>Chitwan</option>
                                        <option value="Illam" <?php echo ($row->destination == 'Illam') ? 'selected' : ''; ?>>Illam</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="bus_id">Vehicle ID</label>
                                    <input type="text" class="form-control" id="bus_id" name="bus_id" value="<?php echo $row->bus_id; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="departure_date">Departure Date</label>
                                    <input type="date" class="form-control" id="departure_date" name="departure_date" value="<?php echo $row->departure_date; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="departure_time">Departure Time</label>
                                    <input type="time" class="form-control" id="departure_time" name="departure_time" value="<?php echo $row->departure_time; ?>" required>
                                </div>
                                <button type="submit" name="update_route" class="btn btn-success">Update Route</button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
                <!-- End Form -->
            </div>
            <!-- /.container-fluid -->

            <!-- Sticky Footer -->
            <?php include("vendor/inc/footer.php"); ?>
        </div>
        <!-- /.content-wrapper -->
    </div>
    <!-- /#wrapper -->

    <!-- Scroll to Top Button -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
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

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript -->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Page level plugin JavaScript -->
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.js"></script>

    <!-- Custom scripts for all pages -->
    <script src="vendor/js/sb-admin.min.js"></script>

    <!-- Demo scripts for this page -->
    <script src="vendor/js/demo/datatables-demo.js"></script>
    <script src="vendor/js/demo/chart-area-demo.js"></script>

    <!-- Inject SweetAlert JS -->
    <script src="vendor/js/swal.js"></script>
</body>

</html>