<?php

namespace Models;

class BrandModel extends Model {

    public function __construct() {
        $this->db = \Core\DatabaseManager::getBrandConnection();
    }
}

