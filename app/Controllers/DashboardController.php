<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\ReservationModel;
use App\Models\StudentsModel;
use App\Models\AlumniModel;
use App\Models\VisitorsModel;
use App\Models\LoginModel;
use CodeIgniter\I18n\Time;
use CodeIgniter\Files\File;

class DashboardController extends BaseController
{
    protected EventModel $eventModel;
    protected ReservationModel $reservationModel;
    protected StudentsModel $studentsModel;
    protected AlumniModel $alumniModel;
    protected VisitorsModel $visitorsModel;
    protected LoginModel $loginModel;
    protected $session;

    public function __construct()
    {
        helper(['form', 'download', 'url']);
        $this->eventModel = new EventModel();
        $this->reservationModel = new ReservationModel();
        $this->studentsModel = new StudentsModel();
        $this->alumniModel = new AlumniModel();
        $this->visitorsModel = new VisitorsModel();
        $this->loginModel = new LoginModel();
        $this->session = \Config\Services::session();
    }

    private function getEventDataForAttendeeDashboard(): array
    {
        $eventModel = new EventModel();
        $uniqueMainEvents = $eventModel->getUniqueMainEventsForDashboard();

        $eventsProcessed = [];
        $now = Time::now(env('app.timezone', 'Asia/Manila'));

        foreach ($uniqueMainEvents as &$mainEvent) {
            // This filter is for the dashboard cards, ensuring only overall 'Open' events show up.
            if (isset($mainEvent['registration_status']) && $mainEvent['registration_status'] === 'Closed') {
                continue;
            }

            $allSlots = $eventModel->getEventSlotsByMainEventIdentifier($mainEvent['main_event_identifier']);

            $startTimes = [];
            $endTimes = [];

            foreach ($allSlots as $slot) {
                if (!empty($slot['start_time'])) {
                    $startTimes[] = date('g:i A', strtotime($slot['start_time']));
                }
                if (!empty($slot['end_time'])) {
                    $endTimes[] = date('g:i A', strtotime($slot['end_time']));
                }
            }

            $startTimes = array_values(array_unique($startTimes));
            sort($startTimes);
            $endTimes = array_values(array_unique($endTimes));
            sort($endTimes);

            $mainEvent['start_time_displays'] = $startTimes;
            $mainEvent['end_time_displays'] = $endTimes;

            if ($mainEvent['earliest_event_date'] && $mainEvent['earliest_start_time'] && $mainEvent['latest_end_time']) {
                try {
                    $startDateTimeOverall = Time::parse($mainEvent['earliest_event_date'] . ' ' . $mainEvent['earliest_start_time'], env('app.timezone', 'Asia/Manila'));
                    $endDateTimeOverall = Time::parse($mainEvent['latest_event_date'] . ' ' . $mainEvent['latest_end_time'], env('app.timezone', 'Asia/Manila'));

                    if ($now->isBefore($startDateTimeOverall)) {
                        $mainEvent['status'] = 'upcoming';
                    } elseif ($now->isAfter($endDateTimeOverall)) {
                        $mainEvent['status'] = 'concluded';
                    } else {
                        $mainEvent['status'] = 'ongoing';
                    }
                } catch (\Exception $e) {
                    log_message('error', 'Error parsing overall event date/time in DashboardController: ' . $e->getMessage() . ' for main_event_identifier: ' . ($mainEvent['main_event_identifier'] ?? 'N/A'));
                    $mainEvent['status'] = 'N/A';
                }
            } else {
                $mainEvent['status'] = 'N/A';
            }

            $mainEvent['date_display'] = '';
            if (!empty($mainEvent['earliest_event_date'])) {
                $mainEvent['date_display'] .= date('F j, Y', strtotime($mainEvent['earliest_event_date']));
            }
            if (!empty($mainEvent['latest_event_date']) && $mainEvent['latest_event_date'] != $mainEvent['earliest_event_date']) {
                $mainEvent['date_display'] .= ' - ' . date('F j, Y', strtotime($mainEvent['latest_event_date']));
            }

            $mainEvent['start_time_display'] = date('g:i A', strtotime($mainEvent['earliest_start_time'] ?? '00:00:00'));
            $mainEvent['end_time_display'] = date('g:i A', strtotime($mainEvent['latest_end_time'] ?? '23:59:59'));

            $eventsProcessed[] = $mainEvent;
        }
        unset($mainEvent);
        return $eventsProcessed;
    }

