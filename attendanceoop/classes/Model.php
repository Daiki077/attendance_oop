<?php

require_once __DIR__ . '/Database.php';

abstract class Model {
    protected Database $db;

    public function __construct() {
        $this->db = new Database();
    }

    protected function conn(): mysqli {
        return $this->db->getConnection();
    }
}


