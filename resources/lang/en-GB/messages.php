<?php

return [

    'success' => [
        'added'             => ':type added!',
        'created'            => ':type created!',
        'updated'           => ':type updated!',
        'deleted'           => ':type deleted!',
        'duplicated'        => ':type duplicated!',
        'imported'          => ':type imported!',
        'import_queued'     => ':type import has been scheduled! You will receive an email when it is finished.',
        'exported'          => ':type exported!',
        'export_queued'     => ':type export of the current page has been scheduled! You will receive an email when it is ready to download.',
        'download_queued'   => ':type download of the current page has been scheduled! You will receive an email when it is ready to download.',
        'enabled'           => ':type enabled!',
        'disabled'          => ':type disabled!',
        'connected'         => ':type connected!',
        'invited'           => ':type invited!',
        'ended'             => ':type ended!',

        'clear_all'         => 'Great! You\'ve cleared all of your :type.',
    ],

    'error' => [
        'over_payment'      => 'Error: Payment not added! The amount you entered passes the total: :amount',
        'not_user_company'  => 'Error: You are not allowed to manage this company!',
        'customer'          => 'Error: User not created! :name already uses this email address.',
        'no_file'           => 'Error: No file selected!',
        'last_category'     => 'Error: Can not delete the last <b>:type</b> category!',
        'transfer_category' => 'Error: Can not delete the transfer <b>:type</b> category!',
        'transfer_transaction' => 'Error: You are not allowed to change/delete the transaction because it belongs to a transfer!',
        'change_type'       => 'Error: Can not change the type because it has :text related!',
        'locked_type'       => 'Error: Can not change the type of <b>:name</b>!',
        'invalid_apikey'    => 'Error: The API Key entered is invalid!',
        'empty_apikey'      => 'Error: You have not entered your API Key! <a href=":url" class="font-bold underline underline-offset-4">Click here</a> to enter your API Key.',
        'import_column'     => 'Error: :message Column name: :column. Line number: :line.',
        'import_sheet'      => 'Error: Sheet name is not valid. Please, check the sample file.',
        'same_amount'       => 'Error: The total amount of split must be exactly the same as the :transaction total: :amount',
        'over_match'        => 'Error: :type not connected! The amount you entered can not exceed the payment total: :amount',
        'not_found'         => 'Error: :type not found!',
    ],

    'warning' => [
        'deleted'           => 'Warning: You are not allowed to delete <b>:name</b> because it has :text related.',
        'disabled'          => 'Warning: You are not allowed to disable <b>:name</b> because it has :text related.',
        'reconciled_tran'   => 'Warning: You are not allowed to change/delete transaction because it is reconciled!',
        'reconciled_doc'    => 'Warning: You are not allowed to change/delete :type because it has reconciled transactions!',
        'disable_code'      => 'Warning: You are not allowed to disable or change the currency of <b>:name</b> because it has :text related.',
        'payment_cancel'    => 'Warning: You have cancelled your recent :method payment!',
        'missing_transfer'  => 'Warning: The transfer related to this transaction is missing. You should consider deleting this transaction.',
        'connect_tax'       => 'Warning: This :type has a tax amount. Taxes added to the :type can not be connected, so the tax will be added to the total and calculated accordingly.',
        'contact_change'    => 'Warning: You are not allowed to change the contact on a :type that has already been sent, received, or paid!',
    ],

];
