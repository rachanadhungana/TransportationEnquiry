<?php
session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['a_id'];
// Set default value for vehicle category if not set
if (!isset($_SESSION['v_category'])) {
    $_SESSION['v_category'] = 'plane'; // Default to 'plane' if not set
}

// Get the vehicle category
$vehicle_category = $_SESSION['v_category'];
$travel_time = $_SESSION['departure_time'];

// Seat configuration based on vehicle category
$special_note = '';
$seat_count = 0;
$grid_columns = 0;
$seats_per_row = 0;

switch (strtolower($vehicle_category)) {
    case 'plane':
        $seat_count = 50;
        $grid_columns = 6;
        $seats_per_row = 6;
        $special_note = "Emergency exits: Row 1, Row 6";
        break;
    case 'bus':
        $seat_count = 23;
        $grid_columns = 4;
        $seats_per_row = 4;
        $special_note = "Driver's Seat";
        break;
    case 'micro':
        $seat_count = 10;
        $grid_columns = 2;
        $seats_per_row = 2;
        $special_note = "Front seat requires permit";
        break;
    default:
        $seat_count = 15;
        $grid_columns = 3;
        $seats_per_row = 3;
        $special_note = "Driver's seat";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Selection - <?= ucfirst($vehicle_category) ?></title>
   <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-top: 30px;
            font-size: 2rem;
            color: #333;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .seat-map {
            display: grid;
            gap: 10px;
            margin: 20px 0;
            grid-template-columns: repeat(<?= $grid_columns ?>, 1fr);
            justify-items: center;
        }

        /* Add a gap after the specified number of seats */
        <?php if ($vehicle_category == 'plane'): ?>
            .seat-map > .seat-item:nth-child(3n) {
                margin-right: 200px; /* Add a gap after 3 seats */
            }
        <?php elseif ($vehicle_category == 'bus'): ?>
            .seat-map > .seat-item:nth-child(2n) {
                margin-right: 200px; /* Add a gap after 2 seats */
            }
             <?php elseif ($vehicle_category == 'micro'): ?>
            .seat-map > .seat-item {
                margin-right: 0px; /* Add a gap after 2 seats */
            }
        <?php endif; ?>

        .seat-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            position: relative;
        }

        .seat-item input[type="checkbox"] {
            width: 30px;
            height: 30px;
            appearance: none;
            background-color: #ddd;
            border-radius: 5px;
            cursor: pointer;
            position: relative;
            transition: background-color 0.3s;
        }

        .seat-item input[type="checkbox"]:checked {
            background-color: #4CAF50;
        }

        .seat-item input[type="checkbox"]:checked + label {
            color: #4CAF50;
        }

        .seat-item input[type="checkbox"]:disabled {
            background-color: #ddd;
            cursor: not-allowed;
        }

        label {
            font-size: 1rem;
            color: #333;
            cursor: pointer;
        }

        .special-note {
            color: #777;
            margin-top: 20px;
            font-style: italic;
            font-size: 0.9rem;
        }

        .button-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
            margin: 10px;
        }

        button:hover {
            background-color: #45a049;
        }

        button:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <h1>Seat Selection - <?= ucfirst($vehicle_category) ?></h1>
    <div class="container">
        <form action="process-reservation.php" method="POST">
            <div class="seat-map">
                <?php
                    $seat_number_A = 1;
                    $seat_number_B = 1;
                    for ($i = 1; $i <= $seat_count; $i += $seats_per_row) {
                        for ($j = 0; $j < $seats_per_row; $j++) {
                            $seat_label = ($j < $seats_per_row / 2) ? "A{$seat_number_A}" : "B{$seat_number_B}";
                            echo "<div class='seat-item'>
                                    <input type='checkbox' name='seats[]' id='seat-$seat_label' value='$seat_label'>
                                    <label for='seat-$seat_label'>$seat_label</label>
                                  </div>";
                            if ($j < $seats_per_row / 2) {
                                $seat_number_A++;
                            } else {
                                $seat_number_B++;
                            }
                        }
                    }
                ?>
            </div>
            <input type="hidden" name="vehicle_type" value="<?= $vehicle_category ?>">
            <button type="submit" name="reserve_booking">Reserve Selected Seats</button>
        </form>
    </div>
</body>
</html>
