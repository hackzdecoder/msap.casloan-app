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

        var get_url = 'reports/loans-lists';

        $('.dataTable-loans-report').DataTable({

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
                { data: 'terms', name: 'terms' },
                { data: 'loan_amount', name: 'loan_amount' },
                { data: 'action', name: 'action' },

            ]

        });

    });

    $(document).ready(function() {

        var get_url = 'reports/loans-lists';

        $('.dataTable-loans-report-accounting').DataTable({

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
                { data: 'terms', name: 'terms' },
                { data: 'loan_amount', name: 'loan_amount' },
                { data: 'action', name: 'action' },

            ]

        });

    });

    $(document).ready(function() {

        var get_url = '../reports/quarterly-lists';

        $('.dataTable-admin-quarterly-report').DataTable({

            processing: true,
            serverSide: true,
            order: [
                [0, 'desc']
            ],
            bDestroy: true,
            ajax: { url: get_url, },
            columns: [

                { data: 'id', name: 'id', 'visible': false },
                { data: 'client_name', name: 'client_name' },
                { data: 'loan_amount', name: 'loan_amount' },
                { data: 'date_released', name: 'date_released' },
                { data: 'terms', name: 'terms' },
                { data: 'loan_interest', name: 'loan_interest' },
                { data: 'penalty', name: 'penalty' },
                { data: 'interest_amount', name: 'interest_amount' },
                { data: 'total_ammortization', name: 'total_ammortization' },
                { data: 'status', name: 'status' },

            ]

        });

    });

    $(document).ready(function() {

        var get_url = '../reports/investors-lists';

        $('.dataTable-investor-management-lists').DataTable({

            processing: true,
            serverSide: true,
            order: [
                [0, 'desc']
            ],
            bDestroy: true,
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'investor_name', name: 'investor_name' },
                { data: 'investor_type', name: 'investor_type' },
                { data: 'investment_amount', name: 'investment_amount' },
            ]

        });

    });

    $(document).ready(function() {

        var get_url = '../reports/quarterly-lists';

        $('.dataTable-accounting-quarterly-report').DataTable({

            processing: true,
            serverSide: true,
            order: [
                [0, 'desc']
            ],
            bDestroy: true,
            ajax: { url: get_url, },
            columns: [

                { data: 'id', name: 'id', 'visible': false },
                { data: 'client_name', name: 'client_name' },
                { data: 'loan_amount', name: 'loan_amount' },
                { data: 'date_released', name: 'date_released' },
                { data: 'terms', name: 'terms' },
                { data: 'loan_interest', name: 'loan_interest' },
                { data: 'penalty', name: 'penalty' },
                { data: 'interest_amount', name: 'interest_amount' },
                { data: 'total_ammortization', name: 'total_ammortization' },
                { data: 'status', name: 'status' },

            ]

        });

    });

    $(document).on('click', '#view_payment_report', function(e){
            
        e.preventDefault();

        var reference_no = $(this).data('id');

        var get_url = 'reports/loan-payments/' + reference_no;        

        $.ajax({

            data: { reference_no: reference_no },
            method: 'POST',
            url: get_url,
            dataType: 'json',
            success : function(data){

                // if (data.first_cutoff_payment != null) {

                //     var date_of_release = new Date(data.date_of_release);
                //     const format_date_of_release = moment(date_of_release).format('MMMM DD, YYYY');

                //     if (data.date_first_payment != null) {

                //         var date_first_payment = new Date(data.date_first_payment);
                //         const format_date_first_payment = moment(date_first_payment).format('MMMM DD, YYYY');

                        

                //         // '<tr>'+
                //         //     '<td colspan="2"><strong class="">'+ data.payment_count +'</strong></td>'+
                //         // '</tr>'+

                //         // var col = parseInt(data.payment_count).toString();

                //         var payment_details = '<table class="table-bordered col-md-12">' +
                //                                     '<tbody>'+
                //                                         '<tr>'+
                //                                             '<td colspan="2"><strong class="">PAYMENT DETAILS</strong></td>'+
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td><strong>Released Date</strong></td>' +
                //                                             '<td>'+ format_date_of_release +'</td>' +
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td><strong>Date of Settlement</strong></td>' +
                //                                             '<td>'+ format_date_first_payment +'</td>' +
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td><strong>Terms</strong></td>' +
                //                                             '<td>'+ data.terms +' month(s)</td>' +
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td><strong>Loan Amount</strong></td>' +
                //                                             '<td>₱ '+ data.loan_amount +'</td>' +
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td colspan="2"><strong class="">PAYMENTS</strong></td>'+
                //                                         '</tr>'+                                                        
                //                                     '</tbody>' +
                //                               '</table>';

                //         $('#detailed_payments').html(payment_details);
                        
                //     } else {

                //         var date_first_payment = new Date(data.date_first_payment);
                //         const format_date_first_payment = '<span class="badge badge-warning">Pending</span>';
                        
                //         var payment_details = '<table class="table-bordered col-md-12">' +
                //                                     '<tbody>'+
                //                                         '<tr>'+
                //                                             '<td colspan="2"><strong class="">PAYMENT DETAILS</strong></td>'+
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td><strong>Released Date</strong></td>' +
                //                                             '<td>'+ format_date_of_release +'</td>' +
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td><strong>Date of Settlement</strong></td>' +
                //                                             '<td>'+ format_date_first_payment +'</td>' +
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td><strong>Terms</strong></td>' +
                //                                             '<td>'+ data.terms +' month(s)</td>' +
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td><strong>Loan Amount</strong></td>' +
                //                                             '<td>₱ '+ data.loan_amount +'</td>' +
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td colspan="2"><strong class="">PAYMENTS</strong></td>'+
                //                                         '</tr>'+
                //                                         '<tr>'+
                //                                             '<td colspan="2"><strong class="">'+ data.payment_count +'</strong></td>'+
                //                                         '</tr>'+
                //                                     '</tbody>' +
                //                                 '</table>';
                //                             $('#detailed_payments').html(payment_details);
                        
                //     }
                    
                // }

            },

        });

    });

});