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

            "data": @json($databast), // Passing data dari Laravel ke JavaScript
            "columns": [{
                    "data": "no_po"
                },
                {
                    "data": "first_party"
                },
                {
                    "data": "first_position"
                },
                {
                    "data": "second_party"
                },
                {
                    "data": "second_position"
                },
                {
                    "data": "date",
                    "render": function(data) {
                        var dateObj = new Date(data);

                        // Array untuk hari dalam bahasa Indonesia
                        var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat',
                            'Sabtu'
                        ];

                        // Array untuk bulan dalam bahasa Indonesia
                        var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                            'Juli', 'Agustus', 'September', 'Oktober', 'November',
                            'Desember'
                        ];

                        // Mendapatkan hari, bulan, dan tahun
                        var dayName = days[dateObj.getDay()]; // Nama hari
                        var day = dateObj.getDate(); // Tanggal
                        var month = months[dateObj.getMonth()]; // Nama bulan
                        var year = dateObj.getFullYear(); // Tahun

                        // Format akhir: Hari Rabu, 2 Agustus 2024
                        return dayName + ', ' + day + ' ' + month + ' ' + year;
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
