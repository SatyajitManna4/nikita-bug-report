<?php

namespace App\Models;

use CodeIgniter\Model;

class BugModel extends Model
{
    protected $table            = 'bugs';
    protected $primaryKey       = 'bugs_id';
    protected $allowedFields    = [
            'bugs_title',
            'step_to_reproduce',
            'status',
            'severity',
            'reopen_Reason',
            'reporter_id',
            'developer_id',
            'created_at',
            'description',
            //add description in db
    ];

  
}
