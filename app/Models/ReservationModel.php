<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'reservation_id'; // CORRECTED: primaryKey is 'reservation_id' (VARCHAR)
    protected $useAutoIncrement = false; // CORRECTED: Set to false as reservation_id is not auto-incrementing
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'reservation_id', // Add reservation_id to allowed fields
        'evnt_id',
        'username',
        'seat_num',
        'reservation_date',
        'reservation_time',
        'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $validationRules = [
        'reservation_id' => 'required|string|max_length[20]|is_unique[reservations.reservation_id]',
        'evnt_id' => 'required|integer',
        'username' => 'required|string|max_length[50]',
        'seat_num' => 'required|string|max_length[10]',
        'reservation_date' => 'required|valid_date', // Changed to required
        'reservation_time' => 'required',
        'status' => 'required|in_list[reserved,attended,missed]', // Updated valid statuses
    ];
    protected $validationMessages = [
        'reservation_id' => [
            'required' => 'Reservation ID is required.',
            'is_unique' => 'This reservation ID already exists.',
            'max_length' => 'Reservation ID cannot exceed {param} characters.'
        ],
        'evnt_id' => [
            'required' => 'Event ID is required for the reservation.',
            'integer' => 'Event ID must be an integer.'
        ],
        'username' => [
            'required' => 'Username is required for the reservation.',
            'string' => 'Username must be a string.',
            'max_length' => 'Username cannot exceed {param} characters.'
        ],
        'seat_num' => [
            'required' => 'Seat number is required.',
            'string' => 'Seat number must be a string.',
            'max_length' => 'Seat number cannot exceed {param} characters.'
        ],
        'reservation_date' => [
            'required' => 'Reservation date is required.',
            'valid_date' => 'Reservation date must be a valid date format.'
        ],
        'reservation_time' => [
            'required' => 'Reservation time is required.',
        ],
        'status' => [
            'required' => 'Reservation status is required.',
            'in_list' => 'Invalid reservation status provided. Must be one of: reserved, attended, missed.'
        ]
    ];
    protected $skipValidation = false;

    /**
     * Get all reservations for a specific user, joining with event details.
     * Used for the main dashboard display of all user reservations.
     *
     * @param string $username The username to search for.
     * @return array An array of reservations.
     */
    public function getReservationsByUsername(string $username): array
    {
        return $this->select('reservations.*, events.event_name, events.event_date, events.start_time, events.end_time, events.venue_type, events.event_facilitator, events.event_desc')
            ->join('events', 'events.id = reservations.evnt_id')
            ->where('reservations.username', $username)
            ->orderBy('reservations.reservation_date', 'DESC')
            ->orderBy('reservations.reservation_time', 'DESC')
            ->findAll();
    }

    /**
     * Get reservations for a specific user (by username) and specific date, joining with event details.
     * This method is called by the AJAX request when a date is clicked on the calendar.
     *
     * @param string $username The username of the user.
     * @param string $date The date in YYYY-MM-DD format.
     * @return array
     */
    public function getReservationsByUsernameAndDate(string $username, string $date): array
    {
        return $this->select('reservations.*, events.event_name, events.venue_type, events.start_time AS event_start_time, events.end_time AS event_end_time')
            ->join('events', 'events.id = reservations.evnt_id')
            ->where('reservations.username', $username)
            ->where('reservations.reservation_date', $date)
            ->orderBy('reservations.reservation_time', 'ASC')
            ->findAll();
    }

    /**
     * Get only the distinct dates that a user has reservations for.
     * This is used to highlight the days in the calendar that have associated reservations.
     *
     * @param string $username The username of the user.
     * @return array An array of reservation_date strings.
     */
    public function getDistinctReservationDatesByUsername(string $username): array
    {
        // CORRECTED: Use distinct() method for proper DISTINCT clause
        // SELECT DISTINCT reservation_date FROM reservations WHERE username = '...'
        $result = $this->select('reservation_date')
            ->distinct()
            ->where('username', $username)
            ->findAll();

        // Extract just the date strings into a simple array
        return array_column($result, 'reservation_date');
    }

    /**
     * Get a specific reservation by its reservation_id.
     *
     * @param string $reservationId The unique VARCHAR reservation ID.
     * @return array|null
     */
    public function getReservationById(string $reservationId): ?array
    {
        return $this->find($reservationId); // find() uses the primaryKey
    }

    /**
     * Get all reserved seat numbers for a specific event_id, date, and time.
     * Used to disable seats in the seat chart.
     *
     * @param int $eventId The ID of the event.
     * @param string $date The reservation date (YYYY-MM-DD).
     * @param string $time The reservation time (HH:MM:SS).
     * @return array An array of seat numbers that are reserved.
     */
    // In app/Models/ReservationModel.php
    public function getReservedSeats(int $eventId, string $date, string $startTime)
    {
        $query = $this->select('seat_num')
            ->where('evnt_id', $eventId)
            ->where('reservation_date', $date)
            ->where('reservation_time', $startTime) // Ensure this matches your DB column name
            ->where('status', 'reserved');

        $results = $query->findAll(); // Execute the query and get results

        // Log the last executed query. This will correctly get the query executed by $query->findAll();
        log_message('debug', 'ReservationModel->getReservedSeats SQL: ' . $this->db->getLastQuery());
        // Log the actual results from the database
        log_message('debug', 'ReservationModel->getReservedSeats Raw Results: ' . json_encode($results));

        return $results; // Return the results array
    }
    // KAY KENDI START
    public function getReservedSeatsForEvent(int $eventId): array
    {
        return $this->where('evnt_id', $eventId)
            ->findAll();
    }
    // KAY KENDI END


    // MOBILE
    /**
     * Check if a seat is already reserved for a specific event, date, and time.
     *
     * @param int $eventId
     * @param string $seatNumber
     * @param string $reservationDate
     * @param string $reservationTime
     * @return bool
     */
    public function isSeatReserved(int $eventId, string $seatNumber, string $reservationDate, string $reservationTime): bool
    {
        return $this->where([
            'evnt_id'           => $eventId,
            'seat_num'          => $seatNumber,
            'reservation_date'  => $reservationDate,
            'reservation_time'  => $reservationTime,
        ])->countAllResults() > 0;
    }

    /**
     * @param int $eventId
     * @param string $date
     * @param string $reservationTime
     * @return array
     */
    public function getReservedSeatsForSlot(int $eventId, string $date, string $reservationTime): array
    {
        $reserved = $this->select('seat_num')
            ->where('evnt_id', $eventId)
            ->where('reservation_date', $date)
            ->where('reservation_time', $reservationTime)
            ->findAll();
        return array_column($reserved, 'seat_num');
    }

    /**
     * Get attended reservations with associated event and user details.
     *
     * @return array
     */
    public function getAttendedReservationsDetails(): array
    {
        // Adjust column names based on your actual 'users' and 'events' table schemas.
        // Assuming 'users' table has 'id', 'first_name', 'surname', 'email', 'attendee_type', 'college_department', 'contact_person'
        // Assuming 'events' table has 'id', 'event_name', 'venue_type', 'event_facilitator'

        return $this->select('
                reservations.status,
                events.event_name,
                login.first_name,
                login.surname,
                login.email,
                login.attendee_type
            ')
            ->join('events', 'events.id = reservations.evnt_id')
            ->join('login', 'login.username = reservations.username')
            ->where('reservations.status', 'Attended')
            ->findAll();
    }

    /**
     * Updates the status of reservations for a specific event from an old status to a new status.
     *
     * @param int $eventId The ID of the event.
     * @param string $oldStatus The current status of reservations to be updated (e.g., 'reserved').
     * @param string $newStatus The new status to set (e.g., 'missed').
     * @return bool True if the update query was successful, false otherwise.
     */
    public function updateReservationsStatusByEventIdAndOldStatus(int $eventId, string $oldStatus, string $newStatus): bool
    {
        // Check if $oldStatus and $newStatus are valid enum values for your 'status' column
        // This is a basic check, more robust validation might be needed depending on your specific requirements.
        $validStatuses = ['reserved', 'attended', 'missed'];
        if (!in_array($oldStatus, $validStatuses) || !in_array($newStatus, $validStatuses)) {
            log_message('error', "Invalid oldStatus or newStatus provided for updateReservationsStatusByEventIdAndOldStatus: Old='{$oldStatus}', New='{$newStatus}'");
            return false;
        }

        $this->where('evnt_id', $eventId)
             ->where('status', $oldStatus)
             ->set(['status' => $newStatus]);

        $result = $this->update(); // Execute the update query

        log_message('debug', 'ReservationModel->updateReservationsStatusByEventIdAndOldStatus SQL: ' . $this->db->getLastQuery());
        log_message('debug', 'ReservationModel->updateReservationsStatusByEventIdAndOldStatus Affected Rows: ' . $this->db->affectedRows());

        return $result; // Returns true on success, false on failure
    }
}