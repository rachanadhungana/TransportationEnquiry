<?php
session_start();

include('vendor/inc/config.php'); // Contains the database connection logic
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['u_id'];

// Database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=vehiclebookings", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "<script>
            alert('Database connection failed: " . addslashes($e->getMessage()) . "');
            window.location.href = 'user-dashboard.php';
          </script>";
    exit();
}

// Function to check if seats are available
function areSeatsAvailable($pdo, $seats, $vehicle_category, $travel_date, $travel_time, $v_reg_no) {
    // Create placeholders for each seat in the IN clause
    $placeholders = implode(',', array_fill(0, count($seats), '?'));

    // Check for any seat that is already reserved (pending, approved, or booked)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM tms_bookings 
        WHERE booking_status IN ('pending', 'approved', 'booked')
          AND vehicle_type = ? 
          AND travel_date = ? 
          AND travel_time = ? 
          AND vehicle_regno = ? 
          AND seat_no IN ($placeholders)
    ");
    $stmt->execute(array_merge(
        [$vehicle_category, $travel_date, $travel_time, $v_reg_no],
        $seats
    ));
    return $stmt->fetchColumn() == 0;
}

// Function to reserve seats
function reserveSeats($pdo, $seats, $vehicle_category, $user_id, $origin, $destination, $travel_date, $v_reg_no, $travel_time) {
    // Set the initial booking status ('pending' or 'booked' based on your workflow)
    $initialStatus = 'pending';

    $stmt = $pdo->prepare("
        INSERT INTO tms_bookings 
            (user_id, vehicle_regno, vehicle_type, travel_date, travel_time, origin, destination, seat_no, booking_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($seats as $seat) {
        $stmt->execute([
            $user_id,
            $v_reg_no,
            $vehicle_category,
            $travel_date,
            $travel_time,
            $origin,
            $destination,
            $seat,
            $initialStatus
        ]);
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reserve_booking'])) {
        // Validate selected seats
        if (empty($_POST['seats'])) {
            echo "<script>
                    alert('No seats selected. Please go back and select at least one seat.');
                    window.history.back();
                  </script>";
            exit();
        }

        $selected_seats   = $_POST['seats'];
        $vehicle_category = $_SESSION['v_category'];
        $origin           = $_SESSION['origin'] ?? null;
        $destination      = $_SESSION['destination'] ?? null;
        $travel_date      = $_SESSION['departure_date'] ?? null;
        $travel_time      = $_SESSION['departure_time'] ?? null;
        $v_reg_no         = $_SESSION['v_reg_no'] ?? null;

        if (!$origin || !$destination || !$travel_date || !$travel_time || !$v_reg_no) {
            echo "<script>
                    alert('Required details are missing. Please go back and complete the booking process.');
                    window.history.back();
                  </script>";
            exit();
        }

        // Check if seats are available (using all active statuses)
        if (!areSeatsAvailable($pdo, $selected_seats, $vehicle_category, $travel_date, $travel_time, $v_reg_no)) {
            echo "<script>
                    alert('One or more selected seats are already reserved. Please choose different seats or a different date.');
                    window.history.back();
                  </script>";
            exit();
        }

        // Attempt to reserve the seats and catch any duplicate entry errors
        try {
            reserveSeats($pdo, $selected_seats, $vehicle_category, $aid, $origin, $destination, $travel_date, $v_reg_no, $travel_time);
        } catch (PDOException $e) {
            // 23000 is the SQLSTATE code for integrity constraint violation (duplicate entry)
            if ($e->getCode() == 23000) {
                echo "<script>
                        alert('Sorry, another user just booked one of your selected seats. Please choose different seats.');
                        window.history.back();
                      </script>";
                exit();
            } else {
                echo "<script>
                        alert('Database error: " . addslashes($e->getMessage()) . "');
                        window.history.back();
                      </script>";
                exit();
            }
        }

        // Success message
        echo '<div style="border: 1px solid #ccc; padding: 20px; background-color: #f9f9f9; border-radius: 10px; max-width: 500px; margin: 20px auto; text-align: left;">';
        echo '<h3 style="text-align: center; margin-bottom: 20px;">Reservation Details</h3>';
        echo '<p><strong>Selected Seats:</strong> ' . implode(', ', $selected_seats) . '</p>';
        echo '<p><strong>Vehicle Type:</strong> ' . ucfirst($vehicle_category) . '</p>';
        echo '<p><strong>Vehicle Registration Number:</strong> ' . htmlspecialchars($v_reg_no) . '</p>';
        echo '<p><strong>Origin:</strong> ' . htmlspecialchars($origin) . '</p>';
        echo '<p><strong>Destination:</strong> ' . htmlspecialchars($destination) . '</p>';
        echo '<p><strong>Travel Date:</strong> ' . htmlspecialchars($travel_date) . '</p>';
        echo '<p><strong>Travel Time:</strong> ' . htmlspecialchars($travel_time) . '</p>';
        echo '<div style="text-align: center; margin-top: 20px;">';
        echo '<a href="user-dashboard.php" style="text-decoration: none; background-color: #4CAF50; color: white; padding: 10px 20px; border-radius: 5px;">Back to Home</a>';
        echo '</div>';
        echo '</div>';

    } elseif (isset($_POST['delete_booking'])) {
        // Handle cancellation
        $stmt = $pdo->prepare("DELETE FROM tms_bookings WHERE user_id = ? AND booking_status = 'booked'");
        $stmt->execute([$aid]);
        echo "<script>
                alert('Booking cancelled successfully!');
                window.location.href = 'user-dashboard.php';
              </script>";
    }
}
?>
