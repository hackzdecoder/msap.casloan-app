$(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var get_url = "login/auth";

    var form = $("#login-form");

    form.validate({

        errorPlacement: function (error, element) {

            element.after(error);

        },

        rules: {
            email: {
                required: true
            },
            password: {
                required: true
            }
        },

        messages: {
            email: {
                required: "This field is required."
            },
            password: {
                required: "This field is required."
            }
        },

        submitHandler: function(form) {

            $('#errEmail').html();

            $.ajax({

                url: get_url,
                method: "POST",
                dataType: 'json',
                data: {
                    email: $("#email").val(),
                    password: $("#password").val(),
                },

                beforeSend: function(){
                    $('.btn-login').html('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2 text-white"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg>  <span>Logging In...</span>').attr('disabled','disabled');
                },
                complete: function(){
                    $('.btn-login').html('Login').removeAttr('disabled');
                },
                success: function(response) {
                    if (response.credential) {
                        $('#errEmail').removeAttr('style');
                        $('#errEmail').html(response.credential);
                    }
                    if (response.route) {
                        window.location.replace(response.route);
                    }
                }

            });

        }

    });

});