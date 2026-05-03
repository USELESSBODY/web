<?php
// backend/factory/ModelFactory.php
// Factory Pattern: creates model objects from raw DB rows

require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../classes/Message.php';

class ModelFactory {

    /**
     * Create a Product object from a DB row
     */
    public static function createProduct(array $data): Product {
        return new Product($data);
    }

    /**
     * Create multiple Product objects from a result set array
     */
    public static function createProducts(array $rows): array {
        return array_map(fn($row) => new Product($row), $rows);
    }

    /**
     * Create an Order object from a DB row
     */
    public static function createOrder(array $data): Order {
        return new Order($data);
    }

    /**
     * Create multiple Order objects
     */
    public static function createOrders(array $rows): array {
        return array_map(fn($row) => new Order($row), $rows);
    }

    /**
     * Create a Message object from a DB row
     */
    public static function createMessage(array $data): Message {
        return new Message($data);
    }
}
