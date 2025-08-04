$(function() {

    $(document).ready(function() {

        $('#create-capital').validate({

            errorPlacement: function(error, element) {

                element.after(error);

            },

            rules: {

                capital_amount: {
                    required: true
                },

            },

            messages: {

                capital_amount: {
                    required: "Field is Required"
                },

            },

            submitHandler: function() {

                Swal.fire({
                    icon: 'question',
                    text: 'Do you want to add capital?',
                    showCancelButton: true,
                    confirmButtonText: `Add Capital`,
                    denyButtonText: `Cancel`,
                }).then((result) => {

                    /* Read more about isConfirmed, isDenied below */

                    if (result.isConfirmed) {

                        // Swal.fire({
                        //     text: 'You cannot add capital for now',
                        //     icon: 'warning',
                        //     confirmButtonText: 'Close'
                        // })

                        get_url = '../system-management/add-capital';

                        $.ajax({

                            data: $("#create-capital").serialize(),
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
                                        window.location.href = "../dashboard/";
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
                            html: 'Registration has been cancelled',
                            confirmButtonText: 'Close'
                        })

                    }

                })

            },

        });


        var get_url = '../dashboard/capital-lists';

        $('.dataTable-system-capital-lists').DataTable({

            processing: true,
            serverSide: true,
            order: [
                [0, 'desc']
            ],
            bDestroy: true,
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'amount', name: 'amount' },
                { data: 'date_of_deposit', name: 'date_of_deposit' },
                { data: 'action', name: 'action' },
            ]

        });

    });

    $(document).ready(function() {

        $(document).on('click', '.loan_management, .system_user_management, .sales_management, .expenses', function() {

            Swal.fire({
                icon: "warning",
                html: 'Preview is not available',
                confirmButtonText: 'Close'
            })

        })

    });

    $(document).on('click', '.termsAndCondition', '.investor_salest_report, .investor_breakdowns, .investor_investments, .investor_view_details', function() {

        Swal.fire({
            icon: "warning",
            html: 'You cannot access this site please contact <br/> IT Support for assistance',
            confirmButtonText: 'Close'
        })

    });

    $(document).on('click', '.admin_system_users, .view-details, .print_soa', function() {

        Swal.fire({
            icon: "warning",
            html: 'This site is temporary unavailable',
            confirmButtonText: 'Close'
        })

    });

    $(document).on('click', '.accounting_loan_summary, .accounting_collab', function() {

        Swal.fire({
            icon: "warning",
            html: 'This site is temporary unavailable',
            confirmButtonText: 'Close'
        })

    });

    $(document).on('click', '.my_profile', function() {

        Swal.fire({
            icon: "warning",
            html: 'You cannot change your profile, please contact <br/> IT Support for assistance',
            confirmButtonText: 'Close'
        })

    });

    $(document).on('click', '.change_password', function() {

        Swal.fire({
            icon: "warning",
            html: 'You cannot change your password here, please logout and reset your password',
            confirmButtonText: 'Close'
        })

    });

    $(document).on('click', '#btn_change', function(e) {

        e.preventDefault();

        Swal.fire({
            icon: "warning",
            html: 'You cannot change for now',
            confirmButtonText: 'Close'
        })

    });

    $(document).on('click', '#upgrade_account', function() {

        Swal.fire({
            icon: "warning",
            html: 'Upgrade account is not yet available, please contact <br/> IT Support for assistance',
            confirmButtonText: 'Close'
        })

    });

    $(document).on('click', '#view_info', function() {

        Swal.fire({
            icon: "warning",
            html: 'You cannot access this site please contact <br/> IT Support for assistance',
            confirmButtonText: 'Close'
        })

    });

});

function openTab(evt, tabLink) {

    var i, tabcontent, tablinks;

    tabcontent = document.getElementsByClassName("tabcontent");

    for (i = 0; i < tabcontent.length; i++) {

        tabcontent[i].style.display = "none";

    }
    tablinks = document.getElementsByClassName("tablinks");

    for (i = 0; i < tablinks.length; i++) {

        tablinks[i].className = tablinks[i].className.replace(" active", "");

    }

    document.getElementById(tabLink).style.display = "block";
    evt.currentTarget.className += " active";
}

// document.getElementById("loan_management").click();
$('#loan_management').click();