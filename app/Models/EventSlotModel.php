<?php

namespace App\Models;
use CodeIgniter\Model;

class EventSlotModel extends Model
{
    protected $table = 'event_slots';
    protected $primaryKey = 'slot_id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'main_event_identifier',
        'slot_date',
        'slot_start_time',
        'slot_end_time',
        'slot_venue',
        'slot_capacity',
        'current_attendees',
        'is_active',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $returnType = 'array';
    protected $validationRules    = [
        'main_event_identifier' => 'required|string|max_length[50]',
        'slot_date'             => 'required|valid_date',
        'slot_start_time'       => 'required',
        'slot_end_time'         => 'required',
        'slot_capacity'         => 'required|integer|greater_than[0]',
        'current_attendees'     => 'permit_empty|integer|greater_than_equal_to[0]',
        'is_active'             => 'required|in_list[0,1]',
    ];
    protected $validationMessages = [
        'main_event_identifier' => [
            'required'   => 'Main event identifier is required for the slot.',
            'max_length' => 'Main event identifier cannot exceed {param} characters.'
        ],
        'slot_date' => [
            'required'   => 'Slot date is required.',
            'valid_date' => 'Slot date must be a valid date format.'
        ],
        'slot_start_time' => [
            'required'   => 'Slot start time is required.',
        ],
        'slot_end_time' => [
            'required'   => 'Slot end time is required.',
        ],
        'slot_capacity' => [
            'required'       => 'Slot capacity is required.',
            'integer'        => 'Slot capacity must be an integer.',
            'greater_than'   => 'Slot capacity must be greater than 0.'
        ],
        'is_active' => [
            'required' => 'Slot active status is required.',
            'in_list'  => 'Invalid active status. Must be 0 or 1.'
        ],
    ];
    protected $skipValidation = false;

    /**
     * Get all active slots for a given main event identifier.
     *
     * @param string $mainEventIdentifier The 'main_event_identifier' from the events table (e.g., 'EVNT-0004')
     * @param bool $onlyActive If true, only return active slots.
     * @return array
     */
    public function getSlotsByMainEventIdentifier(string $mainEventIdentifier, bool $onlyActive = true): array
    {
        $builder = $this->builder();
        $query = $this->where('main_event_identifier', $mainEventIdentifier);

        if ($onlyActive) {
            $query->where('is_active', 1);
        }

        return $query->orderBy('slot_date', 'ASC')
            ->orderBy('slot_start_time', 'ASC')
            ->findAll(); // Call findAll directly on the model instance (which is $query here)
    }

    /**
     * Decrements the current_attendees count for a given slot.
     * Use when a reservation for this slot is cancelled.
     *
     * @param int $slotId
     * @param int $decrementBy The number to decrement by (default 1)
     * @return bool
     */
    public function decrementAttendees(int $slotId, int $decrementBy = 1): bool
    {
        $slot = $this->find($slotId);
        if ($slot && $slot['current_attendees'] >= $decrementBy) {
            $newCount = $slot['current_attendees'] - $decrementBy;
            return $this->update($slotId, ['current_attendees' => $newCount]);
        }
        return false;
    }

    /**
     * Increments the current_attendees count for a given slot.
     * Use when a new reservation for this slot is made.
     *
     * @param int $slotId
     * @param int $incrementBy The number to increment by (default 1)
     * @return bool
     */
    public function incrementAttendees(int $slotId, int $incrementBy = 1): bool
    {
        $slot = $this->find($slotId);
        if ($slot && ($slot['current_attendees'] + $incrementBy) <= $slot['slot_capacity']) {
            $newCount = $slot['current_attendees'] + $incrementBy;
            return $this->update($slotId, ['current_attendees' => $newCount]);
        }
        return false; // Slot not found or capacity exceeded
    }

    /**
     * Checks if a slot has available capacity.
     *
     * @param int $slotId
     * @param int $neededCapacity How many spots are needed (default 1)
     * @return bool
     */
    public function hasCapacity(int $slotId, int $neededCapacity = 1): bool
    {
        $slot = $this->find($slotId);
        if ($slot) {
            return ($slot['slot_capacity'] - $slot['current_attendees']) >= $neededCapacity;
        }
        return false;
    }
}
