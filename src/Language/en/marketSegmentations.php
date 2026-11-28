<?php

return [
    'logDescription' => 'The market segmentation was created with the following data: ',
    'logUpdated'     => 'The market segmentation was modified with the following changes: ',
    'logDeleted'     => 'The market segmentation was deleted and contained the following data: ',
    'msg_delete'     => 'The market segmentation has been deleted successfully.',

    'add'           => 'Add Market Segmentation',
    'edit'          => 'Edit Market Segmentation',
    'createEdit'    => 'Create / Edit Market Segmentation',
    'title'         => 'Manage Market Segmentations',
    'subtitle'      => 'Market Segmentations List',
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
        'msg_insert'         => 'The market segmentation was added successfully.',
        'msg_update'         => 'The market segmentation was updated successfully.',
        'msg_delete'         => 'The market segmentation was deleted successfully.',
        'msg_get'            => 'The market segmentation was retrieved successfully.',
        'msg_get_fail'       => 'Market segmentation not found or already deleted.',
        'msg_select_company' => 'You must select a company.',
        'msg_save_error'     => 'Error saving market segmentation.',
        'msg_unauthorized'   => 'You do not have permission to operate on the selected company.',
        'msg_no_changes'     => 'Saved without field changes.',
        'msg_no_logs'        => 'No modification history found for this record.',
        'msg_loading_logs'   => 'Loading modification history...',
        'msg_logs_error'     => 'Error loading modification history.',
        'msg_empty_value'    => '(Empty)',
    ],
];