    public function index()
    {
        $eventModel = new EventModel();
        $selectedEventId = $this->request->getVar('selected_event');
        $selectedEvent = null;
        $loggedInUsername = session()->get('username');
        $userReservations = [];
        $userReservationDates = [];

        $events = $this->getEventDataForAttendeeDashboard(); // Only 'Open' events based on overall status

        $rawAllEventSlots = $eventModel->getAllEvents();
        $processedAllEventSlotsForCalendar = [];
        $now = Time::now(env('app.timezone', 'Asia/Manila'));

        foreach ($rawAllEventSlots as $slot) {
            // Filter calendar slots too, so only 'Open' registration slots are visible on calendar
            if (isset($slot['registration_status']) && $slot['registration_status'] === 'Closed') {
                continue;
            }

            $slotDate = $slot['event_date'] ?? null;
            $eventStartTime = $slot['start_time'] ?? null;
            $eventEndTime = $slot['end_time'] ?? null;

            $slot['status'] = $this->getEventDateStatus(
                (string)($slotDate ?? ''),
                (string)($slotDate ?? ''),
                (string)($eventStartTime ?? '00:00:00'),
                (string)($eventEndTime ?? '23:59:59')
            );

            $slot['date_display'] = date('F j, Y', strtotime($slot['event_date'] ?? ''));
            $slot['start_time_display'] = date('g:i A', strtotime($slot['start_time'] ?? '00:00:00'));
            $slot['end_time_display'] = date('g:i A', strtotime($slot['end_time'] ?? '23:59:59'));

            $processedAllEventSlotsForCalendar[] = $slot;
        }

        $details = [
            "PageTitle" => "Dashboard",
            "events" => $events,
            'selectedEvent' => $selectedEvent,
            'userReservations' => $userReservations,
            'userReservationDates' => array_values($userReservationDates),
            'loggedInUsername' => $loggedInUsername,
            "allEventSlotsForCalendar" => $processedAllEventSlotsForCalendar
        ];

        if ($selectedEventId) {
            $foundSelected = array_filter($events, function ($event) use ($selectedEventId) {
                return ($event['main_event_identifier'] ?? null) === $selectedEventId;
            });
            $details['selectedEvent'] = reset($foundSelected) ?: null;

            if (empty($details['selectedEvent'])) {
                // Log and potentially redirect if a non-existent or closed event was attempted to be selected via URL
                log_message('warning', 'DashboardController::index - Attempted to select a non-existent or closed event via URL: ' . $selectedEventId);
            }
        } else {
            if (!empty($details['events'])) {
                $details['selectedEvent'] = $details['events'][0];
            }
        }

        return view('fe_dashboard', $details);
    }

    public function getReservationsByDateAjax()
    {
        $date = $this->request->getGet('date');
        $loggedInUsername = session()->get('username');

        if (!$loggedInUsername) {
            return $this->response->setJSON(['error' => 'Authentication required.'])->setStatusCode(401);
        }
        if (!$date) {
            return $this->response->setJSON(['error' => 'Date parameter is missing.'])->setStatusCode(400);
        }

        $reservations = $this->reservationModel->getReservationsByUsernameAndDate($loggedInUsername, $date);

        return $this->response->setJSON($reservations);
    }

    // In DashboardController.php

