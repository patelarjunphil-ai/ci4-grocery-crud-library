<?php

namespace App\Models;

class CustomGroceryCrudModel extends GroceryCrudModel
{
    public function getList()
    {
        $this->db->where('is_available', 1);
        return parent::getList();
    }
}
