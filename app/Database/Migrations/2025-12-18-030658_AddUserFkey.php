<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserFkey extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reports', [
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
                'null'       => false,
            ],
        ]);

        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
    }

    public function down()
    {
        $this->forge->dropForeignKey('reports', 'reports_user_id_foreign');
        $this->forge->dropColumn('reports', 'user_id');
    }
}