    public function reservation()
    {
        $eventModel = new EventModel();
        $reservationModel = new ReservationModel();

        $mainEventIdentifier = $this->request->getGet('main_event_identifier');
        $initialEventId = $this->request->getGet('event_id');

        log_message('debug', 'DashboardController::reservation - Received main_event_identifier: ' . ($mainEventIdentifier ?? 'null'));

        $selectedEvent = null;
        $eventSlots = [];
        $reservableEventSlots = [];
        $eventDatesOptions = [];
        $eventTimeSlotsOptions = [];
        $initialSelectedSlot = [];
        $reservedSeats = [];
        $allEventsForDropdown = [];
        $hasUserReservedCurrentEvent = false; // Initialize to false
        $currentUserReservedSeat = null; // Initialize to null
        $loggedInUsername = session()->get('username'); // Get the logged-in username


        // --- NEW LOGIC START ---
        if (!$mainEventIdentifier) {
            // If no main_event_identifier is provided, try to find the first open event
            $openEvents = $eventModel->getUniqueMainEventsForDashboard(); // This already filters for 'Open' status
            if (!empty($openEvents)) {
                // Find the first event that is 'upcoming' or 'ongoing' and has an 'Open' registration status
                foreach ($openEvents as $event) {
                    // Ensure the overall registration status is 'Open' as per your event model's aggregation
                    if (($event['registration_status'] ?? 'Closed') === 'Open') {
                        $mainEventIdentifier = $event['main_event_identifier'];
                        log_message('info', 'DashboardController::reservation - No main_event_identifier provided, defaulting to first open event: ' . $mainEventIdentifier);
                        break; // Use this event and exit the loop
                    }
                }
            }
            if (!$mainEventIdentifier) {
                log_message('warning', 'DashboardController::reservation - No main_event_identifier provided and no open events found to default to.');
                return redirect()->to(base_url('DashboardController/index'))->with('error', 'No reservable events are currently available.');
            }
        }
        // --- NEW LOGIC END ---

        if ($mainEventIdentifier) {
            $mainEventData = $eventModel->getEventByMainEventIdentifier($mainEventIdentifier, $initialEventId);

            log_message('debug', 'DashboardController::reservation - mainEventData fetched: ' . json_encode($mainEventData));
            log_message('debug', 'DashboardController::reservation - registration_status in mainEventData (overall): ' . ($mainEventData['registration_status'] ?? 'NULL/MISSING_KEY'));

            if ($mainEventData) {
                // This check now relies on the overall registration status calculated in EventModel
                if (($mainEventData['registration_status'] ?? 'Closed') === 'Closed') {
                    log_message('info', 'DashboardController::reservation - Redirecting to index because registration is CLOSED for overall event: ' . $mainEventIdentifier);
                    return redirect()->to(base_url('DashboardController/index'))->with('error', 'Registration for this event is currently closed.');
                }

                $selectedEvent = $mainEventData;
                $eventSlots = $eventModel->getEventSlotsByMainEventIdentifier($mainEventIdentifier); // Get all slots

                // Check if the current user has already reserved for *any* slot within this main event
                if ($loggedInUsername) {
                    $userExistingReservation = $this->reservationModel->where('username', $loggedInUsername)
                                                                        ->whereIn('evnt_id', array_column($eventSlots, 'id')) // Check against all slots of this main event
                                                                        ->first();
                    if ($userExistingReservation) {
                        $hasUserReservedCurrentEvent = true;
                        $currentUserReservedSeat = $userExistingReservation['seat_num'];
                    }
                }


                $uniqueDates = []; // Use this to store unique dates for which there are OPEN slots
                foreach ($eventSlots as $slot) {
                    if (($slot['registration_status'] ?? 'Closed') === 'Open') { // Filter by slot-specific status
                        $reservableEventSlots[] = $slot; // Collect only reservable slots
                        if (!in_array($slot['event_date'], $uniqueDates)) {
                            $uniqueDates[] = $slot['event_date'];
                        }
                    }
                }
                sort($uniqueDates);

                foreach ($uniqueDates as $date) {
                    $eventDatesOptions[] = "<option value=\"{$date}\">" . date('F j, Y', strtotime($date)) . "</option>";
                }

                // Determine the initial selected slot, prioritizing an OPEN one
                if ($initialEventId) {
                    $initialSelectedSlot = array_filter($reservableEventSlots, function ($slot) use ($initialEventId) {
                        return $slot['id'] == $initialEventId && ($slot['registration_status'] ?? 'Closed') === 'Open';
                    });
                    $initialSelectedSlot = reset($initialSelectedSlot);
                }

                // If no specific initial slot or it wasn't open, find the earliest upcoming/ongoing OPEN slot
                if (empty($initialSelectedSlot)) {
                    $now = Time::now(env('app.timezone', 'Asia/Manila'));
                    foreach ($reservableEventSlots as $slot) { // Iterate through already filtered reservable slots
                        $eventStart = Time::parse("{$slot['event_date']} {$slot['start_time']}", env('app.timezone', 'Asia/Manila'));
                        $eventEnd = Time::parse("{$slot['event_date']} {$slot['end_time']}", env('app.timezone', 'Asia/Manila'));

                        if ($now->isBefore($eventEnd) || ($now->isAfter($eventStart) && $now->isBefore($eventEnd))) {
                            $initialSelectedSlot = $slot;
                            break;
                        }
                    }
                }

                // Fallback to the very first reservable slot if no upcoming/ongoing open slots
                if (empty($initialSelectedSlot) && !empty($reservableEventSlots)) {
                    $initialSelectedSlot = $reservableEventSlots[0];
                }

                // Populate time options for the initial selected date (only for reservable slots)
                if (!empty($initialSelectedSlot)) {
                    $slotsForInitialDate = array_filter($reservableEventSlots, function ($slot) use ($initialSelectedSlot) {
                        return $slot['event_date'] === $initialSelectedSlot['event_date'];
                    });
                    usort($slotsForInitialDate, function ($a, $b) {
                        return strtotime($a['start_time']) - strtotime($b['start_time']);
                    });

                    foreach ($slotsForInitialDate as $slot) {
                        $selected = ($slot['id'] == $initialSelectedSlot['id']) ? 'selected' : '';
                        $eventTimeSlotsOptions[] = "<option value=\"{$slot['id']}\" data-start-time=\"{$slot['start_time']}\" data-end-time=\"{$slot['end_time']}\" {$selected}>" . date('g:i A', strtotime($slot['start_time'])) . " - " . date('g:i A', strtotime($slot['end_time'])) . "</option>";
                    }

                    $reservedSeats = $reservationModel->getReservedSeatsForEvent((int)$initialSelectedSlot['id']);
                    $reservedSeats = array_column($reservedSeats, 'seat_num');
                } else {
                    log_message('info', 'DashboardController::reservation - No reservable slots found for main event: ' . $mainEventIdentifier . ' after filtering by slot status.');
                }
            } else {
                log_message('warning', 'DashboardController::reservation - Event not found in DB for identifier: ' . $mainEventIdentifier);
                return redirect()->to(base_url('DashboardController/index'))->with('error', 'Event details could not be loaded or event does not exist.');
            }
        } // Removed the 'else' block here as the new logic handles the initial $mainEventIdentifier check

        $allEventsForDropdown = $eventModel->getUniqueMainEventsForDashboard();
        $filteredEventsForDropdown = [];
        foreach ($allEventsForDropdown as $event) {
            if (($event['registration_status'] ?? 'Closed') === 'Open') {
                $filteredEventsForDropdown[] = $event;
            }
        }
        $allEventsForDropdown = $filteredEventsForDropdown;

        $registrationStatus = $selectedEvent['registration_status'] ?? 'Closed'; // This will be 'Open' if we've reached here

        $data = [
            'PageTitle' => 'Event Reservation',
            'selectedEvent' => $selectedEvent,
            'eventDatesOptions' => $eventDatesOptions,
            'eventTimeSlotsOptions' => $eventTimeSlotsOptions,
            'initialSelectedSlot' => $initialSelectedSlot, // Will be empty if no reservable slots
            'reservableEventSlots' => $reservableEventSlots, // Pass this to JS for populating dropdowns
            'reservedSeats' => $reservedSeats,
            'eventSelectorOptions' => $this->generateEventSelectorOptions($allEventsForDropdown, $mainEventIdentifier),
            'allEvents' => $allEventsForDropdown,
            'eventSlots' => $eventSlots, // Still pass all slots (including closed ones) for some other display logic if needed
            'registrationStatus' => $registrationStatus,
            'hasUserReservedCurrentEvent' => $hasUserReservedCurrentEvent, // Pass to view
            'currentUserReservedSeat' => $currentUserReservedSeat // Pass to view
        ];

        return view('fe_reservation', $data);
    }

