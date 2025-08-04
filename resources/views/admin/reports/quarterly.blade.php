@extends('layouts.app')

@section('content')
<div class="header bg-gradient-primary mt--4 py-7 py-lg-9">
    <div class="container mt--3">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow border-0 login-box">
                    <div class="card-header">
                        <label class="font-weight-bold"><span class="fas fa-file-alt"></span> {{ __('Quarterly Report Summary') }}</label>
                    </div>
                    <div class="form-group mr-4 mt-5">
                        <div class="col-12 text-right">
                            <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#first_quarter" data-backdrop="static" data-keyboard="false">1st Quarter Profit</a>
                            <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#second_quarter" data-backdrop="static" data-keyboard="false">2nd Quarter Profit</a>
                            <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#third_quarter" data-backdrop="static" data-keyboard="false">3rd Quarter Profit</a>
                            <a href="#" class="btn btn-default btn-sm" data-toggle="modal" data-target="#fourth_quarter" data-backdrop="static" data-keyboard="false">4th Quarter Profit</a>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <div class="table align-items-center table-responsive">
                            <table class="dataTable-admin-quarterly-report table-bordered col-md-12">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Client Name</th>                                            
                                        <th>Loan Amount</th>
                                        <th>Date Released</th>
                                        <th>Terms</th>
                                        <th>Loan Interest</th>
                                        <th>Penalty</th>
                                        <th>Interest Amount</th>
                                        <th>Total Ammortization</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-left text-default"></tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Client Name</th>
                                        <th>Loan Amount</th>
                                        <th>Date Released</th>
                                        <th>Terms</th>
                                        <th>Loan Interest</th>
                                        <th>Penalty</th>
                                        <th>Interest Amount</th>
                                        <th>Total Ammortization</th>
                                        <th>Status</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-xl-12 text-sm">
                                <div class="copyright text-center text-muted" style="margin-top: -12px">
                                    &copy; {{ now()->year }} <a href="#" class="font-weight-bold" target="_blank">CAS Loan & Financial Support Services</a>
                                    <a hidden href="#" class="font-weight-bold" target="_blank">Team</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="first_quarter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">First Quarter Breakdown</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group text-center">
                        <strong>January - March</strong>
                    </div>
                    <div class="form-group table table-responsive  col-md-12 ">
                        <table class="table-bordered col-md-12">
                            <tr>
                                <td>Total Released</td>
                                <td>Total Interest</td>
                                <td>Total Penalties</td>
                                <td>Total Principal</td>
                                <td>Total Remaining Collections</td>
                            </tr>
                            <tr>
                                <td>{{ number_format($f_total_released, 2, '.', ',') }}</td>
                                <td>{{ number_format($f_total_interest, 2, '.', ',') }}</td>
                                <td>{{ number_format($f_total_penalty, 2, '.', ',') }}</td>
                                <td>{{ number_format($f_total_principal, 2, '.', ',') }}</td>
                                <td>{{ number_format(abs($f_total_released - $f_total_principal), 2, '.', ',') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="form-group mt-n5">
                        <div class="col-md-6">
                            <table class="table-borderless col-12">
                                <tr>
                                    <td colspan="2"><strong>Initial Breakdown</strong></td>
                                </tr>
                                <tr>
                                    <td>Total Interest Added</td>
                                    <td>{{ number_format($f_total_interest, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Total Penalties Added</td>
                                    <td>{{ number_format($f_total_penalty, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Total Net Sales</td>
                                    <td>{{ number_format(abs($f_total_penalty + $f_total_interest), 2, '.', ',') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="second_quarter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Second Quarter Breakdown</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group text-center">
                        <strong>April - June</strong>
                    </div>
                    <div class="form-group table table-responsive  col-md-12 ">
                        <table class="table-bordered col-md-12">
                            <tr>
                                <td>Total Released</td>
                                <td>Total Interest</td>
                                <td>Total Penalties</td>
                                <td>Total Principal</td>
                                <td>Total Remaining Collections</td>
                            </tr>
                            <tr>
                                <td>{{ number_format($s_total_released, 2, '.', ',') }}</td>
                                <td>{{ number_format($s_total_interest, 2, '.', ',') }}</td>
                                <td>{{ number_format($s_total_penalty, 2, '.', ',') }}</td>
                                <td>{{ number_format($s_total_principal, 2, '.', ',') }}</td>
                                <td>{{ number_format(abs($s_total_released - $s_total_principal), 2, '.', ',') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="form-group mt-n5">
                        <div class="col-md-6">
                            <table class="table-borderless col-12">
                                <tr>
                                    <td colspan="2"><strong>Initial Breakdown</strong></td>
                                </tr>
                                <tr>
                                    <td>Total Interest Added</td>
                                    <td>{{ number_format($s_total_interest, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Total Penalties Added</td>
                                    <td>{{ number_format($s_total_penalty, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Total Net Sales</td>
                                    <td>{{ number_format(abs($s_total_penalty + $s_total_interest), 2, '.', ',') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="third_quarter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">3rd Quarter Breakdown</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group text-center">
                        <strong>July - September</strong>
                    </div>
                    <div class="form-group table table-responsive  col-md-12 ">
                        <table class="table-bordered col-md-12">
                            <tr>
                                <td>Total Released</td>
                                <td>Total Interest</td>
                                <td>Total Penalties</td>
                                <td>Total Principal</td>
                                <td>Total Remaining Collections</td>
                            </tr>
                            <tr>
                                <td>{{ number_format($t_total_released, 2, '.', ',') }}</td>
                                <td>{{ number_format($t_total_interest, 2, '.', ',') }}</td>
                                <td>{{ number_format($t_total_penalty, 2, '.', ',') }}</td>
                                <td>{{ number_format($t_total_principal, 2, '.', ',') }}</td>
                                <td>{{ number_format(abs($t_total_released - $t_total_principal), 2, '.', ',') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="form-group mt-n5">
                        <div class="col-md-6">
                            <table class="table-borderless col-12">
                                <tr>
                                    <td colspan="2"><strong>Initial Breakdown</strong></td>
                                </tr>
                                <tr>
                                    <td>Total Interest Added</td>
                                    <td>{{ number_format($t_total_interest, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Total Penalties Added</td>
                                    <td>{{ number_format($t_total_penalty, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Total Net Sales</td>
                                    <td>{{ number_format(abs($t_total_penalty + $t_total_interest), 2, '.', ',') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="fourth_quarter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">4th Quarter Breakdown</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group text-center">
                        <strong>October - December</strong>
                    </div>
                    <div class="form-group table table-responsive  col-md-12 ">
                        <table class="table-bordered col-md-12">
                            <tr>
                                <td>Total Released</td>
                                <td>Total Interest</td>
                                <td>Total Penalties</td>
                                <td>Total Principal</td>
                                <td>Total Remaining Collections</td>
                            </tr>
                            <tr>
                                <td>{{ number_format($ft_total_released, 2, '.', ',') }}</td>
                                <td>{{ number_format($ft_total_interest, 2, '.', ',') }}</td>
                                <td>{{ number_format($ft_total_penalty, 2, '.', ',') }}</td>
                                <td>{{ number_format($ft_total_principal, 2, '.', ',') }}</td>
                                <td>{{ number_format(abs($ft_total_released - $ft_total_principal), 2, '.', ',') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="form-group mt-n5">
                        <div class="col-md-6">
                            <table class="table-borderless col-12">
                                <tr>
                                    <td colspan="2"><strong>Initial Breakdown</strong></td>
                                </tr>
                                <tr>
                                    <td>Total Interest Added</td>
                                    <td>{{ number_format($ft_total_interest, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Total Penalties Added</td>
                                    <td>{{ number_format($ft_total_penalty, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td>Total Net Sales</td>
                                    <td>{{ number_format(abs($ft_total_penalty + $ft_total_interest), 2, '.', ',') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <div hidden="true" class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
</div>
@endsection
