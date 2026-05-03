<?php
// backend/classes/Message.php

class Message {
    public int    $id;
    public string $name;
    public string $email;
    public string $message;
    public string $created_at;

    public function __construct(array $data = []) {
        $this->id         = (int)($data['id'] ?? 0);
        $this->name       = $data['name'] ?? '';
        $this->email      = $data['email'] ?? '';
        $this->message    = $data['message'] ?? '';
        $this->created_at = $data['created_at'] ?? '';
    }
}
