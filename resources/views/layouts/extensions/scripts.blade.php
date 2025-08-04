<!-- JScripts -->
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/jqueryv1.2.0-2016.searcheable.ajax-response.js') }}"></script>
<script src="{{ asset('js/jqueryv1.2.0-2016.min.js') }}"></script>

<!-- JScripts CDN -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.0/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/dropzone.js"></script>


<!-- JScript Sweet Alert -->
<script src="{{ asset('plugins/sweet-alerts/dist/sweetalert2.all.min.js') }}"></script>

<!-- JScript DataTable -->
<script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>

<!-- JScripts Controller -->
<script src="{{ asset('js/controller/login.auth.js') }}"></script>
<script src="{{ asset('js/controller/client.lists.js') }}"></script>
<script src="{{ asset('js/controller/client.create.js') }}"></script>
<script src="{{ asset('js/controller/payments.lists.js') }}"></script>
<script src="{{ asset('js/controller/payment.create.js') }}"></script>
<script src="{{ asset('js/controller/slots.lists.js') }}"></script>
<script src="{{ asset('js/controller/slot.create.js') }}"></script>
<script src="{{ asset('js/controller/expenses.lists.js') }}"></script>
<script src="{{ asset('js/controller/investments.lists.js') }}"></script>
<script src="{{ asset('js/controller/cashout.create.js') }}"></script>
<script src="{{ asset('js/controller/system.management.js') }}"></script>
<script src="{{ asset('js/controller/report.lists.js') }}"></script>

@stack('js')
