<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\TicketTypeModel;

class BookingController extends BaseController
{
    public function store()
    {
        $ticketTypeId = (int) $this->request->getPost('ticket_type_id');
        $qty          = max(1, (int) $this->request->getPost('quantity'));
        $method       = trim((string) $this->request->getPost('payment_method')) ?: 'Transfer Bank (Simulasi)';

        $ticketModel  = new TicketTypeModel();
        $bookingModel = new BookingModel();

        $ticket = $ticketModel->find($ticketTypeId);
        if (! $ticket) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan.');
        }

        $remaining = (int) $ticket['quota'] - (int) $ticket['sold'];
        if ($qty > $remaining) {
            return redirect()->back()->with('error', 'Kuota tiket tidak mencukupi. Sisa tersedia: ' . $remaining);
        }

        $bookingCode = 'BKG-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $totalPrice  = (int) $ticket['price'] * $qty;

        $bookingModel->insert([
            'booking_code'   => $bookingCode,
            'user_id'        => (int) session()->get('user_id'),
            'event_id'       => (int) $ticket['event_id'],
            'ticket_type_id' => $ticketTypeId,
            'quantity'       => $qty,
            'total_price'    => $totalPrice,
            'payment_method' => $method,
            'status'         => 'pending',
        ]);

        $ticketModel->update($ticketTypeId, [
            'sold' => (int) $ticket['sold'] + $qty,
        ]);

        return redirect()->to('/my-bookings')
            ->with('success', 'Pemesanan ' . $bookingCode . ' berhasil dibuat! Silakan selesaikan pembayaran simulasi.');
    }

    public function myBookings()
    {
        $bookingModel = new BookingModel();
        return view('customer/bookings', [
            'title'    => 'My Bookings - TIKETIN',
            'bookings' => $bookingModel->getDetailedByUser((int) session()->get('user_id')),
        ]);
    }

    public function pay(int $id)
    {
        $bookingModel = new BookingModel();
        $eTicketModel = new ETicketModel();

        $booking = $bookingModel->where('id', $id)
            ->where('user_id', (int) session()->get('user_id'))
            ->first();

        if (! $booking) {
            return redirect()->to('/my-bookings')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($booking['status'] === 'paid') {
            return redirect()->to('/my-tickets')->with('success', 'Pesanan sudah dibayar sebelumnya.');
        }

        $bookingModel->update($id, ['status' => 'paid']);

        $existingCount = $eTicketModel->where('booking_id', $id)->countAllResults();
        if ($existingCount === 0) {
            $attendeeName = (string) session()->get('name');
            for ($i = 1; $i <= (int) $booking['quantity']; $i++) {
                $code = 'TKT-' . strtoupper(substr(md5($booking['booking_code'] . '-' . $i . '-' . microtime()), 0, 8));
                $eTicketModel->insert([
                    'booking_id'    => $id,
                    'ticket_code'   => $code,
                    'attendee_name' => $attendeeName,
                    'status'        => 'valid',
                ]);
            }
        }

        return redirect()->to('/my-bookings')
            ->with('success', 'Pembayaran berhasil dikonfirmasi! E-Ticket untuk ' . $booking['booking_code'] . ' telah diterbitkan.');
    }

    public function myTickets()
    {
        $eTicketModel = new ETicketModel();
        return view('customer/tickets', [
            'title'   => 'My E-Tickets - TIKETIN',
            'tickets' => $eTicketModel->getByUser((int) session()->get('user_id')),
        ]);
    }
}
