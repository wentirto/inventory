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

            "data": @json($datapovendor), // Passing data dari Laravel ke JavaScript
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "type_product"
                },
                {
                    "data": "description"
                },
                {
                    "data": "quantity"
                },
                {
                    "data": "price"
                },
                {
                    "data": "sub_total"
                },
                {
                    "data": "tax_type"
                },
                {
                    "data": "grand_total"
                },
            ]
        });
    });
</script>
