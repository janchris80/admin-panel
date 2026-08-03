<?php
$active = 'permission';
$title = 'Permission | Imagine Web LLC';
?>

<h1 class='underline text-lg font-bold text-primary'>Permissions</h1>

<div class="card">
    <div class="card-body">
        <table class="table w-full table-bordered table-hover" id="user-table">
        </table>
    </div>
</div>

<script>
    $(document).ready(function () {
        console.log($('input[name="_csrf_token"]').val());
        $('#user-table').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthMenu: [10, 25, 50],
            pageLength: 10,
            processing: true,
            serverSide: true,
            ajax: {
                url: "/api/user",
                type: "POST",
                data: function (d) {

                    //d.extraParam = "value"; // Send additional data to the server
                    d._csrf_token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                },
            },
            columns: [
                { data: 'id', title: 'ID' },       // Maps to `id` field in the data source
                { data: 'name', title: 'Name' },   // Maps to `name` field
                { data: 'email', title: 'Email' }, // Maps to `email` field
                { data: 'actions', title: 'Actions', orderable: false, searchable: false } // Custom actions column
            ],
            columnDefs: [
                {targets: 0, orderable: false}, // Disable ordering for the first column
                {targets: 1, visible: false},  // Hide the second column
            ],
            dom: 'Bfrtip',
            buttons: ["copy", "csv", "excel", "pdf", "print"],
            language: {
                search: "Search here:",
                lengthMenu: "Show _MENU_ rows",
            },
            rowCallback: function (row, data) {
                console.log(row, data)
                if (data[4] > 50) {
                    $(row).addClass('highlight');
                }
            },
        });
    });

</script>