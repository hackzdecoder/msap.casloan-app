$(function() {

    $(document).ready(function() {

        $.extend($.fn.dataTable.defaults, {
            "order": [
                [1, "asc"]
            ],
            "language": {
                "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing page _PAGE_ of _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
                "sLengthMenu": "Results :  _MENU_",
            },

            "drawCallback": function(settings) {

                feather.replace();

            }

        });

        feather.replace();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    });

    $(document).ready(function() {

        var get_url = 'payments/lists';

        $('.dataTable-admin-payments').DataTable({
            processing: true,
            serverSide: true,
            bDestroy: true,
            order: [
                [0, 'desc']
            ],
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'reference_no', name: 'reference_no' },
                { data: 'name', name: 'name' },
                { data: 'status', name: 'status' },
                { data: 'processed_by', name: 'processed_by' },
                { data: 'action', name: 'action' },
            ]
        });

    });

    $(document).ready(function() {

        var get_url = 'payments/client-lists';

        $('.dataTable-admin-payments-client-lists').DataTable({
            processing: true,
            serverSide: true,
            bDestroy: true,
            order: [
                [0, 'desc']
            ],
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'client_name', name: 'client_name' },
                { data: 'mode_of_payment', name: 'mode_of_payment' },
                { data: 'loan_amount', name: 'loan_amount' },
                { data: 'remaining_balance', name: 'remaining_balance' },
                { data: 'total_paid', name: 'total_paid' },
                { data: 'action', name: 'action' },
            ]

        });

    });

    $(document).ready(function() {

        var get_url = 'payments/client-lists';

        $('.dataTable-admin-clients-lists').DataTable({

            processing: true,
            serverSide: true,
            order: [
                [0, 'desc']
            ],            
            bDestroy: true,
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'reference_no', name: 'reference_no' },
                { data: 'client_name', name: 'client_name' },
                { data: 'due_date', name: 'due_date' },
                { data: 'status', name: 'status' },
                { data: 'processed_by', name: 'processed_by' },
                { data: 'action', name: 'action' },
            ]

        });

    });

    $(document).ready(function() {

        var get_url = 'payments/lists';

        $('.dataTable-accounting-payments').DataTable({
            processing: true,
            serverSide: true,
            order: [
                [0, 'desc']
            ],
            bDestroy: true,
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'reference_no', name: 'reference_no' },
                { data: 'name', name: 'name' },
                { data: 'loan_amount', name: 'loan_amount' },
                // { data: 'date_of_payment', name: 'date_of_payment' },
                // { data: 'payment_amount', name: 'payment_amount' },
                { data: 'total_payments', name: 'total_payments' },
                { data: 'balance', name: 'balance' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action' },
            ]
        });

    });

    // $(document).ready(function() {

    //     var get_url = 'payments-history/lists';

    //     $('.dataTable-admin-payments-history').DataTable({
    //         processing: true,
    //         serverSide: true,
    //         bDestroy: true,
    //         order: [
    //             [0, 'desc']
    //         ],
    //         ajax: { url: get_url, },
    //         columns: [
    //             { data: 'id', name: 'id', 'visible': false },
    //             { data: 'date_last_payment', name: 'date_last_payment' },
    //             { data: 'last_payment', name: 'last_payment' },
    //             { data: 'total_payments', name: 'total_payments' },
    //             { data: 'total_balance', name: 'total_balance' },
    //         ]
    //     });

    // });

    $(document).ready(function() {

        $(document).on('click', '#view-payment-history', function() {

            var id = $(this).data('id');

            var get_url = "payments-history/lists/" + id;

            $.ajax({

                data: { id: id },
                type: 'GET',
                url: get_url,
                dataType: 'json',
                success: function(data) {

                    $('.dataTable-admin-payments-history').DataTable({
                        processing: true,
                        serverSide: true,
                        bDestroy: true,
                        order: [
                            [0, 'desc']
                        ],
                        ajax: { url: get_url, },
                        columns: [
                            { data: 'id', name: 'id', 'visible': false },
                            { data: 'date_last_payment', name: 'date_last_payment' },
                            { data: 'last_payment', name: 'last_payment' },
                        ]
                    });

                },

            });

        });

    });

    $(document).ready(function() {

        $(document).on('click', '#view-accounting-payment-history', function() {

            var id = $(this).data('id');

            var get_url = "payments-history/lists/" + id;

            $.ajax({

                data: { id: id },
                type: 'GET',
                url: get_url,
                dataType: 'json',
                success: function(data) {

                    $('.dataTable-accounting-payments-history').DataTable({
                        processing: true,
                        serverSide: true,
                        bDestroy: true,
                        order: [
                            [0, 'desc']
                        ],
                        ajax: { url: get_url, },
                        columns: [
                            { data: 'id', name: 'id', 'visible': false },
                            { data: 'date_last_payment', name: 'date_last_payment' },
                            { data: 'last_payment', name: 'last_payment' },
                            // { data: 'total_payments', name: 'total_payments' },
                            // { data: 'total_balance', name: 'total_balance' },
                        ]
                    });

                },

            });

        });

    });

    $(document).ready(function() {

        var get_url = 'show/admin-collateral-reports';

        $('.dataTable-admin-collateral-reports').DataTable({
            processing: true,
            serverSide: true,
            bDestroy: true,
            order: [
                [0, 'desc']
            ],
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'clients_name', name: 'clients_name' },
                { data: 'ammount_approved', name: 'ammount_approved' },
                { data: 'date_of_released', name: 'date_of_released' },
                { data: 'terms', name: 'terms' },
                { data: 'principal_interest', name: 'principal_interest' },
                { data: 'interest_rate', name: 'interest_rate' },
                { data: 'released_amount', name: 'released_amount' },
                { data: 'action', name: 'action' },
            ]
        });

    });

});