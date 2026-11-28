<?php

$routes->group('admin', function ($routes) {


    $routes->resource('sells', [
        'filter' => 'permission:sells-permission',
        'controller' => 'SellsController',
        'except' => 'show',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);

    $routes->get('newSells'
            , 'SellsController::newSell'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('editSell/(:any)'
            , 'SellsController::editSell/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post('sells/save'
            , 'SellsController::save'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post('sells/getLastCode'
            , 'SellsController::getLastCode'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('sells/report/(:any)'
            , 'SellsController::report/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );
    $routes->get('sells/(:any)/(:any)/(:any)/(:any)/(:any)/(:any)'
            , 'SellsController::sellsFilters/$1/$2/$3/$4/$5/$6'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('listSells/(:any)/(:any)/(:any)/(:any)/(:any)/(:any)'
            , 'SellsController::sellsListFilters/$1/$2/$3/$4/$5/$6'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('reporteVentas'
            , 'SellsController::reportSellsProducts'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('sellsReport/(:any)/(:any)/(:any)/(:any)/(:any)/(:any)'
            , 'SellsController::sellsReport/$1/$2/$3/$4/$5/$6'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post('payments/save'
            , 'PaymentsController::save'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('payments/getPayments/(:any)'
            , 'PaymentsController::ctrGetPayments/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );
    $routes->get('payments/delete/(:any)'
            , 'PaymentsController::delete/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('xmlenlace/getXMLEnlazados/(:any)'
            , 'SellsController::getXMLEnlazados/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('xmlenlace/getXMLEnlazadosCartaPorte/(:any)'
            , 'SellsController::getXMLEnlazadosCartaPorte/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );
    $routes->get('xml/xmlSinAsignar/(:any)'
            , 'SellsController::xmlSinAsignar/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('enlacexml/delete/(:num)'
            , 'EnlacexmlController::delete/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post('xmlenlace/enlazaVenta'
            , 'SellsController::enlazaVenta'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('facturar/(:any)'
            , 'FacturaElectronicaController::timbrar/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('xml/generarPDFDesdeVenta/(:any)'
            , 'SellsController::generaPDFDesdeVenta/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('xml/descargaAcuseCancelacion/(:any)'
            , 'SellsController::descargaAcuseCancelacion/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('sells/dashboard/'
            , 'DashboardController::index'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('graficas/(:any)/(:any)'
            , 'DashboardController::traerInfo/$1/$2'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('graficas/(:any)/(:any)'
            , 'DashboardController::traerInfo/$1/$2'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    /**
     * Rutas para las notas de crédito
     */
    $routes->resource('notascredito', [
        'filter' => 'permission:listaNotaCredito-permission',
        'controller' => 'NotasCreditoController',
        'except' => 'show',
        'namespace' => 'julio101290\boilerplatesells\Controllers'
    ]);

    $routes->get('notasCredito/(:any)/(:any)/(:any)/(:any)/(:any)/(:any)'
            , 'NotasCreditoController::notasCreditoFilters/$1/$2/$3/$4/$5/$6'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('editNotaCredito/(:any)'
            , 'NotasCreditoController::editNotaCredito/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );
    $routes->get('pagos/delete/(:any)'
            , 'NotasCreditoController::delete/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('timbrarNotaCredito/(:any)'
            , 'FacturaElectronicaController::timbrarNotaCredito/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('xml/generarPDFDesdeNotaCredito/(:any)'
            , 'XmlController::generaPDFDesdeNotaCredito/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('newNotaCredito'
            , 'NotasCreditoController::newNotaCredito'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post('notasCredito/save'
            , 'NotasCreditoController::save'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('xml/generarPDFNotaCredito/(:any)'
            , 'NotasCreditoController::generaPDFDesdeNotaCredito/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->get('xml/generarPDFDesdeRemNotaCredito/(:any)'
            , 'XmlController::generaPDFNotaCredito/$1'
            , ['namespace' => 'julio101290\FacturaElectronicaController\Controllers']
    );
    $routes->get('xmlenlace/getXMLEnlazadosNotaCredito/(:any)'
            , 'NotasCreditoController::getXMLEnlazados/$1'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    /** Rutas para el correo electronico */
    $routes->resource('emailSettings', [
        'filter' => 'permission:email-permiso',
        'controller' => 'SettingsMailController',
        ['namespace' => 'julio101290\boilerplatesells\Controllers'],
    ]);

    $routes->post('mailSettings/save'
            , 'SettingsMailController::guardar'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    //Para futuros envios
    $routes->post('mailSettings/sendMailCotizacionesPDF'
            , 'SettingsMailController::sendMailCotizacionesPDF'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    // Envio de facturas
    $routes->post('mailSettings/sendMailVenta'
            , 'SettingsMailController::sendMailVentasPDF'
            , ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->resource('market-segmentations', [
        'filter' => 'permission:market-segmentations-permission',
        'controller' => 'MarketSegmentationsController',
        'except' => 'show',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);

    $routes->post(
            'market-segmentations/save',
            'MarketSegmentationsController::save',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'market-segmentations/getMarketSegmentation',
            'MarketSegmentationsController::getMarketSegmentation',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'market-segmentations/getMarketSegmentationsAjax',
            'MarketSegmentationsController::getMarketSegmentationsAjax',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'market-segmentations/getLogs',
            'MarketSegmentationsController::getLogs',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->resource('sales-channels', [
        'filter' => 'permission:sales-channels-permission',
        'controller' => 'SalesChannelsController',
        'except' => 'show',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);

    $routes->post(
            'sales-channels/save',
            'SalesChannelsController::save',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'sales-channels/getSalesChannel',
            'SalesChannelsController::getSalesChannel',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'sales-channels/getSalesChannelsAjax',
            'SalesChannelsController::getSalesChannelsAjax',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'sales-channels/getLogs',
            'SalesChannelsController::getLogs',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->resource('competitor-products', [
        'filter' => 'permission:competitor-products-permission',
        'controller' => 'CompetitorProductsController',
        'except' => 'show',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);

    $routes->post(
            'competitor-products/save',
            'CompetitorProductsController::save',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'competitor-products/getCompetitorProduct',
            'CompetitorProductsController::getCompetitorProduct',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'competitor-products/getCompetitorProductsAjax',
            'CompetitorProductsController::getCompetitorProductsAjax',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );

    $routes->post(
            'competitor-products/getLogs',
            'CompetitorProductsController::getLogs',
            ['namespace' => 'julio101290\boilerplatesells\Controllers']
    );
    
    // Prospects CRM
    $routes->get('prospects', 'ProspectsController::index', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->get('prospects/dashboard', 'ProspectsController::dashboard', [
        'filter'    => 'permission:prospects-dashboard-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->get('prospects/export', 'ProspectsController::exportCsv', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->get('prospects/show/(:num)', 'ProspectsController::show/$1', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->get('prospects/detail-data/(:num)', 'ProspectsController::getDetailData/$1', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/list-data', 'ProspectsController::getListData', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/dashboard-data', 'ProspectsController::getDashboardData', [
        'filter'    => 'permission:prospects-dashboard-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/getProspect', 'ProspectsController::getProspect', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/save', 'ProspectsController::save', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/convert', 'ProspectsController::convertToCustomer', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/projects/save', 'ProspectsController::saveProject', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/visits/save', 'ProspectsController::saveVisit', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/competitors/save', 'ProspectsController::saveCompetitorRecord', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('prospects/getLogs', 'ProspectsController::getLogs', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->delete('prospects/(:num)', 'ProspectsController::delete/$1', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    
    // Visits Module
    $routes->get('visits', 'VisitsController::index', [
        'filter'    => 'permission:visits-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('visits/list-data', 'VisitsController::getListData', [
        'filter'    => 'permission:visits-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->get('visits/show/(:num)', 'VisitsController::show/$1', [
        'filter'    => 'permission:visits-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    
    // Competitor Companies
    $routes->get('competitor-companies', 'CompetitorCompaniesController::index', [
        'filter'    => 'permission:competitor-companies-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-companies/list-data', 'CompetitorCompaniesController::getListData', [
        'filter'    => 'permission:competitor-companies-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-companies/getCompetitorCompany', 'CompetitorCompaniesController::getCompetitorCompany', [
        'filter'    => 'permission:competitor-companies-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-companies/getCompetitorCompaniesAjax', 'CompetitorCompaniesController::getCompetitorCompaniesAjax', [
        'filter'    => 'permission:competitor-companies-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-companies/save', 'CompetitorCompaniesController::save', [
        'filter'    => 'permission:competitor-companies-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-companies/getLogs', 'CompetitorCompaniesController::getLogs', [
        'filter'    => 'permission:competitor-companies-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->delete('competitor-companies/(:num)', 'CompetitorCompaniesController::delete/$1', [
        'filter'    => 'permission:competitor-companies-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    
    // Competitor Product Records (Prod. Competencia)
    $routes->get('competitor-records', 'CompetitorRecordsController::index', [
        'filter'    => 'permission:competitor-records-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-records/list-data', 'CompetitorRecordsController::getListData', [
        'filter'    => 'permission:competitor-records-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->get('competitor-records/show/(:num)', 'CompetitorRecordsController::show/$1', [
        'filter'    => 'permission:competitor-records-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-records/save', 'CompetitorRecordsController::save', [
        'filter'    => 'permission:competitor-records-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-records/upload-images/(:num)', 'CompetitorRecordsController::uploadImages/$1', [
        'filter'    => 'permission:competitor-records-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->delete('competitor-records/(:num)', 'CompetitorRecordsController::delete/$1', [
        'filter'    => 'permission:competitor-records-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    
    $routes->post('competitor-records/getRecord', 'CompetitorRecordsController::getRecord', [
        'filter'    => 'permission:competitor-records-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    $routes->post('competitor-records/getLogs', 'CompetitorRecordsController::getLogs', [
        'filter'    => 'permission:competitor-records-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    
    $routes->post('prospects/competitor-companies/quick-save', 'ProspectsController::quickAddCompetitorCompany', [
        'filter'    => 'permission:prospects-permission',
        'namespace' => 'julio101290\boilerplatesells\Controllers',
    ]);
    
});
