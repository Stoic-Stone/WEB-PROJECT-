<?php

namespace Models;

use Core\Model;

class Supplier extends Model {
    public function getAll() {
        return $this->db->query("SELECT * FROM suppliers ORDER BY name ASC")->fetchAll();
    }

    public function create($name, $contact) {
        $stmt = $this->db->prepare("INSERT INTO suppliers (name, contact) VALUES (:name, :contact)");
        return $stmt->execute(['name' => $name, 'contact' => $contact]);
    }
}