    public function storeReservation()
    {
        helper(['form', 'url']);

        $loggedInUsername = session()->get('username');

        if (!$loggedInUsername) {
            return redirect()->to('/AccountController/login')->with('error', 'Please log in to make a reservation.');
        }

        $evntId = (int) $this->request->getPost('event_id');

        $eventDetails = $this->eventModel->find($evntId); // This fetches the specific slot's details
        if (!$eventDetails) {
            return redirect()->back()->withInput()->with('error', 'Selected event slot not found.');
        }

        // Prevent reservation if this specific slot's registration is closed
        if (($eventDetails['registration_status'] ?? 'Closed') === 'Closed') {
            return redirect()->back()->withInput()->with('error', 'Registration for this specific date/time slot is currently closed.');
        }

        // Check if the user has already reserved for THIS MAIN EVENT
        // Get all slots associated with the main_event_identifier of the current event slot
        $allMainEventSlots = $this->eventModel->getEventSlotsByMainEventIdentifier($eventDetails['main_event_identifier']);
        $mainEventSlotIds = array_column($allMainEventSlots, 'id');

        $existingUserReservationForMainEvent = $this->reservationModel
            ->where('username', $loggedInUsername)
            ->whereIn('evnt_id', $mainEventSlotIds) // Check against all event_ids belonging to the main event
            ->first();

        if ($existingUserReservationForMainEvent) {
            return redirect()->back()->withInput()->with('error', 'You have already reserved a seat for this event series. Each user can only reserve one seat per event series.');
        }

        $reservationId = uniqid('RSG_W_', true);
        $reservationId = substr($reservationId, 0, 20);

        $seatNum = $this->request->getPost('selected_seat_id');
        $reservationDate = $this->request->getPost('reservation_date');
        $reservationStartTime = $this->request->getPost('reservation_start_time');

        $existingReservation = $this->reservationModel
            ->where('evnt_id', $evntId)
            ->where('seat_num', $seatNum)
            ->where('reservation_date', $reservationDate)
            ->where('reservation_time', $reservationStartTime)
            ->where('status', 'reserved')
            ->first();

        if ($existingReservation) {
            return redirect()->back()->withInput()->with('error', 'This seat is already reserved for the selected date and time. Please choose another seat.');
        }

        $reservationData = [
            'reservation_id' => $reservationId,
            'evnt_id' => $evntId,
            'username' => $loggedInUsername,
            'seat_num' => $seatNum,
            'reservation_date' => $reservationDate,
            'reservation_time' => $reservationStartTime,
            'status' => 'reserved'
        ];

        if ($this->reservationModel->insert($reservationData)) {
            log_message('info', 'Reservation successfully saved for user: ' . $loggedInUsername . ' Event ID: ' . $evntId);
            session()->setFlashdata('last_reservation_id', $reservationId);
            return redirect()->to(base_url('DashboardController/showReceipt/' . $reservationId));
        } else {
            $errors = $this->reservationModel->errors();
            log_message('error', 'Reservation save failed: ' . json_encode($errors));
            return redirect()->back()->withInput()->with('errors', $errors)->with('error', 'Failed to make reservation. Please check your inputs.');
        }
    }

