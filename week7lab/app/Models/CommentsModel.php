<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentsModel extends Model
{
    protected $table = 'comments';

public function getComments($name = false)
    {
        if ($name === false) {
            return $this->findAll();
        }

        return $this->where(['name' => $name])->first();
    }
}
