<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'events';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = ['category_id', 'title', 'slug', 'description', 'venue', 'event_date', 'event_time', 'status'];

    public function getPublishedWithCategory(string $keyword = '', string $categorySlug = '')
    {
        $builder = $this->select('events.*, categories.name AS category_name, categories.slug AS category_slug, MIN(ticket_types.price) AS min_price, SUM(ticket_types.quota - ticket_types.sold) AS remaining_quota')
            ->join('categories', 'categories.id = events.category_id')
            ->join('ticket_types', 'ticket_types.event_id = events.id', 'left')
            ->where('events.status', 'published')
            ->groupBy('events.id');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('events.title', $keyword)
                ->orLike('events.venue', $keyword)
                ->groupEnd();
        }

        if ($categorySlug !== '') {
            $builder->where('categories.slug', $categorySlug);
        }

        return $builder->orderBy('events.event_date', 'ASC')->findAll();
    }

    public function getAllWithCategory()
    {
        return $this->select('events.*, categories.name AS category_name, COALESCE(SUM(ticket_types.quota), 0) AS total_quota, COALESCE(SUM(ticket_types.sold), 0) AS total_sold')
            ->join('categories', 'categories.id = events.category_id')
            ->join('ticket_types', 'ticket_types.event_id = events.id', 'left')
            ->groupBy('events.id')
            ->orderBy('events.id', 'DESC')
            ->findAll();
    }
}
