<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table         = 'e_tickets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['booking_id', 'ticket_code', 'attendee_name', 'status', 'checked_in_at'];

    public function getByUser(int $userId)
    {
        return $this->select('e_tickets.*, bookings.booking_code, events.title AS event_title, events.venue, events.event_date, events.event_time, ticket_types.name AS ticket_name')
            ->join('bookings', 'bookings.id = e_tickets.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('ticket_types', 'ticket_types.id = bookings.ticket_type_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('e_tickets.id', 'DESC')
            ->findAll();
    }

    public function getByCodeDetailed(string $code)
    {
        return $this->select('e_tickets.*, bookings.booking_code, events.title AS event_title, events.venue, events.event_date, events.event_time, ticket_types.name AS ticket_name')
            ->join('bookings', 'bookings.id = e_tickets.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('ticket_types', 'ticket_types.id = bookings.ticket_type_id')
            ->where('e_tickets.ticket_code', $code)
            ->first();
    }

    public function getCheckinHistory()
    {
        return $this->select('e_tickets.*, bookings.booking_code, events.title AS event_title, ticket_types.name AS ticket_name')
            ->join('bookings', 'bookings.id = e_tickets.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('ticket_types', 'ticket_types.id = bookings.ticket_type_id')
            ->where('e_tickets.status', 'used')
            ->orderBy('e_tickets.checked_in_at', 'DESC')
            ->findAll();
    }
}
