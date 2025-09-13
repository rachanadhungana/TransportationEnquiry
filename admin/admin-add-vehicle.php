<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Add Vehicle
if (isset($_POST['add_veh'])) {
    $v_reg_no = $_POST['v_reg_no'];
    $v_category = $_POST['v_category'];
    $capacity = $_POST['capacity'];
    $v_status = $_POST['v_status'];
    $v_dpic = ''; // Default value for v_dpic (you can modify this as needed)

    // Prepare the SQL statement
    $query = "INSERT INTO tms_vehicle (v_reg_no, v_category, capacity, v_status, v_dpic) VALUES (?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);

    if ($stmt) {
        // Bind parameters
        if (!$stmt->bind_param('sssss', $v_reg_no, $v_category, $capacity, $v_status, $v_dpic)) {
            $err = "Failed to bind parameters: " . $stmt->error;
        } else {
            // Execute the statement
            if ($stmt->execute()) {
                $succ = "Vehicle Added";
            } else {
                $err = "Please Try Again Later: " . $stmt->error;
            }
        }
        $stmt->close();
    } else {
        $err = "Failed to prepare the SQL statement: " . $mysqli->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php'); ?>

<body id="page-top">
    <!-- Start Navigation Bar -->
    <?php include("vendor/inc/nav.php"); ?>
    <!-- Navigation Bar -->

    <div id="wrapper">
        <!-- Sidebar -->
        <?php include("vendor/inc/sidebar.php"); ?>
        <!-- End Sidebar -->
        <div id="content-wrapper">
            <div class="container-fluid">
                <?php if (isset($succ)) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Success!", "<?php echo $succ; ?>", "success").then(() => {
                                window.location.href = "admin-view-vehicle.php"; // Redirect after success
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
                        <a href="#">Vehicles</a>
                    </li>
                    <li class="breadcrumb-item active">Add Vehicle</li>
                </ol>
                <hr>
                <div class="card">
                    <div class="card-header">
                        Add Vehicle
                    </div>
                    <div class="card-body">
                        <!-- Add Vehicle Form -->
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="v_reg_no">Vehicle Registration Number</label>
                                <input type="text" class="form-control" id="v_reg_no" name="v_reg_no" required>
                            </div>
                            <div class="form-group">
                                <label for="capacity">Vehicle Number Of Seats</label>
                                <input type="text" class="form-control" id="capacity" name="capacity" required>
                            </div>
                            <div class="form-group">
                                <label for="v_category">Vehicle Category</label>
                                <select class="form-control" name="v_category" id="v_category" required>
                                    <option value="plane">Plane</option>
                                    <option value="bus">Bus</option>
                                    <option value="micro">Micro</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="v_status">Vehicle Status</label>
                                <select class="form-control" name="v_status" id="v_status" required>
                                    <option value="Fully Reserved">Fully Reserved</option>
                                    <option value="Available" selected>Available</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="v_dpic">Vehicle Picture</label>
                                <input type="file" class="form-control" id="v_dpic" name="v_dpic">
                            </div>
                            <button type="submit" name="add_veh" class="btn btn-success">Add Vehicle</button>
                        </form>
                        <!-- End Form -->
                    </div>
                </div>

                <hr>

                <!-- Sticky Footer -->
                <?php include("vendor/inc/footer.php"); ?>
            </div>
            <!-- /.container-fluid -->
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