    protected function getEventDateStatus(string $startDate, string $endDate, string $startTime, string $endTime): string
    {
        if (empty($startDate) || empty($endDate) || strtotime($startDate) === false || strtotime($endDate) === false) {
            log_message('warning', "Invalid date provided to getEventDateStatus: StartDate='{$startDate}', EndDate='{$endDate}'");
            return 'N/A';
        }

        $now = Time::now(env('app.timezone', 'Asia/Manila'));

        try {
            $eventStart = Time::parse("{$startDate} {$startTime}", env('app.timezone', 'Asia/Manila'));
            $eventEnd = Time::parse("{$endDate} {$endTime}", env('app.timezone', 'Asia/Manila'));
        } catch (\Exception $e) {
            log_message('error', "Error parsing event date/time in getEventDateStatus: {$e->getMessage()}. StartDate='{$startDate}', EndDate='{$endDate}', StartTime='{$startTime}', EndTime='{$endTime}'");
            return 'N/A';
        }

        if ($now->isBefore($eventStart)) {
            return 'upcoming';
        } elseif ($now->isAfter($eventEnd)) {
            return 'concluded';
        } else {
            return 'ongoing';
        }
    }

    public function getReservedSeatsAjax()
    {
        $eventId = $this->request->getGet('eventId');
        $date = $this->request->getGet('date');
        $time = $this->request->getGet('time');

        log_message('debug', "getReservedSeatsAjax called with: EventID={$eventId}, Date={$date}, Time={$time}");

        if (!$eventId || !$date || !$time) {
            log_message('error', 'Missing parameters in getReservedSeatsAjax.');
            return $this->response->setJSON(['error' => 'Missing parameters.'])->setStatusCode(400);
        }

        $reservedSeatsData = $this->reservationModel->getReservedSeats((int) $eventId, $date, $time);
        log_message('debug', 'Result from getReservedSeats model: ' . json_encode($reservedSeatsData));

        $reservedSeatNumbers = array_column($reservedSeatsData, 'seat_num');
        log_message('debug', 'Array of reserved seat numbers: ' . json_encode($reservedSeatNumbers));

        return $this->response->setJSON($reservedSeatNumbers);
    }

    public function showReceipt(string $reservationId)
    {
        log_message('debug', 'showReceipt method called for reservationId: ' . $reservationId);

        $reservation = $this->reservationModel->getReservationById($reservationId);
        if (!$reservation) {
            log_message('error', 'Receipt not found for reservationId: ' . $reservationId . '. Redirecting to dashboard.');
            return redirect()->to('/DashboardController/index')->with('error', 'Receipt not found or invalid reservation.');
        }

        log_message('debug', 'Reservation found: ' . json_encode($reservation));
        $eventDetails = $this->eventModel->getEventSlotById((string) $reservation['evnt_id']);

        if (!$eventDetails) {
            log_message('error', 'Associated event details not found for evnt_id: ' . ($reservation['evnt_id'] ?? 'N/A') . '. Redirecting to dashboard.');
            return redirect()->to('/DashboardController/index')->with('error', 'Associated event details not found for receipt.');
        }

        log_message('debug', 'Event details found: ' . json_encode($eventDetails));

        $displayEventDate = date('F j, Y', strtotime($eventDetails['event_date']));
        $displayStartTime = date('g:i A', strtotime($eventDetails['start_time']));
        $displayEndTime = date('g:i A', strtotime($eventDetails['end_time']));

        $qrData = [
            'reservationCode' => $reservationId
        ];

        $data = [
            'PageTitle' => 'Reservation Receipt',
            'event_id' => $reservation['evnt_id'],
            'event_name' => $eventDetails['event_name'],
            'venue_type' => $eventDetails['venue_type'],
            'event_date' => $displayEventDate,
            'start_time' => $displayStartTime,
            'end_time' => $displayEndTime,
            'event_facilitator' => $eventDetails['event_facilitator'],
            'event_desc' => $eventDetails['event_desc'],
            'selected_seat_id' => $reservation['seat_num'],
            'reservation_code' => $reservationId,
            'qrData' => json_encode($qrData)
        ];

        return view('fe_receipt', $data);
    }

