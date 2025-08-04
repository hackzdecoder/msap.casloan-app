$(function(){

    $(document).ready(function() {

        feather.replace();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    });

    function numeric_separator(num) {

        var digit = num.toString().split(".");

        digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        return digit.join(".");

    }

    $('#form-payment').attr('hidden', true);
    $('#btn_submit').attr('hidden', true);
    $('#btn_cancel').attr('hidden', true);

    function paymentDetails(){

        var principal = $('#principal').val();
        var remaining_principal = $('#remaining_principal').val();
        var cutoff_no = $('#cutoff_no').val();
        var payment_amount = parseFloat($('#payment_amount').val()).toFixed(2);

        if (isNaN(payment_amount)) {

            var payment_amount = parseFloat(0).toFixed(2);
            
        } else {

            var payment_amount = parseFloat($('#payment_amount').val()).toFixed(2);

        }

        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        const date_now = new Date();
        const due_date = new Date($('#due_date').val());

        if (date_now >= due_date) {

            const days_delayed = Math.round(Math.abs((date_now - due_date) / days));

            var penalty = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * parseFloat(0.01 * days_delayed)).toFixed(2);
            var total_payable = parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2);
            var remaining_balance = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2);

            var txt_days_delayed = days_delayed;
            var txt_penalty = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * parseFloat(0.01 * days_delayed)).toFixed(2));
            var txt_total_payable = numeric_separator(parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2));
            var txt_remaining_balance = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2));
            
            $('#txt_days_delayed').text(txt_days_delayed + ' day(s)');
            $('#txt_penalty').text('₱ ' + txt_penalty);
            $('#txt_total_payable').text('₱ ' + txt_total_payable);
            $('#txt_remaining_balance').text('₱ ' + txt_remaining_balance);

            $('#days_delayed').val(days_delayed);
            $('#penalty').val(penalty);
            $('#total_payable').val(total_payable);
            $('#remaining_balance').val(remaining_balance);

        } else {

            $('#txt_days_delayed').text('0 day(s)');
            $('#txt_penalty').text('₱ ' + parseFloat(0).toFixed(2));
            $('#txt_total_payable').text('₱ ' + parseFloat(0).toFixed(2));
            $('#txt_remaining_balance').text('₱ ' + parseFloat(0).toFixed(2));

            $('#days_delayed').val(0);
            $('#penalty').val(0.00);
            $('#total_payable').val(0.00);
            $('#remaining_balance').val(0.00);

        }

    }

    paymentDetails();

    $('#date_payment').on('change click keyup', function() {

        var principal = $('#principal').val();
        var remaining_principal = $('#remaining_principal').val();
        var cutoff_no = $('#cutoff_no').val();
        var payment_amount = parseFloat($('#payment_amount').val()).toFixed(2);

        if (isNaN(payment_amount)) {

            var payment_amount = parseFloat(0).toFixed(2);
            
        } else {

            var payment_amount = parseFloat($('#payment_amount').val()).toFixed(2);

        }

        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        const date_payment = new Date($(this).val());
        const last_paid = new Date($('#last_paid').val());
        const due_date = new Date($('#due_date').val());

        if (date_payment >= last_paid) {

            if ($('#past_due').prop('checked')) {

                if (date_payment > due_date) {

                    const days_delayed = Math.round(Math.abs((date_payment - due_date) / days));
                    var penalty = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * (0.01 * days_delayed) + parseFloat(remaining_principal * 0.01)).toFixed(2);            

                    var total_payable = parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2);
                    var remaining_balance = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2);

                    var txt_days_delayed = days_delayed;
                    var txt_penalty = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * parseFloat(0.01 * days_delayed) + parseFloat(remaining_principal * 0.01)).toFixed(2));
                    var txt_total_payable = numeric_separator(parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2));
                    var txt_remaining_balance = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2));

                    $('#txt_days_delayed').text(txt_days_delayed + ' day(s)');
                    $('#txt_penalty').text('₱ ' + txt_penalty);
                    $('#txt_total_payable').text('₱ ' + txt_total_payable);
                    $('#txt_remaining_balance').text('₱ ' + txt_remaining_balance);

                    $('#days_delayed').val(days_delayed);
                    $('#penalty').val(penalty);
                    $('#total_payable').val(total_payable);
                    $('#remaining_balance').val(remaining_balance);
                    
                } else {

                    const days_delayed = Math.round(Math.abs((date_payment - last_paid) / days));
                    var penalty = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * (0.01 * days_delayed)).toFixed(2);            

                    var total_payable = parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2);
                    var remaining_balance = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2);

                    var txt_days_delayed = days_delayed;
                    var txt_penalty = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * parseFloat(0.01 * days_delayed)).toFixed(2));
                    var txt_total_payable = numeric_separator(parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2));
                    var txt_remaining_balance = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2));

                    $('#txt_days_delayed').text(txt_days_delayed + ' day(s)');
                    $('#txt_penalty').text('₱ ' + txt_penalty);
                    $('#txt_total_payable').text('₱ ' + txt_total_payable);
                    $('#txt_remaining_balance').text('₱ ' + txt_remaining_balance);

                    $('#days_delayed').val(days_delayed);
                    $('#penalty').val(penalty);
                    $('#total_payable').val(total_payable);
                    $('#remaining_balance').val(remaining_balance);

                }
                
            } else {

                const days_delayed = Math.round(Math.abs((date_payment - last_paid) / days));
                var penalty = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * (0.01 * days_delayed)).toFixed(2);

                var total_payable = parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2);
                var remaining_balance = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2);

                var txt_days_delayed = days_delayed;
                var txt_penalty = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * parseFloat(0.01 * days_delayed)).toFixed(2));
                var txt_total_payable = numeric_separator(parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2));
                var txt_remaining_balance = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2));

                $('#txt_days_delayed').text(txt_days_delayed + ' day(s)');
                $('#txt_penalty').text('₱ ' + txt_penalty);
                $('#txt_total_payable').text('₱ ' + txt_total_payable);
                $('#txt_remaining_balance').text('₱ ' + txt_remaining_balance);

                $('#days_delayed').val(days_delayed);
                $('#penalty').val(penalty);
                $('#total_payable').val(total_payable);
                $('#remaining_balance').val(remaining_balance);

            }

        } else {

            $('#txt_days_delayed').text('0 day(s)');
            $('#txt_penalty').text('₱ ' + parseFloat(0).toFixed(2));
            $('#txt_total_payable').text('₱ ' + parseFloat(0).toFixed(2));
            $('#txt_remaining_balance').text('₱ ' + parseFloat(0).toFixed(2));

            $('#days_delayed').val(0);
            $('#penalty').val(0.00);
            $('#total_payable').val(0.00);
            $('#remaining_balance').val(0.00);

        }

    });

    $('#payment_amount').keyup(function(){

        var principal = $('#principal').val();
        var remaining_principal = $('#remaining_principal').val();
        var payment_amount = parseFloat($(this).val()).toFixed(2);
        var cutoff_no = $('#cutoff_no').val();
        var penalty = $('#penalty').val();

        if (isNaN(payment_amount)) {

            var payment_amount = parseFloat(0).toFixed(2);
            
        } else {

            var payment_amount = parseFloat($(this).val()).toFixed(2);

        }

        var total_payable = parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2);
        var remaining_balance = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2);
        
        var txt_total_payable = numeric_separator(parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2));
        var txt_remaining_balance = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2));
        
        $('#txt_total_payable').text('₱ ' + txt_total_payable);
        $('#txt_remaining_balance').text('₱ ' + txt_remaining_balance);        
        
        $('#total_payable').val(total_payable);
        $('#remaining_balance').val(remaining_balance);

    });

    $('#cutoff_no').on('click keyup', function(){

        var principal = $('#principal').val();
        var remaining_principal = $('#remaining_principal').val();
        var cutoff_no = $('#cutoff_no').val();
        var payment_amount = parseFloat($('#payment_amount').val()).toFixed(2);

        if (isNaN(payment_amount)) {

            var payment_amount = parseFloat(0).toFixed(2);
            
        } else {

            var payment_amount = parseFloat($('#payment_amount').val()).toFixed(2);

        }

        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        const date_payment = new Date($(this).val());
        const last_paid = new Date($('#last_paid').val());
        const due_date = new Date($('#due_date').val());

        if (date_payment >= last_paid) {

            if ($('#past_due').prop('checked')) {

                if (date_payment > due_date) {

                    const days_delayed = Math.round(Math.abs((date_payment - due_date) / days));
                    var penalty = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * (0.01 * days_delayed) + parseFloat(remaining_principal * 0.01)).toFixed(2);

                    var total_payable = parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2);
                    var remaining_balance = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2);

                    var txt_days_delayed = days_delayed;
                    var txt_penalty = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * parseFloat(0.01 * days_delayed) + parseFloat(remaining_principal * 0.01)).toFixed(2));
                    var txt_total_payable = numeric_separator(parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2));
                    var txt_remaining_balance = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - parseFloat(payment_amount)).toFixed(2));

                    $('#txt_days_delayed').text(txt_days_delayed + ' day(s)');
                    $('#txt_penalty').text('₱ ' + txt_penalty);
                    $('#txt_total_payable').text('₱ ' + txt_total_payable);
                    $('#txt_remaining_balance').text('₱ ' + txt_remaining_balance);

                    $('#days_delayed').val(days_delayed);
                    $('#penalty').val(penalty);
                    $('#total_payable').val(total_payable);
                    $('#remaining_balance').val(remaining_balance);
                    
                } else {

                    $('#txt_days_delayed').text('0 day(s)');
                    $('#txt_penalty').text('₱ ' + parseFloat(0).toFixed(2));
                    $('#txt_total_payable').text('₱ ' + parseFloat(0).toFixed(2));
                    $('#txt_remaining_balance').text('₱ ' + parseFloat(0).toFixed(2));

                    $('#days_delayed').val(0);
                    $('#penalty').val(0.00);
                    $('#total_payable').val(0.00);
                    $('#remaining_balance').val(0.00);

                }
                
            } else {

                const days_delayed = Math.round(Math.abs((date_payment - last_paid) / days));
                var penalty = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * (0.01 * days_delayed)).toFixed(2);            

                var total_payable = parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2);
                var remaining_balance = parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - payment_amount).toFixed(2);

                var txt_days_delayed = days_delayed;
                var txt_penalty = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no)) * parseFloat(0.01 * days_delayed)).toFixed(2));
                var txt_total_payable = numeric_separator(parseFloat(parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)).toFixed(2));
                var txt_remaining_balance = numeric_separator(parseFloat((parseFloat(remaining_principal) + parseFloat(principal * cutoff_no) + parseFloat(penalty)) - payment_amount).toFixed(2));

                $('#txt_days_delayed').text(txt_days_delayed + ' day(s)');
                $('#txt_penalty').text('₱ ' + txt_penalty);
                $('#txt_total_payable').text('₱ ' + txt_total_payable);
                $('#txt_remaining_balance').text('₱ ' + txt_remaining_balance);

                $('#days_delayed').val(days_delayed);
                $('#penalty').val(penalty);
                $('#total_payable').val(total_payable);
                $('#remaining_balance').val(remaining_balance);

            }

        } else {

            $('#txt_days_delayed').text('0 day(s)');
            $('#txt_penalty').text('₱ ' + parseFloat(0).toFixed(2));
            $('#txt_total_payable').text('₱ ' + parseFloat(0).toFixed(2));
            $('#txt_remaining_balance').text('₱ ' + parseFloat(0).toFixed(2));

            $('#days_delayed').val(0);
            $('#penalty').val(0.00);
            $('#total_payable').val(0.00);
            $('#remaining_balance').val(0.00);

        }

    });

    $('#btn_add_payment').click(function(){

        $('#form-payment').attr('hidden', false);
        $('#btn_submit').attr('hidden', false);
        $('#btn_cancel').attr('hidden', false);
        $(this).attr('hidden', true);

    });

    $('#btn_cancel').click(function(){

        $('#form-payment').attr('hidden', true);
        $('#btn_submit').attr('hidden', true);
        $('#btn_cancel').attr('hidden', true);
        $('#btn_add_payment').attr('hidden', false);

        $('#txt_days_delayed').text('0 day(s)');
        $('#txt_penalty').text('₱ ' + parseFloat(0).toFixed(2));
        $('#txt_total_payable').text('₱ ' + parseFloat(0).toFixed(2));
        $('#txt_remaining_balance').text('₱ ' + parseFloat(0).toFixed(2));

        $('#days_delayed').val(0);
        $('#penalty').val(0.00);
        $('#total_payable').val(0.00);
        $('#remaining_balance').val(0.00);

    });


    $('#payment-create').validate({

        errorPlacement: function(error, element) {

            element.after(error);

        },

        rules : {
            
            payment_amount : {
                required : true,
            },
            invoice_no : {
                required : true,
            },

        },

        messages : {
            
            total_payable : {
                required : 'Required Field',
            },
            payment_amount : {
                required : 'Required Field',
            },

        },

        submitHandler : function() {

            Swal.fire({
                icon: 'question',
                text: 'Do you want to proceed this payment details?',
                showCancelButton: true,
                confirmButtonText: `Submit`,
                denyButtonText: `Cancel`,
            }).then((result) => {

                if (result.isConfirmed) {

                    var get_url = '../../payments/to-pay';

                    $.ajax({
                        data: $('#payment-create').serialize(),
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

        },

    });

    // $(document).ready(function(){

    //     var client_id = $('#client_id').val();

    //     var get_url = '../../payments/create-payment/' + client_id;

    //     $.ajax({
    //         data: $('#payment-create').serialize(),
    //         method: 'GET',
    //         url: get_url,
    //         dataType: 'json',

    //     });

    // });


});