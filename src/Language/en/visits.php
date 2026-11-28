<?php

return [
    'title'          => 'Visits',
    'subtitle'       => 'Field Visits Tracking',
    'detailSubtitle' => 'Visit Detail',
    'clearFilters'   => 'Clear Filters',
    'back'           => 'Back',

    'visitTitles' => [
        'followup' => 'Follow-up Visit',
        'supply'   => 'Supply Visit',
    ],

    'types' => [
        'followup' => 'Follow-up',
        'supply'   => 'Supply',
    ],

    'statuses' => [
        'prospect' => 'Prospect',
        'customer' => 'Customer',
    ],

    'filters' => [
        'today'         => 'Today',
        'thisWeek'      => 'This Week',
        'thisMonth'     => 'This Month',
        'thisYear'      => 'This Year',
        'custom'        => 'Select date range',
        'startDate'     => 'Start Date',
        'endDate'       => 'End Date',
        'branch'        => 'Branch',
        'seller'        => 'Sales Rep',
        'allSellers'    => 'All Sales Reps',
        'search'        => 'Search...',
        'filterBtn'     => 'Filter',
        'all'           => 'All',
        'withCoords'    => 'With Coordinates',
        'withoutCoords' => 'Without Coordinates',
    ],

    'fields' => [
        'dateTime'     => 'Date & Time',
        'businessName' => 'Business Name',
        'type'         => 'Type',
        'status'       => 'Status',
        'project'      => 'Project',
        'distance'     => 'Dist. (km)',
        'user'         => 'User',
        'coordinates'  => 'Coordinates',
    ],

    'charts' => [
        'visitType'    => 'Visit Type',
        'clientStatus' => 'Client Status',
        'byUser'       => 'User',
    ],

    'detail' => [
        'client'            => 'Customer / Prospect',
        'project'           => 'Project',
        'user'              => 'User',
        'noComments'        => 'No comments recorded.',
        'noImages'          => 'No images attached to this visit.',
        'latitude'          => 'Latitude',
        'longitude'         => 'Longitude',
        'viewOnMaps'        => 'View on Google Maps',
        'distanceToProject' => 'Distance to Project',
        'address'           => 'Location',
    ],

    'userCard' => [
        'active'      => 'Active',
        'inactive'    => 'Inactive',
        'noEmail'     => 'No email registered',
        'memberSince' => 'Registered',
        'notFound'    => 'User details are not available',
    ],

    'months' => [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
    ],

    'msg' => [
        'not_found'  => 'Visit not found or unauthorized.',
        'no_records' => 'No visits found for the selected filters.',
    ],
];