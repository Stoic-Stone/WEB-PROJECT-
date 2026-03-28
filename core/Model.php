<?php

namespace Core;

use PDO;

abstract class Model {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Helper for quick queries directly from models
     */
    protected function query($sql, $params = []) {
        return Database::getInstance()->query($sql, $params);
    }
}
