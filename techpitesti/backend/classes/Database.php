<?php
// backend/classes/Database.php
// Singleton DB connection — auto-creates database & tables on first run

class Database {
    private static ?Database $instance = null;
    private mysqli $conn;

    private string $host     = 'localhost';
    private string $user     = 'root';
    private string $password = '';          // XAMPP default: no password
    private string $dbname   = 'techpitesti';

    private function __construct() {
        // Connect WITHOUT selecting a database first
        $conn = new mysqli($this->host, $this->user, $this->password);
        if ($conn->connect_error) {
            die('<h2 style="font-family:sans-serif;color:red">&#10060; Cannot connect to MySQL.<br>Make sure XAMPP MySQL is running.</h2>');
        }
        $conn->set_charset('utf8mb4');

        // Create database if it doesn't exist
        $conn->query("CREATE DATABASE IF NOT EXISTS `{$this->dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $conn->select_db($this->dbname);

        // Create all tables & seed data
        $this->createTables($conn);

        $this->conn = $conn;
    }

    private function createTables(mysqli $conn): void {
        $conn->query("CREATE TABLE IF NOT EXISTS products (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            name        VARCHAR(255) NOT NULL,
            description TEXT,
            price       DECIMAL(10,2) NOT NULL,
            category    VARCHAR(100) DEFAULT 'General',
            image_url   VARCHAR(255) DEFAULT '',
            stock       INT DEFAULT 100,
            created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $conn->query("CREATE TABLE IF NOT EXISTS orders (
            id             INT AUTO_INCREMENT PRIMARY KEY,
            customer_name  VARCHAR(255) NOT NULL,
            customer_email VARCHAR(255) NOT NULL,
            product_name   VARCHAR(255) NOT NULL,
            product_id     INT DEFAULT 0,
            price          DECIMAL(10,2) NOT NULL,
            status         VARCHAR(50) DEFAULT 'pending',
            order_date     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $conn->query("CREATE TABLE IF NOT EXISTS messages (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(255) NOT NULL,
            email      VARCHAR(255) NOT NULL,
            message    TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $conn->query("CREATE TABLE IF NOT EXISTS admin_users (
            id            INT AUTO_INCREMENT PRIMARY KEY,
            username      VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Insert default admin (admin / admin123) if not exists
        $check = $conn->query("SELECT id FROM admin_users WHERE username='admin' LIMIT 1");
        if ($check->num_rows === 0) {
            $hash = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
            $u = 'admin';
            $stmt->bind_param('ss', $u, $hash);
            $stmt->execute();
        }

        // Seed sample products only if table is empty
        $check = $conn->query("SELECT COUNT(*) as cnt FROM products");
        $row   = $check->fetch_assoc();
        if ((int)$row['cnt'] === 0) {
            $samples = [
                ['Gaming Mouse Redragon M711',    'Mouse gaming cu 12400 DPI, iluminare RGB, 7 butoane programabile. Perfect pentru gaming.',  129.99, 'Gaming'],
                ['Tastatură Mecanică Keychron K2', 'Tastatură mecanică wireless compactă, switch-uri Gateron, compatibilă Windows/Mac.',        399.00, 'Tastaturi'],
                ['Căști Sony WH-1000XM4',          'Căști wireless cu noise cancelling premium, autonomie 30h. Cel mai bun sunet.',            1199.00, 'Audio'],
                ['SSD Kingston A400 480GB',         'SSD SATA III cu viteze de citire 500MB/s. Upgrade rapid pentru orice PC.',                  189.00, 'Stocare'],
                ['Webcam Logitech C920 HD',         'Webcam Full HD 1080p, perfectă pentru streaming și videoconferințe.',                       349.00, 'Periferice'],
                ['Hub USB-C 7-în-1 Baseus',         'Hub multifuncțional cu HDMI 4K, USB 3.0, SD card, PD 100W.',                              159.00, 'Accesorii'],
                ['Monitor LG 27" IPS 144Hz',        'Monitor gaming IPS 27 inch, 144Hz, 1ms, FreeSync. Calitate premium.',                     1499.00, 'Monitoare'],
                ['Placă Video RTX 4060',             'NVIDIA GeForce RTX 4060 8GB GDDR6. Performanță pentru gaming 1080p/1440p.',               1799.00, 'Componente'],
            ];
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, category) VALUES (?, ?, ?, ?)");
            foreach ($samples as [$n, $d, $p, $c]) {
                $stmt->bind_param('ssds', $n, $d, $p, $c);
                $stmt->execute();
            }
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): mysqli {
        return $this->conn;
    }

    private function __clone() {}
}
