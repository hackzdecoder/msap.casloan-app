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

    function cutoffPayment(){

        var cutoff_payment = $('#cutoff_payment').val();
        var amount_to_pay = $('#amount_to_pay').val();
        $('#amount_to_pay').val(0);

        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        const date_payment = new Date($('#date_payment').val());
        const due_date = new Date($('#date_due').val());

        if (date_payment >= due_date) {

            const count_days = Math.round(Math.abs((date_payment - due_date) / days));
            var penalty = parseFloat(count_days * (cutoff_payment * 0.01)).toFixed(2);
            var amortization = parseFloat(count_days * (cutoff_payment * 0.01) + parseFloat(cutoff_payment) - parseFloat(amount_to_pay)).toFixed(2);
            var total_pay = parseFloat(parseFloat(cutoff_payment) + parseFloat(penalty)).toFixed(2);

            if (due_date > date_payment) {

                $('#amount_to_pay').val(0);
                $('#days_penalty').val(0);                
                $('#penalty').val(0.00);

            } else {

                $('#days_penalty').val(count_days);
                $('#penalty').val(penalty);
                $('#amortization').val(amortization);
                $('#total_pay').val(total_pay);

            }

        }

    }

    cutoffPayment();

    $('#amount_to_pay').keyup(function(){

        var cutoff_payment = $('#cutoff_payment').val();

        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        const date_payment = new Date($('#date_payment').val());
        const due_date = new Date($('#due_date').val());

        if (date_payment >= due_date) {

            const count_days = Math.round(Math.abs((date_payment - due_date) / days));
            var penalty = parseFloat(count_days * (cutoff_payment * 0.01)).toFixed(2);
            var amortization = parseFloat(count_days * (cutoff_payment * 0.01) + parseFloat(cutoff_payment) - parseFloat($(this).val())).toFixed(2);
            var total_pay = parseFloat(parseFloat(cutoff_payment) + parseFloat(penalty)).toFixed(2);

            if (due_date > date_payment) {

                // $(this).val(null);
                $('#days_penalty').val(0);
                $('#penalty').val(0.00);
                $('#amortization').val(0.00);

            } else {

                $('#days_penalty').val(count_days);
                $('#penalty').val(penalty);
                $('#amortization').val(amortization);
                $('#total_pay').val(total_pay);

            }

        }

    });

    $('#date_payment').on('change keyup click', function(){

        var cutoff_payment = $('#cutoff_payment').val();
        var amount_to_pay = $('#amount_to_pay').val();
        $('#amount_to_pay').val(0);

        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        const date_payment = new Date($('#date_payment').val());
        const due_date = new Date($('#date_due').val());

        if (date_payment >= due_date) {

            const count_days = Math.round(Math.abs((date_payment - due_date) / days));
            var penalty = parseFloat(count_days * (cutoff_payment * 0.01)).toFixed(2);
            var amortization = parseFloat(count_days * (cutoff_payment * 0.01) + parseFloat(cutoff_payment) - parseFloat(amount_to_pay)).toFixed(2);
            var total_pay = parseFloat(parseFloat(cutoff_payment) + parseFloat(penalty)).toFixed(2);

            if (due_date > date_payment) {

                $('#amount_to_pay').val(0);
                $('#days_penalty').val(0);                
                $('#penalty').val(0.00);

            } else {

                $('#days_penalty').val(count_days);
                $('#penalty').val(penalty);
                $('#amortization').val(amortization);
                $('#total_pay').val(total_pay);

            }

        }

    });

    $('#payment-create').validate({

        errorPlacement: function(error, element) {

            element.after(error);

        },

        rules : {
            
            amount_to_pay : {
                required : true,
            },
            invoice_no : {
                required : true,
            },

        },

        messages : {
            
            amount_to_pay : {
                required : 'Required Field',
            },
            invoice_no : {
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