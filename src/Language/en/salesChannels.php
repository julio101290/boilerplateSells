<?php

return [
    'logDescription' => 'The sales channel was created with the following data: ',
    'logUpdated'     => 'The sales channel was modified with the following changes: ',
    'logDeleted'     => 'The sales channel was deleted and contained the following data: ',
    'msg_delete'     => 'The sales channel has been deleted successfully.',

    'add'           => 'Add Sales Channel',
    'edit'          => 'Edit Sales Channel',
    'createEdit'    => 'Create / Edit Sales Channel',
    'title'         => 'Manage Sales Channels',
    'subtitle'      => 'Sales Channels List',
    'selectCompany' => 'Select company',
    'viewLogs'      => 'View Modification Log',
    'logsTitle'     => 'Modification History',

    'actions' => [
        'created' => 'Created',
        'updated' => 'Modified',
        'deleted' => 'Deleted',
        'info'    => 'Event',
    ],

    'fields' => [
        'company'        => 'Company',
        'code'           => 'Code',
        'description'    => 'Description',
        'created_at'     => 'Created At',
        'updated_at'     => 'Updated At',
        'deleted_at'     => 'Deleted At',
        'actions'        => 'Actions',
        'date'           => 'Date',
        'user'           => 'User',
        'action'         => 'Action',
        'logDescription' => 'Changes / Detail',
    ],

    'msg' => [
        'msg_insert'         => 'The sales channel was added successfully.',
        'msg_update'         => 'The sales channel was updated successfully.',
        'msg_delete'         => 'The sales channel was deleted successfully.',
        'msg_get'            => 'The sales channel was retrieved successfully.',
        'msg_get_fail'       => 'Sales channel not found or already deleted.',
        'msg_select_company' => 'You must select a company.',
        'msg_save_error'     => 'Error saving sales channel.',
        'msg_unauthorized'   => 'You do not have permission to operate on the selected company.',
        'msg_no_changes'     => 'Saved without field changes.',
        'msg_no_logs'        => 'No modification history found for this record.',
        'msg_loading_logs'   => 'Loading modification history...',
        'msg_logs_error'     => 'Error loading modification history.',
        'msg_empty_value'    => '(Empty)',
    ],
];