    public function downloadReservation(string $reservationCode)
    {
        log_message('debug', 'downloadReservation method called for reservationId (for image capture): ' . $reservationCode);

        $reservation = $this->reservationModel->getReservationById($reservationCode);
        if (!$reservation) {
            log_message('error', 'Reservation not found for image download: ' . $reservationCode . '. Redirecting to dashboard.');
            return redirect()->to('/DashboardController/index')->with('error', 'Receipt not found or invalid reservation for image download.');
        }

        $eventDetails = $this->eventModel->getEventSlotById((string) $reservation['evnt_id']);
        if (!$eventDetails) {
            log_message('error', 'Associated event details not found for evnt_id: ' . ($reservation['evnt_id'] ?? 'N/A') . ' for image download. Redirecting to dashboard.');
            return redirect()->to('/DashboardController/index')->with('error', 'Associated event details not found for receipt image.');
        }

        $displayEventDate = date('F j, Y', strtotime($eventDetails['event_date']));
        $displayStartTime = date('g:i A', strtotime($eventDetails['start_time']));
        $displayEndTime = date('g:i A', strtotime($eventDetails['end_time']));

        // Prepare data for the receipt view, similar to showReceipt()
        $qrData = [
            'reservationCode' => $reservationCode,
            'event_name' => $eventDetails['event_name'],
            'venue_type' => $eventDetails['venue_type'],
            'event_date' => $displayEventDate,
            'start_time' => $displayStartTime,
            'end_time' => $displayEndTime,
            'selected_seat_id' => $reservation['seat_num'],
        ];

        $data = [
            'PageTitle' => 'Reservation Receipt (Image Download)', // Specific title
            'event_id' => $reservation['evnt_id'],
            'event_name' => $eventDetails['event_name'],
            'venue_type' => $eventDetails['venue_type'],
            'event_date' => $displayEventDate,
            'start_time' => $displayStartTime,
            'end_time' => $displayEndTime,
            'event_facilitator' => $eventDetails['event_facilitator'],
            'event_desc' => $eventDetails['event_desc'],
            'selected_seat_id' => $reservation['seat_num'],
            'reservation_code' => $reservationCode,
            'qrData' => json_encode($qrData),
            'auto_download_image' => true // Key flag: tells the view to auto-trigger download
        ];

        // RENDER THE RECEIPT VIEW INSTEAD OF FORCING A TEXT FILE DOWNLOAD
        return view('fe_receipt', $data);
    }

    public function downloadReceiptSuccess(?string $reservationCode = null)
    {
        $actualReservationCode = $reservationCode;
        if (empty($actualReservationCode)) {
            $actualReservationCode = session()->getFlashdata('last_reservation_id');
        }

        if (empty($actualReservationCode)) {
            return redirect()->to('/DashboardController/index')->with('error', 'No reservation ID to show download success for.');
        }

        $data = [
            'PageTitle' => 'Download Successful',
            'last_reservation_id' => $actualReservationCode
        ];
        return view('fe_receipt-success', $data);
    }

    public function downloadReceiptAgain(string $reservationCode = null)
    {
        if (is_null($reservationCode)) {
            return redirect()->to('/DashboardController/index')->with('error', 'No reservation code provided for re-download.');
        }

        log_message('debug', 'downloadReceiptAgain method called for reservationId (redirecting for image capture): ' . $reservationCode);

        // Instead of generating a text file, redirect to downloadReservation
        // which now handles displaying fe_receipt and triggering the image download.
        return redirect()->to(base_url('DashboardController/downloadReservation/' . $reservationCode));
    }

    public function faqs()
    {
        $details = [
            "PageTitle" => "FAQs"
        ];
        return view('fe_faqs', $details);
    }

    public function about()
    {
        $details = [
            "PageTitle" => "About"
        ];
        return view('fe_about', $details);
    }

