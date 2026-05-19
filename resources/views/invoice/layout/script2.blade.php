<script src="../../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../../assets/vendor/libs/popper/popper.js"></script>
<script src="../../assets/vendor/js/bootstrap.js"></script>
<script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
<script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../../assets/vendor/libs/hammer/hammer.js"></script>
<script src="../../assets/vendor/libs/i18n/i18n.js"></script>
<script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
<script src="../../assets/vendor/js/menu.js"></script>
<script src="../../assets/vendor/libs/flatpickr/flatpickr.js"></script>
<script src="../../assets/vendor/libs/cleavejs/cleave.js"></script>
<script src="../../assets/vendor/libs/cleavejs/cleave-phone.js"></script>
<script src="../../assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
<script src="../../assets/js/main.js"></script>
{{-- <script src="../../assets/js/offcanvas-send-invoice.js"></script> --}}
<script src="../../assets/js/app-invoice-add.js"></script>

<script>
    document.getElementById('customer-select').addEventListener('change', function() {
        // Ambil elemen yang dipilih
        var selectedOption = this.options[this.selectedIndex];

        // Ambil alamat dari atribut data-address
        var address = selectedOption.getAttribute('data-address');
        var city = selectedOption.getAttribute('data-city');
        var phone = selectedOption.getAttribute('data-phone');
        var address2 = selectedOption.getAttribute('data-address2');
        var city2 = selectedOption.getAttribute('data-city2');
        var phone2 = selectedOption.getAttribute('data-phone2');
        var price = parseInt(selectedOption.getAttribute('data-price'));

        // Perbarui konten <p> dengan alamat
        document.getElementById('customer-address').textContent = address;
        document.getElementById('customer-city').textContent = city;
        document.getElementById('customer-phone').textContent = phone;
        document.getElementById('customer-address2').textContent = address2;
        document.getElementById('customer-city2').textContent = city2;
        document.getElementById('customer-phone2').textContent = phone2;
        document.getElementById('price').textContent = price.toLocaleString('id-ID', {
            style: 'currency',
            currency: 'IDR'
        });
    });
</script>

<script>
    // Get references to the input elements and the total element
    const subtotalInput = document.getElementById('subtotal');
    const discountInput = document.getElementById('discount');
    const taxInput = document.getElementById('tax');
    const totalElement = document.getElementById('total');

    // Add event listeners to the input elements
    subtotalInput.addEventListener('input', calculateTotal);
    discountInput.addEventListener('input', calculateTotal);
    taxInput.addEventListener('input', calculateTotal);

    // Function to calculate and update the total
    function calculateTotal() {
        // Get the input values
        const subtotal = parseFloat(subtotalInput.value) || 0;
        const discountPercentage = parseFloat(discountInput.value) || 0;
        const taxPercentage = parseFloat(taxInput.value) || 0;

        // Calculate the discount amount
        const discountAmount = (subtotal * discountPercentage) / 100;

        // Calculate the discounted subtotal
        const discountedSubtotal = subtotal - discountAmount;

        // Calculate the tax amount
        const taxAmount = (discountedSubtotal * taxPercentage) / 100;

        // Calculate the total
        const total = discountedSubtotal + taxAmount;

        const totalFormatted = new Intl.NumberFormat('id-ID').format(total);

        // Update the total element
        totalElement.textContent = "Rp " + totalFormatted;

    }
</script>

<script>
    var i = 0;
    $('#add').click(function() {
        ++i;

        const repeaterWrapper = $('<div class="repeater-wrapper"></div>');

        const content =
        `</br>
        </br>
        <div class="d-flex border rounded position-relative pe-0">
            <div class="row w-100 p-5 gx-5">
                <div class="col-md-4 col-12 mb-md-0 mb-4">
                    <p class="h6 repeater-title">Item</p>
                    <select class="form-select item-details mb-5" name="inputs[`+i+`][product_name]">
                        <option selected disabled>Select Item</option>
                        @foreach ($product as $pr)
                            <option value="{{ $pr->p_name }}">{{ $pr->p_name }}</option>
                        @endforeach
                    </select>
                    <textarea class="form-control" rows="2" placeholder="Item Information" name="inputs[`+i+`][item_info]"></textarea>
                </div>
                <div class="col-md-3 col-12 mb-md-0 mb-4">
                    <p class="h6 repeater-title">Cost</p>
                    <input type="text" class="form-control invoice-item-price mb-5" placeholder="Rp" min="12" name="inputs[`+i+`][cost]">
                </div>
                <div class="col-md-2 col-12 mb-md-0 mb-4">
                    <p class="h6 repeater-title">Qty</p>
                    <input type="text" class="form-control invoice-item-qty" placeholder="0" min="1" max="50" name="inputs[`+i+`][qty]">
                </div>
                <div class="col-md-3 col-12 pe-0">
                    <p class="h6 repeater-title">Price</p>
                    <input type="text" class="form-control invoice-item-price mb-5" placeholder="Rp" min="12" name="inputs[`+i+`][price]">
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-danger remove-table-row">
                <i class="ri-delete-bin-2-fill"></i> Remove
            </button>
        </div>`;

        repeaterWrapper.append(content);

        $('#table').append(repeaterWrapper);
    });

    $(document).on('click', '.remove-table-row', function() {
        $(this).closest('.repeater-wrapper').remove();
    });
</script>
