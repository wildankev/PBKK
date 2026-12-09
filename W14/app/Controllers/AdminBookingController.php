<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\UserModel;

class AdminBookingController extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        return view('admin/bookings/index', [
            'title'       => 'Kelola Pemesanan & Pembayaran - TIKETIN Admin',
            'active_menu' => 'bookings',
            'bookings'    => $bookingModel->getAllDetailed(),
        ]);
    }

    public function updateStatus(int $id)
    {
        $status  = (string) $this->request->getPost('status');
        $allowed = ['pending', 'paid', 'cancelled'];
        if (! in_array($status, $allowed, true)) {
            return redirect()->back()->with('error', 'Status pemesanan tidak valid.');
        }

        $bookingModel = new BookingModel();
        $eTicketModel = new ETicketModel();
        $userModel    = new UserModel();

        $booking = $bookingModel->find($id);
        if (! $booking) {
            return redirect()->to('/admin/bookings')->with('error', 'Pemesanan tidak ditemukan.');
        }

        $bookingModel->update($id, ['status' => $status]);

        if ($status === 'paid') {
            $existing = $eTicketModel->where('booking_id', $id)->countAllResults();
            if ($existing === 0) {
                $user         = $userModel->find($booking['user_id']);
                $attendeeName = $user['name'] ?? 'Peserta TIKETIN';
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
        }

        return redirect()->to('/admin/bookings')->with('success', 'Status pemesanan ' . $booking['booking_code'] . ' diperbarui menjadi ' . strtoupper($status) . '.');
    }
}