     public function account()
    {
        $loggedInUsername = session()->get('username');
        $userDetails = null;
        $attendeeSpecificDetail = null;
        $accountStatusDisplay = '';
        $userReservations = [];
        $attendedCount = 0;
        $upcomingCount = 0;
        $missedCount = 0;

        $initialReservationDetails = [
            'event_date' => 'N/A',
            'start_time' => 'N/A',
            'end_time' => 'N/A',
            'event_name' => 'No Reservation Selected',
            'venue_type' => 'N/A',
            'event_facilitator' => 'N/A',
            'event_desc' => 'Select a reservation from the list to view its details.',
            'qrData' => json_encode(['message' => 'No reservation selected']),
        ];

        if ($loggedInUsername) {
            $userDetails = $this->loginModel->where('username', $loggedInUsername)->first();
            if ($userDetails) {
                switch ($userDetails['attendee_type']) {
                    case 'student':
                        $attendeeSpecificDetail = $this->studentsModel->where('username', $loggedInUsername)->first();
                        $accountStatusDisplay = 'UMak Student';
                        break;
                    case 'alumni':
                        $attendeeSpecificDetail = $this->alumniModel->where('username', $loggedInUsername)->first();
                        $accountStatusDisplay = 'UMak Alumni';
                        break;
                    case 'visitor':
                        $attendeeSpecificDetail = $this->visitorsModel->where('username', $loggedInUsername)->first();
                        $accountStatusDisplay = 'Visitor';
                        break;
                    default:
                        $accountStatusDisplay = 'Unknown Attendee Type';
                        break;
                }

                $rawReservations = $this->reservationModel->getReservationsByUsername($loggedInUsername);
                $now = Time::now(env('app.timezone', 'Asia/Manila'));

                foreach ($rawReservations as $reservation) {
                    $eventDateTime = Time::parse($reservation['event_date'] . ' ' . $reservation['start_time'], env('app.timezone', 'Asia/Manila'));

                    if ($reservation['status'] === 'attended') {
                        $reservation['display_status'] = 'Attended';
                        $attendedCount++;
                    } elseif ($reservation['status'] === 'missed') {
                        $reservation['display_status'] = 'Missed';
                        $missedCount++;
                    } elseif ($now->isBefore($eventDateTime)) {
                        $reservation['display_status'] = 'Upcoming';
                        $upcomingCount++;
                    } else {
                        $reservation['display_status'] = 'Missed';
                        $missedCount++;
                    }

                    $reservation['qr_data_json'] = json_encode([
                        'reservationCode' => $reservation['reservation_id'],
                        'event_id' => $reservation['evnt_id'],
                        'event_name' => $reservation['event_name'],
                        'seat_id' => $reservation['seat_num'],
                        'username' => $reservation['username'],
                        'date' => $reservation['event_date'],
                        'time' => $reservation['start_time'] . '-' . $reservation['end_time'],
                    ]);

                    $userReservations[] = $reservation;
                }

                if (!empty($userReservations)) {
                    usort($userReservations, function($a, $b) use ($now) {
                        $statusOrder = ['upcoming' => 1, 'ongoing' => 2, 'attended' => 3, 'missed' => 4];
                        $a_status_val = $statusOrder[strtolower($a['display_status'])] ?? 99;
                        $b_status_val = $statusOrder[strtolower($b['display_status'])] ?? 99;

                        if ($a_status_val === $b_status_val) {
                            $a_event_datetime = Time::parse($a['event_date'] . ' ' . $a['start_time'], env('app.timezone', 'Asia/Manila'));
                            $b_event_datetime = Time::parse($b['event_date'] . ' ' . $b['start_time'], env('app.timezone', 'Asia/Manila'));

                            if ($a_status_val <= 2) {
                                return $a_event_datetime->getTimestamp() - $b_event_datetime->getTimestamp();
                            } else {
                                return $b_event_datetime->getTimestamp() - $a_event_datetime->getTimestamp();
                            }
                        }
                        return $a_status_val - $b_status_val;
                    });

                    $firstReservation = $userReservations[0];
                    $initialReservationDetails['event_date'] = date('F j, Y', strtotime($firstReservation['event_date']));
                    $initialReservationDetails['start_time'] = date('g:i A', strtotime($firstReservation['start_time']));
                    $initialReservationDetails['end_time'] = date('g:i A', strtotime($firstReservation['end_time']));
                    $initialReservationDetails['event_name'] = $firstReservation['event_name'];
                    $initialReservationDetails['venue_type'] = $firstReservation['venue_type'];
                    $initialReservationDetails['event_facilitator'] = $firstReservation['event_facilitator'];
                    $initialReservationDetails['event_desc'] = $firstReservation['event_desc'];
                    $initialReservationDetails['qrData'] = $firstReservation['qr_data_json'];
                }
            }
        }

        $details = [
            "PageTitle" => "My Profile",
            "userDetails" => $userDetails,
            "attendeeSpecificDetail" => $attendeeSpecificDetail,
            "accountStatusDisplay" => $accountStatusDisplay,
            "userReservations" => $userReservations,
            "attendedCount" => $attendedCount,
            "upcomingCount" => $upcomingCount,
            "missedCount" => $missedCount,
            "initialReservationDetails" => $initialReservationDetails,
        ];
        return view('fe_account', $details);
    }

