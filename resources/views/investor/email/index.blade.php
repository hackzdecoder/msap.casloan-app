<!DOCTYPE html>

<html lang="en-US">

    <head>

        <meta charset="utf-8">

        <style type="text/css">

            body{

                font-family: Arial;

            }

            a{

                text-decoration: none;

            }

            .orange-text{

                color: #32325d !important;

            }

            .blue-background{

                background: #32325d !important;

                color: #fff !important;

                padding: 1px 25px;

                border:1px solid #32325d;

            }

            .img-logo{

                max-width: 400px;

                margin:auto;

            }

            .signature{

                font-weight: bold;

            }

            .signature-logo{

                max-width: 250px;

            }

            .text-center{

                text-align:center;

            }

            .link-btn{

                padding: 10px;

                background: #32325d;

                color: #fff !important;

                text-decoration: none;

                border-radius: 5px;

                border:1px solid #32325d;

            }

            .panel-body{

                border:1px solid #32325d;

                padding: 25px;

            }

        </style>

    </head>

    <body>

        <div class="container">

            <div class="col-md-12">

                <div class="panel panel-default">

                  <div class="panel-heading blue-background text-center" style="border-radius: 10px 10px 0px 0px;"></div>

                  <div class="panel-body">

                        <table style="width: 90%; margin: auto; border-collapse: collapse; border: 0; font-family: arial;">

                            <tr style="background:#FFF; height: 100px; border: 1px solid #ededed;">

                                <td width="30%" style="text-align: center; vertical-align: middle;">MSAP - Monitoring System Access for Partnership</td>

                            </tr>

                            <tr>

                                <td colspan="2" style="padding: 20px; background-color: #ededed;">       

                                    <!-- this is body -->

                                    <h2>Cashout has been requested by:  {!! $name !!} <small>({!! $email !!})</small></h2>
                                    Please login @ <a href="msap.casloan-app.com">msap.casloan-app.com</a>                                    

                                </td>

                            </tr>

                        </table>         

                    </div>

                </div>

            </div>

        </div>

    </body>

</html>