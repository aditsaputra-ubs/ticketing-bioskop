<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterPaymentsStatusAddWaiting extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE `payments` MODIFY `status` ENUM('pending','waiting','verified','rejected') DEFAULT 'pending' NOT NULL");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE `payments` MODIFY `status` ENUM('pending','verified','rejected') DEFAULT 'pending' NOT NULL");
    }
}
