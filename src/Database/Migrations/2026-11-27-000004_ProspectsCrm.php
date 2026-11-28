<?php

namespace julio101290\boilerplatesells\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProspectsCrm extends Migration
{
    public function up()
    {
        // 1. Prospects
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'company_id'             => ['type' => 'BIGINT', 'null' => true],
            'branch_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'market_segmentation_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'sales_channel_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'customer_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'business_name'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'contact_name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'contact_email'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'contact_phone'          => ['type' => 'VARCHAR', 'constraint' => 40],
            'purchasing_name'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'purchasing_email'       => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'purchasing_phone'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'latitude'               => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'longitude'              => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'address'                => ['type' => 'VARCHAR', 'constraint' => 512, 'null' => true],
            'status'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'prospect'], // prospect | customer | inactive
            'deadline_date'          => ['type' => 'DATE', 'null' => true],
            'converted_at'           => ['type' => 'DATETIME', 'null' => true],
            'assigned_user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_by'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['company_id', 'branch_id']);
        $this->forge->addKey('assigned_user_id');
        $this->forge->addKey('customer_id');
        $this->forge->addKey('status');
        $this->forge->createTable('prospects', true);

        // 2. Prospect Projects
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'prospect_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'company_id'       => ['type' => 'BIGINT', 'null' => true],
            'branch_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'potential_m3'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'potential_blocks' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'latitude'         => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'longitude'        => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'address'          => ['type' => 'VARCHAR', 'constraint' => 512, 'null' => true],
            'status'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('prospect_id');
        $this->forge->addKey('branch_id');
        $this->forge->createTable('prospect_projects', true);

        // 3. Prospect Visits
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'prospect_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'project_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'company_id'      => ['type' => 'BIGINT', 'null' => true],
            'branch_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'visit_type'      => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'followup'], // followup | supply
            'status_snapshot' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'prospect'], // prospect | customer
            'visit_status'    => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'completed'], // completed | scheduled | cancelled
            'visit_date'      => ['type' => 'DATETIME'],
            'latitude'        => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'longitude'       => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'distance_km'     => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'comments'        => ['type' => 'TEXT', 'null' => true],
            'created_by'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('prospect_id');
        $this->forge->addKey('project_id');
        $this->forge->addKey('branch_id');
        $this->forge->addKey('visit_date');
        $this->forge->createTable('prospect_visits', true);

        // 4. Competitor Products logged on a Prospect
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'prospect_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'company_id'            => ['type' => 'BIGINT', 'null' => true],
            'branch_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'competitor_product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'supplier_name'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'price'                 => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'items_count'           => ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'record_date'           => ['type' => 'DATE'],
            'notes'                 => ['type' => 'TEXT', 'null' => true],
            'created_by'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('prospect_id');
        $this->forge->addKey('branch_id');
        $this->forge->createTable('prospect_competitor_records', true);

        // 5. Image Attachments (shared by Projects and Visits)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'prospect_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'entity_type'   => ['type' => 'VARCHAR', 'constraint' => 20], // project | visit
            'entity_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'file_path'     => ['type' => 'VARCHAR', 'constraint' => 512],
            'original_name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'mime_type'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'file_size'     => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'created_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['entity_type', 'entity_id']);
        $this->forge->addKey('prospect_id');
        $this->forge->createTable('prospect_attachments', true);
    }

    public function down()
    {
        $this->forge->dropTable('prospect_attachments', true);
        $this->forge->dropTable('prospect_competitor_records', true);
        $this->forge->dropTable('prospect_visits', true);
        $this->forge->dropTable('prospect_projects', true);
        $this->forge->dropTable('prospects', true);
    }
}