<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterPaymentsForMidtrans extends Migration
{
    public function up()
    {
        // Modify method enum to add 'midtrans'
        $this->db->query("ALTER TABLE `payments` MODIFY `method` ENUM('transfer_bank','e_wallet','midtrans') DEFAULT 'midtrans' NOT NULL");

        // Add new columns if they don't exist
        $addColumns = [
            'snap_token'          => "ALTER TABLE `payments` ADD COLUMN `snap_token` VARCHAR(255) DEFAULT NULL AFTER `booking_id`",
            'transaction_id'      => "ALTER TABLE `payments` ADD COLUMN `transaction_id` VARCHAR(100) DEFAULT NULL AFTER `snap_token`",
            'payment_url'         => "ALTER TABLE `payments` ADD COLUMN `payment_url` VARCHAR(500) DEFAULT NULL AFTER `transaction_id`",
            'payment_type'        => "ALTER TABLE `payments` ADD COLUMN `payment_type` VARCHAR(50) DEFAULT NULL AFTER `payment_url`",
            'gross_amount'        => "ALTER TABLE `payments` ADD COLUMN `gross_amount` DECIMAL(12,2) DEFAULT NULL AFTER `payment_type`",
            'transaction_status'  => "ALTER TABLE `payments` ADD COLUMN `transaction_status` VARCHAR(50) DEFAULT NULL AFTER `gross_amount`",
            'settlement_time'     => "ALTER TABLE `payments` ADD COLUMN `settlement_time` DATETIME DEFAULT NULL AFTER `transaction_status`",
        ];

        foreach ($addColumns as $col => $sql) {
            try {
                $this->db->query($sql);
            } catch (\Throwable $e) {
                // Column might already exist
            }
        }

        // Make proof_file and paid_at nullable
        try {
            $this->db->query("ALTER TABLE `payments` MODIFY `proof_file` VARCHAR(255) DEFAULT NULL");
            $this->db->query("ALTER TABLE `payments` MODIFY `paid_at` DATETIME DEFAULT NULL");
        } catch (\Throwable $e) {
            // Ignore
        }
    }

    public function down()
    {
        $this->db->query("ALTER TABLE `payments` MODIFY `method` ENUM('transfer_bank','e_wallet') DEFAULT 'transfer_bank' NOT NULL");
        $this->db->query("ALTER TABLE `payments` MODIFY `proof_file` VARCHAR(255) NOT NULL");
        $this->db->query("ALTER TABLE `payments` MODIFY `paid_at` DATETIME DEFAULT NULL");

        $dropCols = ['snap_token', 'transaction_id', 'payment_url', 'payment_type', 'gross_amount', 'transaction_status', 'settlement_time'];
        foreach ($dropCols as $col) {
            try {
                $this->db->query("ALTER TABLE `payments` DROP COLUMN `$col`");
            } catch (\Throwable $e) {
                // Column might not exist
            }
        }
    }
}
