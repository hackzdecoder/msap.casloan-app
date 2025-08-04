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

        $('#bank_account_field').attr('hidden', true);
        $('#money_transfer_field').attr('hidden', true);
        $('#account_name_field').attr('hidden', true);
        $('#account_no_field').attr('hidden', true);
        $('#control_no_field').attr('hidden', true);
        $('#gcash_field').attr('hidden', true);

        $('#btn_edit').attr('hidden', false);
        $('#btn_back').attr('hidden', true);

        $('#slot_type').attr('hidden', true);
        $('#invesment_amount_type').attr('hidden', true);

        $('#edit-investor').attr('hidden', true);


        $(document).on('change', '#investor_type', function() {

            var investor_type = $('#investor_type').val();

            if (investor_type == 1) {

                $('#invesment_amount_type').attr('hidden', true);
                $('#slot_type').attr('hidden', false);

            } else if (investor_type == 2) {

                $('#invesment_amount_type').attr('hidden', false);
                $('#slot_type').attr('hidden', true);

            } else {

                $('#invesment_amount_type').attr('hidden', true);
                $('#slot_type').attr('hidden', true);

            }

        });

        $(document).on('change', '#transfer_type', function() {

            var transfer_type = $('#transfer_type').val();

            if (transfer_type == 0) {

                $('#bank_account_field').attr('hidden', true);
                $('#money_transfer_field').attr('hidden', true);
                $('#account_name_field').attr('hidden', true);
                $('#account_no_field').attr('hidden', true);
                $('#valid_id_field').attr('hidden', true);
                $('#gcash_field').attr('hidden', true);
                // $('#control_no_field').attr('hidden', true);
                // $('.errorTransferType').css("display", "inline");

            } else if (transfer_type == 1) {

                $('#bank_account_field').attr('hidden', false);
                $('#money_transfer_field').attr('hidden', true);
                $('#account_name_field').attr('hidden', false);
                $('#account_no_field').attr('hidden', false);
                $('#gcash_field').attr('hidden', true);
                // $('#control_no_field').attr('hidden', true);

                // $('.errorTransferType').css("display", "inline");

            } else if (transfer_type == 2) {

                $('#bank_account_field').attr('hidden', true);
                $('#money_transfer_field').attr('hidden', false);
                $('#account_name_field').attr('hidden', true);
                $('#account_no_field').attr('hidden', true);
                $('#gcash_field').attr('hidden', true);
                // $('#control_no_field').attr('hidden', false);

            } else if (transfer_type == 3) {

                $('#bank_account_field').attr('hidden', true);
                $('#money_transfer_field').attr('hidden', true);
                $('#account_name_field').attr('hidden', true);
                $('#account_no_field').attr('hidden', true);
                $('#valid_id_field').attr('hidden', true);
                $('#gcash_field').attr('hidden', false);

            }

        });

        $(document).on('change', '#money_transfer', function() {

            $('.errorMoneyTransfer').css("display", "none");

        });

        $('#slot').on('keyup change', function() {

            var slot = $('#slot').val();
            var slot_result = slot * 10000;

            var result = "Total slot : " + slot_result.toFixed(2);
            var total_amount = slot_result.toFixed(2);

            $('#slot_total').text(result);
            $('#slot_amount').val(total_amount);

        });

        $('#show_password').click(function() {

            if (document.getElementById('show_password').checked) {

                $('#password').get(0).type = 'text';

            } else {

                $('#password').get(0).type = 'password';

            }

        });

        $('#edit-investor-details').validate({

            errorPlacement: function(error, element) {

                element.after(error);

            },

            rules: {

                full_name: {
                    required: true
                },

                // contact_no: {
                //     required: true,
                //     maxlength: 11,
                //     minlength: 11

                // },

                address: {
                    required: true
                },

            },

            messages: {

                full_name: {
                    required: "Field is Required"
                },

                // contact_no: {
                //     required: "Field is Required",
                //     maxlength: "11 digits is required",
                //     minlength: "11 digits is required"
                // },

                address: {
                    required: "Field is Required"
                },

            },

            submitHandler: function() {

                Swal.fire({
                    icon: 'question',
                    text: 'Do you want to save changes?',
                    showCancelButton: true,
                    confirmButtonText: `Save`,
                    denyButtonText: `Cancel`,
                }).then((result) => {

                    /* Read more about isConfirmed, isDenied below */

                    if (result.isConfirmed) {

                        var get_url = '../update-account';

                        $.ajax({

                            data: $('#edit-investor-details').serialize(),
                            method: 'POST',
                            url: get_url,
                            dataType: 'json',
                            success: function(data) {

                                if (data.status == 'success') {

                                    Swal.fire({
                                        text: data.message,
                                        icon: data.status,
                                        confirmButtonText: 'Close'
                                    }).then(function() {
                                        location.reload();
                                    })

                                } else if (data.status == 'warning') {

                                    Swal.fire({
                                        text: data.message,
                                        icon: data.status,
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

        $('#edit-sub-receiver-details').validate({

            errorPlacement: function(error, element) {

                element.after(error);

            },

            rules: {

                sub_receiver_name: {
                    required: true
                },

                // sub_contact_no: {
                //     required: true,
                //     maxlength: 11,
                //     minlength: 11

                // },

                sub_address: {
                    required: true
                },

            },

            messages: {

                sub_receiver_name: {
                    required: "Field is Required"
                },

                // sub_contact_no: {
                //     required: "Field is Required",
                //     maxlength: "11 digits is required",
                //     minlength: "11 digits is required"
                // },

                sub_address: {
                    required: "Field is Required"
                },

            },

            submitHandler: function() {

                Swal.fire({
                    icon: 'question',
                    text: 'Do you want to save changes?',
                    showCancelButton: true,
                    confirmButtonText: `Save`,
                    denyButtonText: `Cancel`,
                }).then((result) => {

                    /* Read more about isConfirmed, isDenied below */

                    if (result.isConfirmed) {

                        var get_url = '../update-sub-receiver';

                        $.ajax({

                            data: $('#edit-sub-receiver-details').serialize(),
                            method: 'POST',
                            url: get_url,
                            dataType: 'json',
                            success: function(data) {

                                if (data.status == 'success') {

                                    Swal.fire({
                                        text: data.message,
                                        icon: data.status,
                                        confirmButtonText: 'Close'
                                    }).then(function() {
                                        location.reload();
                                    })

                                } else if (data.status == 'warning') {

                                    Swal.fire({
                                        text: data.message,
                                        icon: data.status,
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

        $('#edit-transaction-details').validate({

            errorPlacement: function(error, element) {

                element.after(error);

            },

            rules: {

                // slot: {
                //     required: true
                // },

                investment_amount: {
                    required: true,
                    min: 20000
                },

                investor_type: {
                    required: true
                },

                // transfer_type: {
                //     required: true
                // },

                money_transfer: {
                    required: true
                },

                bank_account: {
                    required: true
                },

                account_name: {
                    required: true
                },

                account_no: {
                    required: true
                },

                gcash: {
                    required: true,
                    maxlength: 11,
                    minlength: 11
                },

            },

            messages: {

                // slot: {
                //     required: "Field is Required"
                // },

                investment_amount: {
                    required: "Field is Required",
                    min: "Atleast 20,000"
                },

                // investor_type: {
                //     required: "Field is Required"
                // },

                // transfer_type: {
                //     required: "Field is Required"
                // },

                money_transfer: {
                    required: "Field is Required"
                },

                bank_account: {
                    required: "Field is Required"
                },

                account_name: {
                    required: "Field is Required"
                },

                account_no: {
                    required: "Field is Required"
                },

                gcash: {
                    required: "Field is Required",
                    maxlength: "11 digits is required",
                    minlength: "11 digits is required"
                },

            },

            submitHandler: function() {

                Swal.fire({
                    icon: 'question',
                    text: 'Do you want to save changes?',
                    showCancelButton: true,
                    confirmButtonText: `Save`,
                    denyButtonText: `Cancel`,
                }).then((result) => {

                    /* Read more about isConfirmed, isDenied below */

                    if (result.isConfirmed) {

                        var get_url = '../update-transfer';

                        $.ajax({

                            data: $('#edit-transaction-details').serialize(),
                            method: 'POST',
                            url: get_url,
                            dataType: 'json',
                            success: function(data) {

                                if (data.status == 'success') {

                                    Swal.fire({
                                        text: data.message,
                                        icon: data.status,
                                        confirmButtonText: 'Close'
                                    }).then(function() {
                                        location.reload();
                                    })

                                } else if (data.status == 'warning') {

                                    Swal.fire({
                                        text: data.message,
                                        icon: data.status,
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

    });

});