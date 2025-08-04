$(function(){

    $(document).ready(function() {

        var get_url = 'client/lists';

        $('.datatable').DataTable({
            processing: true,
            serverSide: true,
            bDestroy: true,
            ajax: { url: get_url, },
            columns: [
                { data: 'id', name: 'id', 'visible': false },
                { data: 'reference_no', name: 'reference_no' },
                { data: 'name', name: 'name' },
                { data: 'contact_no', name: 'contact_no' },
                { data: 'address', name: 'address' },
                { data: 'work', name: 'work' },
                { data: 'approval_status', name: 'approval_status' },
                { data: 'loan_status', name: 'loan_status' },
                { data: 'action', name: 'action' },
            ]
        });

    });


    $(document).ready(function(){

        $.extend( $.fn.dataTable.defaults, {
            "order": [[ 1, "asc" ]],
            "language": {
                "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
                "sInfo": "Showing page _PAGE_ of _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
            "sLengthMenu": "Results :  _MENU_",
            },
            "drawCallback": function( settings ) {
                feather.replace();
            }
        });

        feather.replace();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    });

});