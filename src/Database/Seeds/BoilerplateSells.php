<?php

namespace julio101290\boilerplatesells\Database\Seeds;

use CodeIgniter\Config\Services;
use CodeIgniter\Database\Seeder;
use Myth\Auth\Entities\User;
use Myth\Auth\Models\UserModel;

/**
 * Class BoilerplateSells.
 */
class BoilerplateSells extends Seeder
{
    /**
     * @var \Myth\Auth\Authorization\FlatAuthorization
     */
    protected $authorize;

    /**
     * @var \CodeIgniter\Database\BaseConnection
     */
    protected $db;

    /**
     * @var UserModel
     */
    protected $users;

    public function __construct()
    {
        $this->authorize = Services::authorization();
        $this->db        = \Config\Database::connect();
        $this->users     = new UserModel();
    }

    public function run()
    {
        // Permission
        $this->authorize->createPermission('sells-permission', 'Permission to view sells list');
        $this->authorize->createPermission('market-segmentations-permission', 'market segmetacion permission');
        $this->authorize->createPermission('sales-channels-permission', 'Permiso para canales de venta');
        $this->authorize->createPermission('competitor-products-permission', 'Permiso para acceso a los productos de competidores');

        // Assign Permission to user
        $this->authorize->addPermissionToUser('sells-permission', 1);

        $this->authorize->createPermission('listaNotaCredito-permission', 'Permiso para la lista de notas de crédito');
        $this->authorize->addPermissionToGroup('listaNotaCredito-permission', 'admin');
        $this->authorize->addPermissionToUser('listaNotaCredito-permission', 1);

        $this->authorize->addPermissionToUser('market-segmentations-permission', 1);
        $this->authorize->addPermissionToUser('sales-channels-permission', 1);
        $this->authorize->addPermissionToUser('competitor-products-permission', 1);
        
        $this->authorize->createPermission('prospects-permission', 'Permiso para gestionar prospectos propios por sucursal');
        $this->authorize->createPermission('prospects-view-all-permission', 'Permiso para ver todos los prospectos de las sucursales asignadas');
        $this->authorize->createPermission('prospects-dashboard-permission', 'Permiso para ver el dashboard de prospectos');

        $this->authorize->addPermissionToGroup('prospects-permission', 'admin');
        $this->authorize->addPermissionToGroup('prospects-view-all-permission', 'admin');
        $this->authorize->addPermissionToGroup('prospects-dashboard-permission', 'admin');

        $this->authorize->addPermissionToUser('prospects-permission', 1);
        $this->authorize->addPermissionToUser('prospects-view-all-permission', 1);
        $this->authorize->addPermissionToUser('prospects-dashboard-permission', 1);
        
        $this->authorize->createPermission('visits-permission', 'Permiso para ver sus propias visitas');
        $this->authorize->createPermission('visits-view-all-permission', 'Permiso para ver las visitas de todos los vendedores en sus sucursales');

        $this->authorize->addPermissionToGroup('visits-permission', 'admin');
        $this->authorize->addPermissionToGroup('visits-view-all-permission', 'admin');
        $this->authorize->addPermissionToUser('visits-permission', 1);
        $this->authorize->addPermissionToUser('visits-view-all-permission', 1);
        
        $this->authorize->createPermission('competitor-companies-permission', 'Permiso para administrar empresas competencia');
        $this->authorize->addPermissionToGroup('competitor-companies-permission', 'admin');
        $this->authorize->addPermissionToUser('competitor-companies-permission', 1);
        
        $this->authorize->createPermission('competitor-records-permission', 'Permiso para ver y registrar productos de competencia propios');
        $this->authorize->createPermission('competitor-records-view-all-permission', 'Permiso para ver productos de competencia de todos los vendedores');

        $this->authorize->addPermissionToGroup('competitor-records-permission', 'admin');
        $this->authorize->addPermissionToGroup('competitor-records-view-all-permission', 'admin');
        $this->authorize->addPermissionToUser('competitor-records-permission', 1);
        $this->authorize->addPermissionToUser('competitor-records-view-all-permission', 1);

        // Agregar opciones al menú dentro de "Ventas" sin duplicar existentes
        $this->seedVentasMenu();
    }

