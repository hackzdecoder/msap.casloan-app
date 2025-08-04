$(function(){

    $(document).ready(function(){

        $.extend( $.fn.dataTable.defaults, {
            "order": [[ 1, "asc" ]],
            "language": {
                "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing page _PAGE_ of _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
            "sLengthMenu": "Results :  _MENU_",
            },
            "drawCallback": function( settings ) {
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

        var get_url = 'expenses/show/accounting-expenses-lists';

        $('.dataTable-accounting-expenses').DataTable({
            processing: true,
            serverSide: true,
            bDestroy: true,
            order: [
                [0, 'desc']
            ],
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'name', name: 'name' },
                { data: 'description', name: 'description' },
                { data: 'amount', name: 'amount' },
                { data: 'type_expenses', name: 'type_expenses' },
                { data: 'date_expenses', name: 'date_expenses' },
                { data: 'tin_no', name: 'tin_no' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'action', name: 'action' },
            ]
        });

    });

    $(document).ready(function() {

        var get_url = 'expenses/show/admin-expenses-lists';

        $('.dataTable-admin-expenses').DataTable({
            processing: true,
            serverSide: true,
            bDestroy: true,
            order: [
                [0, 'desc']
            ],
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'name', name: 'name' },
                { data: 'description', name: 'description' },
                { data: 'amount', name: 'amount' },
                { data: 'type_expenses', name: 'type_expenses' },
                { data: 'date_expenses', name: 'date_expenses' },
                { data: 'tin_no', name: 'tin_no' },
                { data: 'invoice_no', name: 'invoice_no' },
                { data: 'action', name: 'action' },
            ]   
        });

    });
    
    $('#field-tin-no').attr('hidden', true);
    $('#field-invoice-no').attr('hidden', true);
    
    $('#type_expenses').change(function(){
        
        if($(this).val() == ""){
            
            $('#field-tin-no').attr('hidden', true);
            $('#field-invoice-no').attr('hidden', true);
            
        } else if($(this).val() == 1){
            
            $('#field-tin-no').attr('hidden', true);
            $('#field-invoice-no').attr('hidden', true);
            
        } else if($(this).val() == 2){
            
            $('#field-tin-no').attr('hidden', false);
            $('#field-invoice-no').attr('hidden', false);
            
        }
        
    });

    $('#create-expenses').validate({

        errorPlacement: function(error, element) {

            element.after(error);

        },

        rules: {

            description: {
                required: true
            },
            amount: {
                required: true
            },
            type_expenses: {
                required: true
            },
            date_expenses: {
                required: true
            },
            tin_no: {
                required: true
            },
            invoice_no: {
                required: true
            },

        },

        messages: {

            description: {
                required: "Field is Required"
            },
            amount: {
                required: "Field is Required"
            },
            type_expenses: {
                required: "Field is Required"
            },
            date_expenses: {
                required: "Field is Required"
            },
            tin_no: {
                required: "Field is Required"
            },
            invoice_no: {
                required: "Field is Required"
            },

        },

        submitHandler: function() {

            Swal.fire({
                icon: 'question',
                text: 'Do you want to add expenses?',
                showCancelButton: true,
                confirmButtonText: `Add Expenses`,
                denyButtonText: `Cancel`,
            }).then((result) => {

                /* Read more about isConfirmed, isDenied below */

                if (result.isConfirmed) {

                    get_url = 'expenses/add';

                    $.ajax({

                        data: $("#create-expenses").serialize(),
                        method: 'POST',
                        url: get_url,
                        dataType: 'json',
                        success: function(response) {

                            if (response.status == 'success') {

                                Swal.fire({
                                    text: response.message,
                                    icon: response.status,
                                    confirmButtonText: 'Close'
                                }).then(function() {
                                    location.reload();
                                })

                            } else if (data.status == 'warning') {

                                Swal.fire({
                                    text: response.message,
                                    icon: responses.status,
                                    confirmButtonText: 'Close'
                                })

                            }

                        },

                    });

                } else {

                    Swal.fire({
                        icon: "error",
                        html: 'Operation has been cancelled',
                        confirmButtonText: 'Close'
                    })

                }

            })

        },
    });

    $(document).on('click', '#expenses', function(){

        var id = $(this).data('id');
        var get_url = "expenses/edit-expenses";

        $.ajax({
            data: { id: id },
            method: 'POST',
            url: get_url,
            dataType: 'json',
            success: function (details){

                $('#id').val(details.id);
                $('#edit_name').val(details.name);
                $('#edit_description').val(details.description);
                $('#edit_amount').val(details.amount);

            },

        });

    });

    $('#edit-expenses').validate({

        errorPlacement: function(error, element) {

            element.after(error);

        },

        rules: {

            edit_name: {
                required: true
            },
            edit_description: {
                required: true
            },
            edit_amount: {
                required: true
            },

        },

        messages: {

            edit_name: {
                required: "Field is Required"
            },
            edit_description: {
                required: "Field is Required"
            },
            edit_amount: {
                required: "Field is Required"
            },

        },
        

        submitHandler: function(){

            Swal.fire({
                icon: 'question',
                text: 'Do you want to update expenses?',
                showCancelButton: true,
                confirmButtonText: `Update Expenses`,
                denyButtonText: `Cancel`,
            }).then((result) => {
    
                /* Read more about isConfirmed, isDenied below */
    
                if (result.isConfirmed) {
    
                    get_url = 'expenses/update';
    
                    $.ajax({
    
                        data: $("#edit-expenses").serialize(),
                        method: 'POST',
                        url: get_url,
                        dataType: 'json',
                        success: function(response) {
    
                            if (response.status == 'success') {
    
                                Swal.fire({
                                    text: response.message,
                                    icon: response.status,
                                    confirmButtonText: 'Close'
                                }).then(function() {
                                    location.reload();
                                })
    
                            } else if (data.status == 'warning') {
    
                                Swal.fire({
                                    text: response.message,
                                    icon: responses.status,
                                    confirmButtonText: 'Close'
                                })
    
                            }
    
                        },
    
                    });
    
                } else {
    
                    Swal.fire({
                        icon: "error",
                        html: 'Operation has been cancelled',
                        confirmButtonText: 'Close'
                    })
    
                }
    
            })

        }

    });

    $(document).on('click', '#btn-remove', function(){

        Swal.fire({
            icon: 'question',
            text: 'Do you want to delete this data?',
            showCancelButton: true,
            confirmButtonText: `Delete Expenses`,
            denyButtonText: `Cancel`,
        }).then((result) => {

            /* Read more about isConfirmed, isDenied below */

            if (result.isConfirmed) {

                var id = $(this).data('id');
                var get_url = "expenses/remove";

                $.ajax({

                    data: { id:id },
                    method: 'POST',
                    url: get_url,
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            Swal.fire({
                                text: response.message,
                                icon: response.status,
                                confirmButtonText: 'Close'
                            }).then(function() {
                                location.reload();
                            })

                        } else if (data.status == 'warning') {

                            Swal.fire({
                                text: response.message,
                                icon: responses.status,
                                confirmButtonText: 'Close'
                            })

                        }

                    },

                });

            } else {

                Swal.fire({
                    icon: "error",
                    html: 'Operation has been cancelled',
                    confirmButtonText: 'Close'
                })

            }

        })

    });

});