<!-- Bootstrap -->

<!-- CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.css" integrity="sha512-f8gN/IhfI+0E9Fc/LKtjVq4ywfhYAVeMGKsECzDUHcFJ5teVwvKTqizm+5a84FINhfrgdvjX8hEJbem2io1iTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/dropzone.css" />


<!-- CDN Fonts -->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
<link rel="dns-prefetch" href="//fonts.gstatic.com">

<!-- Stylesheets -->

<!-- Icons -->
<link href="{{ asset('argon') }}/img/brand/cas.png" rel="icon" type="image/ico">

<!-- Fonts -->
<link href="{{ asset('argon') }}/vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
<link href="{{ asset('argon') }}/vendor/nucleo/css/nucleo.css" media="screen"  rel="stylesheet">
<link href="{{ asset('argon') }}/css/argon.css?v=1.0.0" rel="stylesheet">

<!-- Sweet Alerts -->
<link src="{{ asset('plugins/sweet-alerts/dist/sweetalert2.css') }}"></link>

<!-- DataTable -->
<link href="{{ asset('plugins/table/datatable/datatables.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('plugins/table/datatable/dt-global_style.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('plugins/table/datatable/custom_dt_custom.css') }}" rel="stylesheet" type="text/css">


<!-- Custom CSS -->

<style>

    .ui-menu {
        list-style: none;
        padding: 0;
        margin: 0;
        display: block;
        outline: 0;
        background-color: white;
        width: 15%;
        border: 1px solid gray;
    }

    .ui-menu .ui-menu {
        position: absolute;
    }

    .ui-menu .ui-menu-item {
        margin: 0;
        cursor: pointer;
        /* support: IE10, see #8844 */
        list-style-image: url("data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7");
    }

    .ui-menu .ui-menu-item-wrapper {
        position: relative;
        padding: 3px 1em 3px .4em;
    }

    .ui-menu .ui-menu-divider {
        margin: 5px 0;
        height: 0;
        font-size: 0;
        line-height: 0;
        border-width: 1px 0 0 0;
    }

    .ui-menu .ui-state-focus,
    .ui-menu .ui-state-active {
        margin: -1px;
    }

    /* icon support */
    .ui-menu-icons {
        position: relative;
    }

    .ui-menu-icons .ui-menu-item-wrapper {
        padding-left: 2em;
    }

    /* left-aligned */
    .ui-menu .ui-icon {
        position: absolute;
        top: 0;
        bottom: 0;
        left: .2em;
        margin: auto 0;
    }

    /* right-aligned */
    .ui-menu .ui-menu-icon {
        left: auto;
        right: 0;
    }


    /* Error Element */    
    .errorTypeOfLoan, 
    .errorTerms, 
    .errorLoanAmount, 
    .errorRequiredLoanAmount, 
    .errorNumericAccept, 
    .errorUncheckedRequirements, 
    .errorFirstCutoff, 
    .errorSecondCutoff, 
    .errorWeeklyCutoff, 
    .errorMonthlyCutoff, 
    .errorOneTimePayment,
    .errorSelectOneTimePayment,
    .errorOneTimeInterest,
    .errorFullName,
    .errorContactNo,
    .errorEmailAddress,
    .errorAddress,
    .errorSlot,
    .errorTransferType,
    .errorInvestorType,
    .errorBankAccount,
    .errorMoneyTransfer,
    .errorAccountName,
    .errorAccountNo,
    .errorValidID {

        display : none;
        color : red;

    }
    
    .jumbotron {

        padding: 20px;

    }

    /* @page { 
        
        size: landscape;
        
    } */

    /* Style the tab */
    .tab {
        overflow: hidden;
        border: 1px solid #ccc;
        background-color: #f1f1f1;
    }

    /* Style the buttons inside the tab */
    .tab button {
        background-color: inherit;
        float: left;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 14px 16px;
        transition: 0.3s;
        font-size: 17px;
    }

    /* Change background color of buttons on hover */
    .tab button:hover {
        background-color: #ddd;
    }

    /* Create an active/current tablink class */
    .tab button.active {
    background-color: #ccc;
    }

    /* Style the tab content */
    .tabcontent {
        display: none;
        padding: 6px 12px;
        border: 1px solid #ccc;
        border-top: none;
    }

    .dz-remove {

        color: red;

    }

</style>