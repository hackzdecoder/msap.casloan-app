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

    $('#btn_cashout').click(function() {

        var get_url = 'investments/view-cashout';

        var user_id = $(this).data('id');

        $.ajax({

            data: { user_id: user_id },
            url: get_url,
            method: 'POST',
            dataType: 'json',
            success: function() {

                // Swal.fire({
                //     icon: "success",
                //     html: 'Cashout has been requested, please wait for the update within 8 hours',
                //     confirmButtonText: 'Close'
                // })

            },

        });

    });

    $('#cashout-create').validate({

        errorPlacement: function(error, element) {

            element.after(error);

        },

        rules: {

            amount: {
                required: true,
                min: 500
            },

        },

        messages: {

            amount: {
                required: "Field is Required",
                min: "Minimum of 500 pesos"
            },

        },

        submitHandler: function() {

            Swal.fire({
                icon: 'question',
                text: 'Do you want to request for cashout?',
                showCancelButton: true,
                confirmButtonText: `Proceed Cashout`,
                denyButtonText: `Cancel`,
            }).then((result) => {

                /* Read more about isConfirmed, isDenied below */

                if (result.isConfirmed) {

                    // 

                    var get_url = 'investments/cashout';
                    

                    $.ajax({

                        data: $("#cashout-create").serialize(),
                        method: 'POST',
                        url: get_url,
                        dataType: 'json',
                        success: function(data) {

                            if (data.status == 'success') {

                                Swal.fire({
                                    icon: data.status,
                                    html: data.message,
                                    confirmButtonText: 'Close'
                                }).then((result) => {

                                    location.reload();

                                })

                            } else if (data.status == 'warning') {

                                Swal.fire({
                                    icon: data.status,
                                    html: data.message,
                                    confirmButtonText: 'Close'
                                })

                            }

                        },

                    });

                } else {

                    Swal.fire({
                        icon: "error",
                        html: 'Transaction has been cancelled',
                        confirmButtonText: 'Close'
                    })

                }

            })

        },

    });

    $('#btn_claim').click(function() {

        Swal.fire({
            icon: 'question',
            text: 'Do you want to claim your cashout?',
            showCancelButton: true,
            confirmButtonText: `Claim`,
            denyButtonText: `Cancel`,
        }).then((result) => {

            /* Read more about isConfirmed, isDenied below */

            // Swal.fire({
            //     icon: "warning",
            //     html: 'Sorry you cannot proceed the process yet',
            //     confirmButtonText: 'Close'
            // })

            if (result.isConfirmed) {

                var claim_id = $(this).data('id');
                var transaction_id = $(this).data('transaction_id');
                var get_url = 'investments/claim-cashout';

                $.ajax({

                    data: {
                        claim_id: claim_id,
                        transaction_id: transaction_id,
                    },
                    url: get_url,
                    method: "POST",
                    dataType: "json",
                    success: function(data) {

                        if (data.status == 'success') {
                            Swal.fire({
                                icon: data.status,
                                html: data.message,
                                confirmButtonText: 'Close'
                            }).then((result) => {
                                location.reload();
                            })
                        }

                    },

                });

            } else {

                Swal.fire({
                    icon: "error",
                    html: 'Transaction has been cancelled',
                    confirmButtonText: 'Close'
                })

            }

        })

    });

});