<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\EventModel;
use App\Models\TicketTypeModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $eventModel   = new EventModel();
        $bookingModel = new BookingModel();
        $ticketModel  = new TicketTypeModel();

        $soldRow    = $ticketModel->selectSum('sold')->first();
        $revRow     = $bookingModel->selectSum('total_price')->where('status', 'paid')->first();

        $eventSales = $eventModel->select('events.title, events.event_date, categories.name AS category_name, COALESCE(SUM(ticket_types.sold), 0) AS sold_count, COALESCE(SUM(ticket_types.sold * ticket_types.price), 0) AS est_revenue')
            ->join('categories', 'categories.id = events.category_id')
            ->join('ticket_types', 'ticket_types.event_id = events.id', 'left')
            ->groupBy('events.id')
            ->orderBy('sold_count', 'DESC')
            ->findAll();

        return view('admin/dashboard', [
            'title'          => 'Admin Dashboard - TIKETIN',
            'active_menu'    => 'dashboard',
            'total_events'   => $eventModel->countAllResults(),
            'total_bookings' => $bookingModel->countAllResults(),
            'tickets_sold'   => (int) ($soldRow['sold'] ?? 0),
            'total_revenue'  => (int) ($revRow['total_price'] ?? 0),
            'event_sales'    => $eventSales,
        ]);
    }
}
