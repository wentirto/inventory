<script src="../../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../../assets/vendor/libs/popper/popper.js"></script>
<script src="../../assets/vendor/js/bootstrap.js"></script>
<script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
<script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../../assets/vendor/libs/hammer/hammer.js"></script>
<script src="../../assets/vendor/libs/i18n/i18n.js"></script>
<script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
<script src="../../assets/vendor/js/menu.js"></script>
<script src="../../assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
<script src="../../assets/vendor/libs/select2/select2.js"></script>
<script src="../../assets/js/main.js"></script>

<script>
    $(document).ready(function() {
        $('#myTable').DataTable({

            "data": @json($datasph),
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "sales_name"
                },
                {
                    "data": "date_sph",
                    "render": function(data) {
                        var dateObj = new Date(data);
                        var day = dateObj.getDate();
                        var month = dateObj.getMonth() + 1;
                        var year = dateObj.getFullYear();

                        return day + '-' + month.toString().padStart(2, '0') + '-' + year;
                    }
                },
                {
                    "data": "cpny_name"
                },
                {
                    "data": "address_cpny"
                },
                {
                    "data": "project_name"
                },
                {
                    "data": "series"
                },
                {
                    "data": "pixel"
                },
                {
                    "data": "size"
                },
                {
                    "data": "tkdn"
                },
                {
                    "data": null,
                    "targets": -1,
                    "title": "Actions",
                    "searchable": false,
                    "orderable": false,
                    "render": function(data, type, full, meta) {
                        return (
                            '<div class="d-flex align-items-center">' +
                            '<a href="{{ route ('deletesph', ['id' => $data->id]) }}" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill delete-record" data-bs-placement="top" title="Delete Invoice"><i class="ri-delete-bin-7-line ri-20px"></i></a>' +
                            '<a href="{{ route ('editsph', ['id' => $data->id]) }}" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-placement="top" title="Edit SPH"><i class="ri-pencil-line ri-20px"></i></a>' +
                            // '<div class="dropdown">' +
                            // '<a href="javascript:;" class="btn btn-icon btn-sm btn-text-secondary waves-effect waves-light rounded-pill dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"><i class="ri-more-2-line ri-20px"></i></a>' +
                            // '<div class="dropdown-menu dropdown-menu-end">' +
                            // '<a href="javascript:;" class="dropdown-item">Download</a>' +
                            // '<a href="app-invoice-edit.html" class="dropdown-item">Edit</a>' +
                            // '</div>' +
                            // '</div>' +
                            '</div>'
                        );
                    }
                }
            ]
        });
    });
</script>
