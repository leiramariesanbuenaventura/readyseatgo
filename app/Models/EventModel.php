<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'main_event_identifier',
        'event_id',
        'event_name',
        'event_type',
        'event_desc',
        'event_facilitator',
        'event_poster',
        'venue_type',
        'seats',
        'time_option',
        'event_date',
        'start_time',
        'end_time',
        'start_date_overall',
        'end_date_overall',
        'duration_overall',
        'status',
        'registration_status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat    = 'datetime';

    protected $validationRules      = [];
    protected $validationMessages = [];
    protected $skipValidation       = false;

    public function getUniqueMainEventsForDashboard(): array
    {
        return $this->select(
            'main_event_identifier, event_name, event_facilitator,
                            event_poster, venue_type, event_desc, events.created_at,
                            MIN(event_date) as earliest_event_date,
                            MAX(event_date) as latest_event_date,
                            MIN(start_time) as earliest_start_time,
                            MAX(end_time) as latest_end_time,
                            events.seats,
                            MIN(id) as id,
                            MIN(event_id) as representative_event_id,
                            start_date_overall,
                            end_date_overall,
                            duration_overall,
                            registration_status'
        )
            ->groupBy('main_event_identifier, event_name, event_facilitator,
                          event_poster, venue_type, event_desc, events.seats, events.created_at,
                          start_date_overall, end_date_overall, duration_overall, registration_status')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }
    public function getEventByIdAndMainIdentifier(int $id, string $mainEventIdentifier)
    {
        return $this->where('id', $id)
            ->where('main_event_identifier', $mainEventIdentifier)
            ->first();
    }
    public function getEventSlotsByMainEventIdentifier(string $mainEventIdentifier): array
    {
        return $this->where('main_event_identifier', $mainEventIdentifier)
            ->orderBy('event_date', 'ASC')
            ->orderBy('start_time', 'ASC')
            ->findAll();
    }

    public function getEventDetailsByIdentifier(string $mainEventIdentifier): ?array
    {
        return $this->select(
            'main_event_identifier, event_name, event_facilitator,
                            event_poster, venue_type, event_desc, events.seats, events.created_at,
                            MIN(event_date) as earliest_event_date,
                            MAX(event_date) as latest_event_date,
                            MIN(start_time) as earliest_start_time,
                            MAX(end_time) as latest_end_time,
                            registration_status'
        )
            ->where('main_event_identifier', $mainEventIdentifier)
            ->groupBy('main_event_identifier, event_name, event_facilitator,
                           event_poster, venue_type, event_desc, events.seats, events.created_at,
                           registration_status')
            ->first();
    }

    public function getAllEvents(): array
    {
        return $this->findAll();
    }

    public function getAllEventsForDropdown(): array
    {
        return $this->select('main_event_identifier, event_name, registration_status')
            ->groupBy('main_event_identifier, event_name, registration_status')
            ->orderBy('event_name', 'ASC')
            ->findAll();
    }

    public function getFirstEventIdentifier(): ?string
    {
        return $this->select('main_event_identifier, registration_status')
            ->orderBy('created_at', 'DESC')
            ->first()['main_event_identifier'] ?? null;
    }

    public function getEventByMainEventIdentifier(string $mainEventIdentifier, ?string $specificEventId = null): ?array
    {
        $mainEvent = null;

        if ($specificEventId !== null) {
            $mainEvent = $this->where('id', (int)$specificEventId)
                ->where('main_event_identifier', $mainEventIdentifier)
                ->first();
        }

        if (empty($mainEvent)) {
            $mainEvent = $this->where('main_event_identifier', $mainEventIdentifier)
                ->orderBy('event_date', 'ASC')
                ->orderBy('start_time', 'ASC')
                ->first();
        }

        if (empty($mainEvent)) {
            return null;
        }

        $eventSlots = $this->where('main_event_identifier', $mainEventIdentifier)
            ->orderBy('event_date', 'ASC')
            ->orderBy('start_time', 'ASC')
            ->findAll();

        $overallRegistrationStatus = 'Closed';
        foreach ($eventSlots as $slot) {
            if (($slot['registration_status'] ?? 'Closed') === 'Open') {
                $overallRegistrationStatus = 'Open';
                break;
            }
        }

        $mainEvent['registration_status'] = $overallRegistrationStatus;

        $earliestDate = null;
        $latestDate = null;

        foreach ($eventSlots as $slot) {
            $currentDate = $slot['event_date'];
            if ($earliestDate === null || strtotime($currentDate) < strtotime($earliestDate)) {
                $earliestDate = $currentDate;
            }
            if ($latestDate === null || strtotime($currentDate) > strtotime($latestDate)) {
                $latestDate = $currentDate;
            }
        }

        $mainEvent['overall_start_date'] = $earliestDate;
        $mainEvent['overall_end_date'] = $latestDate;
        $mainEvent['event_slots'] = $eventSlots;
        return $mainEvent;
    }


    public function getEventSlotById(string $id): ?array
    {
        log_message('debug', 'EventModel->getEventSlotById called with ID: ' . $id);

        $result = $this->find($id);

        if ($result) {
            log_message('debug', 'EventModel->getEventSlotById found result: ' . json_encode($result));
        } else {
            log_message('error', 'EventModel->getEventSlotById did NOT find event for ID: ' . $id);
        }

        return $result;
    }

    public function getLastMainEventIdentifier()
    {
        return $this->select('main_event_identifier')
            ->orderBy('id', 'DESC')
            ->first()['main_event_identifier'] ?? null;
    }

    public function getLastEventId()
    {
        return $this->select('event_id')
            ->orderBy('id', 'DESC')
            ->first()['event_id'] ?? null;
    }

    public function insertEventSlots(array $slotsData)
    {
        $this->transBegin();

        foreach ($slotsData as $slot) {
            if (!$this->insert($slot, false)) {
                $this->transRollback();
                return false;
            }
        }

        $this->transCommit();
        return true;
    }

    public function getDailySchedules(int $id)
    {
        $mainEvent = $this->find($id);
        if (!$mainEvent || !isset($mainEvent['main_event_identifier'])) {
            return [];
        }
        return $this->where('main_event_identifier', $mainEvent['main_event_identifier'])
            ->select('event_date, start_time, end_time')
            ->orderBy('event_date', 'ASC')
            ->findAll();
    }

    public function deleteEventSlotsByMainEventIdentifier(string $mainEventIdentifier)
    {
        return $this->where('main_event_identifier', $mainEventIdentifier)->delete();
    }

    public function updateEventByMainEventIdentifier(string $mainEventIdentifier, array $data)
    {
        return $this->where('main_event_identifier', $mainEventIdentifier)->set($data)->update();
    }
    public function getUniqueMainEvents()
    {
        return $this->select('main_event_identifier, event_name, event_type, event_desc, event_facilitator, event_poster, venue_type, seats, time_option, start_date_overall, end_date_overall, duration_overall, registration_status')
            ->distinct()
            ->findAll();
    }

    public function updateRegistrationStatus(int $eventId, string $status): bool
    {
        return $this->update($eventId, ['registration_status' => $status]);
    }
}