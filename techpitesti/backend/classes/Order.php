<?php
// backend/classes/Order.php

class Order {
    public int    $id;
    public string $customer_name;
    public string $customer_email;
    public string $product_name;
    public int    $product_id;
    public float  $price;
    public string $status;
    public string $order_date;

    public function __construct(array $data = []) {
        $this->id             = (int)($data['id'] ?? 0);
        $this->customer_name  = $data['customer_name'] ?? '';
        $this->customer_email = $data['customer_email'] ?? '';
        $this->product_name   = $data['product_name'] ?? '';
        $this->product_id     = (int)($data['product_id'] ?? 0);
        $this->price          = (float)($data['price'] ?? 0.0);
        $this->status         = $data['status'] ?? 'pending';
        $this->order_date     = $data['order_date'] ?? '';
    }

    public function toArray(): array {
        return [
            'id'             => $this->id,
            'customer_name'  => $this->customer_name,
            'customer_email' => $this->customer_email,
            'product_name'   => $this->product_name,
            'product_id'     => $this->product_id,
            'price'          => $this->price,
            'status'         => $this->status,
            'order_date'     => $this->order_date,
        ];
    }
}
