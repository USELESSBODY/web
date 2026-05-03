<?php
// backend/services/ProductService.php
// Service Pattern: all product business logic in one place

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../factory/ModelFactory.php';

class ProductService {
    private mysqli $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    /**
     * Get all products, optionally filtered by search query
     */
    public function getAll(string $search = '', string $category = ''): array {
        $where = [];
        $params = [];
        $types = '';

        if ($search !== '') {
            $where[] = "(name LIKE ? OR description LIKE ?)";
            $like = "%$search%";
            $params[] = $like;
            $params[] = $like;
            $types .= 'ss';
        }
        if ($category !== '') {
            $where[] = "category = ?";
            $params[] = $category;
            $types .= 's';
        }

        $sql = "SELECT * FROM products";
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return ModelFactory::createProducts($rows);
    }

    /**
     * Get a single product by ID
     */
    public function getById(int $id): ?Product {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row ? ModelFactory::createProduct($row) : null;
    }

    /**
     * Get distinct categories
     */
    public function getCategories(): array {
        $result = $this->conn->query("SELECT DISTINCT category FROM products ORDER BY category");
        $cats = [];
        while ($row = $result->fetch_assoc()) {
            $cats[] = $row['category'];
        }
        return $cats;
    }

    /**
     * Add a new product
     */
    public function add(string $name, string $description, float $price, string $category): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO products (name, description, price, category) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('sdss', $name, $description, $price, $category);
        return $stmt->execute();
    }

    /**
     * Update an existing product
     */
    public function update(int $id, string $name, string $description, float $price, string $category): bool {
        $stmt = $this->conn->prepare(
            "UPDATE products SET name=?, description=?, price=?, category=? WHERE id=?"
        );
        $stmt->bind_param('ssdsi', $name, $description, $price, $category, $id);
        return $stmt->execute();
    }

    /**
     * Delete a product
     */
    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
