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

        var get_url = 'client/lists';

        $('.dataTable-admin-clients').DataTable({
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
                { data: 'contact_number', name: 'contact_number' },
                { data: 'approval_status', name: 'approval_status' },
                { data: 'processed_by', name: 'processed_by' },
                { data: 'action', name: 'action' },
            ]
        });

    });

    $(document).ready(function() {

        var get_url = 'client/lists';

        $('.dataTable-accounting-clients').DataTable({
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
                { data: 'contact_number', name: 'contact_number' },
                { data: 'approval_status', name: 'approval_status' },
                { data: 'date_of_release', name: 'date_of_release' },
                { data: 'action', name: 'action' },
            ]
        });
    });

    $(document).on('click', '#view_loan', function(e) {

        e.preventDefault();

        var get_url = "client/loan-details";

        var id = $(this).data('id');

        $.ajax({

            data: { id: id },
            type: 'POST',
            url: get_url,
            dataType: 'json',
            success: function(data) {

                var date_of_application = new Date(data.application_date);
                const format_date_of_application = moment(date_of_application).format('MMMM DD, YYYY');
                $('#application_date').html('<label>' + format_date_of_application + '</label>');

                var validate_date_of_release = data.date_of_release;
                var validate_date_first_payment = data.date_first_payment;
                var validate_first_cutoff_payment = data.first_cutoff_payment;
                var validate_weekly_cutoff_payment = data.weekly_cutoff_payment;
                var validate_monthly_cutoff_payment = data.monthly_cutoff_payment;
                var validate_one_time_cutoff_payment = data.one_time_cutoff_payment;
                var validate_date_of_end_loan = data.date_end_loan;                

                if (validate_date_of_release == null) {

                    if (data.updated_by == 'accounting') {

                        $('#date_of_release').html('<span class="badge badge-warning">Date is not available</span>');
                        
                    } else {

                        $('#date_of_release').html('<span class="badge badge-warning">Date is not available</span>' + ' (<a href="#" id="set_schedule">Set Schedule</a>)' + '<input type="date" class="form-control text-sm mt-2" value="'+ data.date_of_release +'" id="schedule_date_of_release" hidden/>');
                        
                    }

                } else {

                    var date_of_release = new Date(data.date_of_release);
                    const format_date_of_release = moment(date_of_release).format('MMMM DD, YYYY');
                    $('#date_of_release').html('<label>' + format_date_of_release + '</label>');

                }


                if (validate_date_first_payment == null) {

                    $('#date_of_first_payment').html('<span class="badge badge-warning">Not yet paid</span>');

                } else {

                    var date_first_payment = new Date(data.date_first_payment);
                    const format_date_first_payment = moment(date_first_payment).format('MMMM DD, YYYY');
                    document.getElementById("date_of_first_payment").innerHTML = format_date_first_payment;

                }

                if (validate_first_cutoff_payment != null) {

                    if (validate_first_cutoff_payment == null) {

                        $('#date_of_start').html('<span class="badge badge-warning">Date is not been set</span>');

                    } else {

                        var first_cutoff = data.format_fcp;
                        var second_cutoff = data.format_scp;
                        $('#date_of_start').html('<strong>'+ first_cutoff + ' & ' + second_cutoff +'</strong>' + '<br/> <span>(Every Cutoff Payment)</span>');

                    }
                    
                } else if (validate_weekly_cutoff_payment != null) {

                    if (validate_weekly_cutoff_payment == null) {

                        $('#date_of_start').html('<span class="badge badge-warning">Date is not been set</span>');

                    } else {

                        var weekly_cutoff = data.format_wcp;
                        $('#date_of_start').html('<strong>Every '+ weekly_cutoff +' of the week</strong>' + '<br/> <span>(Weekly Cutoff Payment)</span>');

                    }
                    
                } else if (validate_monthly_cutoff_payment != null) {

                    if (validate_monthly_cutoff_payment == null) {

                        $('#date_of_start').html('<span class="badge badge-warning">Date is not been set</span>');

                    } else {

                        var monthly_cutoff = data.format_mcp;
                        $('#date_of_start').html('<strong>Every '+ monthly_cutoff +' of the month</strong>' + '<br/> <span>(Monthly Cutoff Payment)</span>');

                    }
                    
                } else if (validate_one_time_cutoff_payment != null) {

                    if (validate_one_time_cutoff_payment == null) {

                        $('#date_of_start').html('<span class="badge badge-warning">Date is not been set</span>');

                    } else {

                        var one_time_cutoff = data.format_otcp;
                        $('#date_of_start').html('<strong>'+ one_time_cutoff +'</strong>' + '<br/> <span>(One Time Payment)</span>');

                    }
                    
                }
                
                if (validate_date_of_end_loan == null) {

                    $('#date_of_end_loan').html('<span class="badge badge-warning">Date is not been set</span>');

                } else {

                    var date_of_end_loan = new Date(data.date_end_loan);
                    const format_date_of_end_loan = moment(date_of_end_loan).format('MMMM DD, YYYY');
                    $('#date_of_end_loan').html('<strong>' + format_date_of_end_loan + '</strong>');

                }

                $('#reference_no').text(data.reference_no);
                $('#client_name').text(data.client_name);
                $('#address').text(data.address);
                $('#contact_no').text(data.contact_no);
                $('#type_of_loan').text(data.type_of_loan);
                $('#term').text(data.term);
                $('#loan_amount').text(data.loan_amount);
                $('#interests').text(data.interests);

                if (data.status == 0) {

                    var status = '<span class="badge badge-danger">Pending</span>';

                    $('#status').html(status);

                    $('#approved_loan').attr('disabled', false);
                    $('#decline_loan').attr('disabled', false);
                    $('#approved_loan').data('id', data.client_id);
                    $('#decline_loan').data('id', data.client_id);

                } else

                if (data.status == 1) {

                    var status = '<span class="badge badge-info">On Going</span>';

                    $('#status').html(status);

                    $('#approved_loan').attr('disabled', true);
                    $('#decline_loan').attr('disabled', true);

                } else if (data.status == 2) {

                    var status = '<span class="badge badge-danger">Declined</span>';

                    $('#status').html(status);

                    $('#approved_loan').attr('disabled', false);
                    $('#decline_loan').attr('disabled', true);

                } else {

                    var status = '<span class="badge badge-danger">End Loan</span>';

                    $('#status').html(status);

                    $('#approved_loan').attr('disabled', true);
                    $('#decline_loan').attr('disabled', true);

                }

                var data = data.requirements.split(',');

                let lists = "";

                data.forEach(listsRequirements);

                document.getElementById("requirements").innerHTML = lists;

                function listsRequirements(value) {

                    lists += "- " + value + "<br>"

                }

            },

        });

    });

    $(document).on('click', '#approved_loan', function() {

        var disable_button = $(this).data('id');

        var schedule_date_of_release = $('#schedule_date_of_release').val();

        var get_url = 'client/approve-loan/' + disable_button;

        Swal.fire({
            text: 'Do you want to approved this loan application?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            denyButtonText: `Cancel`,
        }).then((result) => {

            if (result.isConfirmed) {

                if (schedule_date_of_release == 0) {

                    Swal.fire({
                        text: 'You must set date of release first',
                        icon: 'warning',
                        confirmButtonText: 'Close'
                    })

                } else {

                    $.ajax({

                        data: {
                            id: disable_button,
                            schedule_date_of_release: schedule_date_of_release,
                        },
                        method: 'GET',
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

                }

            }

        });

    });

    $(document).on('click', '#set_schedule', function(e) {

        e.preventDefault();

        $('#schedule_date_of_release').prop('hidden', false);

    });

    $(document).on('click', '#view-payment-details', function(e) {

        alert('data');

    });

    $(document).on('click', '#decline_loan', function(e) {

        e.preventDefault();

        var decline = $(this).data('id');

        var get_url = 'client/decline-loan/' + decline;

        Swal.fire({
            text: 'Do you want to decline this loan application?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Decline',
            denyButtonText: `Cancel`,
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    data: {
                        id: decline,
                    },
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

            }

        });

    });

});