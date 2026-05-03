<?php
// backend/classes/Product.php

class Product {
    public int    $id;
    public string $name;
    public string $description;
    public float  $price;
    public string $category;
    public string $image_url;
    public int    $stock;
    public string $created_at;

    public function __construct(array $data = []) {
        $this->id          = (int)($data['id'] ?? 0);
        $this->name        = $data['name'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->price       = (float)($data['price'] ?? 0.0);
        $this->category    = $data['category'] ?? 'General';
        $this->image_url   = $data['image_url'] ?? '';
        $this->stock       = (int)($data['stock'] ?? 100);
        $this->created_at  = $data['created_at'] ?? '';
    }

    public function toArray(): array {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'category'    => $this->category,
            'image_url'   => $this->image_url,
            'stock'       => $this->stock,
            'created_at'  => $this->created_at,
        ];
    }
}
