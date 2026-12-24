<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;
class CreateBugTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'bugs_id'=>[
             'type'=>'INT',
            'unsigned'=>true,
             'auto_increment'=>true,
            ],
            'bugs_title'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>400,
            ],
            'step_to_reproduce'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>1000,
            ],
             'description'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>1000,
            ],
            'status'=>[
            'type'=>'ENUM',
            'null'=>false,
            'constraint'=>['OPEN','REOPEN','CLOSED','INPROGRESS','FIXED'],
            ],

            'severity'=>[
                'type'=>'ENUM',
                'constraint'=>['LOW','MEDIUM','HIGH','CRITICAL'],
                'default'=>'MEDIUM',
                'null'=>false,
            ],
            'reopen_Reason'=>[
                'type'=>'VARCHAR',
                'null'=>true,
                'constraint'=>2000,

            ],  
            'reporter_id'=>[
                'type'=>'INT',
                'unsigned'=>true,               
            ],
            'developer_id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'null'=>true,
            ],
             'created_at'=>[
                'type'=>'DATE',
               'default'=>new RawSql('(CURRENT_DATE)'),
            ],
            ''
        ]);
        $this->forge->addKey('bugs_id',true);
        $this->forge->addForeignKey(
            'reporter_id',
            'users',
            'user_id',
            'CASCADE',
            'CASCADE',
        );
          $this->forge->addForeignKey(
            'developer_id',
            'users',
            'user_id',
            'CASCADE',
            'SET NULL',
        );
        $this->forge->createTable('bugs');
        
    }

    public function down()
    {
        $this->forge->dropTable('bugs');
    }
}


// $this->forge->addForeignKey(
//     'reporter_id', // 1. Foreign key column in current table (bugs)
//     'users',       // 2. Parent table name
//     'user_id',     // 3. Primary key column in parent table
//     'CASCADE',     // 4. ON UPDATE rule
//     'CASCADE'      // 5. ON DELETE rule
// );