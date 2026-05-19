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
{{-- <script src="../../assets/js/app-ecommerce-product-list.js"></script> --}}
<script>
    $(document).ready(function() {
        $('#myTable').DataTable({

            "data": @json($data1), // Passing data dari Laravel ke JavaScript
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "p_name"
                },
                {
                    "data": "type"
                },
                {
                    "data": "size"
                },
                {
                    "data": "p_sn"
                },
                {
                    "data": "p_pn"
                },
                {
                    "data": "unit"
                },
                {
                    "data": "qty"
                },
                {
                    "data": "weight"
                },
                {
                    "data": "description"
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
                            '<a href="/Delete-Product/' + full.id + '" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill delete-record" data-bs-placement="top" title="Delete Product"><i class="ri-delete-bin-7-line ri-20px"></i></a>' +
                            '<a href="/Edit-Product/' + full.id + '" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-placement="top" title="Edit Product"><i class="ri-pencil-line ri-20px"></i></a>' +
                            // '<div class="dropdown">' +
                            // '<a href="javascript:;" class="btn btn-icon btn-sm btn-text-secondary waves-effect waves-light rounded-pill dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"><i class="ri-more-2-line ri-20px"></i></a>' +
                            // '<div class="dropdown-menu dropdown-menu-end">' +
                            // '<a href="javascript:;" class="dropdown-item">Download</a>' +
                            // '<a href="{{ route ('editproduct', ['id' => $data->id] ) }}" class="dropdown-item">Edit</a>' +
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
<script>
    $(document).ready(function() {
        $('#myTable2').DataTable({

            "data": @json($data2), // Passing data dari Laravel ke JavaScript
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "p_name"
                },
                {
                    "data": "type"
                },
                {
                    "data": "size"
                },
                {
                    "data": "p_sn"
                },
                {
                    "data": "p_pn"
                },
                {
                    "data": "unit"
                },
                {
                    "data": "qty"
                },
                {
                    "data": "weight"
                },
                {
                    "data": "description"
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
                            '<a href="/Delete-Product/' + full.id + '" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill delete-record" data-bs-placement="top" title="Delete Product"><i class="ri-delete-bin-7-line ri-20px"></i></a>' +
                            '<a href="/Delete-Demage-Product/' + full.id + '" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-placement="top" title="Edit Product"><i class="ri-pencil-line ri-20px"></i></a>' +
                            // '<div class="dropdown">' +
                            // '<a href="javascript:;" class="btn btn-icon btn-sm btn-text-secondary waves-effect waves-light rounded-pill dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"><i class="ri-more-2-line ri-20px"></i></a>' +
                            // '<div class="dropdown-menu dropdown-menu-end">' +
                            // '<a href="javascript:;" class="dropdown-item">Download</a>' +
                            // '<a href="{{ route ('editdamageproduct', ['id' => $data->id]) }}" class="dropdown-item">Edit</a>' +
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
