<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        * {
            font-family: metropolis-reg;
        }

        body {
            font-family: metropolis-reg;
            padding: 2vw;
            font-size: 0.9rem;
            text-align: center;
        }

        .container {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 0.4vw;
        }

        .column {
            display: flex;
            flex-direction: column;
            gap: 0.4vw;
        }

        .seat input[type="radio"] {
            display: none;
        }

        .seat label {
            display: flex;
            justify-content: center;
            align-items: center;
            color: rgba(2, 0, 71, 0.39);

            width: 3vw;
            height: 3vw;
            max-width: 40px;
            max-height: 40px;
            font-size: 0.9vw;
            background-color: #eee; /* Default available color */
            border: 1px solid #999;
            border-radius: 0.5vw;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
        }

        .seat label:hover {
            color: #020047;
            background-color: #F2EC26;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px #c0bc3c;
        }

        /* This is the key: The checked label should override other colors when selected */
        .seat input[type="radio"]:checked + label {
            background-color: #F2EC26 !important; /* Keep yellow for selected */
            color: #020047 !important;
            border-color: #F2EC26 !important;
        }

        /* Initial styling for seats known to be reserved from PHP */
        /* This color will be applied by PHP for all reserved seats on load */
        .seat.is-reserved-initial label {
            background-color: #23ABE6; /* Default reserved blue from PHP side */
            color: #666;
            cursor: pointer; /* Ensure it's clickable */
        }

        /* The JS in fe_eventvenue.php will dynamically add/remove these classes
           to override 'is-reserved-initial' based on actual reservation status. */
        /* These styles need to be defined in fe_eventvenue.php or its CSS */
        /*
        .seat.missed-status-seat label { background-color: #ff6347 !important; color: white !important; }
        .seat.attended-status-seat label { background-color: #198754 !important; color: white !important; }
        .seat.reserved-status-seat label { background-color: #23ABE6 !important; color: #666 !important; }
        */

        #container {
            position: relative;
            z-index: 1;
        }

        #seat {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 500px) {
            .seat label {
                width: 6vw;
                height: 6vw;
                font-size: 2vw;
            }
        }
    </style>
</head>

<body>

    <div id="seat-layout-container">

        <div class="container">
            <div id="glow-arc"></div>
            <?php
            // Ensure $event and $event['reserved_seats_list'] are set
            $reservedSeats = $event['reserved_seats_list'] ?? [];

            // Function to generate a column of seats
            function generateSeatColumn($startChar, $endChar, $colNum, $reservedSeats)
            {
                echo '<div class="column">';
                for ($rowChar = $startChar; $rowChar <= $endChar; $rowChar++) {
                    $seatID = $rowChar . $colNum;
                    $isReserved = in_array($seatID, $reservedSeats);
                    $initialReservedClass = $isReserved ? 'is-reserved-initial' : ''; // Apply this class if it's reserved initially by PHP
                    echo '<div class="seat ' . esc($initialReservedClass) . '" data-seat-id="' . esc($seatID) . '" data-seat-price="0">';
                    echo '<input type="radio" id="' . esc($seatID) . '" name="seat-selection">';
                    echo '<label for="' . esc($seatID) . '">' . esc($seatID) . '</label>';
                    echo '</div>';
                }
                echo '</div>';
            }

            // Generate columns dynamically
            generateSeatColumn('A', 'D', 1, $reservedSeats);
            generateSeatColumn('A', 'D', 2, $reservedSeats);
            generateSeatColumn('A', 'D', 3, $reservedSeats);
            generateSeatColumn('A', 'D', 4, $reservedSeats);
            generateSeatColumn('A', 'D', 5, $reservedSeats);
            generateSeatColumn('A', 'D', 6, $reservedSeats);
            generateSeatColumn('A', 'D', 7, $reservedSeats);
            generateSeatColumn('A', 'D', 8, $reservedSeats);
            generateSeatColumn('A', 'D', 9, $reservedSeats);

            ?>
        </div>
    </div>

    <script>
        // The main seat coloring logic is now fully in fe_eventvenue.php's script.
        // This script block mainly ensures counts are accurate on load.
        document.addEventListener('DOMContentLoaded', function() {
            const seats = document.querySelectorAll('.seat');
            const reservedNumberDesc = document.getElementById('reserved-number-desc');
            const availableNumberDesc = document.getElementById('available-number-desc');
            const totalSeatsCount = <?= esc($event['seats'] ?? 0) ?>;

            let reservedCount = 0;
            seats.forEach(seatDiv => {
                if (seatDiv.classList.contains('is-reserved-initial')) {
                    reservedCount++;
                }
            });

            reservedNumberDesc.textContent = reservedCount;
            availableNumberDesc.textContent = totalSeatsCount - reservedCount;
        });
    </script>
</body>

</html>