    private function seedVentasMenu(): void
    {
        if (!$this->db->tableExists('menu')) {
            return;
        }

        $now          = date('Y-m-d H:i:s');
        $adminGroupId = $this->getAdminGroupId();

        // Buscar el menú padre "Ventas"
        $ventasMenu = $this->db->table('menu')
            ->where('title', 'Ventas')
            ->where('route', '#')
            ->get()
            ->getRowArray();

        if (!$ventasMenu) {
            $parentId = $this->insertMenuItem([
                'parent_id'  => 0,
                'active'     => 1,
                'title'      => 'Ventas',
                'icon'       => 'fas fa-shopping-cart',
                'route'      => '#',
                'sequence'   => $this->getNextSequence(0),
                'created_at' => $now,
                'updated_at' => $now,
            ], $adminGroupId);
        } else {
            $parentId = (int) $ventasMenu['id'];
            $this->linkMenuToGroup($parentId, $adminGroupId);
        }

        $submenus = [
            [
                'title' => 'Lista de Ventas',
                'icon'  => 'fas fa-list',
                'route' => 'admin/sells',
            ],
            [
                'title' => 'Arqueo de Caja',
                'icon'  => 'fas fa-clipboard-check',
                'route' => 'admin/arqueoCaja',
            ],
            [
                'title' => 'List Comp Pago',
                'icon'  => 'fas fa-list',
                'route' => 'admin/listCompPag',
            ],
            [
                'title' => 'Segmentacion de mercado',
                'icon'  => 'fas fa-chart-pie',
                'route' => 'admin/market-segmentations',
            ],
            [
                'title' => 'Canales de venta',
                'icon'  => 'fas fa-store',
                'route' => 'admin/sales-channels',
            ],
            [
                'title' => 'Producto Competencia',
                'icon'  => 'fas fa-boxes',
                'route' => 'admin/competitor-products',
            ],
            [
                'title' => 'Prospectos',
                'icon'  => 'fas fa-user-tie',
                'route' => 'admin/prospects',
            ],
            [
                'title' => 'Dashboard Prospectos',
                'icon'  => 'fas fa-chart-line',
                'route' => 'admin/prospects/dashboard',
            ],
            [
                'title' => 'Visitas',
                'icon'  => 'fas fa-map-marked-alt',
                'route' => 'admin/visits',
            ],
            [
                'title' => 'Empresas Competencia',
                'icon'  => 'fas fa-building',
                'route' => 'admin/competitor-companies',
            ],
            [
                'title' => 'Prod. Competencia',
                'icon'  => 'fas fa-tags',
                'route' => 'admin/competitor-records',
            ],
        ];

        foreach ($submenus as $item) {
            $existing = $this->db->table('menu')
                ->where('route', $item['route'])
                ->get()
                ->getRowArray();

            if ($existing) {
                $this->linkMenuToGroup((int) $existing['id'], $adminGroupId);
                continue;
            }

            $this->insertMenuItem([
                'parent_id'  => $parentId,
                'active'     => 1,
                'title'      => $item['title'],
                'icon'       => $item['icon'],
                'route'      => $item['route'],
                'sequence'   => $this->getNextSequence($parentId),
                'created_at' => $now,
                'updated_at' => $now,
            ], $adminGroupId);
        }
    }

    private function insertMenuItem(array $data, int $groupId): int
    {
        $this->db->table('menu')->insert($data);
        $menuId = (int) $this->db->insertID();

        $this->linkMenuToGroup($menuId, $groupId);

        return $menuId;
    }

    private function linkMenuToGroup(int $menuId, int $groupId): void
    {
        if (!$this->db->tableExists('groups_menu')) {
            return;
        }

        $exists = $this->db->table('groups_menu')
            ->where('group_id', $groupId)
            ->where('menu_id', $menuId)
            ->get()
            ->getRowArray();

        if (!$exists) {
            $this->db->table('groups_menu')->insert([
                'group_id' => $groupId,
                'menu_id'  => $menuId,
            ]);
        }
    }

    private function getNextSequence(int $parentId): int
    {
        $row = $this->db->table('menu')
            ->selectMax('sequence')
            ->where('parent_id', $parentId)
            ->get()
            ->getRowArray();

        return ((int) ($row['sequence'] ?? 0)) + 1;
    }

    private function getAdminGroupId(): int
    {
        $group = $this->db->table('auth_groups')
            ->select('id')
            ->where('name', 'admin')
            ->get()
            ->getRowArray();

        return (int) ($group['id'] ?? 1);
    }

    public function down()
    {
        //
    }
}