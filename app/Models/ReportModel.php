<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table = 'reports';
    protected $primaryKey = 'id';
    protected $allowedFields = ['report_name', 'description', 'signature_data', 'created_at', 'updated_at', 'user_id'];
}
