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

{{-- <script>
    function groupByInvoiceId(data) {
        const groupedData = [];

        data.forEach(function(customer) {
            customer.details.forEach(function(detail) {
                groupedData.push({
                    // id: customer.id,
                    po_number: customer.po_number,
                    item_info: detail.item_info,
                    description: customer.description,
                    qty: detail.qty,
                    price: detail.price,
                    cost: detail.cost,
                    subtotal: detail.subtotal,
                    tax: detail.tax,
                    total_price: detail.total_price
                });
            });
        });

        return groupedData;
    }

    $(document).ready(function() {
        // Ambil data dari server
        let poData = @json($datapocustomer);

        // Gabungkan data berdasarkan po_number
        let groupedData = groupByInvoiceId(poData);
        
        $('#myTable').DataTable({
            "dom": "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",
            "buttons": [{
                text: '<i class="ri-add-line ri-16px me-md-2 align-baseline"></i><span class="d-md-inline-block d-none">Create Invoice</span>',
                className: 'btn btn-primary waves-effect waves-light',
                action: function(e, dt, button, config) {
                    window.location = 'Create-Invoice';
                }
            }],
            "data": groupedData, // Passing data dari Laravel ke JavaScript
            "columns": [
                // {
                //     "data": "id"
                // },
                {
                    "data": "po_number"
                },
                {
                    "data": "item_info"
                },
                {
                    "data": "description"
                },
                {
                    "data": "qty"
                },
                {
                    "data": "price",
                    "render": function(data, type, row) {
                        return 'Rp ' + data.toLocaleString('id-ID');
                    }
                },
                {
                    "data": "subtotal",
                    "render": function(data, type, row) {
                        return 'Rp ' + data.toLocaleString('id-ID');
                    }
                },
                {
                    "data": "tax",
                    "render": function(data, type, row) {
                        return data + '%'; // Menambahkan tanda % di akhir angka
                    }
                },
                {
                    "data": "total_price",
                    "render": function(data, type, row) {
                        return 'Rp ' + data.toLocaleString('id-ID');
                    }
                },
                {
                    "data": null,
                    "targets": -1,
                    "title": "Actions",
                    "searchable": false,
                    "orderable": false,
                    "render": function(data, type, full, meta) {
                        return (
                            '<div class="dropdown">' +
                            '<a href="javascript:;" class="btn btn-icon btn-sm btn-text-secondary waves-effect waves-light rounded-pill dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"><i class="ri-more-2-line ri-20px"></i></a>' +
                            '<div class="dropdown-menu dropdown-menu-end">' +
                            // '<a href="{{ route('viewpo', ['id' => ' + data.id + ']) }}" class="dropdown-item">Detail</a>' +
                            '<a href="{{ route('editpo', ['id' => ' + data.id + ']) }}" class="dropdown-item">Edit</a>' +
                            '<a href="{{ route('deletepo', ['id' => ' + data.id + ']) }}" class="dropdown-item">Delete</a>' +
                            '</div>' +
                            '</div>'
                        );
                    }
                }
            ]
        });
    });
</script> --}}

<script>
    $(document).ready(function() {
        $('#myTable').DataTable({

            "data": @json($datasurduk), // Passing data dari Laravel ke JavaScript
            "columns": [
                {
                    "data": "no_los"
                },
                {
                    "data": "sales_name"
                },
                {
                    "data": "sales_company"
                },
                {
                    "data": "product_name"
                },
                {
                    "data": "partner_name"
                },
                {
                    "data": "partner_address"
                },
                {
                    "data": "agency_name"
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
                            '<a href="{{ route('detaillattersupport', ['id' => ' + data.id + ']) }}" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-placement="top" title="Detail PO"><i class="ri-eye-line ri-20px"></i></a>' +
                            '<a href="{{ route('deletelattersupport', ['id' => ' + data.id + ']) }}" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-placement="top" title="Edit PO"><i class="ri-delete-bin-7-line ri-20px"></i></a>' +
                            // '<a href="{{ route('deletepo', ['id' => ' + data.id + ']) }}" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill delete-record" data-bs-placement="top" title="Delete PO"><i class="ri-delete-bin-7-line ri-20px"></i></a>' +
                            // '<div class="dropdown">' +
                            // '<a href="javascript:;" class="btn btn-icon btn-sm btn-text-secondary waves-effect waves-light rounded-pill dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"><i class="ri-more-2-line ri-20px"></i></a>' +
                            // '<div class="dropdown-menu dropdown-menu-end">' +
                            // '<a href="{{ route('deletepo', ['id' => ' + data.id + ']) }}" class="dropdown-item">Delete</a>' +
                            // '<a href="{{ route('editpo', ['id' => ' + data.id + ']) }}" class="dropdown-item">Edit</a>' +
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