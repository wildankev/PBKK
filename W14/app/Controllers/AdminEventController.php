<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\EventModel;
use App\Models\TicketTypeModel;

class AdminEventController extends BaseController
{
    protected EventModel $eventModel;
    protected CategoryModel $categoryModel;
    protected TicketTypeModel $ticketModel;

    public function __construct()
    {
        $this->eventModel    = new EventModel();
        $this->categoryModel = new CategoryModel();
        $this->ticketModel   = new TicketTypeModel();
    }

    public function index()
    {
        return view('admin/events/index', [
            'title'       => 'Kelola Acara - TIKETIN Admin',
            'active_menu' => 'events',
            'events'      => $this->eventModel->getAllWithCategory(),
        ]);
    }

    public function create()
    {
        return view('admin/events/form', [
            'title'       => 'Tambah Acara - TIKETIN Admin',
            'active_menu' => 'events',
            'action'      => base_url('admin/events/store'),
            'event'       => null,
            'categories'  => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id'   => 'required|integer',
            'title'         => 'required|min_length[3]|max_length[180]',
            'venue'         => 'required|max_length[180]',
            'event_date'    => 'required',
            'event_time'    => 'required|max_length[20]',
            'status'        => 'required|in_list[published,draft]',
            'regular_price' => 'required|integer|greater_than[0]',
            'regular_quota' => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = trim((string) $this->request->getPost('title'));
        $slug  = url_title($title, '-', true) . '-' . substr(uniqid(), -4);

        $eventId = $this->eventModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'title'       => $title,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'venue'       => $this->request->getPost('venue'),
            'event_date'  => $this->request->getPost('event_date'),
            'event_time'  => $this->request->getPost('event_time'),
            'status'      => $this->request->getPost('status'),
        ]);

        $regPrice = (int) $this->request->getPost('regular_price');
        $regQuota = (int) $this->request->getPost('regular_quota');

        $this->ticketModel->insert([
            'event_id' => $eventId,
            'name'     => 'Regular',
            'price'    => $regPrice,
            'quota'    => $regQuota,
            'sold'     => 0,
        ]);

        $this->ticketModel->insert([
            'event_id' => $eventId,
            'name'     => 'VIP',
            'price'    => $regPrice * 2,
            'quota'    => max(10, (int) floor($regQuota / 4)),
            'sold'     => 0,
        ]);

        return redirect()->to('/admin/events')->with('success', 'Acara berhasil ditambahkan beserta kategori tiket Regular & VIP!');
    }

    public function edit(int $id)
    {
        $event = $this->eventModel->find($id);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan.');
        }

        return view('admin/events/form', [
            'title'       => 'Edit Acara - TIKETIN Admin',
            'active_menu' => 'events',
            'action'      => base_url('admin/events/update/' . $id),
            'event'       => $event,
            'categories'  => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $event = $this->eventModel->find($id);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|integer',
            'title'       => 'required|min_length[3]|max_length[180]',
            'venue'       => 'required|max_length[180]',
            'event_date'  => 'required',
            'event_time'  => 'required|max_length[20]',
            'status'      => 'required|in_list[published,draft]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->eventModel->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => $this->request->getPost('description'),
            'venue'       => $this->request->getPost('venue'),
            'event_date'  => $this->request->getPost('event_date'),
            'event_time'  => $this->request->getPost('event_time'),
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/events')->with('success', 'Data acara berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $this->eventModel->delete($id);
        return redirect()->to('/admin/events')->with('success', 'Acara berhasil dihapus!');
    }
}
