<?php

namespace julio101290\boilerplatesells\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateProspectCompetitorRecords extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('prospect_competitor_records')) {
            return;
        }

        if (!$this->db->fieldExists('competitor_company_id', 'prospect_competitor_records')) {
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

        if (!$this->db->fieldExists('price_detail', 'prospect_competitor_records')) {
            $this->forge->addColumn('prospect_competitor_records', [
                'price_detail' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'null'       => true,
                    'after'      => 'price',
                ],
            ]);
        }

        if (!$this->db->fieldExists('our_offer', 'prospect_competitor_records')) {
            $this->forge->addColumn('prospect_competitor_records', [
                'our_offer' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'price_detail',
                ],
            ]);
        }

        // Cambiar record_date a DATETIME para guardar fecha y hora
        $this->forge->modifyColumn('prospect_competitor_records', [
            'record_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        if (!$this->db->tableExists('prospect_competitor_records')) {
            return;
        }

        if ($this->db->fieldExists('our_offer', 'prospect_competitor_records')) {
            $this->forge->dropColumn('prospect_competitor_records', 'our_offer');
        }
        if ($this->db->fieldExists('price_detail', 'prospect_competitor_records')) {
            $this->forge->dropColumn('prospect_competitor_records', 'price_detail');
        }
    }
}