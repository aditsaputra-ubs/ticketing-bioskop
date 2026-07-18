<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterPaymentsMethodToVarchar extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE `payments` MODIFY `method` VARCHAR(50) DEFAULT 'midtrans' NOT NULL");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE `payments` MODIFY `method` ENUM('transfer_bank','e_wallet','midtrans') DEFAULT 'midtrans' NOT NULL");
    }
}
