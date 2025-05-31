<?php

namespace App\Controllers;
use App\Models\ReservationModel;
use App\Models\EventModel; // Import EventModel


use CodeIgniter\API\ResponseTrait;

class ReservationController extends BaseController
{
    use ResponseTrait;

    protected $db;
    protected $eventModel; // Declare EventModel


    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->eventModel = new EventModel(); // Instantiate EventModel
    }

    public function getEventSeatStatus()
    {
        $username = $this->request->getGet('username');
        $eventId = $this->request->getGet('event_id'); // This is the specific slot ID

        if (!$username || !$eventId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Username and Event ID are required.'
            ]);
        }

        $eventId = (int)$eventId;

        // Fetch the main_event_identifier for the given event slot ID
        $eventSlotDetails = $this->eventModel->find($eventId);
        $mainEventIdentifier = $eventSlotDetails['main_event_identifier'] ?? null;

        $allReservedSeatNumbers = [];
        $hasCurrentUserReserved = false;
        $currentUserReservedSeat = null;

        if ($mainEventIdentifier) { // Proceed only if main_event_identifier is found
            // Get all event_ids associated with this main_event_identifier
            $allSlotsInMainEvent = $this->eventModel->getEventSlotsByMainEventIdentifier($mainEventIdentifier);
            $eventIdsInMainEvent = array_column($allSlotsInMainEvent, 'id');

            // Fetch all reserved seats for *all* slots within this main event
            $reservedSeats = $this->db->table('reservations')
                ->select('seat_num, username, evnt_id') // Select evnt_id to filter by main event
                ->whereIn('evnt_id', $eventIdsInMainEvent) // Filter by all event_ids of the main event
                ->get()
                ->getResultArray();

            foreach ($reservedSeats as $seat) {
                // Collect all reserved seat numbers for the currently viewed slot (eventId)
                // This ensures that only seats for the current slot are marked as unavailable in the chart
                if ($seat['evnt_id'] == $eventId) {
                    $allReservedSeatNumbers[] = $seat['seat_num'];
                }

                // Check if the current user has reserved *any* seat within this main event
                if ($seat['username'] === $username) {
                    $hasCurrentUserReserved = true;
                    $currentUserReservedSeat = $seat['seat_num']; // Store the seat number they reserved
                }
            }
        }


        return $this->response->setJSON([
            'status' => 'success',
            'eventId' => $eventId,
            'allReservedSeats' => $allReservedSeatNumbers,
            'hasCurrentUserReserved' => $hasCurrentUserReserved,
            'currentUserReservedSeat' => $currentUserReservedSeat,
            'message' => 'Event seat status fetched successfully.'
        ]);
    }

    public function makeReservation()
    {
        $username = $this->request->getPost('username');
        $eventId = $this->request->getPost('evnt_id');
        $seatNum = $this->request->getPost('seat_num');
        $reservationDate = $this->request->getPost('reservation_date');
        $reservationTime = $this->request->getPost('reservation_time');
        $reservationId = $this->request->getPost('reservation_id');

        if (!$username || !$eventId || !$seatNum || !$reservationDate || !$reservationTime || !$reservationId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'All reservation details (including reservation ID) are required.'
            ]);
        }

        $eventExists = $this->db->table('events')->where('id', $eventId)->countAllResults() > 0;
        if (!$eventExists) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid Event ID.'
            ]);
        }

        $seatTaken = $this->db->table('reservations')
            ->where('evnt_id', $eventId)
            ->where('seat_num', $seatNum)
            ->get()
            ->getRow();

        if ($seatTaken) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Seat ' . $seatNum . ' is already taken for this event.'
            ]);
        }
        // Fetch the main_event_identifier for the given event slot ID
        $eventSlotDetails = $this->eventModel->find($eventId);
        $mainEventIdentifier = $eventSlotDetails['main_event_identifier'] ?? null;

        if ($mainEventIdentifier) { // Check for existing reservation within the main event
            $allSlotsInMainEvent = $this->eventModel->getEventSlotsByMainEventIdentifier($mainEventIdentifier);
            $eventIdsInMainEvent = array_column($allSlotsInMainEvent, 'id');

            $userHasReserved = $this->db->table('reservations')
                ->where('username', $username)
                ->whereIn('evnt_id', $eventIdsInMainEvent) // Check against all event_ids of the main event
                ->get()
                ->getRow();

            if ($userHasReserved) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'You have already reserved a seat for this event series.'
                ]);
            }
        }


        $data = [
            'reservation_id' => $reservationId,
            'username' => $username,
            'evnt_id' => $eventId,
            'seat_num' => $seatNum,
            'reservation_date' => $reservationDate,
            'reservation_time' => $reservationTime,
            'status' => 'reserved'
        ];

        try {
            $this->db->table('reservations')->insert($data);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Reservation created successfully!'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to create reservation: ' . $e->getMessage()
            ]);
        }
    }

    public function getUserReservations()
    {
        $username = $this->request->getGet('username');

        if (!$username) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Username is required.'
            ]);
        }

        $reservations = $this->db->table('reservations r')
            ->select('r.reservation_id, r.evnt_id as event_id, r.seat_num, r.reservation_date, r.reservation_time, r.status, ' .
                     'e.event_name, e.venue_type, e.event_facilitator, e.start_time as event_start_time, e.end_time as event_end_time, e.event_desc')
            ->join('events e', 'r.evnt_id = e.id')
            ->where('r.username', $username)
            ->orderBy('r.reservation_date', 'DESC')
            ->orderBy('r.reservation_time', 'DESC')
            ->get()
            ->getResultArray();

        $formattedReservations = [];
        foreach ($reservations as $res) {
            $currentDateTime = date('Y-m-d H:i:s');
            $eventStartDateTime = $res['reservation_date'] . ' ' . $res['reservation_time'];

            $displayStatus = $res['status'];

            if ($displayStatus === 'reserved') {
                if (strtotime($currentDateTime) > strtotime($eventStartDateTime)) {
                    $displayStatus = 'Missed';
                } else {
                    $displayStatus = 'Upcoming';
                }
            }

            $formattedReservations[] = [
                'event_id' => $res['event_id'],
                'status' => ucfirst($displayStatus),
                'event_date' => $res['reservation_date'],
                'event_name' => $res['event_name'],
                'venue_type' => $res['venue_type'],
                'event_facilitator' => $res['event_facilitator'],
                'start_time' => $res['reservation_time'],
                'event_desc' => $res['event_desc']
            ];
        }

        return $this->response->setJSON([
            'status' => 'success',
            'reservations' => $formattedReservations,
            'message' => 'User reservations fetched successfully.'
        ]);
    }

    public function scanQRCodeAndUpdateStatus()
    {
        $reservationId = $this->request->getPost('reservation_id');

        if (!$reservationId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Reservation ID is required for scanning.'
            ]);
        }

        // Fetch reservation details including joined user and event info
        $reservationDetails = $this->db->table('reservations r')
                                       ->select('r.username, r.evnt_id, r.seat_num, r.status, ' .
                                                'l.first_name, l.surname, l.email, l.attendee_type, ' .
                                                'e.event_name, e.event_date, e.start_time')
                                       ->join('login l', 'r.username = l.username')
                                       ->join('events e', 'r.evnt_id = e.id')
                                       ->where('r.reservation_id', $reservationId)
                                       ->get()
                                       ->getRow();

        if (!$reservationDetails) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Reservation not found for ID: ' . $reservationId
            ]);
        }

        // Check current status
        if ($reservationDetails->status === 'attended') {
            return $this->response->setJSON([
                'status' => 'info',
                'message' => 'This reservation has already been marked as attended.',
                'attendeeDetails' => $this->formatAttendeeDetails($reservationDetails) // Pass the fetched details
            ]);
        } elseif ($reservationDetails->status === 'missed') {
             return $this->response->setJSON([
                'status' => 'info',
                'message' => 'This reservation was marked as missed. Cannot change to attended.',
                'attendeeDetails' => $this->formatAttendeeDetails($reservationDetails) // Pass the fetched details
            ]);
        }

        // Update the status to 'attended'
        try {
            $this->db->table('reservations')
                ->where('reservation_id', $reservationId)
                ->update(['status' => 'attended']);

            // Re-fetch details to include the updated status if needed, though 'attended' is fixed for response
            $updatedReservationDetails = $this->db->table('reservations r')
                                                   ->select('r.username, r.evnt_id, r.seat_num, r.status, ' .
                                                            'l.first_name, l.surname, l.email, l.attendee_type, ' .
                                                            'e.event_name, e.event_date, e.start_time')
                                                   ->join('login l', 'r.username = l.username')
                                                   ->join('events e', 'r.evnt_id = e.id')
                                                   ->where('r.reservation_id', $reservationId)
                                                   ->get()
                                                   ->getRow();


            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Reservation ' . $reservationId . ' successfully marked as attended!',
                'attendeeDetails' => $this->formatAttendeeDetails($updatedReservationDetails)
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update reservation status: ' . $e->getMessage()
            ]);
        }
    }

    // Helper method to format attendee and event details for the response
    private function formatAttendeeDetails($reservationDetails)
    {
        $orgType = null;
        $contactPerson = null;

        if ($reservationDetails->attendee_type === 'student') { // Check for student
            $org = $this->db->table('students') // Use 'students' table directly
                            ->select('college_department')
                            ->where('username', $reservationDetails->username)
                            ->get()
                            ->getRow();
            if ($org) {
                $orgType = $org->college_department;
            }
        } elseif ($reservationDetails->attendee_type === 'alumni') { // Check for alumni
            $org = $this->db->table('alumni') // Use 'alumni' table directly
                            ->select('college_department')
                            ->where('username', $reservationDetails->username)
                            ->get()
                            ->getRow();
            if ($org) {
                $orgType = $org->college_department;
            }
        } elseif ($reservationDetails->attendee_type === 'visitor') {
            $visitor = $this->db->table('visitor')
                               ->select('contact_person')
                               ->where('username', $reservationDetails->username)
                               ->get()
                               ->getRow();
            if ($visitor) {
                $contactPerson = $visitor->contact_person;
            }
        }

        return [
            'eventName' => $reservationDetails->event_name,
            'firstName' => $reservationDetails->first_name,
            'surname' => $reservationDetails->surname,
            'attendeeStatus' => 'Attended', // Explicitly set to 'Attended' for the response
            'email' => $reservationDetails->email,
            'organization' => $orgType,
            'contactPerson' => $contactPerson,
            'seatNum' => $reservationDetails->seat_num,
            'eventDate' => $reservationDetails->event_date,
            'eventStartTime' => $reservationDetails->start_time
        ];
    }

    public function getAttendedReservations()
    {
        $reservationModel = new ReservationModel();

        $attendedReservations = $reservationModel
            ->select('reservations.*, events.event_name, login.first_name, login.surname, login.email, login.attendee_type')
            ->join('events', 'events.id = reservations.evnt_id')
            ->join('login', 'login.username = reservations.username')
            ->where('reservations.status', 'attended')
            ->findAll();

        if (!empty($attendedReservations)) {
            $attendeesData = [];
            foreach ($attendedReservations as $reservation) {
                $organization = null;
                $contactPerson = null;

                // Determine organization/contact based on attendee_type
                // CORRECTED LOGIC HERE:
                if ($reservation['attendee_type'] == 'student') {
                    $org = $this->db->table('students') // Use 'students' directly
                                    ->select('college_department')
                                    ->where('username', $reservation['username'])
                                    ->get()
                                    ->getRowArray();
                    if ($org) {
                        $organization = $org['college_department'];
                    }
                } elseif ($reservation['attendee_type'] == 'alumni') {
                    $org = $this->db->table('alumni') // Use 'alumni' directly
                                    ->select('college_department')
                                    ->where('username', $reservation['username'])
                                    ->get()
                                    ->getRowArray();
                    if ($org) {
                        $organization = $org['college_department'];
                    }
                } elseif ($reservation['attendee_type'] == 'visitor') {
                    $visitor = $this->db->table('visitor')
                                       ->select('contact_person')
                                       ->where('username', $reservation['username'])
                                       ->get()
                                       ->getRowArray();
                    if ($visitor) {
                        $contactPerson = $visitor['contact_person'];
                    }
                }
                $attendeesData[] = [
                    'eventName' => $reservation['event_name'],
                    'firstName' => $reservation['first_name'],
                    'surname' => $reservation['surname'],
                    'attendeeStatus' => $reservation['status'],
                    'email' => $reservation['email'],
                    'organization' => $organization,
                    'contactPerson' => $contactPerson,
                ];
            }
            return $this->respond([
                'status' => 'success',
                'message' => 'Attended reservations fetched successfully.',
                'attendees' => $attendeesData
            ]);
        } else {
            return $this->respond([
                'status' => 'info',
                'message' => 'No attended reservations found.',
                'attendees' => []
            ]);
        }
    }
}