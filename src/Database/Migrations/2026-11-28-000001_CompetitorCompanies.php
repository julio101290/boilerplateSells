<?php

namespace julio101290\boilerplatesells\Database\Migrations;

use CodeIgniter\Database\Migration;

class CompetitorCompanies extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'company_id' => [
                'type' => 'BIGINT',
                'null' => true,
            ],
            'branch_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['company_id', 'branch_id']);
        $this->forge->addKey('title');
        $this->forge->createTable('competitor_companies', true);

        // Vincular opcionalmente con prospect_competitor_records si la tabla existe
        if (
            $this->db->tableExists('prospect_competitor_records')
            && !$this->db->fieldExists('competitor_company_id', 'prospect_competitor_records')
        ) {
            $this->forge->addColumn('prospect_competitor_records', [
                'competitor_company_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'competitor_product_id',
                ],
            ]);
        }
    }

    public function down()
    {
        if (
            $this->db->tableExists('prospect_competitor_records')
            && $this->db->fieldExists('competitor_company_id', 'prospect_competitor_records')
        ) {
            $this->forge->dropColumn('prospect_competitor_records', 'competitor_company_id');
        }

        $this->forge->dropTable('competitor_companies', true);
    }
}