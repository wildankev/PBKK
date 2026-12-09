<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\EventModel;
use App\Models\TicketTypeModel;

class HomeController extends BaseController
{
    public function index()
    {
        $keyword  = trim((string) $this->request->getGet('q'));
        $catSlug  = trim((string) $this->request->getGet('category'));

        $categoryModel = new CategoryModel();
        $eventModel    = new EventModel();

        return view('home/index', [
            'title'         => 'TIKETIN - Online Ticket Booking & Management System',
            'categories'    => $categoryModel->orderBy('id', 'ASC')->findAll(),
            'events'        => $eventModel->getPublishedWithCategory($keyword, $catSlug),
            'keyword'       => $keyword,
            'active_cat'    => $catSlug,
        ]);
    }

    public function detail(string $slug)
    {
        $eventModel  = new EventModel();
        $ticketModel = new TicketTypeModel();

        $event = $eventModel->select('events.*, categories.name AS category_name')
            ->join('categories', 'categories.id = events.category_id')
            ->where('events.slug', $slug)
            ->first();

        if (! $event) {
            return redirect()->to('/')->with('error', 'Acara tidak ditemukan.');
        }

        $ticketTypes = $ticketModel->where('event_id', $event['id'])
            ->orderBy('price', 'ASC')
            ->findAll();

        return view('home/detail', [
            'title'       => $event['title'] . ' - TIKETIN',
            'event'       => $event,
            'ticketTypes' => $ticketTypes,
        ]);
    }
}
