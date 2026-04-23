<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'report_name' => 'Monthly Sales Report',
                'description' => 'A detailed report of monthly sales figures.',
                'signature_data' => 'Signature Data 1',
                'user_id' => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'report_name' => 'Annual Financial Report',
                'description' => 'Comprehensive overview of annual financial performance.',
                'signature_data' => 'Signature Data 2',
                'user_id' => 2,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('reports')->insertBatch($data);    
    }
}
