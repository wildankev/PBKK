<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'recipient_name', 'phone', 'shipping_address', 'notes', 'payment_method', 'total_amount', 'status'];

    public function getAllWithUser()
    {
        return $this->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.id', 'DESC')
            ->findAll();
    }
}
