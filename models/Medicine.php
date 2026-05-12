<?php
class Medicine {
    private $conn;
    private $table = "medicines";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Search medicines with optional filters.
     *
     * Schema notes:
     * - medicines table has: id, name, category_id, vendor_name, price, availability, description
     * - categories table has: id, name, category_type (ENUM 'liquid','solid')
     * - There is NO segment column on medicines — liquid/solid comes from categories.category_type
     *
     * @param string $q       Search by medicine name
     * @param string $vendor  Filter by vendor_name
     * @param string $genre   Filter by category_id
     * @param string $segment Filter by categories.category_type ('liquid' or 'solid')
     * @return array
     */
    public function search($q = '', $vendor = '', $genre = '', $segment = '') {
        $query = "SELECT m.*, c.name AS category_name, c.category_type AS segment
                  FROM {$this->table} m
                  LEFT JOIN categories c ON m.category_id = c.id
                  WHERE 1=1";

        $params = [];
        $types  = "";

        if (!empty($q)) {
            $query   .= " AND m.name LIKE ?";
            $params[] = "%$q%";
            $types   .= "s";
        }
        if (!empty($vendor)) {
            $query   .= " AND m.vendor_name = ?";
            $params[] = $vendor;
            $types   .= "s";
        }
        if (!empty($genre)) {
            $query   .= " AND m.category_id = ?";
            $params[] = $genre;
            $types   .= "s";
        }
        if (!empty($segment)) {
            // liquid/solid lives on categories.category_type
            $query   .= " AND c.category_type = ?";
            $params[] = $segment;
            $types   .= "s";
        }

        $query .= " ORDER BY m.name ASC";

        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            error_log("Medicine::search() prepare failed: " . $this->conn->error);
            return [];
        }

        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>