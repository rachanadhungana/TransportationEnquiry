<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Delete Route
if (isset($_GET['del'])) {
    $route_id = intval($_GET['del']); // Use the correct column name
    $adn = "DELETE FROM tms_route WHERE route_id=?"; // Use the correct column name
    $stmt = $mysqli->prepare($adn);
    $stmt->bind_param('i', $route_id);
    if ($stmt->execute()) {
        $succ = "Route Deleted Successfully!";
        header("location:admin-view-route.php");
    } else {
        $err = "Failed to Delete Route. Please Try Again.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php'); ?>

<body id="page-top">
    <?php include("vendor/inc/nav.php"); ?>

    <div id="wrapper">
        <!-- Sidebar -->
        <?php include('vendor/inc/sidebar.php'); ?>

        <div id="content-wrapper">
            <div class="container-fluid">
                <!-- Breadcrumbs -->
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="#">Route</a>
                    </li>
                    <li class="breadcrumb-item active">Manage Routes</li>
                </ol>

                <!-- Display Success or Error Messages -->
                <?php if (isset($succ)) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Success!", "<?php echo $succ; ?>", "success");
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

                <!-- DataTables Example -->
                <div class="card mb-3">
                    <div class="card-header">
                        <i class="fas fa-users"></i>
                        Registered Routes
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Origin</th>
                                        <th>Destination</th>
                                        <th>Bus ID</th>
                                        <th>Departure Date</th>
                                        <th>Departure Time</th>
                                        <th>Available Seats</th>
                                        <th>Cost</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ret = "SELECT 
                                            b.route_id, 
                                            b.origin, 
                                            b.destination, 
                                            b.bus_id, 
                                            b.departure_date, 
                                            b.departure_time, 
                                            b.available_seats, 
                                            b.route_step_cost, 
                                            v.v_category 
                                            FROM 
                                            tms_route b 
                                            JOIN 
                                            tms_vehicle v 
                                            ON 
                                            b.bus_id = v.v_id;";
                                            
//echo $ret; // Debugging line to check the SQL query

$stmt = $mysqli->prepare($ret);
if (!$stmt) {
    die("Prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
}
                                    $stmt = $mysqli->prepare($ret);
                                    if ($stmt) {
                                        if (!$stmt->execute()) {
                                            $err = "Error executing query: " . $stmt->error;
                                        } else {
                                            $res = $stmt->get_result();
                                            $cnt = 1;
                                            while ($row = $res->fetch_object()) {
                                    ?>
                                                <tr>
                                                    <td><?php echo $cnt; ?></td>
                                                    <td><?php echo $row->origin; ?></td>
                                                    <td><?php echo $row->destination; ?></td>
                                                    <td><?php echo $row->bus_id; ?></td>
                                                    <td><?php echo $row->departure_date; ?></td>
                                                    <td><?php echo $row->departure_time; ?></td>
                                                    <td><?php echo $row->available_seats; ?></td>
                                                    <td><?php echo $row->route_step_cost; ?></td>
                                                    <td>
                                                        <a href="admin-manage-update-route.php?route_id=<?php echo $row->route_id; ?>" class="badge badge-success">Update</a>
                                                        <a href="?del=<?php echo $row->route_id; ?>" class="badge badge-danger" onclick="return confirm('Are you sure you want to delete this route?');">Delete</a>
                                                    </td>
                                                </tr>
                                    <?php
                                                $cnt++;
                                            }
                                        }
                                    } else {
                                        echo "<tr><td colspan='9'>Error preparing query: " . $mysqli->error . "</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div> -->
                </div>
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
    <script src="vendor/datatables/jquery.dataTables.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.js"></script>

    <!-- Custom scripts for all pages -->
    <script src="js/sb-admin.min.js"></script>

    <!-- Demo scripts for this page -->
    <script src="js/demo/datatables-demo.js"></script>
</body>

</html>