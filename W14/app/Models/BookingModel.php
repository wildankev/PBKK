<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['booking_code', 'user_id', 'event_id', 'ticket_type_id', 'quantity', 'total_price', 'payment_method', 'status'];

    public function getDetailedByUser(int $userId)
    {
        return $this->select('bookings.*, events.title AS event_title, events.venue, events.event_date, events.event_time, ticket_types.name AS ticket_name')
            ->join('events', 'events.id = bookings.event_id')
            ->join('ticket_types', 'ticket_types.id = bookings.ticket_type_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.id', 'DESC')
            ->findAll();
    }

    public function getAllDetailed()
    {
        return $this->select('bookings.*, users.name AS customer_name, users.email AS customer_email, events.title AS event_title, ticket_types.name AS ticket_name')
            ->join('users', 'users.id = bookings.user_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('ticket_types', 'ticket_types.id = bookings.ticket_type_id')
            ->orderBy('bookings.id', 'DESC')
            ->findAll();
    }
}
