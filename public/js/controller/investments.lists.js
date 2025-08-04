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

        var get_url = 'investments/lists';

        $('.dataTable-invesment').DataTable({

            processing: true,
            serverSide: true,
            bDestroy: true,
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                // { data: 'transfer_type', name: 'transfer_type' },
                // { data: 'deposit_slip', name: 'deposit_slip' },
                { data: 'date_of_deposit', name: 'date_of_deposit' },
                { data: 'cashout_date', name: 'cashout_date' },                
                { data: 'cashout_amount', name: 'cashout_amount' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action' },
            ]

        });

    });

    $(document).on('click', '#view_invest', function(e) {

        e.preventDefault();

        var get_url = 'investments/view-invest';
        var transaction_id = $(this).data('id');

        $.ajax({

            data: {
                transaction_id: transaction_id,
            },
            method: 'POST',
            url: get_url,
            dataType: 'json',
            success: function(data) {

                if (data.transfer_type == "Bank") {

                    $('#btn_claim').data('id', data.user_id);
                    $('#btn_claim').data('transaction_id', data.transaction_id);
                    $('#bank_name').text(data.bank_name);
                    $('#transfer_type').text(data.transfer_type);                    
                    $('#account_name').text(data.account_name);
                    $('#account_no').text(data.account_no);
                    $('#date_of_cashout').text(data.date_of_cashout);
                    $('#time_of_cashout').text(data.time_of_cashout);
                    $('#date_of_deposit').text(data.date_of_deposit);
                    $('#time_of_deposit').text(data.time_of_deposit);

                    if(data.date_of_claim == null || data.time_of_claim == null) {

                        $('#date_of_claim').html('<span class="badge badge-info text-capitalized">Not yet claim</span>');
                        $('#time_of_claim').html('<span class="badge badge-info text-capitalized">Not yet claim</span>');
                        
                    } else {

                        $('#date_of_claim').text(data.date_of_claim);
                        $('#time_of_claim').text(data.time_of_claim);

                    }

                    
                    $('#remarks').html(data.remarks);
                    $('#valid_id').text(data.valid_id);                    
                    $('#amount').text('₱ ' + data.amount);
                    $('#proof_of_deposit').html(data.proof_of_deposit);

                    // $('#btn_claim').data('id', data.user_id);

                } else if (data.transfer_type == "Money Transfer") {

                    $('#btn_claim').data('id', data.user_id);
                    $('#btn_claim').data('transaction_id', data.transaction_id);
                    $('#bank_name').attr('hidden', true);
                    $('#control_no_field').attr('hidden', false);
                    $('#money_transfer_name').attr('hidden', false);

                    $('#control_no').text(data.control_no);
                    $('#transfer_name').text(data.transfer_name);
                    $('#money_transfer_name').text(data.money_transfer_name);
                    $('#transfer_type').text(data.transfer_type);

                    $('#date_of_cashout').text(data.date_of_cashout);
                    $('#time_of_cashout').text(data.time_of_cashout);
                    $('#date_of_deposit').text(data.date_of_deposit);
                    $('#time_of_deposit').text(data.time_of_deposit);                    

                    if(data.date_of_claim == null || data.time_of_claim == null) {

                        $('#date_of_claim').html('<span class="badge badge-info text-capitalized">Not yet claim</span>');
                        $('#time_of_claim').html('<span class="badge badge-info text-capitalized">Not yet claim</span>');
                        
                    } else {

                        $('#date_of_claim').text(data.date_of_claim);
                        $('#time_of_claim').text(data.time_of_claim);

                    }

                    $('#remarks').html(data.remarks);                    
                    $('#valid_id').text(data.valid_id);
                    $('#date_of_deposit').text(data.date_of_deposit);
                    $('#amount').text(data.amount);
                    $('#proof_of_deposit').html(data.proof_of_deposit);

                } else if (data.transfer_type == "G Cash") {

                    $('#btn_claim').data('id', data.user_id);
                    $('#btn_claim').data('transaction_id', data.transaction_id);
                    $('#bank_name').attr('hidden', true);
                    $('#control_no_field').attr('hidden', true);
                    $('#money_transfer_name').attr('hidden', true);
                    $('#gcash_no').attr('hidden', false);
                    $('#transfer_type').text(data.transfer_type);
                    $('#gcash_no').text(data.gcash);

                    $('#proof_of_deposit').html(data.proof_of_deposit);

                    $('#date_of_cashout').text(data.date_of_cashout);
                    $('#time_of_cashout').text(data.time_of_cashout);
                    $('#date_of_deposit').text(data.date_of_deposit);
                    $('#time_of_deposit').text(data.time_of_deposit);
                    

                    if(data.date_of_claim == null || data.time_of_claim == null) {

                        $('#date_of_claim').html('<span class="badge badge-info text-capitalized">Not yet claim</span>');
                        $('#time_of_claim').html('<span class="badge badge-info text-capitalized">Not yet claim</span>');
                        
                    } else {

                        $('#date_of_claim').text(data.date_of_claim);
                        $('#time_of_claim').text(data.time_of_claim);

                    }
                   
                    $('#remarks').html(data.remarks);                    
                    $('#valid_id').text(data.valid_id);
                    $('#date_of_deposit').text(data.date_of_deposit);
                    $('#amount').text('₱ ' + data.amount);                    

                }

                if (data.status == 0) {

                    $('#btn_claim').prop('disabled', true);
                    
                } else if (data.status == 1) {

                    $('#btn_claim').prop('disabled', false);
                    
                } else if (data.status == 2) {

                    $('#btn_claim').prop('disabled', true);
                    
                }

            },

        });

    });

});