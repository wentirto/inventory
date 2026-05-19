<script src="../../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../../assets/vendor/libs/popper/popper.js"></script>
<script src="../../assets/vendor/js/bootstrap.js"></script>
<script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
<script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../../assets/vendor/libs/hammer/hammer.js"></script>
<script src="../../assets/vendor/libs/i18n/i18n.js"></script>
<script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
<script src="../../assets/vendor/js/menu.js"></script>
<script src="../../assets/vendor/libs/moment/moment.js"></script>
<script src="../../assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
<script src="../../assets/vendor/libs/select2/select2.js"></script>
<script src="../../assets/js/main.js"></script>

<script>
    function groupByInvoiceId(data) {
        const groupedData = {};

        data.forEach(function(row) {
            if (!groupedData[row.invoice_id]) {
                groupedData[row.invoice_id] = {
                    id: row.id,
                    invoice_id: row.invoice_id,
                    cust_name: row.cust_name,
                    cost: row.cost,
                    date_issue: row.date_issue,
                    total: row.total,
                    price: row.price,
                    gross_amount: row.gross_amount
                };
            } else {
                groupedData[row.invoice_id].cost += row.cost;
            }
        });

        return Object.values(groupedData);
    }

    $(document).ready(function() {
        let invoiceData = @json($listInvoice);
        let groupedData = groupByInvoiceId(invoiceData);

        $('#myTable').DataTable({
            "data": groupedData,
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "invoice_id"
                },
                {
                    "data": "cust_name"
                },
                {
                    "data": "gross_amount",
                    "render": function(data) {
                        return 'Rp ' + data.toLocaleString('id-ID');
                    }
                },
                {
                    "data": "date_issue",
                    "render": function(data) {
                        var dateObj = new Date(data);
                        var day = dateObj.getDate();
                        var month = dateObj.getMonth() + 1;
                        var year = dateObj.getFullYear();
                        return day + '-' + month.toString().padStart(2, '0') + '-' + year;
                    }
                },
                {
                    "data": "total",
                    "render": function(data) {
                        return 'Rp ' + data.toLocaleString('id-ID');
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let balance = row.gross_amount - row.total;
                        if (balance <= 0) {
                            return '<span class="badge rounded-pill text-capitalized">Paid</span>';
                        } else {
                            return '- Rp. ' + balance.toLocaleString('id-ID');
                        }
                    },
                    "title": "Invoice Status"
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
                            '<a href="javascript:;" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill delete-record" data-bs-placement="top" title="Delete Invoice"><i class="ri-delete-bin-7-line ri-20px"></i></a>' +
                            '<a href="{{ route('viewinvoice', ['id' => ' + data.id + ']) }}" data-bs-toggle="tooltip" class="btn btn-sm btn-icon btn-text-secondary waves-effect waves-light rounded-pill" data-bs-placement="top" title="Preview Invoice"><i class="ri-eye-line ri-20px"></i></a>' +
                            '<div class="dropdown">' +
                            '<a href="javascript:;" class="btn btn-icon btn-sm btn-text-secondary waves-effect waves-light rounded-pill dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"><i class="ri-more-2-line ri-20px"></i></a>' +
                            '<div class="dropdown-menu dropdown-menu-end">' +
                            // '<a href="javascript:;" class="dropdown-item">Download</a>' +
                            '<a href="{{ route('editinvoice', ['id' => ' + data.id + ']) }}" class="dropdown-item">Edit</a>' +
                            '</div>' +
                            '</div>' +
                            '</div>'
                        );
                    }
                }
            ]
        });
    });
</script>
