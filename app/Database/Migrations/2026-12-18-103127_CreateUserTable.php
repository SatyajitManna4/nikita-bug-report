<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateUserTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'user_id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'auto_increment'=>true,
            ],
            'username'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>100,
            ],
             'email'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>150,
            ],
            'password'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>100,
            ],
            'role'=>[
                'type'=>'ENUM',
                'null'=>false,
                'constraint'=>['REPORTER','DEVELOPER','LEAD'],
            ],
            'created_at'=>[
                'type'=>'DATE',
               'default'=>new RawSql('(CURRENT_DATE)'),
            ],
           
        ]);
        $this->forge->addKey('user_id',true);
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
