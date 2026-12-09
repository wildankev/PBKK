<?php

namespace App\Controllers;

use App\Models\ETicketModel;

class ValidationController extends BaseController
{
    public function index()
    {
        $eTicketModel = new ETicketModel();
        return view('officer/validate', [
            'title'       => 'Check-in & Validasi Tiket - TIKETIN',
            'active_menu' => 'validate',
            'history'     => $eTicketModel->getCheckinHistory(),
            'lastTicket'  => session()->getFlashdata('checked_ticket'),
        ]);
    }

    public function verify()
    {
        $code         = strtoupper(trim((string) $this->request->getPost('ticket_code')));
        $eTicketModel = new ETicketModel();
        $ticket       = $eTicketModel->getByCodeDetailed($code);

        if (! $ticket) {
            return redirect()->to('/officer/validate')
                ->with('error', 'Kode tiket "' . $code . '" tidak ditemukan atau tidak valid.');
        }

        if ($ticket['status'] === 'used') {
            return redirect()->to('/officer/validate')
                ->with('error', 'Tiket "' . $code . '" sudah pernah check-in pada ' . $ticket['checked_in_at'] . '.')
                ->with('checked_ticket', $ticket);
        }

        $now = date('Y-m-d H:i:s');
        $eTicketModel->update($ticket['id'], [
            'status'        => 'used',
            'checked_in_at' => $now,
        ]);

        $ticket['status']        = 'used';
        $ticket['checked_in_at'] = $now;

        return redirect()->to('/officer/validate')
            ->with('success', 'Check-in BERHASIL! Tiket "' . $code . '" atas nama ' . $ticket['attendee_name'] . ' terverifikasi.')
            ->with('checked_ticket', $ticket);
    }
}
