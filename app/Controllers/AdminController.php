<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\ReservationModel;
use App\Models\LoginModel;
use App\Models\StudentsModel;
use App\Models\AlumniModel;
use App\Models\VisitorsModel;

use CodeIgniter\Files\File;
use CodeIgniter\I18n\Time;

class AdminController extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper(['form']);
    }

    private function getEventDataForDashboardAndOverview(): array
    {
        $eventModel = new EventModel();
        $allEventSlots = $eventModel->getAllEvents();

        $eventsProcessed = [];
        $upcomingCount = 0;
        $ongoingCount = 0;
        $concludedCount = 0;
        $now = Time::now(env('app.timezone', 'Asia/Manila'));

        foreach ($allEventSlots as &$slot) {
            $slotDate = $slot['event_date'] ?? null;
            $eventStartTime = $slot['start_time'] ?? null;
            $eventEndTime = $slot['end_time'] ?? null;

            $slot['status'] = $this->getEventDateStatus(
                (string)($slotDate ?? ''),
                (string)($slotDate ?? ''),
                (string)($eventStartTime ?? '00:00:00'),
                (string)($eventEndTime ?? '23:59:59')
            );

            if ($slot['status'] === 'upcoming') {
                $upcomingCount++;
            } elseif ($slot['status'] === 'ongoing') {
                $ongoingCount++;
            } elseif ($slot['status'] === 'concluded') {
                $concludedCount++;
            }

            $slot['date_display'] = date('F j, Y', strtotime($slot['event_date'] ?? ''));
            $slot['start_time_display'] = date('g:i A', strtotime($slot['start_time'] ?? '00:00:00'));
            $slot['end_time_display'] = date('g:i A', strtotime($slot['end_time'] ?? '23:59:59'));

            $eventsProcessed[] = $slot;
        }
        unset($slot);
        return [
            'events' => $eventsProcessed,
            'upcomingCount' => $upcomingCount,
            'ongoingCount' => $ongoingCount,
            'concludedCount' => $concludedCount,
        ];
    }

    public function index()
    {
        $eventModel = new EventModel();
        $searchQuery = $this->request->getGet('search') ?? '';
        $sortBy = $this->request->getGet('sort_by') ?? 'newest'; // Default sort by newest

        $events = $eventModel->getAllEvents(); // This should ideally be a method that can take search/sort parameters

        // Filter and sort events based on parameters
        $filteredAndSortedEvents = $this->filterAndSortEvents($events, $searchQuery, $sortBy);

        $upcomingCount = 0;
        $ongoingCount = 0;
        $concludedCount = 0;

        foreach ($filteredAndSortedEvents as &$slot) {
            $slotDate = $slot['event_date'] ?? null;
            $eventStartTime = $slot['start_time'] ?? null;
            $eventEndTime = $slot['end_time'] ?? null;

            $slot['status'] = $this->getEventDateStatus(
                (string)($slotDate ?? ''),
                (string)($slotDate ?? ''),
                (string)($eventStartTime ?? '00:00:00'),
                (string)($eventEndTime ?? '23:59:59')
            );

            if ($slot['status'] === 'upcoming') {
                $upcomingCount++;
            } elseif ($slot['status'] === 'ongoing') {
                $ongoingCount++;
            } elseif ($slot['status'] === 'concluded') {
                $concludedCount++;
            }

            $slot['date_display'] = date('F j, Y', strtotime($slot['event_date'] ?? ''));
            $slot['start_time_display'] = date('g:i A', strtotime($slot['start_time'] ?? '00:00:00'));
            $slot['end_time_display'] = date('g:i A', strtotime($slot['end_time'] ?? '23:59:59'));
        }
        unset($slot);

        return view('fe_admindashboard', [
            'PageTitle' => 'Admin Dashboard',
            'events' => $filteredAndSortedEvents,
            'upcomingCount' => $upcomingCount,
            'ongoingCount' => $ongoingCount,
            'concludedCount' => $concludedCount,
            'searchQuery' => $searchQuery, // Pass back to the view to maintain state
            'sortBy' => $sortBy, // Pass back to the view to maintain state
        ]);
    }

    private function filterAndSortEvents(array $events, string $searchQuery, string $sortBy): array
    {
        $filteredEvents = [];
        foreach ($events as $event) {
            $eventName = strtolower($event['event_name'] ?? '');
            $eventDate = strtolower($event['event_date'] ?? '');
            $searchQueryLower = strtolower($searchQuery);

            if (empty($searchQuery) || str_contains($eventName, $searchQueryLower) || str_contains($eventDate, $searchQueryLower)) {
                $filteredEvents[] = $event;
            }
        }

        // Sort events
        usort($filteredEvents, function ($a, $b) use ($sortBy) {
            if ($sortBy === 'alphabetical') {
                return strcmp(strtolower($a['event_name']), strtolower($b['event_name']));
            } elseif ($sortBy === 'newest') {
                return strtotime($b['event_date']) - strtotime($a['event_date']);
            }
            return 0;
        });

        return $filteredEvents;
    }

    public function viewVenue(string $mainEventIdentifier)
    {
        $eventModel = new EventModel();
        $reservationModel = new ReservationModel();

        $eventId = $this->request->getGet('id');
        // Cast to int as the database id is int
        $event = $eventModel->getEventByIdAndMainIdentifier((int)$eventId, $mainEventIdentifier);

        // --- ADD THESE DIAGNOSTIC LINES ---
        log_message('debug', 'AdminController::viewVenue - Fetched event data: ' . json_encode($event));
        log_message('debug', 'AdminController::viewVenue - Registration status from fetched event: ' . ($event['registration_status'] ?? 'KEY_NOT_FOUND_OR_NULL'));
        // --- END DIAGNOSTIC LINES ---

        if (!$event) {
            return redirect()->to(base_url('AdminController/viewVenue'))->with('error', 'Event not found.');
        }

        // For single event slots, the overall status will be the same as the slot status
        $event['overall_status'] = $this->getEventDateStatus(
            (string)($event['event_date'] ?? ''),
            (string)($event['event_date'] ?? ''),
            (string)($event['start_time'] ?? '00:00:00'),
            (string)($event['end_time'] ?? '23:59:59')
        );

        // Fetch reserved seats for the specific event slot, including their status
        $reservedSeats = $reservationModel->getReservedSeatsForEvent($event['id']);

        // Prepare a map of seat_num to its status for easy lookup in JavaScript
        $reservedSeatsStatusMap = [];
        foreach ($reservedSeats as $reservation) {
            $reservedSeatsStatusMap[$reservation['seat_num']] = $reservation['status'];
        }

        $event['reserved_seats_list'] = array_column($reservedSeats, 'seat_num');
        $event['reserved_seats_count'] = count($reservedSeats);
        $event['reserved_seats_status_map'] = $reservedSeatsStatusMap; // Add this to the event data
        $event['registration_status'] = $event['registration_status'] ?? 'Closed'; // This line confirms the default if not present

        $data = [
            'PageTitle' => 'Event Venue Details',
            'event' => $event,
        ];

        return view('fe_eventvenue', $data);
    }

    public function eventManager()
    {
        $eventModel = new EventModel();
        $reservationModel = new ReservationModel(); // Initialize ReservationModel

        // --- New Logic to update event and reservation statuses on page load ---
        $now = Time::now(env('app.timezone', 'Asia/Manila'));
        $allEvents = $eventModel->findAll(); // Get all event slots to check their status

        foreach ($allEvents as $event) {
            $eventDate = $event['event_date'] ?? null;
            $eventStartTime = $event['start_time'] ?? '00:00:00';
            $eventEndTime = $event['end_time'] ?? '23:59:59';

            // Parse event times using Time for accurate comparisons
            try {
                $eventStartDateTime = Time::parse("{$eventDate} {$eventStartTime}", env('app.timezone', 'Asia/Manila'));
                $eventEndDateTime = Time::parse("{$eventDate} {$eventEndTime}", env('app.timezone', 'Asia/Manila'));
            } catch (\Exception $e) {
                log_message('error', "Error parsing event date/time in eventManager for event ID {$event['id']}: {$e->getMessage()}");
                continue; // Skip to the next event if dates are invalid
            }

            // Determine the current conceptual status of the event slot
            $currentConceptualStatus = 'upcoming';
            if ($now->isAfter($eventEndDateTime)) {
                $currentConceptualStatus = 'concluded';
            } elseif ($now->isBefore($eventStartDateTime)) {
                $currentConceptualStatus = 'upcoming';
            } else {
                $currentConceptualStatus = 'ongoing';
            }

            // Update event 'status' column in the 'events' table if it's different
            // and not already concluded (to avoid unnecessary updates)
            if (($event['status'] ?? null) !== $currentConceptualStatus && ($event['status'] ?? '') !== 'concluded') {
                $eventModel->update($event['id'], ['status' => $currentConceptualStatus]);
                log_message('info', "Event ID: {$event['id']} status updated to {$currentConceptualStatus} on page load.");
            }

            // Logic to update 'registration_status' and 'reservation' statuses
            // If an event is concluded, update its 'registration_status' to 'Closed'
            // and related 'reserved' reservations to 'missed'
            if ($currentConceptualStatus === 'concluded') {
                // Ensure the event's registration_status is set to 'Closed'
                if (($event['registration_status'] ?? 'Open') === 'Open') {
                    $eventModel->update($event['id'], ['registration_status' => 'Closed']);
                    log_message('info', "Event ID: {$event['id']} registration_status changed to Closed (event concluded).");
                }

                // Update 'reserved' reservations to 'missed' for this specific event ID
                // The reservation status is an enum with 'reserved', 'attended', 'missed' values
                $reservationModel->where('evnt_id', $event['id'])
                    ->where('status', 'reserved')
                    ->set(['status' => 'missed'])
                    ->update();
                log_message('info', "Updated reservations for event ID: {$event['id']} from 'reserved' to 'missed' as event concluded.");
            }
        }
        // --- End of New Logic ---

        $quickFiguresData = $this->getEventDataForDashboardAndOverview();
        $upcomingCount = $quickFiguresData['upcomingCount'];
        $ongoingCount = $quickFiguresData['ongoingCount'];
        $concludedCount = $quickFiguresData['concludedCount'];

        $uniqueMainEvents = $eventModel->getUniqueMainEventsForDashboard();

        $processedEvents = [];

        foreach ($uniqueMainEvents as $mainEvent) {
            $main_event_identifier = $mainEvent['main_event_identifier'];

            $eventSlots = $eventModel->getEventSlotsByMainEventIdentifier($main_event_identifier);

            $mainEventHasUpcomingSlot = false;
            $mainEventHasOngoingSlot = false;
            $mainEventAllSlotsConcluded = true;
            $slotCountForMainEvent = 0;

            foreach ($eventSlots as &$slot) {
                // IMPORTANT: Re-evaluate status based on current time for display
                // This ensures that even if the status was updated above, the displayed
                // status here is always fresh for the current page load.
                $slotStatus = $this->getEventDateStatus(
                    (string)($slot['event_date'] ?? ''),
                    (string)($slot['event_date'] ?? ''),
                    (string)($slot['start_time'] ?? '00:00:00'),
                    (string)($slot['end_time'] ?? '23:59:59')
                );
                $slot['status'] = $slotStatus;
                $slotCountForMainEvent++;

                if ($slotStatus === 'upcoming') {
                    $mainEventHasUpcomingSlot = true;
                    $mainEventAllSlotsConcluded = false;
                } elseif ($slotStatus === 'ongoing') {
                    $mainEventHasOngoingSlot = true;
                    $mainEventAllSlotsConcluded = false;
                }
            }
            unset($slot);

            $overallStatus = 'N/A';
            if ($mainEventHasOngoingSlot) {
                $overallStatus = 'ongoing';
            } elseif ($mainEventHasUpcomingSlot) {
                $overallStatus = 'upcoming';
            } elseif ($mainEventAllSlotsConcluded && $slotCountForMainEvent > 0) {
                $overallStatus = 'concluded';
            } else {
                $overallStatus = 'no_slots';
            }

            $processedEvents[] = [
                'type' => 'main_event_header',
                'main_event_identifier' => $mainEvent['main_event_identifier'],
                'event_name' => $mainEvent['event_name'],
                'event_type' => $mainEvent['event_type'] ?? 'N/A',
                'event_desc' => $mainEvent['event_desc'] ?? 'N/A',
                'event_facilitator' => $mainEvent['event_facilitator'] ?? null,
                'event_poster' => $mainEvent['event_poster'] ?? null,
                'venue_type' => $mainEvent['venue_type'] ?? 'N/A',
                'seats' => $mainEvent['seats'] ?? 'N/A',
                'time_option' => $mainEvent['time_option'] ?? 'N/A',
                'overall_status' => $overallStatus,
                'start_date_overall_display' => $mainEvent['start_date_overall'] ? Time::parse($mainEvent['start_date_overall'])->format('F j, Y') : 'N/A',
                'end_date_overall_display' => $mainEvent['end_date_overall'] ? Time::parse($mainEvent['end_date_overall'])->format('F j, Y') : 'N/A',
                'duration_overall' => $mainEvent['duration_overall'] ?? 'N/A',
            ];

            foreach ($eventSlots as $slot) {
                $processedEvents[] = [
                    'type' => 'event_slot',
                    'main_event_identifier' => $slot['main_event_identifier'],
                    'event_id' => $slot['event_id'],
                    'id' => $slot['id'], // Include the 'id' here from the events table
                    'event_name' => $slot['event_name'],
                    'venue_type' => $slot['venue_type'] ?? 'N/A',
                    'seats' => $slot['seats'] ?? 'N/A',
                    'time_option' => $slot['time_option'],
                    'date_display' => Time::parse($slot['event_date'])->format('F j, Y'),
                    'start_time_display' => Time::parse($slot['start_time'])->format('g:i A'),
                    'end_time_display' => Time::parse($slot['end_time'])->format('g:i A'),
                    'status' => $slot['status'],
                ];
            }
        }

        $pendingCount = 0;

        $data = [
            'PageTitle' => 'Event Management',
            'events' => $processedEvents,
            'upcomingCount' => $upcomingCount,
            'ongoingCount' => $ongoingCount,
            'concludedCount' => $concludedCount,
            'pendingCount' => $pendingCount,
            'totalEvents' => count($uniqueMainEvents)
        ];
        return view('fe_eventmanager', $data);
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

    public function previewEvent(int $eventId)
    {
        $eventModel = new EventModel();
        $event = $eventModel->find($eventId);

        if (!$event) {
            return redirect()->to('AdminController/eventManager')->with('error', 'Event not found.');
        }

        if (!is_array($event)) {
            $event = (array) $event;
        }

        $event['start_time'] = $event['start_time'] ?? '00:00:00';
        $event['end_time'] = $event['end_time'] ?? '23:59:59';
        $event['time_option'] = $event['time_option'] ?? 'same';

        if (($event['time_option'] ?? 'same') === 'same') {
            $event['overall_status'] = $this->getEventDateStatus(
                (string)($event['start_date_overall'] ?? $event['event_date'] ?? ''),
                (string)($event['end_date_overall'] ?? $event['event_date'] ?? ''),
                $event['start_time'],
                $event['end_time']
            );
        } else {
            $dailySchedules = $eventModel->getDailySchedules($event['id']);

            $hasUpcoming = false;
            $hasOngoing = false;
            $allConcluded = true;

            foreach ($dailySchedules as &$dailySchedule) {
                $date_status = $this->getEventDateStatus(
                    (string)($dailySchedule['event_date'] ?? ''),
                    (string)($dailySchedule['event_date'] ?? ''),
                    (string)($dailySchedule['start_time'] ?? '00:00:00'),
                    (string)($dailySchedule['end_time'] ?? '23:59:59')
                );

                $dailySchedule['status'] = $date_status;

                if ($date_status === 'upcoming') {
                    $hasUpcoming = true;
                    $allConcluded = false;
                } elseif ($date_status === 'ongoing') {
                    $hasOngoing = true;
                    $allConcluded = false;
                }
            }
            unset($dailySchedule);
            $event['daily_schedules'] = $dailySchedules;

            if ($hasOngoing) {
                $event['overall_status'] = 'ongoing';
            } elseif ($hasUpcoming) {
                $event['overall_status'] = 'upcoming';
            } elseif ($allConcluded && !empty($dailySchedules)) {
                $event['overall_status'] = 'concluded';
            } else {
                $event['overall_status'] = 'N/A';
            }
        }

        $data = [
            'PageTitle' => 'Event Preview',
            'event' => $event,
        ];

        return $this->response->setBody(view('fe_preview', $data));
    }

    public function viewEventsOverview()
    {
        $data = $this->getEventDataForDashboardAndOverview();

        return view('fe_eventmanager', [
            'PageTitle' => 'Events Overview',
            'events' => $data['events'],
            'upcomingCount' => $data['upcomingCount'],
            'ongoingCount' => $data['ongoingCount'],
            'concludedCount' => $data['concludedCount'],
        ]);
    }

    public function getEventsAPI()
    {
        $eventsModel = new EventModel();
        $events = $eventsModel->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'events' => $events
        ]);
    }

    public function accountcontrol()
    {
        $loginModel = new LoginModel();
        // Fetch all users excluding 'admin' attendee_type
        $users = $loginModel->where('attendee_type !=', 'admin')->findAll();

        // Get the count of these users
        $activeAccountsCount = $loginModel->where('attendee_type !=', 'admin')->countAllResults();


        $details = [
            "PageTitle" => "Account Control",
            "users" => $users, // Pass the fetched users to the view
            "activeAccountsCount" => $activeAccountsCount // Pass the count to the view
        ];
        return view('fe_adminaccount', $details);
    }

    public function adminAccount()
    {
        $loginModel = new LoginModel();
        $adminId = $this->session->get('user_id');

        if (!$adminId) {
            return redirect()->to(base_url('AccountController/login'))->with('error', 'Please log in to view your profile.');
        }

        $adminDetails = $loginModel->find($adminId);

        if (!$adminDetails) {
            return redirect()->to(base_url('AccountController/login'))->with('error', 'Admin profile not found. Please log in again.');
        }

        $data = [
            "PageTitle" => "Admin Profile",
            "admin" => $adminDetails
        ];

        return view('fe_account2', $data);
    }

    public function uploadProfileImage()
    {
        $response = [
            'success' => false,
            'message' => 'An unknown error occurred.',
            'errors' => []
        ];

        // Ensure this is an AJAX request if you want to enforce it
        if (!$this->request->isAJAX()) {
            log_message('error', 'Upload Profile Image: Not an AJAX request.');
            $response['message'] = 'Method Not Allowed (Not an AJAX request).';
            return $this->response->setStatusCode(405)->setJSON($response);
        }

        // 1. Validate the file
        $validationRule = [
            'profile_image' => [
                'label' => 'Profile Image',
                'rules' => 'uploaded[profile_image]|max_size[profile_image,2048]|is_image[profile_image]|mime_in[profile_image,image/jpg,image/jpeg,image/png,image/gif]',
                'errors' => [
                    'uploaded' => 'Please upload a profile image.',
                    'max_size' => 'The image file is too large (max 2MB).', // Increased max size for testing
                    'is_image' => 'The uploaded file is not a valid image.',
                    'mime_in' => 'Only JPG, JPEG, PNG, and GIF images are allowed.',
                ],
            ],
        ];

        if (!$this->validate($validationRule)) {
            $validationErrors = $this->validator->getErrors();
            log_message('error', 'Upload Profile Image: Validation failed: ' . json_encode($validationErrors));
            $response['message'] = 'Validation failed.';
            $response['errors'] = $validationErrors;
            return $this->response->setJSON($response);
        }

        $img = $this->request->getFile('profile_image');

        // 2. Check if file is valid and hasn't moved
        if ($img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName(); // Generate a random name for the image
            $uploadPath = FCPATH . 'public/uploads/profile_images/'; // Define upload directory

            // Create the directory if it doesn't exist
            if (!is_dir($uploadPath)) {
                log_message('info', 'Upload Profile Image: Creating upload directory: ' . $uploadPath);
                if (!mkdir($uploadPath, 0777, true)) { // Attempt to create
                    log_message('error', 'Upload Profile Image: Failed to create directory: ' . $uploadPath);
                    $response['message'] = 'Failed to create upload directory. Check permissions.';
                    return $this->response->setJSON($response);
                }
            }

            try {
                $img->move($uploadPath, $newName); // Move the uploaded file
            } catch (\Exception $e) {
                log_message('error', 'Upload Profile Image: File move failed: ' . $e->getMessage());
                $response['message'] = 'Failed to move uploaded file. Check directory permissions.';
                return $this->response->setJSON($response);
            }

            $publicFilePath = 'public/uploads/profile_images/' . $newName;

            // 3. Update the user's profile_image in the database
            $loginModel = new LoginModel();
            $adminId = $this->session->get('user_id');

            if ($adminId) {
                $currentAdmin = $loginModel->find($adminId);

                // Delete old profile image if it exists and is not the default
                if ($currentAdmin && !empty($currentAdmin['profile_image']) && $currentAdmin['profile_image'] !== 'public/css/images/default-profile.svg') {
                    $oldImagePath = FCPATH . $currentAdmin['profile_image'];
                    if (file_exists($oldImagePath) && is_file($oldImagePath)) {
                        try {
                            unlink($oldImagePath); // Delete the old file
                            log_message('info', 'Upload Profile Image: Deleted old image: ' . $oldImagePath);
                        } catch (\Exception $e) {
                            log_message('error', 'Upload Profile Image: Failed to delete old image: ' . $e->getMessage());
                            // Continue even if old image deletion fails, as the new one is uploaded
                        }
                    }
                }

                try {
                    $loginModel->update($adminId, ['profile_image' => $publicFilePath]);
                    log_message('info', 'Upload Profile Image: Database updated for user ID: ' . $adminId . ' with path: ' . $publicFilePath);

                    // Update session variable immediately to reflect new image path
                    $sessionData = $this->session->get();
                    $sessionData['profile_image'] = $publicFilePath;
                    $this->session->set($sessionData);

                    $response['success'] = true;
                    $response['message'] = 'Profile picture uploaded successfully!';
                    $response['new_image_url'] = base_url($publicFilePath);
                    return $this->response->setJSON($response);
                } catch (\Exception $e) {
                    log_message('error', 'Upload Profile Image: Database update failed: ' . $e->getMessage());
                    $response['message'] = 'Failed to update database with new image path.';
                    // Optionally, delete the newly uploaded file if database update fails
                    if (file_exists($uploadPath . $newName)) {
                        unlink($uploadPath . $newName);
                        log_message('info', 'Upload Profile Image: Deleted new image due to DB error: ' . $uploadPath . $newName);
                    }
                    return $this->response->setJSON($response);
                }
            } else {
                log_message('error', 'Upload Profile Image: User not logged in (session ID missing).');
                $response['message'] = 'User not logged in or session ID missing.';
                return $this->response->setJSON($response);
            }
        } else {
            $errorString = $img->getErrorString();
            $errorCode = $img->getError();
            log_message('error', 'Upload Profile Image: File upload issues: ' . $errorString . ' (Code: ' . $errorCode . ')');
            $response['message'] = 'File upload failed: ' . $errorString . '.';
            return $this->response->setJSON($response);
        }
    }

    public function viewCreate()
    {
        $eventModel = new EventModel();
        $mainEventIdentifier = $this->request->getGet('main_event_identifier');
        $eventData = null;
        $eventSlots = [];

        if ($mainEventIdentifier) {
            $eventData = $eventModel->getEventByMainEventIdentifier($mainEventIdentifier);
            if ($eventData) {
                $eventSlots = $eventModel->getEventSlotsByMainEventIdentifier($mainEventIdentifier);
            }
        }

        $details = [
            "PageTitle" => ($mainEventIdentifier ? "Edit Event" : "Create Event"),
            "eventData" => $eventData,
            "eventSlots" => $eventSlots
        ];
        return view('fe_createevent', $details);
    }

    public function viewPreview()
    {
        $request = \Config\Services::request();
        $data = $request->getPost();

        $posterFile = $request->getFile('event_poster');
        $posterPathForDb = null;
        $existingPoster = $data['existing_event_poster'] ?? null;

        if ($posterFile && $posterFile->isValid()) {
            if ($posterFile->getError() !== UPLOAD_ERR_OK) {
                $error = $posterFile->getErrorString() . ' (' . $posterFile->getError() . ')';
                log_message('error', 'Poster upload system error (viewPreview): ' . $error);
                return redirect()->back()->withInput()->with('error', 'Poster upload failed due to a system error: ' . $error);
            }

            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $maxFileSize = 2 * 1024 * 1024;

            if (!in_array($posterFile->getMimeType(), $allowedMimeTypes)) {
                return redirect()->back()->withInput()->with('error', 'Invalid file type for poster. Only JPG, PNG, GIF are allowed.');
            }
            if ($posterFile->getSize() > $maxFileSize) {
                return redirect()->back()->withInput()->with('error', 'Poster file is too large. Max size is 2MB.');
            }

            $posterFileName = $posterFile->getRandomName();
            $uploadPath = ROOTPATH . 'public/uploads/posters';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            try {
                $posterFile->move($uploadPath, $posterFileName);
                $posterPathForDb = 'uploads/posters/' . $posterFileName;
            } catch (\Exception $e) {
                log_message('error', 'File move failed (viewPreview): ' . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Failed to move poster file: ' . $e->getMessage());
            }
        } else if ($posterFile && !$posterFile->isValid()) {
            $error = $posterFile->getErrorString();
            log_message('error', 'Poster validation error (viewPreview): ' . $error);
            return redirect()->back()->withInput()->with('error', 'Poster upload failed: ' . $error);
        } else {
            // If no new file uploaded, retain the existing one
            $posterPathForDb = $existingPoster;
        }

        $previewEventData = [
            'main_event_identifier' => $data['main_event_identifier'] ?? null,
            'event_name' => $data['event_name'] ?? null,
            'event_type' => $data['event_type'] ?? null,
            'event_desc' => $data['event_desc'] ?? null,
            'event_facilitator' => $data['event_facilitator'] ?? null,
            'event_poster' => $posterPathForDb,
            'venue_type' => $data['venue_type'] ?? null,
            'seats' => $data['seats'] ?? null,
            'time_option' => $data['time_option'] ?? 'same',
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'duration' => $data['duration'] ?? null,
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,

            'event_date_day1' => $data['event_date_day1'] ?? null,
            'start_time_day1' => $data['start_time_day1'] ?? null,
            'end_time_day1' => $data['end_time_day1'] ?? null,
            'event_date_day2' => $data['event_date_day2'] ?? null,
            'start_time_day2' => $data['start_time_day2'] ?? null,
            'end_time_day2' => $data['end_time_day2'] ?? null,
            'event_date_day3' => $data['event_date_day3'] ?? null,
            'start_time_day3' => $data['start_time_day3'] ?? null,
            'end_time_day3' => $data['end_time_day3'] ?? null,
        ];

        $previewData = [
            'PageTitle' => 'Event Preview',
            'event' => $previewEventData,
        ];

        return view('fe_preview', $previewData);
    }

    public function confirmEvent()
    {
        $request = \Config\Services::request();
        $eventModel = new EventModel();

        $data = $request->getPost();

        $mainEventIdentifier = $data['main_event_identifier'] ?? null;
        $isEditMode = !empty($mainEventIdentifier);

        // Get registration status from the form, default to 'Closed'
        $registrationStatus = $data['registration_status'] ?? 'Closed';


        if (!$isEditMode) {
            $lastMainEventIdentifier = $eventModel->getLastMainEventIdentifier();
            $newMainSequence = 1;
            if ($lastMainEventIdentifier) {
                preg_match('/MEVT-(\d+)/', $lastMainEventIdentifier, $matches);
                if (isset($matches[1])) {
                    $lastSequence = (int)$matches[1];
                    $newMainSequence = $lastSequence + 1;
                }
            }
            $mainEventIdentifier = 'MEVT-' . sprintf('%04d', $newMainSequence);
        }

        $lastEventId = $eventModel->getLastEventId();
        $currentEvntSequence = 1;
        if ($lastEventId) {
            preg_match('/EVNT-(\d+)/', $lastEventId, $matches);
            if (isset($matches[1])) {
                $currentEvntSequence = (int)$matches[1] + 1;
            }
        }

        $timeOption = $data['time_option'] ?? 'same';
        $slotsToInsert = [];

        $commonEventData = [
            'main_event_identifier' => $mainEventIdentifier,
            'event_name' => $data['event_name'] ?? null,
            'event_type' => $data['event_type'] ?? null,
            'event_desc' => $data['event_desc'] ?? null,
            'event_facilitator' => $data['event_facilitator'] ?? null,
            'event_poster' => $data['event_poster'] ?? null,
            'venue_type' => $data['venue_type'] ?? null,
            'seats' => $data['seats'] ?? null,
            'time_option' => $timeOption,
            'registration_status' => $registrationStatus, // Add registration status here
        ];

        $overallStartDate = null;
        $overallEndDate = null;
        $overallDuration = null;
        $datesForOverallCalculation = [];

        if ($timeOption === 'same') {
            $startDateStr = $data['start_date'] ?? null;
            $endDateStr = $data['end_date'] ?? null;
            $start_time = $data['start_time'] ?? '00:00:00';
            $end_time = $data['end_time'] ?? '23:59:59';

            if ($startDateStr && $endDateStr) {
                $startDate = Time::parse($startDateStr);
                $endDate = Time::parse($endDateStr);

                $currentDate = clone $startDate;
                while ($currentDate <= $endDate) {
                    $datesForOverallCalculation[] = $currentDate->toDateString();

                    $slot = $commonEventData;
                    $slot['event_id'] = 'EVNT-' . sprintf('%04d', $currentEvntSequence++);
                    $slot['event_date'] = $currentDate->toDateString();
                    $slot['start_time'] = $start_time;
                    $slot['end_time'] = $end_time;
                    $slotsToInsert[] = $slot;
                    $currentDate = $currentDate->addDays(1);
                }
            } else {
                return redirect()->back()->withInput()->with('error', 'Start and End dates are required for "Same Time" events.');
            }
        } else {
            $dailySchedulesInput = [];
            for ($i = 1; $i <= 3; $i++) {
                $day_date_key = 'event_date_day' . $i;
                $start_time_day_key = 'start_time_day' . $i;
                $end_time_day_key = 'end_time_day' . $i;

                if (isset($data[$day_date_key]) && !empty($data[$day_date_key])) {
                    $dailySchedulesInput[] = [
                        'event_date' => $data[$day_date_key],
                        'start_time' => $data[$start_time_day_key] ?? '00:00:00',
                        'end_time' => $data[$end_time_day_key] ?? '23:59:59',
                    ];
                    $datesForOverallCalculation[] = $data[$day_date_key];
                }
            }

            if (!empty($dailySchedulesInput)) {
                foreach ($dailySchedulesInput as $schedule) {
                    $slot = $commonEventData;
                    $slot['event_id'] = 'EVNT-' . sprintf('%04d', $currentEvntSequence++);
                    $slot['event_date'] = $schedule['event_date'];
                    $slot['start_time'] = $schedule['start_time'];
                    $slot['end_time'] = $schedule['end_time'];
                    $slotsToInsert[] = $slot;
                }
            } else {
                return redirect()->back()->withInput()->with('error', 'Custom event requires at least one daily schedule.');
            }
        }

        if (!empty($datesForOverallCalculation)) {
            $overallStartDate = min($datesForOverallCalculation);
            $overallEndDate = max($datesForOverallCalculation);

            try {
                $start = Time::parse($overallStartDate);
                $end = Time::parse($overallEndDate);
                $diff = $start->diff($end);
                $overallDuration = $diff->days + 1;
            } catch (\Exception $e) {
                log_message('error', 'Error calculating duration for event: ' . $e->getMessage());
                $overallDuration = null;
            }
        } else {
            log_message('error', 'No valid dates found for event. Cannot set overall dates/duration.');
            return redirect()->back()->withInput()->with('error', 'Event creation failed: No valid dates provided.');
        }

        foreach ($slotsToInsert as &$slot) {
            $slot['start_date_overall'] = $overallStartDate;
            $slot['end_date_overall'] = $overallEndDate;
            $slot['duration_overall'] = $overallDuration;
        }
        unset($slot);

        try {
            if (empty($slotsToInsert)) {
                return redirect()->back()->withInput()->with('error', 'No event slots were generated for insertion.');
            }

            // Handle existing poster removal if a new one is uploaded
            $oldPosterPath = $data['existing_event_poster'] ?? null;
            $newPosterPath = $data['event_poster'] ?? null;

            if ($isEditMode) {
                // Delete existing slots for this main event identifier before inserting new ones
                $eventModel->deleteEventSlotsByMainEventIdentifier($mainEventIdentifier);

                if ($oldPosterPath && $newPosterPath && $oldPosterPath !== $newPosterPath) {
                    $this->deletePosterFile($oldPosterPath);
                }

                // Update the main event details if necessary (e.g., if event_name etc. can change across slots)
                // For simplicity, we'll update the first slot's common details.
                // A more robust solution might involve a separate 'main_events' table.
                if (!empty($slotsToInsert)) {
                    $firstSlot = $slotsToInsert[0];
                    $updateData = [
                        'event_name' => $firstSlot['event_name'],
                        'event_type' => $firstSlot['event_type'],
                        'event_desc' => $firstSlot['event_desc'],
                        'event_facilitator' => $firstSlot['event_facilitator'],
                        'event_poster' => $firstSlot['event_poster'],
                        'venue_type' => $firstSlot['venue_type'],
                        'seats' => $firstSlot['seats'],
                        'time_option' => $firstSlot['time_option'],
                        'start_date_overall' => $firstSlot['start_date_overall'],
                        'end_date_overall' => $firstSlot['end_date_overall'],
                        'duration_overall' => $firstSlot['duration_overall'],
                        'registration_status' => $firstSlot['registration_status'], // Include registration status
                    ];
                    // Update any existing slot associated with this main_event_identifier
                    // This assumes that these common fields are consistent across all slots of a main event.
                    $eventModel->updateEventByMainEventIdentifier($mainEventIdentifier, $updateData);
                }
            }

            if (!$eventModel->insertEventSlots($slotsToInsert)) {
                log_message('error', 'Failed to insert/update all event slots for main_event_identifier: ' . $mainEventIdentifier);
                return redirect()->back()->withInput()->with('error', 'Failed to save event schedules.');
            }

            return redirect()->to('AdminController/eventManager')->with('success', 'Event ' . ($isEditMode ? 'updated' : 'created') . ' successfully!');
        } catch (\ReflectionException $e) {
            log_message('error', 'Failed to create/update event (ReflectionException): ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to create/update event. Please try again. ' . $e->getMessage());
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            log_message('error', 'Database error on event creation/update: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Database error: ' . $e->getMessage());
        }
    }

    public function deleteEvent(string $mainEventIdentifier)
    {
        $eventModel = new EventModel();

        // 1. Get event details to fetch the poster path before deletion
        $eventToDelete = $eventModel->getEventByMainEventIdentifier($mainEventIdentifier);

        if (!$eventToDelete) {
            return redirect()->back()->with('error', 'Event not found for deletion.');
        }

        // 2. Attempt to delete all event slots first
        if ($eventModel->deleteEventSlotsByMainEventIdentifier($mainEventIdentifier)) {
            // 3. If event slots are deleted successfully, then delete the associated poster file
            if (!empty($eventToDelete['event_poster'])) {
                $this->deletePosterFile($eventToDelete['event_poster']);
            }
            return redirect()->to('AdminController/eventManager')->with('success', 'Event and all its slots deleted successfully.');
        } else {
            // If deleting event slots failed, return an error. Poster file won't be deleted.
            return redirect()->back()->with('error', 'Failed to delete event and its slots.');
        }
    }

    private function deletePosterFile(?string $filePath): bool
    {
        if (empty($filePath)) {
            return false;
        }

        $fullPath = ROOTPATH . 'public/' . $filePath;
        if (file_exists($fullPath) && is_file($fullPath)) {
            try {
                unlink($fullPath);
                return true;
            } catch (\Exception $e) {
                log_message('error', 'Failed to delete poster file: ' . $fullPath . ' - ' . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    /**
     * Handles AJAX request to update the registration status of an event slot.
     * Expected POST data: 'event_id' (int), 'status' (string - 'Open' or 'Closed')
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function updateEventRegistrationStatus() // New method
    {
        $eventModel = new EventModel();
        $reservationModel = new ReservationModel(); // Initialize ReservationModel
        $eventId = $this->request->getPost('event_id');
        $status = $this->request->getPost('status');

        if (empty($eventId) || !in_array($status, ['Open', 'Closed'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid event ID or status.']);
        }

        if ($eventModel->updateRegistrationStatus((int)$eventId, $status)) {
            // If the status is being set to 'Closed', update 'reserved' reservations to 'missed'
            if ($status === 'Closed') {
                $reservationModel->where('evnt_id', $eventId)
                    ->where('status', 'reserved')
                    ->set(['status' => 'missed'])
                    ->update();
            }
            return $this->response->setJSON(['status' => 'success', 'message' => 'Registration status updated successfully.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update registration status.']);
        }
    }


    // NEW METHOD TO FETCH ATTENDEE DETAILS
    public function getAttendeeDetails()
    {
        $event_id = $this->request->getGet('event_id');
        $seat_num = $this->request->getGet('seat_num');

        if (empty($event_id) || empty($seat_num)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing event ID or seat number.']);
        }

        $reservationModel = new ReservationModel();
        @$loginModel = new LoginModel();
        $eventModel = new EventModel(); // Need EventModel to get event names
        $studentModel = new StudentsModel();
        $alumniModel = new AlumniModel();
        $visitorModel = new VisitorsModel();

        // Find the reservation for the given event and seat
        $reservation = $reservationModel->where('evnt_id', $event_id)
            ->where('seat_num', $seat_num)
            ->first();

        if (!$reservation) {
            return $this->response->setJSON(['status' => 'not_reserved', 'message' => 'Seat is not reserved or reservation not found for this event.']);
        }

        $username = $reservation['username'];
        $attendeeType = '';
        $attendeeDetails = [];
        $bookedReservationDetails = [
            'date' => date('F j, Y', strtotime($reservation['reservation_date'])),
            'time' => date('g:i A', strtotime($reservation['reservation_time'])),
            'status' => ucfirst($reservation['status'])
        ];


        // Fetch login details first to determine attendee type
        $loginDetails = $loginModel->where('username', $username)->first();

        if ($loginDetails) {
            $attendeeType = $loginDetails['attendee_type'];
            $attendeeDetails['name'] = $loginDetails['first_name'] . ' ' . $loginDetails['surname'];
            $attendeeDetails['username'] = $loginDetails['username'];
            $attendeeDetails['email'] = $loginDetails['email'];
            $attendeeDetails['gender'] = $loginDetails['gender'];
            $attendeeDetails['birthdate'] = date('F j, Y', strtotime($loginDetails['birthdate']));


            // Fetch specific attendee type details
            switch ($attendeeType) {
                case 'student':
                    $student = $studentModel->where('username', $username)->first();
                    if ($student) {
                        $attendeeDetails['student_number_or_college_department'] = $student['college_department'] ?? 'N/A';
                    } else {
                        $attendeeDetails['student_number_or_college_department'] = 'N/A';
                    }
                    break;
                case 'alumni':
                    $alumni = $alumniModel->where('username', $username)->first();
                    if ($alumni) {
                        $attendeeDetails['college_department'] = $alumni['college_department'] ?? 'N/A';
                    } else {
                        $attendeeDetails['college_department'] = 'N/A';
                    }
                    break;
                case 'visitor':
                    $visitor = $visitorModel->where('username', $username)->first();
                    if ($visitor) {
                        $attendeeDetails['contact_person'] = $visitor['contact_person'] ?? 'N/A';
                    } else {
                        $attendeeDetails['contact_person'] = 'N/A';
                    }
                    break;
                default:
                    // For admin or other types, no specific details needed beyond login
                    break;
            }
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Login details not found for this reservation.']);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'attendee_type' => $attendeeType,
            'attendee_details' => $attendeeDetails,
            'booked_reservation_details' => $bookedReservationDetails
        ]);
    }

    public function getAllUsers()
    {
        $loginModel = new LoginModel();
        $studentModel = new StudentsModel();
        $alumniModel = new AlumniModel();
        $visitorModel = new VisitorsModel();

        // Fetch all users from the login table, excluding 'admin' attendee_type
        $users = $loginModel->where('attendee_type !=', 'admin')->findAll();

        $processedUsers = [];
        foreach ($users as $user) {
            $userDetails = [
                'username' => $user['username'],
                'first_name' => $user['first_name'],
                'surname' => $user['surname'],
                'email' => $user['email'],
                'attendee_type' => $user['attendee_type'],
                'status' => $user['status'] // Assuming status is in the login table
            ];

            // Optionally fetch more details based on attendee type if needed for the list itself
            switch ($user['attendee_type']) {
                case 'student':
                    $student = $studentModel->where('username', $user['username'])->first();
                    $userDetails['additional_detail'] = $student['college_department'] ?? 'N/A'; // Example
                    break;
                case 'alumni':
                    $alumni = $alumniModel->where('username', $user['username'])->first();
                    $userDetails['additional_detail'] = $alumni['college_department'] ?? 'N/A'; // Example
                    break;
                case 'visitor':
                    $visitor = $visitorModel->where('username', $user['username'])->first();
                    $userDetails['additional_detail'] = $visitor['contact_person'] ?? 'N/A'; // Example
                    break;
            }
            $processedUsers[] = $userDetails;
        }

        return $this->response->setJSON([
            'status' => 'success',
            'users' => $processedUsers
        ]);
    }

    public function getUserReservationsAndDetails()
    {
        $username = $this->request->getGet('username');

        if (empty($username)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing username.']);
        }

        $reservationModel = new ReservationModel();
        @$loginModel = new LoginModel();
        $eventModel = new EventModel(); // Need EventModel to get event names
        $studentModel = new StudentsModel();
        $alumniModel = new AlumniModel();
        $visitorModel = new VisitorsModel();

        // Fetch login details first to determine attendee type
        $loginDetails = $loginModel->where('username', $username)->first();

        if (!$loginDetails) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        $attendeeType = $loginDetails['attendee_type'];
        $attendeeDetails = [
            'name' => $loginDetails['first_name'] . ' ' . $loginDetails['surname'],
            'username' => $loginDetails['username'],
            'email' => $loginDetails['email'],
            'gender' => $loginDetails['gender'],
            'birthdate' => date('F j, Y', strtotime($loginDetails['birthdate'])),
            'attendee_type' => $attendeeType // Add attendee type here
        ];

        // Fetch specific attendee type details
        switch ($attendeeType) {
            case 'student':
                $student = $studentModel->where('username', $username)->first();
                if ($student) {
                    $attendeeDetails['student_number_or_college_department'] = $student['college_department'] ?? 'N/A';
                } else {
                    $attendeeDetails['student_number_or_college_department'] = 'N/A';
                }
                break;
            case 'alumni':
                $alumni = $alumniModel->where('username', $username)->first();
                if ($alumni) {
                    $attendeeDetails['college_department'] = $alumni['college_department'] ?? 'N/A';
                } else {
                    $attendeeDetails['college_department'] = 'N/A';
                }
                break;
            case 'visitor':
                $visitor = $visitorModel->where('username', $username)->first();
                if ($visitor) {
                    $attendeeDetails['contact_person'] = $visitor['contact_person'] ?? 'N/A';
                } else {
                    $attendeeDetails['contact_person'] = 'N/A';
                }
                break;
        }

        // Fetch all reservations for this user
        $reservations = $reservationModel->where('username', $username)->findAll();

        $processedReservations = [];
        foreach ($reservations as $reservation) {
            $event = $eventModel->find($reservation['evnt_id']); // Fetch event details for each reservation
            $processedReservations[] = [
                'event_name' => $event['event_name'] ?? 'N/A',
                'event_venue' => $event['venue_type'] ?? 'N/A', // Assuming venue_type from event
                'seat_num' => $reservation['seat_num'],
                'reservation_date' => date('F j, Y', strtotime($reservation['reservation_date'])),
                'reservation_time' => date('g:i A', strtotime($reservation['reservation_time'])),
                'status' => ucfirst($reservation['status'])
            ];
        }

        return $this->response->setJSON([
            'status' => 'success',
            'attendee_details' => $attendeeDetails,
            'reservations' => $processedReservations
        ]);
    }
}
