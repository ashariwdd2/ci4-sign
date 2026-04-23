<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dash extends BaseController
{
    public function showdashboard()
    {
        return view('dash/report');
    }
}
