$(function() {

    $(document).ready(function() {

        feather.replace();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    });

    $(document).ready(function() {

        var get_url = "payments/show/select-payment";

        $("#client_reference_no").autocomplete({

            source: function(request, scope) {

                $.ajax({

                    url: get_url,
                    type: 'GET',
                    dataType: "json",
                    data: {
                        search: request.term,
                        "_token": "{{ csrf_token() }}",
                    },

                    success: function(prepare) {

                        scope($.map(prepare, function(response) {

                            return {

                                reference_no: response.reference_no,
                                client_id: response.client_id,
                                client_name: response.client_name,
                                loan_type: response.loan_type,
                                loan_amount: response.loan_amount,
                                terms: response.terms,
                                date_of_released: response.date_of_released,
                                date_of_maturity: response.date_of_maturity,

                                first_cutoff_payment: response.first_cutoff_payment,
                                second_cutoff_payment: response.second_cutoff_payment,
                                per_cutoff_payment: response.per_cutoff_payment,
                                format_fcp: response.format_fcp,
                                format_scp: response.format_scp,

                                weekly_cutoff_payment: response.weekly_cutoff_payment,
                                per_weekly_cutoff_payment: response.per_weekly_cutoff_payment,
                                format_wd: response.format_wd,

                                monthly_cutoff_payment: response.monthly_cutoff_payment,
                                per_monthly_cutoff_payment: response.per_monthly_cutoff_payment,
                                format_mcp: response.format_mcp,

                                one_time_cutoff_payment: response.one_time_cutoff_payment,
                                per_one_time_cutoff_payment: response.per_one_time_cutoff_payment,
                                format_otcp: response.format_otcp,

                                total_payments: response.total_payments,
                                total_payable_amount: response.total_payable_amount,
                                penalty: response.penalty,
                                interest: response.interest,
                                interest_percentage: response.interest_percentage,

                            };

                        }));

                        $(".ui-menu-item").attr('id', 'refNoList');

                    },

                });

            },

            select: function(event, ui) {

                event.preventDefault();

                var date_of_payment = $('#date_of_payment').val();

                $('#form_payment').attr('hidden', false);

                loan_reference_no = ui.item.reference_no;
                client_name = ui.item.client_name;
                client_id = ui.item.client_id;
                loan_type = ui.item.loan_type;
                loan_amount = ui.item.loan_amount;
                terms = ui.item.terms;
                date_of_released = ui.item.date_of_released;
                date_of_maturity = ui.item.date_of_maturity;

                first_cutoff_payment = ui.item.first_cutoff_payment;
                second_cutoff_payment = ui.item.second_cutoff_payment;
                per_cutoff_payment = ui.item.per_cutoff_payment;
                format_fcp = ui.item.format_fcp;
                format_scp = ui.item.format_scp;

                weekly_cutoff_payment = ui.item.weekly_cutoff_payment;
                per_weekly_cutoff_payment = ui.item.per_weekly_cutoff_payment;
                format_wd = ui.item.format_wd;

                monthly_cutoff_payment = ui.item.monthly_cutoff_payment;
                per_monthly_cutoff_payment = ui.item.per_monthly_cutoff_payment;
                format_mcp = ui.item.format_mcp;

                one_time_cutoff_payment = ui.item.one_time_cutoff_payment;
                per_one_time_cutoff_payment = ui.item.per_one_time_cutoff_payment;
                format_otcp = ui.item.format_otcp;

                total_payments = parseFloat(ui.item.total_payments).toFixed(2);
                total_balance = parseFloat(ui.item.total_payable_amount).toFixed(2);
                interest = ui.item.interest;
                interest_percentage = ui.item.interest_percentage;

                $('#client_reference_no').val(loan_reference_no);
                $('#for_client_name').text(client_name);
                $('#for_loan_type').text(loan_type);
                $('#for_loan_amount').text('₱ ' + loan_amount);
                $('#for_terms').text(terms);
                $('#for_date_released').text(date_of_released);
                $('#for_date_end_loan').text(date_of_maturity);

                $('#for_total_payments').text(parseFloat(total_payments).toFixed(2));
                $('#for_total_balance').text('₱ ' + total_balance);

                $('#for_oneTimeTotalPayments').text(parseFloat(total_payments).toFixed(2));
                $('#for_oneTimeTotalBalance').text('₱ ' + total_balance);
                $('#for_interest').text('₱ ' + interest);
                $('#for_interest_percentage').text(interest_percentage + ' Interest');

                if (first_cutoff_payment != null || second_cutoff_payment != null) {

                    const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                    const date_now = new Date(date_of_payment);
                    const due_fcp = new Date(first_cutoff_payment);
                    const due_scp = new Date(second_cutoff_payment);

                    $('#option1_Payment').attr('hidden', false);
                    $('#option2_OneTime').attr('hidden', true);

                    $('#one_time_payment_method').attr('hidden', true);

                    $('#for_due_date').html("Every CutOff Payment");
                    $('#row_first_cutoff').attr('hidden', false);
                    $('#row_second_cutoff').attr('hidden', false);
                    $('#row_every_cutoff_payment').attr('hidden', false);
                    $('#for_first_cutoff').text(format_fcp);
                    $('#for_second_cutoff').text(format_scp);
                    $('#for_cutoff_payment').text('₱ ' + per_cutoff_payment);

                    $('#row_weekly_cutoff_payment').attr('hidden', true);
                    $('#row_weekly_cutoff').attr('hidden', true);
                    $('#row_monthly_cutoff_payment').attr('hidden', true);
                    $('#row_monthly_cutoff').attr('hidden', true);
                    $('#row_one_time_cutoff_payment').attr('hidden', true);
                    $('#row_one_time_cutoff').attr('hidden', true);

                    if (date_now > due_fcp) {

                        const calculateFCP = Math.round(Math.abs((date_now - due_fcp) / days));
                        var total_penalty_fcp = parseFloat(calculateFCP * ui.item.penalty).toFixed(2);

                        if (due_fcp > date_now) {

                            $('#for_days_penalty').text("0");
                            $('#for_penalty_amount').text("0.00");
                            $('#penalty_amount').val("0.00");

                        } else if (due_fcp >= date_now) {

                            $('#for_days_penalty').text("0");
                            $('#for_penalty_amount').text("0.00");
                            $('#penalty_amount').val("0.00");

                        } else {

                            $('#for_days_penalty').text(calculateFCP + ' day(s) of penalty');
                            $('#for_penalty_amount').text('₱ ' + total_penalty_fcp);
                            $('#penalty_amount').val(total_penalty_fcp);
                            $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_fcp)).toFixed(2));

                        }

                    } else if (date_now >= due_scp || date_now <= due_scp) {

                        const calculateSCP = Math.round(Math.abs((date_now - due_scp) / days));
                        var total_penalty_scp = parseFloat(calculateSCP * ui.item.penalty).toFixed(2);

                        if (due_scp > date_now) {

                            $('#for_days_penalty').text("0");
                            $('#for_penalty_amount').text("0.00");
                            $('#penalty_amount').val("0.00");

                        } else if (due_scp >= date_now) {

                            $('#for_days_penalty').text("0");
                            $('#for_penalty_amount').text("0.00");
                            $('#penalty_amount').val("0.00");

                        } else {

                            $('#for_days_penalty').text(calculateSCP + ' day(s) of penalty');
                            $('#for_penalty_amount').text('₱ ' + total_penalty_scp);
                            $('#penalty_amount').val(total_penalty_scp);
                            $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_scp)).toFixed(2));

                        }

                    }

                } else if (weekly_cutoff_payment != null) {

                    const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                    const date_now = new Date(date_of_payment);
                    const due_wcp = new Date(weekly_cutoff_payment);
                    const calculateWCP = Math.round(Math.abs((date_now - due_wcp) / days));
                    var total_penalty_wcp = parseFloat(calculateWCP * ui.item.penalty).toFixed(2);

                    $('#option1_Payment').attr('hidden', false);
                    $('#option2_OneTime').attr('hidden', true);

                    $('#one_time_payment_method').attr('hidden', true);

                    $('#for_due_date').html("Weekly CutOff Payment");
                    $('#row_weekly_cutoff_payment').attr('hidden', false);
                    $('#for_weekly_cutoff_payment').text(per_weekly_cutoff_payment);
                    $('#row_weekly_cutoff').attr('hidden', false);
                    $('#for_weekly_cutoff').text(format_wd);

                    $('#row_every_cutoff_payment').attr('hidden', true);
                    $('#row_first_cutoff').attr('hidden', true);
                    $('#row_second_cutoff').attr('hidden', true);
                    $('#row_monthly_cutoff_payment').attr('hidden', true);
                    $('#row_monthly_cutoff').attr('hidden', true);
                    $('#row_one_time_cutoff_payment').attr('hidden', true);
                    $('#row_one_time_cutoff').attr('hidden', true);

                    if (due_wcp > date_now || date_now <= due_wcp) {

                        $('#for_days_penalty').text("0");
                        $('#for_penalty_amount').text("0.00");
                        $('#penalty_amount').val("0.00");

                    } else if (due_wcp >= date_now) {

                        $('#for_days_penalty').text("0");
                        $('#for_penalty_amount').text("0.00");
                        $('#penalty_amount').val("0.00");

                    } else {

                        $('#for_days_penalty').text(calculateWCP + ' day(s) of penalty');
                        $('#for_penalty_amount').text('₱ ' + total_penalty_wcp);
                        $('#penalty_amount').val(total_penalty_wcp);
                        $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_wcp)).toFixed(2));

                    }

                } else if (monthly_cutoff_payment != null) {

                    const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                    const date_now = new Date(date_of_payment);
                    const due_mcp = new Date(monthly_cutoff_payment);
                    const calculateMCP = Math.round(Math.abs((date_now - due_mcp) / days));
                    var total_penalty_mcp = parseFloat(calculateMCP * ui.item.penalty).toFixed(2);

                    $('#option1_Payment').attr('hidden', false);
                    $('#option2_OneTime').attr('hidden', true);

                    $('#one_time_payment_method').attr('hidden', true);

                    $('#for_due_date').html("Monthly CutOff Payment");
                    $('#row_monthly_cutoff_payment').attr('hidden', false);
                    $('#for_monthly_cutoff_payment').text(per_monthly_cutoff_payment);
                    $('#row_monthly_cutoff').attr('hidden', false);
                    $('#for_monthly_cutoff').text(format_mcp);

                    $('#row_every_cutoff_payment').attr('hidden', true);
                    $('#row_first_cutoff').attr('hidden', true);
                    $('#row_second_cutoff').attr('hidden', true);
                    $('#row_weekly_cutoff_payment').attr('hidden', true);
                    $('#row_weekly_cutoff').attr('hidden', true);
                    $('#row_one_time_cutoff_payment').attr('hidden', true);
                    $('#row_one_time_cutoff').attr('hidden', true);

                    if (due_mcp > date_now || date_now <= due_mcp) {

                        $('#for_days_penalty').text("0");
                        $('#for_penalty_amount').text("0.00");
                        $('#penalty_amount').val("0.00");

                    } else if (due_mcp >= date_now) {

                        $('#for_days_penalty').text("0");
                        $('#for_penalty_amount').text("0.00");
                        $('#penalty_amount').val("0.00");

                    } else {

                        $('#for_days_penalty').text(calculateMCP + ' day(s) of penalty');
                        $('#for_penalty_amount').text('₱ ' + total_penalty_mcp);
                        $('#penalty_amount').val(total_penalty_mcp);
                        $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_mcp)).toFixed(2));

                    }

                } else if (one_time_cutoff_payment != null) {

                    const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                    const date_now = new Date(date_of_payment);
                    const due_otcp = new Date(date_of_maturity);
                    const calculateOTCP = Math.round(Math.abs((date_now - due_otcp) / days));
                    var total_penalty_otcp = parseFloat(calculateOTCP * ui.item.penalty).toFixed(2);

                    $('#option1_Payment').attr('hidden', true);
                    $('#option2_OneTime').attr('hidden', false);

                    $('#payment_method').attr('hidden', true);

                    $('#for_due_date').html("One Time CutOff Payment");
                    $('#row_one_time_cutoff_payment').attr('hidden', false);
                    $('#for_one_time_cutoff_payment').text(per_one_time_cutoff_payment);
                    $('#row_one_time_cutoff').attr('hidden', false);
                    $('#for_one_time_cutoff').text(format_otcp);


                    $('#row_every_cutoff_payment').attr('hidden', true);
                    $('#row_first_cutoff').attr('hidden', true);
                    $('#row_second_cutoff').attr('hidden', true);
                    $('#row_weekly_cutoff_payment').attr('hidden', true);
                    $('#row_weekly_cutoff').attr('hidden', true);
                    $('#row_monthly_cutoff').attr('hidden', true);

                    if (due_otcp > date_now || date_now <= due_otcp) {

                        $('#for_oneTimeDaysPenalty').text("0");
                        $('#for_oneTimeTotalPenalty').text("0.00");
                        $('#penalty_amount').val("0.00");

                    } else if (due_otcp >= date_now) {

                        $('#for_oneTimeDaysPenalty').text("0");
                        $('#for_oneTimeTotalPenalty').text("0.00");
                        $('#penalty_amount').val("0.00");

                    } else {

                        $('#for_oneTimeDaysPenalty').text(calculateOTCP + ' day(s) of penalty');
                        $('#for_oneTimeTotalPenalty').text('₱ ' + total_penalty_otcp);
                        $('#penalty_amount').val(total_penalty_otcp);
                        $('#for_oneTimeTotalBalance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_otcp)).toFixed(2));

                    }

                }

                $('#date_of_payment').change(function() {

                    var date_of_payment = $('#date_of_payment').val();

                    if (first_cutoff_payment != null || second_cutoff_payment != null) {

                        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                        const date_now = new Date(date_of_payment);
                        const due_fcp = new Date(first_cutoff_payment);
                        const due_scp = new Date(second_cutoff_payment);

                        $('#option1_Payment').attr('hidden', false);
                        $('#option2_OneTime').attr('hidden', true);

                        $('#one_time_payment_method').attr('hidden', true);

                        $('#for_due_date').html("Every CutOff");
                        $('#row_first_cutoff').attr('hidden', false);
                        $('#row_second_cutoff').attr('hidden', false);
                        $('#row_every_cutoff_payment').attr('hidden', false);
                        $('#for_first_cutoff').text(format_fcp);
                        $('#for_second_cutoff').text(format_scp);
                        $('#for_cutoff_payment').text('₱ ' + per_cutoff_payment);

                        $('#row_weekly_cutoff_payment').attr('hidden', true);
                        $('#row_weekly_cutoff').attr('hidden', true);
                        $('#row_monthly_cutoff_payment').attr('hidden', true);
                        $('#row_monthly_cutoff').attr('hidden', true);

                        if (date_now > due_fcp) {

                            const calculateFCP = Math.round(Math.abs((date_now - due_fcp) / days));
                            var total_penalty_fcp = parseFloat(calculateFCP * ui.item.penalty).toFixed(2);

                            if (due_fcp > date_now) {

                                $('#for_days_penalty').text("0");
                                $('#for_penalty_amount').text("0.00");
                                $('#for_total_balance').text('₱ ' + total_balance);
                                $('#penalty_amount').val("0.00");

                            } else if (due_fcp >= date_now) {

                                $('#for_days_penalty').text("0");
                                $('#for_penalty_amount').text("0.00");
                                $('#for_total_balance').text('₱ ' + total_balance);
                                $('#penalty_amount').val("0.00");

                            } else {

                                $('#for_days_penalty').text(calculateFCP + ' day(s) of penalty');
                                $('#for_penalty_amount').text('₱ ' + total_penalty_fcp);
                                $('#penalty_amount').val(total_penalty_fcp);
                                $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_fcp)).toFixed(2));

                            }

                        } else if (date_now >= due_scp || date_now <= due_scp) {

                            const calculateSCP = Math.round(Math.abs((date_now - due_scp) / days));
                            var total_penalty_scp = parseFloat(calculateSCP * ui.item.penalty).toFixed(2);

                            if (due_scp > date_now) {

                                $('#for_days_penalty').text("0");
                                $('#for_penalty_amount').text("0.00");
                                $('#for_total_balance').text('₱ ' + total_balance);
                                $('#penalty_amount').val("0.00");

                            } else if (due_scp >= date_now) {

                                $('#for_days_penalty').text("0");
                                $('#for_penalty_amount').text("0.00");
                                $('#for_total_balance').text('₱ ' + total_balance);
                                $('#penalty_amount').val("0.00");

                            } else {

                                $('#for_days_penalty').text(calculateSCP + ' day(s) of penalty');
                                $('#for_penalty_amount').text('₱ ' + total_penalty_scp);
                                $('#penalty_amount').val(total_penalty_scp);
                                $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_scp)).toFixed(2));

                            }

                        }

                    } else if (weekly_cutoff_payment != null) {

                        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                        const date_now = new Date(date_of_payment);
                        const due_wcp = new Date(weekly_cutoff_payment);
                        const calculateWCP = Math.round(Math.abs((date_now - due_wcp) / days));
                        var total_penalty_wcp = parseFloat(calculateWCP * ui.item.penalty).toFixed(2);

                        $('#option1_Payment').attr('hidden', false);
                        $('#option2_OneTime').attr('hidden', true);

                        $('#one_time_payment_method').attr('hidden', true);

                        $('#for_due_date').html("Weekly CutOff");
                        $('#row_weekly_cutoff_payment').attr('hidden', false);
                        $('#for_weekly_cutoff_payment').text(per_weekly_cutoff_payment);
                        $('#row_weekly_cutoff').attr('hidden', false);
                        $('#for_weekly_cutoff').text(format_wd);

                        $('#row_every_cutoff_payment').attr('hidden', true);
                        $('#row_first_cutoff').attr('hidden', true);
                        $('#row_second_cutoff').attr('hidden', true);
                        $('#row_monthly_cutoff_payment').attr('hidden', true);
                        $('#row_monthly_cutoff').attr('hidden', true);

                        if (due_wcp > date_now || date_now <= due_wcp) {

                            $('#for_days_penalty').text("0");
                            $('#for_penalty_amount').text("0.00");
                            $('#for_total_balance').text('₱ ' + total_balance);
                            $('#penalty_amount').val("0.00");

                        } else if (due_wcp >= date_now) {

                            $('#for_days_penalty').text("0");
                            $('#for_penalty_amount').text("0.00");
                            $('#for_total_balance').text('₱ ' + total_balance);
                            $('#penalty_amount').val("0.00");

                        } else {

                            $('#for_days_penalty').text(calculateWCP + ' day(s) of penalty');
                            $('#for_penalty_amount').text('₱ ' + total_penalty_wcp);
                            $('#penalty_amount').val(total_penalty_wcp);
                            $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_wcp)).toFixed(2));

                        }

                    } else if (monthly_cutoff_payment != null) {

                        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                        const date_now = new Date(date_of_payment);
                        const due_mcp = new Date(monthly_cutoff_payment);
                        const calculateMCP = Math.round(Math.abs((date_now - due_mcp) / days));
                        var total_penalty_mcp = parseFloat(calculateMCP * ui.item.penalty).toFixed(2);

                        $('#option1_Payment').attr('hidden', false);
                        $('#option2_OneTime').attr('hidden', true);

                        $('#one_time_payment_method').attr('hidden', true);

                        $('#for_due_date').html("Monthly CutOff");
                        $('#row_monthly_cutoff_payment').attr('hidden', false);
                        $('#for_monthly_cutoff_payment').text(per_monthly_cutoff_payment);
                        $('#row_monthly_cutoff').attr('hidden', false);
                        $('#for_monthly_cutoff').text(format_mcp);

                        $('#row_every_cutoff_payment').attr('hidden', true);
                        $('#row_first_cutoff').attr('hidden', true);
                        $('#row_second_cutoff').attr('hidden', true);
                        $('#row_weekly_cutoff_payment').attr('hidden', true);
                        $('#row_weekly_cutoff').attr('hidden', true);


                        if (due_mcp > date_now || date_now <= due_mcp) {

                            $('#for_days_penalty').text("0");
                            $('#for_penalty_amount').text("0.00");
                            $('#for_total_balance').text('₱ ' + total_balance);
                            $('#penalty_amount').val("0.00");

                        } else if (due_mcp >= date_now) {

                            $('#for_days_penalty').text("0");
                            $('#for_penalty_amount').text("0.00");
                            $('#for_total_balance').text('₱ ' + total_balance);
                            $('#penalty_amount').val("0.00");

                        } else {

                            $('#for_days_penalty').text(calculateMCP + ' day(s) of penalty');
                            $('#for_penalty_amount').text('₱ ' + total_penalty_mcp);
                            $('#penalty_amount').val(total_penalty_mcp);
                            $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_mcp)).toFixed(2));

                        }

                    } else if (one_time_cutoff_payment != null) {

                        const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                        const date_now = new Date(date_of_payment);
                        const due_otcp = new Date(date_of_maturity);
                        const calculateOTCP = Math.round(Math.abs((date_now - due_otcp) / days));
                        var total_penalty_otcp = parseFloat(calculateOTCP * ui.item.penalty).toFixed(2);
                        var total_penalty_renew = parseFloat(parseFloat(loan_amount) + parseFloat(total_penalty_otcp)).toFixed(2);

                        $('#for_due_date').html("One Time CutOff Payment");
                        $('#row_one_time_cutoff_payment').attr('hidden', false);
                        $('#for_one_time_cutoff_payment').text(per_one_time_cutoff_payment);
                        $('#row_one_time_cutoff').attr('hidden', false);
                        $('#for_one_time_cutoff').text(format_otcp);

                        $('#option1_Payment').attr('hidden', true);
                        $('#option2_OneTime').attr('hidden', false);

                        $('#row_every_cutoff_payment').attr('hidden', true);
                        $('#row_first_cutoff').attr('hidden', true);
                        $('#row_second_cutoff').attr('hidden', true);
                        $('#row_weekly_cutoff_payment').attr('hidden', true);
                        $('#row_weekly_cutoff').attr('hidden', true);
                        $('#row_monthly_cutoff').attr('hidden', true);


                        if ($("#oneTimePenalty").prop("checked")) {
    
                            if (due_otcp > date_now || date_now <= due_otcp) {

                                $('#for_oneTimeDaysPenalty').text("0");
                                $('#for_oneTimeTotalPenalty').text("0.00");
                                $('#penalty_amount').val("0.00");
        
                            } else if (due_otcp >= date_now) {
        
                                $('#for_oneTimeDaysPenalty').text("0");
                                $('#for_oneTimeTotalPenalty').text("0.00");
                                $('#penalty_amount').val("0.00");
        
                            } else {
        
                                $('#for_oneTimeDaysPenalty').text(calculateOTCP + ' day(s) of penalty');
                                $('#for_oneTimeTotalPenalty').text('₱ ' + total_penalty_otcp);
                                $('#penalty_amount').val(total_penalty_otcp);
                                $('#for_oneTimeTotalBalance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_otcp)).toFixed(2));
                                // $('#for_total_balance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_otcp)).toFixed(2));
        
                            }
    
                        } else if ($("#oneTimeRenewable").prop("checked")) {

                            if (due_otcp > date_now || date_now <= due_otcp) {
    
                                $('#for_oneTimeDaysPenalty').text("0");
                                $('#for_oneTimeTotalPenalty').text("0.00");
                                $('#penalty_amount').val("0.00");
        
                            } else if (due_otcp >= date_now) {
        
                                $('#for_oneTimeDaysPenalty').text("0");
                                $('#for_oneTimeTotalPenalty').text("0.00");
                                $('#penalty_amount').val("0.00");
        
                            } else {
        
                                $('#for_oneTimeDaysPenalty').text(calculateOTCP + ' day(s) of penalty');
                                $('#for_oneTimeTotalPenalty').text('₱ ' + total_penalty_otcp);
                                $('#penalty_amount').val(parseFloat(parseFloat(total_penalty_renew) + parseFloat(interest)).toFixed(2));
                                $('#for_oneTimeTotalBalance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_otcp) + parseFloat(interest)).toFixed(2));
        
                            }
    
                        }

                    }

                });

                $("input[name=checkPayment]").change(function() {

                    if ($("#chkAdvancePay").prop("checked")) {

                        $('#payment_method').attr('hidden', false);
                        $('#one_time_payment_method').attr('hidden', true);
                        $('#date_payment').attr('hidden', false);

                    } else if ($("#chkOneTime").prop("checked")) {

                        $('#payment_method').attr('hidden', true);
                        $('#one_time_payment_method').attr('hidden', false);
                        $('#date_payment').attr('hidden', false);

                    }

                });

                $("input[name=oneTimeMethod]").change(function() {

                    var date_of_payment = $('#date_of_payment').val();

                    const days = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                    const date_now = new Date(date_of_payment);
                    const due_otcp = new Date(date_of_maturity);
                    const calculateOTCP = Math.round(Math.abs((date_now - due_otcp) / days));
                    var total_penalty_otcp = parseFloat(calculateOTCP * ui.item.penalty).toFixed(2);
                    var total_penalty_renew = parseFloat(parseFloat(loan_amount) + parseFloat(total_penalty_otcp)).toFixed(2);

                    if ($("#oneTimePenalty").prop("checked")) {

                        if (due_otcp > date_now || date_now <= due_otcp) {

                            $('#for_oneTimeDaysPenalty').text("0");
                            $('#for_oneTimeTotalPenalty').text("0.00");
                            $('#penalty_amount').val("0.00");
    
                        } else if (due_otcp >= date_now) {
    
                            $('#for_oneTimeDaysPenalty').text("0");
                            $('#for_oneTimeTotalPenalty').text("0.00");
                            $('#penalty_amount').val("0.00");
    
                        } else {
    
                            $('#for_oneTimeDaysPenalty').text(calculateOTCP + ' day(s) of penalty');
                            $('#for_oneTimeTotalPenalty').text('₱ ' + total_penalty_otcp); 
                            $('#penalty_amount').val(total_penalty_otcp);
                            $('#for_oneTimeTotalBalance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_otcp)).toFixed(2));
    
                        }

                    } else if ($("#oneTimeRenewable").prop("checked")) {

                        if (due_otcp > date_now || date_now <= due_otcp) {

                            $('#for_oneTimeDaysPenalty').text("0");
                            $('#for_oneTimeTotalPenalty').text("0.00");
                            $('#penalty_amount').val("0.00");
    
                        } else if (due_otcp >= date_now) {
    
                            $('#for_oneTimeDaysPenalty').text("0");
                            $('#for_oneTimeTotalPenalty').text("0.00");
                            $('#penalty_amount').val("0.00");
    
                        } else {
    
                            $('#for_oneTimeDaysPenalty').text(calculateOTCP + ' day(s) of penalty');
                            $('#for_oneTimeTotalPenalty').text('₱ ' + total_penalty_otcp);
                            $('#penalty_amount').val(parseFloat(parseFloat(total_penalty_renew) + parseFloat(interest)).toFixed(2));
                            $('#for_oneTimeTotalBalance').text('₱ ' + parseFloat(parseFloat(total_balance) + parseFloat(total_penalty_otcp) + parseFloat(interest)).toFixed(2));
    
                        }

                    }

                });

                $('#payment_amount').on('keyup', function() {

                    $('#btn_submit').prop('disabled', false);

                    if ($('#payment_amount').val() == '') {

                        $('#btn_submit').prop('disabled', true);

                    }

                });

                $('#payment_amount').on('blur', function() {

                    var amount = $('#payment_amount').val().replace(/^\s+|\s+$/g, '');

                    if (($('#payment_amount').val() != '') && (!amount.match(/^$/))) {

                        $('#payment_amount').val(parseFloat(amount).toFixed(2));

                    }

                });

                $('#btn_submit').click(function() {

                    Swal.fire({
                        text: 'Do you want to proceed this payment?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Submit',
                        denyButtonText: `Cancel`,
                    }).then((result) => {

                        if (result.isConfirmed) {

                            var get_url = 'payment/store';
                            var loan_id = loan_reference_no;
                            var client_loan_id = client_id;
                            var date_of_payment = $('#date_of_payment').val();
                            var payment_amount = $('#payment_amount').val();
                            var invoice_no = $('#invoice_no').val();
                            var penalty_amount = $('#penalty_amount').val();

                            $.ajax({
                                data: {
                                    loan_id: loan_id,
                                    client_loan_id: client_loan_id,
                                    date_of_payment: date_of_payment,
                                    payment_amount: payment_amount,
                                    invoice_no: invoice_no,
                                    penalty_amount: penalty_amount,
                                },
                                url: get_url,
                                method: 'POST',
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

                    });

                });

                return false;

            },

            focus: function(event, ui) {

                event.preventDefault();

            },

            dataType: "json",
            cache: false

        }).data("ui-autocomplete")._renderItem = function(ul, item) {

            return $("<li>").append("<a>" + item.reference_no + "</a>").appendTo(ul);

        };

    });


    $('#payment_method').attr('hidden', true);
    $('#one_time_payment_method').attr('hidden', true);
    $('#date_payment').attr('hidden', true);

    $('#option1_Payment').attr('hidden', true);
    $('#option2_OneTime').attr('hidden', true);

    $('#oneTimePenalty').prop('checked', true);

    $('#mode_of_payment').attr('hidden', true);
    $('#row_every_cutoff_payment').attr('hidden', true);
    $('#row_first_cutoff').attr('hidden', true);
    $('#row_second_cutoff').attr('hidden', true);
    $('#row_weekly_cutoff_payment').attr('hidden', true);
    $('#row_weekly_cutoff').attr('hidden', true);
    $('#row_monthly_cutoff_payment').attr('hidden', true);
    $('#row_monthly_cutoff').attr('hidden', true);
    $('#row_one_time_cutoff_payment').attr('hidden', true);
    $('#row_one_time_cutoff').attr('hidden', true);

    $('#closeModeOfPayment').click(function() {

        $('#mode_of_payment').attr('hidden', true);
        $('#form_payment').attr('hidden', true);
        $('#date_payment').attr('hidden', true);

        $("#client_reference_no").val("");

        $('#row_first_cutoff').attr('hidden', true);
        $('#row_second_cutoff').attr('hidden', true);

        $("#chkAdvancePay").prop("checked", false);
        $("#chkOneTime").prop("checked", false);

        $('#payment_method').attr('hidden', true);
        $('#date_payment').attr('hidden', true);

    });

    $('#openModeOfPayment').click(function() {

        $('#mode_of_payment').attr('hidden', false);
        $('#form_payment').attr('hidden', true);
        $("#chkAdvancePay").prop("checked", false);
        $("#chkOneTime").prop("checked", false);

        $('#payment_method').attr('hidden', true);

        $('#oneTimePenalty').prop('checked', true);

    });

    $('#edit_payment_amount').on('blur', function() {

        var edit_amount = $('#edit_payment_amount').val().replace(/^\s+|\s+$/g, '');

        if (($('#edit_payment_amount').val() != '') && (!edit_amount.match(/^$/))) {

            $('#edit_payment_amount').val(parseFloat(edit_amount).toFixed(2));

        }

    });

    $(document).on('click', '#edit_payment', function() {

        var reference_no = $(this).data('reference-no');
        var client_id = $(this).data('client-id');

        var get_url = 'payments/edit-payment';

        $.ajax({
            data: {
                reference_no: reference_no,
                client_id: client_id
            },
            method: 'POST',
            url: get_url,
            dataType: 'json',
            success: function(data) {
                $('#reference_id').val(data.reference_no);
                $('#reference_no').text(data.reference_no);
                $('#client_name').text(data.client_name);
                $('#loan_amount').text('₱ ' + data.loan_amount);
                $('#total_payment_amount').text('₱ ' + data.total_payments);
                $('#total_balance').text('₱ ' + data.total_payable_amount);
                $('#edit_date_of_payment').val(data.date_of_payment);

            },
        });

    });

    $('#edit-payment-details').validate({

        errorPlacement: function(error, element) {

            element.after(error);

        },

        rules: {

            edit_payment_amount: {

                required: true

            },

            edit_date_of_payment: {

                required: true

            },

        },

        message: {

            edit_payment_amount: {

                required: 'Field is Required',

            },

            edit_date_of_payment: {

                required: 'Field is Required',

            },

        },

        submitHandler: function() {

            Swal.fire({
                icon: 'question',
                text: 'Do you want to update this payment details?',
                showCancelButton: true,
                confirmButtonText: `Update`,
                denyButtonText: `Cancel`,
            }).then((result) => {

                if (result.isConfirmed) {

                    var get_url = 'payments/update-payment';

                    $.ajax({
                        data: $('#edit-payment-details').serialize(),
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

    })

});