    // --- NEW METHOD FOR USER PROFILE PICTURE UPLOAD (MOVED FROM AccountController) ---
    public function uploadUserProfileImage()
    {
        $response = [
            'success' => false,
            'message' => 'An unknown error occurred.',
            'errors' => []
        ];

        if (!$this->request->isAJAX()) {
            log_message('error', 'Upload User Profile Image: Not an AJAX request.');
            $response['message'] = 'Method Not Allowed (Not an AJAX request).';
            return $this->response->setStatusCode(405)->setJSON($response);
        }

        $validationRule = [
            'profile_image' => [
                'label' => 'Profile Image',
                'rules' => 'uploaded[profile_image]|max_size[profile_image,2048]|is_image[profile_image]|mime_in[profile_image,image/jpg,image/jpeg,image/png,image/gif]',
                'errors' => [
                    'uploaded' => 'Please upload a profile image.',
                    'max_size' => 'The image file is too large (max 2MB).',
                    'is_image' => 'The uploaded file is not a valid image.',
                    'mime_in' => 'Only JPG, JPEG, PNG, and GIF images are allowed.',
                ],
            ],
        ];

        if (!$this->validate($validationRule)) {
            $validationErrors = $this->validator->getErrors();
            log_message('error', 'Upload User Profile Image: Validation failed: ' . json_encode($validationErrors));
            $response['message'] = 'Validation failed.';
            $response['errors'] = $validationErrors;
            return $this->response->setJSON($response);
        }

        $img = $this->request->getFile('profile_image');

        if ($img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $uploadPath = FCPATH . 'public/uploads/profile_images/';

            if (!is_dir($uploadPath)) {
                log_message('info', 'Upload User Profile Image: Creating upload directory: ' . $uploadPath);
                if (!mkdir($uploadPath, 0777, true)) {
                    log_message('error', 'Upload User Profile Image: Failed to create directory: ' . $uploadPath);
                    $response['message'] = 'Failed to create upload directory. Check permissions.';
                    return $this->response->setJSON($response);
                }
            }

            try {
                $img->move($uploadPath, $newName);
            } catch (\Exception $e) {
                log_message('error', 'Upload User Profile Image: File move failed: ' . $e->getMessage());
                $response['message'] = 'Failed to move uploaded file. Check directory permissions.';
                return $this->response->setJSON($response);
            }

            $publicFilePath = 'public/uploads/profile_images/' . $newName;

            $userId = $this->session->get('user_id'); // Get the logged-in user's ID

            if ($userId) {
                $currentUser = $this->loginModel->find($userId); // Use $this->loginModel

                if ($currentUser && !empty($currentUser['profile_image']) && $currentUser['profile_image'] !== 'public/css/images/default-profile.svg') {
                    $oldImagePath = FCPATH . $currentUser['profile_image'];
                    if (file_exists($oldImagePath) && is_file($oldImagePath)) {
                        try {
                            unlink($oldImagePath);
                            log_message('info', 'Upload User Profile Image: Deleted old image: ' . $oldImagePath);
                        } catch (\Exception $e) {
                            log_message('error', 'Upload User Profile Image: Failed to delete old image: ' . $e->getMessage());
                        }
                    }
                }

                try {
                    $this->loginModel->update($userId, ['profile_image' => $publicFilePath]); // Use $this->loginModel
                    log_message('info', 'Upload User Profile Image: Database updated for user ID: ' . $userId . ' with path: ' . $publicFilePath);

                    $sessionData = $this->session->get();
                    $sessionData['profile_image'] = $publicFilePath;
                    $this->session->set($sessionData);

                    $response['success'] = true;
                    $response['message'] = 'Profile picture uploaded successfully!';
                    $response['new_image_url'] = base_url($publicFilePath);
                    return $this->response->setJSON($response);
                } catch (\Exception $e) {
                    log_message('error', 'Upload User Profile Image: Database update failed: ' . $e->getMessage());
                    $response['message'] = 'Failed to update database with new image path.';
                    if (file_exists($uploadPath . $newName)) {
                        unlink($uploadPath . $newName);
                        log_message('info', 'Upload User Profile Image: Deleted new image due to DB error: ' . $uploadPath . $newName);
                    }
                    return $this->response->setJSON($response);
                }
            } else {
                log_message('error', 'Upload User Profile Image: User not logged in (session ID missing).');
                $response['message'] = 'User not logged in or session ID missing.';
                return $this->response->setJSON($response);
            }
        } else {
            $errorString = $img->getErrorString();
            $errorCode = $img->getError();
            log_message('error', 'Upload User Profile Image: File upload issues: ' . $errorString . ' (Code: ' . $errorCode . ')');
            $response['message'] = 'File upload failed: ' . $errorString . '.';
            return $this->response->setJSON($response);
        }
    }

    private function generateEventSelectorOptions(array $events, ?string $currentMainEventIdentifier): array
    {
        $options = [];
        foreach ($events as $event) {
            $selected = '';
            if ($currentMainEventIdentifier && $event['main_event_identifier'] === $currentMainEventIdentifier) {
                $selected = 'selected';
            }
            $options[] = "<option value=\"{$event['main_event_identifier']}\" {$selected}>" . esc($event['event_name']) . "</option>";
        }
        return $options;
    }
}