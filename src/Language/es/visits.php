<?php

return [
    'title'          => 'Visitas',
    'subtitle'       => 'Seguimiento de Visitas en Campo',
    'detailSubtitle' => 'Detalle de Visita',
    'clearFilters'   => 'Limpiar Filtros',
    'back'           => 'Regresar',

    'visitTitles' => [
        'followup' => 'Visita de Seguimiento',
        'supply'   => 'Visita de Suministro',
    ],

    'types' => [
        'followup' => 'Seguimiento',
        'supply'   => 'Suministro',
    ],

    'statuses' => [
        'prospect' => 'Prospecto',
        'customer' => 'Cliente',
    ],

    'filters' => [
        'today'         => 'Hoy',
        'thisWeek'      => 'Esta Semana',
        'thisMonth'     => 'Este Mes',
        'thisYear'      => 'Este Año',
        'custom'        => 'Seleccionar rango de fechas',
        'startDate'     => 'Fecha Inicial',
        'endDate'       => 'Fecha Final',
        'branch'        => 'Sucursal',
        'seller'        => 'Vendedor',
        'allSellers'    => 'Todos los vendedores',
        'search'        => 'Buscar...',
        'filterBtn'     => 'Filtrar',
        'all'           => 'Todos',
        'withCoords'    => 'Con Coordenadas',
        'withoutCoords' => 'Sin Coordenadas',
    ],

    'fields' => [
        'dateTime'     => 'Fecha y Hora',
        'businessName' => 'Razón Social',
        'type'         => 'Tipo',
        'status'       => 'Estatus',
        'project'      => 'Proyecto',
        'distance'     => 'Dist. (km)',
        'user'         => 'Usuario',
        'coordinates'  => 'Coordenadas',
    ],

    'charts' => [
        'visitType'    => 'Tipo de Visita',
        'clientStatus' => 'Estatus de Cliente',
        'byUser'       => 'Usuario',
    ],

    'detail' => [
        'client'            => 'Cliente',
        'project'           => 'Proyecto',
        'user'              => 'Usuario',
        'noComments'        => 'Sin comentarios registrados.',
        'noImages'          => 'No hay imágenes adjuntas a esta visita.',
        'latitude'          => 'Latitud',
        'longitude'         => 'Longitud',
        'viewOnMaps'        => 'Ver en Google Maps',
        'distanceToProject' => 'Distancia a Proyecto',
        'address'           => 'Dirección',
    ],

    'userCard' => [
        'active'      => 'Activo',
        'inactive'    => 'Inactivo',
        'noEmail'     => 'Sin correo registrado',
        'memberSince' => 'Registrado',
        'notFound'    => 'Datos del usuario no disponibles',
    ],

    'months' => [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ],

    'msg' => [
        'not_found'  => 'No se encontró la visita o no tienes permiso para verla.',
        'no_records' => 'No se encontraron visitas con los filtros seleccionados.',
    ],
];