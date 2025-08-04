$(function() {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {

        function optionOneTimePayment() {

            if ($('#oneTimeOpt1').prop('checked')) {

                var select_terms = $('#terms').val();

                var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
                var total_interest = extract_loanAmount * 0.10;
                var result_interest = total_interest.toFixed(2);

                var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
                var result_payableAmount = extract_payableAmount.toFixed(2);

                var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
                var monthToPay = extract_MonthlyPayment / select_terms;
                var result_monthToPay = monthToPay.toFixed(2);

                var total_CutoffPayment = result_monthToPay / 2;
                var result_CutoffPayment = total_CutoffPayment.toFixed(2);

                var total_weeklyPayment = result_monthToPay / 4;
                var result_weeklyPayment = total_weeklyPayment.toFixed(2);

                var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
                var total_amountRelease = extract_amountRelease - result_interest;
                var result_amountRelease = total_amountRelease.toFixed(2);

                $('#totalPayableAmount').val(result_payableAmount);
                $('#totalInterest').val(result_interest);
                $('#interestPercentage').val('10%');
                $('#totalCutOffPayment').val(result_CutoffPayment);
                $('#totalWeeklyPayment').val(result_weeklyPayment);
                $('#totalMonthlyPayment').val(result_monthToPay);

                var oneTimePayment =

                    '<table class="table-bordered col-md-12" id="tableData">' +
                    '<thead>' +
                    '<tr>' +
                    '<th>AMOUNT TO RELEASE</th>' +
                    '<th>TOTAL PAYABLE AMOUNT</th>' +
                    '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                    '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                    '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                    '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                    '<th>(10%) INTEREST (TERMS)</th>' +
                    '</tr>' +
                    '</thead>' +
                    '<tbody class="text-left text-default">' +
                    '<tr>' +
                    '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                    '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                    '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                    '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                    '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                    '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                    '<td>' + result_interest + '</td>' +
                    '</tr>' +
                    '</tbody>' +
                    '</table>';

                $('#loadComputation').html(oneTimePayment);

            } else if ($('#oneTimeOpt2').prop('checked')) {

                var select_terms = $('#terms').val();

                var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
                var total_interest = extract_loanAmount * 0.14;
                var result_interest = total_interest.toFixed(2);

                var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
                var result_payableAmount = extract_payableAmount.toFixed(2);

                var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
                var monthToPay = extract_MonthlyPayment / select_terms;
                var result_monthToPay = monthToPay.toFixed(2);

                var total_CutoffPayment = result_monthToPay / 2;
                var result_CutoffPayment = total_CutoffPayment.toFixed(2);

                var total_weeklyPayment = result_monthToPay / 4;
                var result_weeklyPayment = total_weeklyPayment.toFixed(2);

                var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
                var total_amountRelease = extract_amountRelease - result_interest;
                var result_amountRelease = total_amountRelease.toFixed(2);

                $('#totalPayableAmount').val(result_payableAmount);
                $('#totalInterest').val(result_interest);
                $('#interestPercentage').val('14%');
                $('#totalCutOffPayment').val(result_CutoffPayment);
                $('#totalWeeklyPayment').val(result_weeklyPayment);
                $('#totalMonthlyPayment').val(result_monthToPay);

                var oneTimePayment =

                    '<table class="table-bordered col-md-12" id="tableData">' +
                    '<thead>' +
                    '<tr>' +
                    '<th>AMOUNT TO RELEASE</th>' +
                    '<th>TOTAL PAYABLE AMOUNT</th>' +
                    '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                    '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                    '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                    '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                    '<th>(14%) INTEREST (TERMS)</th>' +
                    '</tr>' +
                    '</thead>' +
                    '<tbody class="text-left text-default">' +
                    '<tr>' +
                    '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                    '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                    '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                    '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                    '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                    '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                    '<td>' + result_interest + '</td>' +
                    '</tr>' +
                    '</tbody>' +
                    '</table>';

                $('#loadComputation').html(oneTimePayment);

            }

        }

        function optionPaymentThreeMonths() {

            var select_terms = $('#terms').val();

            var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_interest = extract_loanAmount * 0.14;
            var result_interest = total_interest.toFixed(2);

            var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var result_payableAmount = extract_payableAmount.toFixed(2);

            var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var monthToPay = extract_MonthlyPayment / select_terms;
            var result_monthToPay = monthToPay.toFixed(2);

            var total_CutoffPayment = result_monthToPay / 2;
            var result_CutoffPayment = total_CutoffPayment.toFixed(2);

            var total_weeklyPayment = result_monthToPay / 4;
            var result_weeklyPayment = total_weeklyPayment.toFixed(2);

            var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_amountRelease = extract_amountRelease - result_interest;
            var result_amountRelease = total_amountRelease.toFixed(2);

            $('#totalPayableAmount').val(result_payableAmount);
            $('#totalInterest').val(result_interest);
            $('#interestPercentage').val('14%');
            $('#totalCutOffPayment').val(result_CutoffPayment);
            $('#totalWeeklyPayment').val(result_weeklyPayment);
            $('#totalMonthlyPayment').val(result_monthToPay);

            var threeMonthsLoan =

                '<table class="table-bordered col-md-12" id="tableData">' +
                '<thead>' +
                '<tr>' +
                '<th>AMOUNT TO RELEASE</th>' +
                '<th>TOTAL PAYABLE AMOUNT</th>' +
                '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                '<th>(14%) INTEREST (TERMS)</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody class="text-left text-default">' +
                '<tr>' +
                '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                '<td>                                           ₱ ' + result_interest + '</td>' +
                '</tr>' +
                '</tbody>' +
                '</table>';

            $('#loadComputation').html(threeMonthsLoan);

        }

        function optionPaymentFourMonths() {

            var select_terms = $('#terms').val();

            var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_interest = extract_loanAmount * 0.18;
            var result_interest = total_interest.toFixed(2);

            var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var result_payableAmount = extract_payableAmount.toFixed(2);

            var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var monthToPay = extract_MonthlyPayment / select_terms;
            var result_monthToPay = monthToPay.toFixed(2);

            var total_CutoffPayment = result_monthToPay / 2;
            var result_CutoffPayment = total_CutoffPayment.toFixed(2);

            var total_weeklyPayment = result_monthToPay / 4;
            var result_weeklyPayment = total_weeklyPayment.toFixed(2);

            var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_amountRelease = extract_amountRelease - result_interest;
            var result_amountRelease = total_amountRelease.toFixed(2);

            $('#totalPayableAmount').val(result_payableAmount);
            $('#totalInterest').val(result_interest);
            $('#interestPercentage').val('18%');
            $('#totalCutOffPayment').val(result_CutoffPayment);
            $('#totalWeeklyPayment').val(result_weeklyPayment);
            $('#totalMonthlyPayment').val(result_monthToPay);

            var fourMonthsLoan =

                '<table class="table-bordered col-md-12" id="tableData">' +
                '<thead>' +
                '<tr>' +
                '<th>AMOUNT TO RELEASE</th>' +
                '<th>TOTAL PAYABLE AMOUNT</th>' +
                '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                '<th>(18%) INTEREST (TERMS)</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody class="text-left text-default">' +
                '<tr>' +
                '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                '<td>                                           ₱ ' + result_interest + '</td>' +
                '</tr>' +
                '</tbody>' +
                '</table>';

            $('#loadComputation').html(fourMonthsLoan);

        }

        function optionPaymentFiveMonths() {

            var select_terms = $('#terms').val();

            var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_interest = extract_loanAmount * 0.20;
            var result_interest = total_interest.toFixed(2);

            var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var result_payableAmount = extract_payableAmount.toFixed(2);

            var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var monthToPay = extract_MonthlyPayment / select_terms;
            var result_monthToPay = monthToPay.toFixed(2);

            var total_CutoffPayment = result_monthToPay / 2;
            var result_CutoffPayment = total_CutoffPayment.toFixed(2);

            var total_weeklyPayment = result_monthToPay / 4;
            var result_weeklyPayment = total_weeklyPayment.toFixed(2);

            var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_amountRelease = extract_amountRelease - result_interest;
            var result_amountRelease = total_amountRelease.toFixed(2);

            $('#totalPayableAmount').val(result_payableAmount);
            $('#totalInterest').val(result_interest);
            $('#interestPercentage').val('20%');
            $('#totalCutOffPayment').val(result_CutoffPayment);
            $('#totalWeeklyPayment').val(result_weeklyPayment);
            $('#totalMonthlyPayment').val(result_monthToPay);

            var fiveMonthsLoan =

                '<table class="table-bordered col-md-12" id="tableData">' +
                '<thead>' +
                '<tr>' +
                '<th>AMOUNT TO RELEASE</th>' +
                '<th>TOTAL PAYABLE AMOUNT</th>' +
                '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                '<th>(20%) INTEREST (TERMS)</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody class="text-left text-default">' +
                '<tr>' +
                '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                '<td>                                           ₱ ' + result_interest + '</td>' +
                '</tr>' +
                '</tbody>' +
                '</table>';

            $('#loadComputation').html(fiveMonthsLoan);

        }

        function optionPaymentSixMonths() {

            var select_terms = $('#terms').val();

            var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_interest = extract_loanAmount * 0.10;
            var result_interest = total_interest.toFixed(2);

            var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var result_payableAmount = extract_payableAmount.toFixed(2);

            var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var monthToPay = extract_MonthlyPayment / select_terms;
            var result_monthToPay = monthToPay.toFixed(2);

            var total_CutoffPayment = result_monthToPay / 2;
            var result_CutoffPayment = total_CutoffPayment.toFixed(2);

            var total_weeklyPayment = result_monthToPay / 4;
            var result_weeklyPayment = total_weeklyPayment.toFixed(2);

            var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_amountRelease = extract_amountRelease - result_interest;
            var result_amountRelease = total_amountRelease.toFixed(2);

            $('#totalPayableAmount').val(result_payableAmount);
            $('#totalInterest').val(result_interest);
            $('#interestPercentage').val('10%');
            $('#totalCutOffPayment').val(result_CutoffPayment);
            $('#totalWeeklyPayment').val(result_weeklyPayment);
            $('#totalMonthlyPayment').val(result_monthToPay);

            var sixMonthsLoan =

                '<table class="table-bordered col-md-12" id="tableData">' +
                '<thead>' +
                '<tr>' +
                '<th>AMOUNT TO RELEASE</th>' +
                '<th>TOTAL PAYABLE AMOUNT</th>' +
                '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                '<th>(10%) INTEREST (TERMS)</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody class="text-left text-default">' +
                '<tr>' +
                '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                '<td>                                           ₱ ' + result_interest + '</td>' +
                '</tr>' +
                '</tbody>' +
                '</table>';

            $('#loadComputation').html(sixMonthsLoan);

        }

        function optionPaymentSevenMonths() {

            var select_terms = $('#terms').val();

            var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_interest = extract_loanAmount * 0.14;
            var result_interest = total_interest.toFixed(2);

            var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var result_payableAmount = extract_payableAmount.toFixed(2);

            var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var monthToPay = extract_MonthlyPayment / select_terms;
            var result_monthToPay = monthToPay.toFixed(2);

            var total_CutoffPayment = result_monthToPay / 2;
            var result_CutoffPayment = total_CutoffPayment.toFixed(2);

            var total_weeklyPayment = result_monthToPay / 4;
            var result_weeklyPayment = total_weeklyPayment.toFixed(2);

            var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_amountRelease = extract_amountRelease - result_interest;
            var result_amountRelease = total_amountRelease.toFixed(2);

            $('#totalPayableAmount').val(result_payableAmount);
            $('#totalInterest').val(result_interest);
            $('#interestPercentage').val('14%');
            $('#totalCutOffPayment').val(result_CutoffPayment);
            $('#totalWeeklyPayment').val(result_weeklyPayment);
            $('#totalMonthlyPayment').val(result_monthToPay);

            var sevenMonthsLoan =

                '<table class="table-bordered col-md-12" id="tableData">' +
                '<thead>' +
                '<tr>' +
                '<th>AMOUNT TO RELEASE</th>' +
                '<th>TOTAL PAYABLE AMOUNT</th>' +
                '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                '<th>(14%) INTEREST (TERMS)</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody class="text-left text-default">' +
                '<tr>' +
                '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                '<td>                                           ₱ ' + result_interest + '</td>' +
                '</tr>' +
                '</tbody>' +
                '</table>';

            $('#loadComputation').html(sevenMonthsLoan);

        }

        function optionPaymentEightMonths() {

            var select_terms = $('#terms').val();

            var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_interest = extract_loanAmount * 0.18;
            var result_interest = total_interest.toFixed(2);

            var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var result_payableAmount = extract_payableAmount.toFixed(2);

            var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var monthToPay = extract_MonthlyPayment / select_terms;
            var result_monthToPay = monthToPay.toFixed(2);

            var total_CutoffPayment = result_monthToPay / 2;
            var result_CutoffPayment = total_CutoffPayment.toFixed(2);

            var total_weeklyPayment = result_monthToPay / 4;
            var result_weeklyPayment = total_weeklyPayment.toFixed(2);

            var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_amountRelease = extract_amountRelease - result_interest;
            var result_amountRelease = total_amountRelease.toFixed(2);

            $('#totalPayableAmount').val(result_payableAmount);
            $('#totalInterest').val(result_interest);
            $('#interestPercentage').val('18%');
            $('#totalCutOffPayment').val(result_CutoffPayment);
            $('#totalWeeklyPayment').val(result_weeklyPayment);
            $('#totalMonthlyPayment').val(result_monthToPay);

            var eightMonthsLoan =

                '<table class="table-bordered col-md-12" id="tableData">' +
                '<thead>' +
                '<tr>' +
                '<th>AMOUNT TO RELEASE</th>' +
                '<th>TOTAL PAYABLE AMOUNT</th>' +
                '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                '<th>(18%) INTEREST (TERMS)</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody class="text-left text-default">' +
                '<tr>' +
                '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                '<td>                                           ₱ ' + result_interest + '</td>' +
                '</tr>' +
                '</tbody>' +
                '</table>';

            $('#loadComputation').html(eightMonthsLoan);

        }

        function optionPaymentTenMonths() {

            var select_terms = $('#terms').val();

            var extract_loanAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_interest = extract_loanAmount * 0.18;
            var result_interest = total_interest.toFixed(2);

            var extract_payableAmount = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var result_payableAmount = extract_payableAmount.toFixed(2);

            var extract_MonthlyPayment = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var monthToPay = extract_MonthlyPayment / select_terms;
            var result_monthToPay = monthToPay.toFixed(2);

            var total_CutoffPayment = result_monthToPay / 2;
            var result_CutoffPayment = total_CutoffPayment.toFixed(2);

            var total_weeklyPayment = result_monthToPay / 4;
            var result_weeklyPayment = total_weeklyPayment.toFixed(2);

            var extract_amountRelease = parseInt($('#loanAmount').val().replace(/,/g, ''));
            var total_amountRelease = extract_amountRelease - result_interest;
            var result_amountRelease = total_amountRelease.toFixed(2);

            $('#totalPayableAmount').val(result_payableAmount);
            $('#totalInterest').val(result_interest);
            $('#interestPercentage').val('20%');
            $('#totalCutOffPayment').val(result_CutoffPayment);
            $('#totalWeeklyPayment').val(result_weeklyPayment);
            $('#totalMonthlyPayment').val(result_monthToPay);

            var eightMonthsLoan =

                '<table class="table-bordered col-md-12" id="tableData">' +
                '<thead>' +
                '<tr>' +
                '<th>AMOUNT TO RELEASE</th>' +
                '<th>TOTAL PAYABLE AMOUNT</th>' +
                '<th class="cutoff" id="cutoff">CUTOFF PAYMENT</th>' +
                '<th class="weekly" id="weekly">WEEKLY PAYMENT</th>' +
                '<th class="monthly" id="monthly">MONTHLY PAYMENT</th>' +
                '<th class="oneTime" id="oneTime">ONE TIME PAYMENT</th>' +
                '<th>(18%) INTEREST (TERMS)</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody class="text-left text-default">' +
                '<tr>' +
                '<td>                                           ₱ ' + result_amountRelease + '</td>' +
                '<td>                                           ₱ ' + result_payableAmount + '</td>' +
                '<td class="resultCutoff" id="resultCutoff">    ₱ ' + result_CutoffPayment + '</td>' +
                '<td class="resultWeekly"  id="resultWeekly">   ₱ ' + result_weeklyPayment + '</td>' +
                '<td class="resultMonthly" id="resultMonthly">  ₱ ' + result_monthToPay + '</td>' +
                '<td class="resultOneTimePayment" id="resultOneTimePayment">  ₱ ' + result_payableAmount + '</td>' +
                '<td>                                           ₱ ' + result_interest + '</td>' +
                '</tr>' +
                '</tbody>' +
                '</table>';

            $('#loadComputation').html(eightMonthsLoan);

        }

        $('#payment_method_title').attr('hidden', true)
        $('#payment_method').attr('hidden', true);

        $('#select_every_cutoff').attr('hidden', true);
        $('#select_weekly_cutoff').attr('hidden', true);
        $('#select_monthly_cutoff').attr('hidden', true);
        $('#select_one_time_payment').attr('hidden', true);

        $('#add-insurance-form').attr('hidden', true);

        $("input[name=insurance]").change(function(){

            if ($('#add_insurance').prop('checked')) {

                $('#add-insurance-form').attr('hidden', false);
                
            } else {

                $('#add-insurance-form').attr('hidden', true);

            }
            
        });

        $('#first_cutoff').val("");
        $('#second_cutoff').val("");
        $('#weekly_cutoff').val("");
        $('#weekly_cutoff').val("");
        $('#dayOfTheWeek').val("");
        $('#monthly_cutoff').val("");
        $('#one_time_payment').val("");

        $('#btn-calculate').on('click', function() {

            var select_type_of_loan = $('#type_of_loan').val();
            var select_terms = $('#terms').val();
            var loanAmount = $('#loanAmount').val();

            $('.errorRequiredLoanAmount').css("display", "none");

            if (select_type_of_loan == 0) {

                $(".errorTypeOfLoan").css("display", "inline");

            } else {

                $(".errorTypeOfLoan").css("display", "none");

                if (select_terms == 0 && loanAmount == 0) {

                    $(".errorTerms").css("display", "inline");
                    $(".errorLoanAmount").css("display", "inline");
                    $('#tableData').attr('hidden', true);


                } else if (select_terms == 0) {

                    $(".errorTerms").css("display", "inline");
                    $('#tableData').attr('hidden', true);

                } else if (loanAmount == 0) {

                    $(".errorLoanAmount").css("display", "inline");
                    $('#tableData').attr('hidden', true);

                } else {

                    $(".errorTerms").css("display", "none");
                    $(".errorLoanAmount").css("display", "none");

                    if (select_type_of_loan == 1 || select_type_of_loan == 2 || select_type_of_loan == 3 || select_type_of_loan == 4 || select_type_of_loan == 5) {

                        if ($('input[name="radioPaymentType"]:checked').length == 0) {

                            $('.errorUncheckedRequirements').css("display", "inline");

                            return false;

                        } else {

                            $('.errorUncheckedRequirements').css("display", "none");
                            $('.errorFirstCutoff').css("display", "none");
                            $('.errorSecondCutoff').css("display", "none");
                            $('.errorWeeklyCutoff').css("display", "none");
                            $('.errorMonthlyCutoff').css("display", "none");
                            $('.errorOneTimePayment').css("display", "none");

                            var firstCutOff = $('#first_cutoff').val();
                            var secondCutOff = $('#second_cutoff').val();
                            var weeklyCutOff = $('#weekly_cutoff').val();
                            var monthlyCutOff = $('#monthly_cutoff').val();
                            var oneTimePayment = $('#one_time_payment').val();

                            if (select_terms == 1) {

                                if ($('input[name="oneTimeInterest"]:checked').length == 0) {

                                    $('.errorOneTimeInterest').css("display", "inline");

                                    return false;

                                } else {

                                    $('.errorOneTimeInterest').css("display", "none");

                                    if (oneTimePayment == 0) {

                                        $('.errorOneTimePayment').css("display", "inline");
                                        $('#btn-submit').prop('disabled', true);

                                    } else {

                                        optionOneTimePayment();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                }

                            } else if (select_terms == 3) {

                                if (firstCutOff == 0 && secondCutOff == 0) {

                                    $('.errorFirstCutoff').css("display", "inline");
                                    $('.errorSecondCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                } else if (firstCutOff == 0) {

                                    $('.errorFirstCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                    if (secondCutOff == 0) {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    } else {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    }

                                } else if (secondCutOff == 0) {

                                    $('.errorSecondCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                    if (firstCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    } else {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    }

                                } else {

                                    optionPaymentThreeMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                                if (weeklyCutOff == 0) {

                                    $('.errorWeeklyCutoff').css("display", "inline");

                                } else {

                                    optionPaymentThreeMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                                if (monthlyCutOff == 0) {

                                    $('.errorMonthlyCutoff').css("display", "inline");

                                } else {

                                    optionPaymentThreeMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                                if (oneTimePayment == 0) {

                                    $('.errorOneTimePayment').css("display", "inline");

                                } else {

                                    optionPaymentThreeMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                            } else if (select_terms == 4) {

                                if (firstCutOff == 0 && secondCutOff == 0) {

                                    $('.errorFirstCutoff').css("display", "inline");
                                    $('.errorSecondCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                } else if (firstCutOff == 0) {

                                    $('.errorFirstCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                    if (secondCutOff == 0) {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    } else {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    }

                                } else if (secondCutOff == 0) {

                                    $('.errorSecondCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                    if (firstCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    } else {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    }

                                } else {

                                    optionPaymentFourMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                                if (weeklyCutOff == 0) {

                                    $('.errorWeeklyCutoff').css("display", "inline");

                                } else {

                                    optionPaymentFourMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                                if (monthlyCutOff == 0) {

                                    $('.errorMonthlyCutoff').css("display", "inline");

                                } else {

                                    optionPaymentFourMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                            } else if (select_terms == 5) {

                                if (firstCutOff == 0 && secondCutOff == 0) {

                                    $('.errorFirstCutoff').css("display", "inline");
                                    $('.errorSecondCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                } else if (firstCutOff == 0) {

                                    $('.errorFirstCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                    if (secondCutOff == 0) {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    } else {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    }

                                } else if (secondCutOff == 0) {

                                    $('.errorSecondCutoff').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').prop('disabled', true);

                                    if (firstCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    } else {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);

                                    }

                                } else {

                                    optionPaymentFiveMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                                if (weeklyCutOff == 0) {

                                    $('.errorWeeklyCutoff').css("display", "inline");

                                } else {

                                    optionPaymentFiveMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                                if (monthlyCutOff == 0) {

                                    $('.errorMonthlyCutoff').css("display", "inline");

                                } else {

                                    optionPaymentFiveMonths();
                                    $('#tableData').attr('hidden', false);
                                    $('.btn-submit').removeAttr('disabled');

                                }

                            } else if (select_terms == 6) {

                                var amount = parseInt($('#loanAmount').val().replace(/,/g, ''))

                                if (amount < 25000.00) {

                                    $('.errorRequiredLoanAmount').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').attr('disabled', true);

                                    return false;

                                } else {

                                    $('.errorRequiredLoanAmount').css("display", "none");

                                    if (firstCutOff == 0 && secondCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                    } else if (firstCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                        if (secondCutOff == 0) {

                                            $('.errorSecondCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        } else {

                                            $('.errorFirstCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        }

                                    } else if (secondCutOff == 0) {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                        if (firstCutOff == 0) {

                                            $('.errorFirstCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        } else {

                                            $('.errorSecondCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        }

                                    } else {

                                        optionPaymentSixMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                    if (weeklyCutOff == 0) {

                                        $('.errorWeeklyCutoff').css("display", "inline");

                                    } else {

                                        optionPaymentSixMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                    if (monthlyCutOff == 0) {

                                        $('.errorMonthlyCutoff').css("display", "inline");

                                    } else {

                                        optionPaymentSixMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                }

                            } else if (select_terms == 7) {

                                var amount = parseInt($('#loanAmount').val().replace(/,/g, ''))

                                if (amount < 25000.00) {

                                    $('.errorRequiredLoanAmount').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').attr('disabled', true);

                                    return false;

                                } else {

                                    $('.errorRequiredLoanAmount').css("display", "none");

                                    if (firstCutOff == 0 && secondCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                    } else if (firstCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                        if (secondCutOff == 0) {

                                            $('.errorSecondCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        } else {

                                            $('.errorFirstCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        }

                                    } else if (secondCutOff == 0) {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                        if (firstCutOff == 0) {

                                            $('.errorFirstCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        } else {

                                            $('.errorSecondCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        }

                                    } else {

                                        optionPaymentSevenMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                    if (weeklyCutOff == 0) {

                                        $('.errorWeeklyCutoff').css("display", "inline");

                                    } else {

                                        optionPaymentSevenMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                    if (monthlyCutOff == 0) {

                                        $('.errorMonthlyCutoff').css("display", "inline");

                                    } else {

                                        optionPaymentSevenMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                }

                            } else if (select_terms == 8) {

                                var amount = parseInt($('#loanAmount').val().replace(/,/g, ''))

                                if (amount < 25000.00) {

                                    $('.errorRequiredLoanAmount').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').attr('disabled', true);

                                    return false;

                                } else {

                                    $('.errorRequiredLoanAmount').css("display", "none");

                                    if (firstCutOff == 0 && secondCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                    } else if (firstCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                        if (secondCutOff == 0) {

                                            $('.errorSecondCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        } else {

                                            $('.errorFirstCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        }

                                    } else if (secondCutOff == 0) {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                        if (firstCutOff == 0) {

                                            $('.errorFirstCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        } else {

                                            $('.errorSecondCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        }

                                    } else {

                                        optionPaymentEightMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                    if (weeklyCutOff == 0) {

                                        $('.errorWeeklyCutoff').css("display", "inline");

                                    } else {

                                        optionPaymentEightMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                    if (monthlyCutOff == 0) {

                                        $('.errorMonthlyCutoff').css("display", "inline");

                                    } else {

                                        optionPaymentEightMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                }

                            } else if (select_terms == 10) {

                                var amount = parseInt($('#loanAmount').val().replace(/,/g, ''))

                                if (amount < 25000.00) {

                                    $('.errorRequiredLoanAmount').css("display", "inline");
                                    $('#tableData').attr('hidden', true);
                                    $('#btn-submit').attr('disabled', true);

                                    return false;

                                } else {

                                    $('.errorRequiredLoanAmount').css("display", "none");

                                    if (firstCutOff == 0 && secondCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                    } else if (firstCutOff == 0) {

                                        $('.errorFirstCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                        if (secondCutOff == 0) {

                                            $('.errorSecondCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        } else {

                                            $('.errorFirstCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        }

                                    } else if (secondCutOff == 0) {

                                        $('.errorSecondCutoff').css("display", "inline");
                                        $('#tableData').attr('hidden', true);
                                        $('#btn-submit').prop('disabled', true);

                                        if (firstCutOff == 0) {

                                            $('.errorFirstCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        } else {

                                            $('.errorSecondCutoff').css("display", "inline");
                                            $('#tableData').attr('hidden', true);

                                        }

                                    } else {

                                        optionPaymentTenMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                    if (weeklyCutOff == 0) {

                                        $('.errorWeeklyCutoff').css("display", "inline");

                                    } else {

                                        optionPaymentTenMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                    if (monthlyCutOff == 0) {

                                        $('.errorMonthlyCutoff').css("display", "inline");

                                    } else {

                                        optionPaymentTenMonths();
                                        $('#tableData').attr('hidden', false);
                                        $('.btn-submit').removeAttr('disabled');

                                    }

                                }

                            }

                        }

                    }

                }

            }

            if ($("input[name=requirements]").prop("checked") == false) {

                $("#errorRequirements").text("Select requirements");

            } else {

                $("#errorRequirements").text("");

            }

            function executeComputation() {

                if ($('#check_0').prop("checked")) {

                    $('#check_0').val(1);

                    var amount = $('#totalCutOffPayment').val();
                    var penalty = amount * 0.01;
                    var autoFix = penalty.toFixed(2);
                    $('#totalPenalty').val(autoFix);

                    //Extract Table
                    $('#cutoff').attr('hidden', false);
                    $('#weekly').attr('hidden', true);
                    $('#monthly').attr('hidden', true);
                    $('#oneTime').attr('hidden', true);

                    $('#resultCutoff').attr('hidden', false);
                    $('#resultWeekly').attr('hidden', true);
                    $('#resultMonthly').attr('hidden', true);
                    $('#resultOneTimePayment').attr('hidden', true);

                    $('#select_every_cutoff').attr('hidden', false);
                    $('#select_weekly_cutoff').attr('hidden', true);
                    $('#select_monthly_cutoff').attr('hidden', true);
                    $('#select_one_time_payment').attr('hidden', true);

                    $('.errorUncheckedRequirements').css("display", "none");

                } else if ($("#check_1").prop("checked")) {

                    $('#check_0').val(0);

                    var amount = $('#totalWeeklyPayment').val();
                    var penalty = amount * 0.01;
                    var autoFix = penalty.toFixed(2);
                    $('#totalPenalty').val(autoFix);

                    //Extract Table
                    $('#cutoff').attr('hidden', true);
                    $('#weekly').attr('hidden', false);
                    $('#monthly').attr('hidden', true);
                    $('#oneTime').attr('hidden', true);

                    $('#resultCutoff').attr('hidden', true);
                    $('#resultWeekly').attr('hidden', false);
                    $('#resultMonthly').attr('hidden', true);
                    $('#resultOneTimePayment').attr('hidden', true);

                    $('#select_every_cutoff').attr('hidden', true);
                    $('#select_weekly_cutoff').attr('hidden', false);
                    $('#select_monthly_cutoff').attr('hidden', true);
                    $('#select_one_time_payment').attr('hidden', true);

                    $('.errorUncheckedRequirements').css("display", "none");

                } else if ($("#check_2").prop("checked")) {

                    $('#check_0').val(0);

                    var amount = $('#totalMonthlyPayment').val();
                    var penalty = amount * 0.01;
                    var autoFix = penalty.toFixed(2);
                    $('#totalPenalty').val(autoFix);

                    //Extract Table
                    $('#cutoff').attr('hidden', true);
                    $('#weekly').attr('hidden', true);
                    $('#monthly').attr('hidden', false);
                    $('#oneTime').attr('hidden', true);

                    $('#resultCutoff').attr('hidden', true);
                    $('#resultWeekly').attr('hidden', true);
                    $('#resultMonthly').attr('hidden', false);
                    $('#resultOneTimePayment').attr('hidden', true);

                    $('#select_every_cutoff').attr('hidden', true);
                    $('#select_weekly_cutoff').attr('hidden', true);
                    $('#select_monthly_cutoff').attr('hidden', false);
                    $('#select_one_time_payment').attr('hidden', true);

                    $('.errorUncheckedRequirements').css("display", "none");

                } else if ($("#check_3").prop("checked")) {

                    $('#check_0').val(0);
                    var amount = $('#totalPayableAmount').val();
                    var penalty = amount * 0.01;
                    var autoFix = penalty.toFixed(2);
                    $('#totalPenalty').val(autoFix);

                    //Extract Table
                    $('#cutoff').attr('hidden', true);
                    $('#weekly').attr('hidden', true);
                    $('#monthly').attr('hidden', true);
                    $('#oneTime').attr('hidden', false);

                    $('#resultCutoff').attr('hidden', true);
                    $('#resultWeekly').attr('hidden', true);
                    $('#resultMonthly').attr('hidden', true);
                    $('#resultOneTimePayment').attr('hidden', false);

                    $('#select_every_cutoff').attr('hidden', true);
                    $('#select_weekly_cutoff').attr('hidden', true);
                    $('#select_monthly_cutoff').attr('hidden', true);
                    $('#select_one_time_payment').attr('hidden', false);

                    $('.errorUncheckedRequirements').css("display", "none");

                }

            }

            executeComputation();

        });

        $("input[name=radioPaymentType]").change(function() {

            $('#date_of_end_loan').val(null);
            $('#el_date').val("");

            if ($("#check_0").prop("checked")) {

                $('#btn-submit').prop('disabled', true);

                $('#check_0').val(1);

                $('#tableData').attr('hidden', true);
                $('#date_of_end_loan').val(null);
                $('#el_date').val("");

                //Extract Table
                $('#cutoff').attr('hidden', false);
                $('#weekly').attr('hidden', true);
                $('#monthly').attr('hidden', true);
                $('#oneTime').attr('hidden', true);

                $('#resultCutoff').attr('hidden', false);
                $('#resultWeekly').attr('hidden', true);
                $('#resultMonthly').attr('hidden', true);
                $('#resultOneTimePayment').attr('hidden', true);

                $('#select_every_cutoff').attr('hidden', false);
                $('#select_weekly_cutoff').attr('hidden', true);
                $('#select_monthly_cutoff').attr('hidden', true);
                $('#select_one_time_payment').attr('hidden', true);

                $('.errorFirstCutoff').css("display", "none");
                $('.errorSecondCutoff').css("display", "none");
                $('.errorWeeklyCutoff').css("display", "none");
                $('.errorMonthlyCutoff').css("display", "none");
                $('.errorOneTimePayment').css("display", "none");
                $('.errorOneTimeInterest').css("display", "none");
                $("input[name=oneTimeInterest]").prop('checked', false);

                if ($("#terms").val() == 1) {

                    $("#terms").val(0)

                }

                $('#first_cutoff').val(null);
                $('#second_cutoff').val(null);
                $('#weekly_cutoff').val(null);
                $('#weekly_cutoff').val(null);
                $('#dayOfTheWeek').val(null);
                $('#monthly_cutoff').val(null);
                $('#one_time_payment').val(null);

                $('.errorUncheckedRequirements').css("display", "none");

            } else if ($("#check_1").prop("checked")) {

                $('#btn-submit').prop('disabled', true);

                $('#check_0').val(0);

                $('#tableData').attr('hidden', true);
                $('#date_of_end_loan').val(null);
                $('#el_date').val("");

                //Extract Table
                $('#cutoff').attr('hidden', true);
                $('#weekly').attr('hidden', false);
                $('#monthly').attr('hidden', true);
                $('#oneTime').attr('hidden', true);

                $('#resultCutoff').attr('hidden', true);
                $('#resultWeekly').attr('hidden', false);
                $('#resultMonthly').attr('hidden', true);
                $('#resultOneTimePayment').attr('hidden', true);

                $('#select_every_cutoff').attr('hidden', true);
                $('#select_weekly_cutoff').attr('hidden', false);
                $('#select_monthly_cutoff').attr('hidden', true);
                $('#select_one_time_payment').attr('hidden', true);

                $('.errorFirstCutoff').css("display", "none");
                $('.errorSecondCutoff').css("display", "none");
                $('.errorWeeklyCutoff').css("display", "none");
                $('.errorMonthlyCutoff').css("display", "none");
                $('.errorOneTimePayment').css("display", "none");
                $('.errorOneTimeInterest').css("display", "none");
                $("input[name=oneTimeInterest]").prop('checked', false);

                if ($("#terms").val() == 1) {

                    $("#terms").val(0)

                }

                $('#first_cutoff').val(null);
                $('#second_cutoff').val(null);
                $('#weekly_cutoff').val(null);
                $('#weekly_cutoff').val(null);
                $('#dayOfTheWeek').val(null);
                $('#monthly_cutoff').val(null);
                $('#one_time_payment').val(null);

                $('.errorUncheckedRequirements').css("display", "none");

            } else if ($("#check_2").prop("checked")) {

                $('#btn-submit').prop('disabled', true);

                $('#check_0').val(0);

                $('#tableData').attr('hidden', true);
                $('#date_of_end_loan').val(null);
                $('#el_date').val("");

                //Extract Table
                $('#cutoff').attr('hidden', true);
                $('#weekly').attr('hidden', true);
                $('#monthly').attr('hidden', false);
                $('#oneTime').attr('hidden', true);

                $('#resultCutoff').attr('hidden', true);
                $('#resultWeekly').attr('hidden', true);
                $('#resultMonthly').attr('hidden', false);
                $('#resultOneTimePayment').attr('hidden', true);

                $('#select_every_cutoff').attr('hidden', true);
                $('#select_weekly_cutoff').attr('hidden', true);
                $('#select_monthly_cutoff').attr('hidden', false);
                $('#select_one_time_payment').attr('hidden', true);

                $('.errorFirstCutoff').css("display", "none");
                $('.errorSecondCutoff').css("display", "none");
                $('.errorWeeklyCutoff').css("display", "none");
                $('.errorMonthlyCutoff').css("display", "none");
                $('.errorOneTimePayment').css("display", "none");
                $('.errorOneTimeInterest').css("display", "none");

                $("input[name=oneTimeInterest]").prop('checked', false);

                if ($("#terms").val() == 1) {

                    $("#terms").val(0)

                }

                $('#first_cutoff').val(null);
                $('#second_cutoff').val(null);
                $('#weekly_cutoff').val(null);
                $('#weekly_cutoff').val(null);
                $('#dayOfTheWeek').val(null);
                $('#monthly_cutoff').val(null);
                $('#one_time_payment').val(null);

                $('.errorUncheckedRequirements').css("display", "none");


            } else if ($("#check_3").prop("checked")) {

                $('#btn-submit').prop('disabled', true);

                $('#check_0').val(0);
                $('#tableData').attr('hidden', true);
                $('#date_of_end_loan').val(null);
                $('#el_date').val("");

                $('#terms').val(1);

                //Extract Table
                $('#cutoff').attr('hidden', true);
                $('#weekly').attr('hidden', true);
                $('#monthly').attr('hidden', true);
                $('#oneTime').attr('hidden', false);

                $('#resultCutoff').attr('hidden', true);
                $('#resultWeekly').attr('hidden', true);
                $('#resultMonthly').attr('hidden', true);
                $('#resultOneTimePayment').attr('hidden', false);

                $('#select_every_cutoff').attr('hidden', true);
                $('#select_weekly_cutoff').attr('hidden', true);
                $('#select_monthly_cutoff').attr('hidden', true);
                $('#select_one_time_payment').attr('hidden', false);

                $('.errorFirstCutoff').css("display", "none");
                $('.errorSecondCutoff').css("display", "none");
                $('.errorWeeklyCutoff').css("display", "none");
                $('.errorMonthlyCutoff').css("display", "none");
                $('.errorOneTimePayment').css("display", "none");
                $('.errorOneTimeInterest').css("display", "none");

                $('#first_cutoff').val(null);
                $('#second_cutoff').val(null);
                $('#weekly_cutoff').val(null);
                $('#weekly_cutoff').val(null);
                $('#dayOfTheWeek').val(null);
                $('#monthly_cutoff').val(null);
                $('#one_time_payment').val(null);

                $('.errorUncheckedRequirements').css("display", "none");

            }

        });

        $("input[name=requirements]").change(function() {

            if ($("input[name=requirements]").prop("checked") == false) {

                $("#errorRequirements").text("Select requirements");

            } else {

                $("#errorRequirements").text("");

            }

        });

        $("#loanAmount").keyup(function(event) {

            $('.errorRequiredLoanAmount').css("display", "none");

            $('#btn-submit').prop('disabled', true);

            // if (event.which >= 37 && event.which <= 40) {
            //     event.preventDefault();
            // }

            // var $this = $(this);
            // var num = $this.val().replace(/,/gi, "");
            // var splitter = num.split(/(?=(?:\d{3})+$)/).join(",");

            // $this.val(splitter);

            $(".errorLoanAmount").css("display", "none");

        });

        $("#loanAmount").bind("keypress", function(e) {

            var keyCode = e.which ? e.which : e.keyCode

            if (!(keyCode >= 48 && keyCode <= 57)) {

                $(".errorNumericAccept").css("display", "inline");

                return false;

            } else {

                $(".errorNumericAccept").css("display", "none");

            }

        });

        $("#weekly_cutoff").on('change', function() {

            var date = new Date($('#weekly_cutoff').val());
            var format = moment(date).format('dddd');
            document.getElementById("dayOfTheWeek").value = format;

        });

        $("#terms").on('click change', function(e) {

            e.preventDefault();

            $('#btn-submit').prop('disabled', true);

            $(".errorTerms").css("display", "none");

            $('#date_of_end_loan').val(null);
            $('#el_date').val("");

            var select_terms = $('#terms').val();

            if (select_terms == 0) {

                $('#check_0').prop('checked', false);
                $('#check_1').prop('checked', false);
                $('#check_2').prop('checked', false);
                $('#check_3').prop('checked', false);

                $('#select_every_cutoff').attr('hidden', true);
                $('#select_weekly_cutoff').attr('hidden', true);
                $('#select_monthly_cutoff').attr('hidden', true);
                $('#select_one_time_payment').attr('hidden', true);

                $('#tableData').attr('hidden', true);

            } else if (select_terms == 1) {

                $('#check_3').prop('checked', true);

                $('#select_every_cutoff').attr('hidden', true);
                $('#select_weekly_cutoff').attr('hidden', true);
                $('#select_monthly_cutoff').attr('hidden', true);
                $('#select_one_time_payment').attr('hidden', false);

            } else {

                $('#check_0').prop('checked', false);
                $('#check_1').prop('checked', false);
                $('#check_2').prop('checked', false);
                $('#check_3').prop('checked', false);

                $('#select_every_cutoff').attr('hidden', true);
                $('#select_weekly_cutoff').attr('hidden', true);
                $('#select_monthly_cutoff').attr('hidden', true);
                $('#select_one_time_payment').attr('hidden', true);

                $('#tableData').attr('hidden', true);

            }
            
            var dosp = new Date($('#second_cutoff').val());
            var dowp = new Date($('#weekly_cutoff').val());
            var domp = new Date($('#monthly_cutoff').val());
            var dootp = new Date($('#one_time_payment').val());
            var number_of_terms = $('#terms').val();

            const terms = [];

            for (let i = 0; i <= 12; i++) {      

                terms[i] = i;

            }

            if (dosp != null) {

                newDate = moment(new Date(dosp.setMonth(dosp.getMonth() + terms[number_of_terms]))).format('YYYY-MM-DD');

                $('#date_of_end_loan').val(newDate);

                $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');
                
            } else if (dowp != null) {

                newDate = moment(new Date(dowp.setMonth(dowp.getMonth() + terms[number_of_terms]))).format('YYYY-MM-DD');

                $('#date_of_end_loan').val(newDate);

                $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');

            } else if (domp != null) {

                newDate = moment(new Date(domp.setMonth(domp.getMonth() + terms[number_of_terms]))).format('YYYY-MM-DD');

                $('#date_of_end_loan').val(newDate);

                $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');

            } else if (dootp != null) {

                newDate = moment(new Date(dootp.setMonth(dootp.getMonth() + 1))).format('YYYY-MM-DD');

                $('#date_of_end_loan').val(newDate);

                $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');

            }

        });

        $('#first_cutoff').change(function(){

            var dosp = new Date($('#second_cutoff').val());            
            var number_of_terms = $('#terms').val();

            const terms = [];

            for (let i = 0; i <= 12; i++) {      

                terms[i] = i;

            }

            newDate = moment(new Date(dosp.setMonth(dosp.getMonth() + terms[number_of_terms] - 1 ))).format('YYYY-MM-DD');

            $('#date_of_end_loan').val(newDate);

            $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');

        });

        $('#second_cutoff').change(function(){

            var dosp = new Date($('#second_cutoff').val());            
            var number_of_terms = $('#terms').val();

            const terms = [];

            for (let i = 0; i <= 12; i++) {      

                terms[i] = i;

            }

            newDate = moment(new Date(dosp.setMonth(dosp.getMonth() + terms[number_of_terms] - 1))).format('YYYY-MM-DD');

            $('#date_of_end_loan').val(newDate);

            $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');

        });

        $('#weekly_cutoff').change(function() {

            var dowp = new Date($('#weekly_cutoff').val());           
            var number_of_terms = $('#terms').val();

            const terms = [];

            for (let i = 0; i <= 12; i++) {      

                terms[i] = i;

            }

            newDate = moment(new Date(dowp.setMonth(dowp.getMonth() + terms[number_of_terms] - 1))).format('YYYY-MM-DD');

            $('#date_of_end_loan').val(newDate);

            $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');

        });

        $('#monthly_cutoff').change(function() {

            var domp = new Date($('#monthly_cutoff').val());
            var number_of_terms = $('#terms').val();

            const terms = [];

            for (let i = 0; i <= 12; i++) {      

                terms[i] = i;

            }

            newDate = moment(new Date(domp.setMonth(domp.getMonth() + terms[number_of_terms] - 1))).format('YYYY-MM-DD');

            $('#date_of_end_loan').val(newDate);

            $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');

        });

        $('#one_time_payment').change(function(){

            var dootp = new Date($('#one_time_payment').val());
            
            const terms = [];

            for (let i = 0; i <= 12; i++) {      

                terms[i] = i;

            }

            newDate = moment(new Date(dootp.setMonth(dootp.getMonth() + 1))).format('YYYY-MM-DD');

            $('#date_of_end_loan').val(newDate);

            $('#el_date').text('(' + moment(new Date(newDate)).format('MMMM D, YYYY') + ')');

        });

        $('#type_of_loan').on('change', function() {

            var type_of_loan = $('#type_of_loan').val();

            if (type_of_loan == 0) {

                $('#btn-submit').prop('disabled', true);

                $('#payment_method_title').attr('hidden', true)
                $('#payment_method').attr('hidden', true);

            } else {

                $('#btn-submit').prop('disabled', true);

                $('#payment_method_title').attr('hidden', false)
                $('#payment_method').attr('hidden', false);

                $(".errorTypeOfLoan").css("display", "none");
                $('.errorRequiredLoanAmount').css("display", "none");
            }

        });

    });

    $(document).ready(function() {

        $('#client-create').validate({

            errorPlacement: function(error, element) {

                element.after(error);

            },

            rules: {

                client_name: {
                    required: true
                },

                contact_no: {
                    required: true,
                    maxlength: 11,
                    minlength: 11
                },

                address: {
                    required: true
                },

                work: {
                    required: true
                },

                date_of_application: {
                    required: true
                },

                date_of_release: {
                    required: true
                },

                date_of_end_loan: {
                    required: true
                },

            },

            messages: {

                client_name: {
                    required: "Field is Required"
                },

                contact_no: {
                    required: "Field is Required",
                    maxlength: "11 digits is required",
                    minlength: "11 digits is required"
                },

                address: {
                    required: "Field is Required"
                },

                work: {
                    required: "Field is Required"
                },

                date_of_application: {
                    required: "Field is Required"
                },

                date_of_release: {
                    required: "Field is Required"
                },

                date_of_end_loan: {
                    required: "Field is Required"
                },

            },

            submitHandler: function() {

                Swal.fire({
                    icon: 'question',
                    text: 'Do you want to add this client?',
                    showCancelButton: true,
                    confirmButtonText: `Save`,
                    denyButtonText: `Cancel`,
                }).then((result) => {

                    /* Read more about isConfirmed, isDenied below */

                    if (result.isConfirmed) {

                        // Swal.fire({
                        //     icon: "warning",
                        //     html: 'Sorry you cannot proceed the process yet',
                        //     confirmButtonText: 'Close'
                        // })

                        var get_url = "create/store";

                        var reference_no = $('#reference_no').val();
                        var client_name = $('#client_name').val();
                        var contact_no = $('#contact_no').val();
                        var address = $('#address').val();
                        var work = $('#work').val();
                        var date_of_application = $('#date_of_application').val();
                        var date_of_release = $('#date_of_release').val();
                        var date_of_end_loan = $('#date_of_end_loan').val();
                        var selectedRequirements = [];

                        var terms = $('#terms').val()
                        var type_of_loan = $('#type_of_loan').val();

                        var every_cutoff = $('#check_0').val();
                        var first_cutoff = $('#first_cutoff').val();
                        var second_cutoff = $('#second_cutoff').val();

                        var weekly_cutoff = $('#weekly_cutoff').val();
                        var dayOfTheWeek = $('#dayOfTheWeek').val();

                        var monthly_cutoff = $('#monthly_cutoff').val();

                        var one_time_payment = $('#one_time_payment').val();

                        var totalPayableAmount = $('#totalPayableAmount').val();
                        var totalInterest = $('#totalInterest').val();
                        var interestPercentage = $('#interestPercentage').val()
                        var totalCutOffPayment = $('#totalCutOffPayment').val();
                        var totalWeeklyPayment = $('#totalWeeklyPayment').val();
                        var totalMonthlyPayment = $('#totalMonthlyPayment').val();
                        var totalPenalty = $('#totalPenalty').val();

                        $('input[name="requirements"]:checked').each(function() {
                            selectedRequirements.push(this.value);
                        });

                        selectedRequirements = selectedRequirements.toString();

                        $.ajax({

                            data: {

                                reference_no: reference_no,
                                client_name: client_name,
                                contact_no: contact_no,
                                address: address,
                                work: work,
                                date_of_application: date_of_application,
                                date_of_release: date_of_release,
                                date_of_end_loan: date_of_end_loan,
                                selectedRequirements: selectedRequirements,

                                terms: terms,
                                type_of_loan: type_of_loan,

                                every_cutoff: every_cutoff,
                                first_cutoff: first_cutoff,
                                second_cutoff: second_cutoff,

                                weekly_cutoff: weekly_cutoff,
                                dayOfTheWeek: dayOfTheWeek,

                                monthly_cutoff: monthly_cutoff,

                                one_time_payment: one_time_payment,

                                totalPayableAmount: totalPayableAmount,
                                totalInterest: totalInterest,
                                interestPercentage: interestPercentage,
                                totalCutOffPayment: totalCutOffPayment,
                                totalWeeklyPayment: totalWeeklyPayment,
                                totalMonthlyPayment: totalMonthlyPayment,
                                totalPenalty: totalPenalty,

                            },

                            method: 'POST',
                            url: get_url,
                            dataType: 'json',
                            success: function(data) {

                                if (data.status == 'success') {

                                    $('#client-create')[0].reset();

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

    });

    $(document).ready(function() {

        $('#renew-loan').validate({

            errorPlacement: function(error, element) {

                element.after(error);

            },

            rules: {

                client_name: {
                    required: true
                },

                contact_no: {
                    required: true,
                    maxlength: 11,
                    minlength: 11
                },

                address: {
                    required: true
                },

                work: {
                    required: true
                },

                date_of_application: {
                    required: true
                },

                date_of_release: {
                    required: true
                },

                date_of_end_loan: {
                    required: true
                },

            },

            messages: {

                client_name: {
                    required: "Field is Required"
                },

                contact_no: {
                    required: "Field is Required",
                    maxlength: "11 digits is required",
                    minlength: "11 digits is required"
                },

                address: {
                    required: "Field is Required"
                },

                work: {
                    required: "Field is Required"
                },

                date_of_application: {
                    required: "Field is Required"
                },

                date_of_release: {
                    required: "Field is Required"
                },

                date_of_end_loan: {
                    required: "Field is Required"
                },

            },

            submitHandler: function() {

                Swal.fire({
                    icon: 'question',
                    text: 'Do you want to add this client?',
                    showCancelButton: true,
                    confirmButtonText: `Save`,
                    denyButtonText: `Cancel`,
                }).then((result) => {

                    /* Read more about isConfirmed, isDenied below */

                    if (result.isConfirmed) {

                        // Swal.fire({
                        //     icon: "warning",
                        //     html: 'Sorry you cannot proceed the process yet',
                        //     confirmButtonText: 'Close'
                        // })

                        var get_url = "../create/store-new-loan";

                        var reference_no = $('#reference_no').val();
                        var client_renew_id = $('#client_renew_id').val();
                        var client_name = $('#client_name').val();
                        var contact_no = $('#contact_no').val();
                        var address = $('#address').val();
                        var work = $('#work').val();
                        var date_of_application = $('#date_of_application').val();
                        var date_of_release = $('#date_of_release').val();
                        var date_of_end_loan = $('#date_of_end_loan').val();
                        var selectedRequirements = [];

                        var terms = $('#terms').val()
                        var type_of_loan = $('#type_of_loan').val();

                        var every_cutoff = $('#check_0').val();
                        var first_cutoff = $('#first_cutoff').val();
                        var second_cutoff = $('#second_cutoff').val();

                        var weekly_cutoff = $('#weekly_cutoff').val();
                        var dayOfTheWeek = $('#dayOfTheWeek').val();

                        var monthly_cutoff = $('#monthly_cutoff').val();

                        var one_time_payment = $('#one_time_payment').val();

                        var totalPayableAmount = $('#totalPayableAmount').val();
                        var totalInterest = $('#totalInterest').val();
                        var interestPercentage = $('#interestPercentage').val()
                        var totalCutOffPayment = $('#totalCutOffPayment').val();
                        var totalWeeklyPayment = $('#totalWeeklyPayment').val();
                        var totalMonthlyPayment = $('#totalMonthlyPayment').val();
                        var totalPenalty = $('#totalPenalty').val();

                        $('input[name="requirements"]:checked').each(function() {
                            selectedRequirements.push(this.value);
                        });

                        selectedRequirements = selectedRequirements.toString();

                        $.ajax({

                            data: {

                                reference_no: reference_no,
                                client_renew_id: client_renew_id,
                                client_name: client_name,
                                contact_no: contact_no,
                                address: address,
                                work: work,
                                date_of_application: date_of_application,
                                date_of_release: date_of_release,
                                date_of_end_loan: date_of_end_loan,
                                selectedRequirements: selectedRequirements,

                                terms: terms,
                                type_of_loan: type_of_loan,

                                every_cutoff: every_cutoff,
                                first_cutoff: first_cutoff,
                                second_cutoff: second_cutoff,

                                weekly_cutoff: weekly_cutoff,
                                dayOfTheWeek: dayOfTheWeek,

                                monthly_cutoff: monthly_cutoff,

                                one_time_payment: one_time_payment,

                                totalPayableAmount: totalPayableAmount,
                                totalInterest: totalInterest,
                                interestPercentage: interestPercentage,
                                totalCutOffPayment: totalCutOffPayment,
                                totalWeeklyPayment: totalWeeklyPayment,
                                totalMonthlyPayment: totalMonthlyPayment,
                                totalPenalty: totalPenalty,

                            },

                            method: 'POST',
                            url: get_url,
                            dataType: 'json',
                            success: function(data) {

                                if (data.status == 'success') {

                                    $('#renew-loan')[0].reset();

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

    });

    $("input[name=oneTimeInterest]").change(function() {

        $('#btn-submit').prop('disabled', true);

    });

    $(document).on('click', '#edit_client', function(e) {

        e.preventDefault();

        var id = $(this).data('id');

        var get_url = 'client/edit-client';

        $.ajax({

            data: { id: id },
            method: 'POST',
            url: get_url,
            dataType: 'json',
            success: function(data) {

                $('#edit_client_name').val(data.client_name);
                $('#edit_contact_no').val(data.contact_no);
                $('#edit_address').val(data.address);
                $('#edit_work').val(data.client_work);
                $('#edit_date_of_application').val(data.application_date);
                $('#edit_end_of_loan').val(data.end_of_loan)
                $('#edit_date_of_release').val(data.date_of_release);
                $('#edit_type_of_loan').val(data.type_of_loan);
                $('#edit_terms').val(data.terms);
                $('#edit_loan_amount').val(data.loan_amount);

                if (data.first_cutoff_payment != null || data.second_cutoff_payment != null) {

                    var first_cut_off =
                        '<div class="form-group col-md-12">' +
                        '<label class="control-label text-sm">First Cutoff </label>' +
                        '<div class="input-group input-group-sm">' +
                        '<input type="date" name="edit_first_cutoff" value="' + data.first_cutoff_payment + '" id="edit_first_cutoff" class="form-control text-sm edit_first_cutoff"/>' +
                        '</div>' +
                        '</div>';

                    var second_cut_off =
                        '<div class="form-group col-md-12">' +
                        '<label class="control-label text-sm">Second Cutoff </label>' +
                        '<div class="input-group input-group-sm">' +
                        '<input type="date" name="edit_second_cutoff" value="' + data.second_cutoff_payment + '" id="edit_second_cutoff" class="form-control text-sm edit_second_cutoff"/>' +
                        '</div>' +
                        '</div>';

                    $(document).on('change keyup', '.edit_second_cutoff, .edit_first_cutoff .edit_terms', function() {

                        var dosp = new Date($('#edit_second_cutoff').val());
                        var number_of_terms = $('#edit_terms').val();
            
                        const terms = [];
            
                        for (let i = 0; i <= 12; i++) {      
            
                            terms[i] = i;
            
                        }
            
                        newDate = moment(new Date(dosp.setMonth(dosp.getMonth() + terms[number_of_terms] - 1))).format('YYYY-MM-DD');
            
                        $('#edit_end_of_loan').val(newDate);

                    });

                    $('#transaction_data').html(first_cut_off + second_cut_off);

                } else if (data.weekly_cutoff_payment != null) {

                    var weekly_cut_off =
                        '<div class="form-group col-md-12">' +
                        '<label class="control-label text-sm">Weekly Cutoff </label>' +
                        '<div class="input-group input-group-sm">' +
                        '<input type="date" name="edit_weekly_cutoff" value="' + data.weekly_cutoff_payment + '" id="edit_weekly_cutoff" class="form-control text-sm edit_weekly_cutoff"/>' +
                        '</div>' +
                        '</div>';

                    var week_day =
                        '<div class="form-group col-md-12">' +
                        '<label class="control-label text-sm">Every day of the Week</label>' +
                        '<div class="input-group input-group-sm">' +
                        '<input type="text" name="editDayOfTheWeek" value="' + data.every_week_day + '" id="editDayOfTheWeek" class="form-control text-sm editDayOfTheWeek" ReadOnly/>' +
                        '</div>' +
                        '</div>';

                    $(document).on('change keyup', '.edit_weekly_cutoff, .edit_terms', function() {

                        var dowp = new Date($('#edit_weekly_cutoff').val());
                        var number_of_terms = $('#edit_terms').val();
            
                        const terms = [];
            
                        for (let i = 0; i <= 12; i++) {      
            
                            terms[i] = i;
            
                        }
            
                        newDate = moment(new Date(dowp.setMonth(dowp.getMonth() + terms[number_of_terms] - 1))).format('YYYY-MM-DD');
            
                        $('#edit_end_of_loan').val(newDate);

                    });

                    $(document).on('change', '#edit_weekly_cutoff', function() {

                        var date = new Date($('#edit_weekly_cutoff').val());
                        var format = moment(date).format('dddd');
                        document.getElementById("editDayOfTheWeek").value = format;
                
                    });

                    $('#transaction_data').html(weekly_cut_off + week_day);

                } else if (data.monthly_cutoff_payment != null) {

                    var monthly_cut_off =
                        '<div class="form-group col-md-12">' +
                        '<label class="control-label text-sm">Monthly Cutoff </label>' +
                        '<div class="input-group input-group-sm">' +
                        '<input type="date" name="edit_monthly_cutoff" value="' + data.monthly_cutoff_payment + '" id="edit_monthly_cutoff" class="form-control text-sm edit_monthly_cutoff"/>' +
                        '</div>' +
                        '</div>';

                    $(document).on('change keyup', '.edit_monthly_cutoff, .edit_terms', function() {

                        var domp = new Date($('#edit_monthly_cutoff').val());
                        var number_of_terms = $('#edit_terms').val();
            
                        const terms = [];
            
                        for (let i = 0; i <= 12; i++) {      
            
                            terms[i] = i;
            
                        }
            
                        newDate = moment(new Date(domp.setMonth(domp.getMonth() + terms[number_of_terms] - 1))).format('YYYY-MM-DD');
            
                        $('#edit_end_of_loan').val(newDate);

                    });

                    $('#transaction_data').html(monthly_cut_off);

                } else if (data.one_time_cutoff_payment != null) {

                    var one_time_cut_off =
                        '<div class="form-group col-md-12">' +
                        '<label class="control-label text-sm">One Time Cutoff </label>' +
                        '<div class="input-group input-group-sm">' +
                        '<input type="date" name="edit_one_time_cutoff" value="' + data.one_time_cutoff_payment + '" id="edit_one_time_cutoff" class="form-control text-sm edit_one_time_cutoff"/>' +
                        '</div>' +
                        '</div>';

                    $(document).on('change keyup', '.edit_one_time_cutoff, .edit_terms', function() {

                        var dootp = new Date($('#edit_one_time_cutoff').val());
                        var number_of_terms = $('#edit_terms').val();
            
                        const terms = [];
            
                        for (let i = 0; i <= 12; i++) {      
            
                            terms[i] = i;
            
                        }
            
                        newDate = moment(new Date(dootp.setMonth(dootp.getMonth() + terms[number_of_terms] - 1))).format('YYYY-MM-DD');
            
                        $('#edit_end_of_loan').val(newDate);

                    });

                    $('#transaction_data').html(one_time_cut_off);

                }

                $('#edit_interest').val(data.interest);
                $('#interestPercentage').text(data.interest_percentage);
                $('#client_id').val(data.client_id);

            },

        });

    });

    $(document).ready(function() {

        $('#edit-client').validate({

            errorPlacement: function(error, element) {

                element.after(error);

            },

            rules: {

                edit_client_name: {
                    required: true
                },

                edit_contact_no: {
                    required: true,
                    maxlength: 11,
                    minlength: 11
                },

                edit_address: {
                    required: true
                },

                edit_work: {
                    required: true
                },

                edit_date_of_application: {
                    required: true
                },

                edit_terms: {
                    required: true
                },

                edit_date_of_release: {
                    required: true
                },

                edit_end_of_loan: {
                    required: true
                },

            },

            messages: {

                edit_client_name: {
                    required: "Field is Required"
                },

                edit_contact_no: {
                    required: "Field is Required",
                    maxlength: "11 digits is required",
                    minlength: "11 digits is required"
                },

                edit_address: {
                    required: "Field is Required"
                },

                edit_work: {
                    required: "Field is Required"
                },

                edit_date_of_application: {
                    required: "Field is Required"
                },

                edit_terms: {
                    required: "Field is Required"
                },

                edit_date_of_release: {
                    required: "Field is Required"
                },

                edit_end_of_loan: {
                    required: "Field is Required"
                },

            },

            submitHandler: function() {

                Swal.fire({
                    text: 'Do you want to save changes this data?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Update',
                    denyButtonText: `Cancel`,
                }).then((result) => {

                    if (result.isConfirmed) {

                        var get_url = 'client/update-client';

                        var id = $(this).data(id);

                        $.ajax({

                            data: $('#edit-client').serialize(),
                            method: 'POST',
                            url: get_url,
                            success: function(data) {

                                if (data.status == 'success') {

                                    $('#edit-client')[0].reset();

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

            },

        });

    });

});