<script src="../../assets/vendor/libs/cleavejs/cleave.js"></script>
<script src="../../assets/vendor/libs/cleavejs/cleave-phone.js"></script>
<script src="../../assets/vendor/libs/moment/moment.js"></script>
<script src="../../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../../assets/vendor/libs/popper/popper.js"></script>
<script src="../../assets/vendor/js/bootstrap.js"></script>
<script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
<script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../../assets/vendor/libs/hammer/hammer.js"></script>
<script src="../../assets/vendor/libs/i18n/i18n.js"></script>
<script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
<script src="../../assets/vendor/js/menu.js"></script>
<script src="../../assets/vendor/libs/quill/katex.js"></script>
<script src="../../assets/vendor/libs/quill/quill.js"></script>
<script src="../../assets/vendor/libs/select2/select2.js"></script>
<script src="../../assets/vendor/libs/dropzone/dropzone.js"></script>
<script src="../../assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
<script src="../../assets/vendor/libs/flatpickr/flatpickr.js"></script>
<script src="../../assets/vendor/libs/tagify/tagify.js"></script>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="../../assets/js/main.js"></script>
<script src="../../assets/js/app-ecommerce-product-add.js"></script>

<script>
    $(document).ready(function() {
        // Form Repeater
        var formRepeater = $('.form-repeater');

        if (formRepeater.length) {
            var row = 2;
            var col = 1;
            formRepeater.repeater({
                show: function() {
                    var fromControl = $(this).find('.form-control, .form-select');
                    var formLabel = $(this).find('.form-label');

                    fromControl.each(function(i) {
                        var id = 'form-repeater-' + row + '-' + col;
                        $(fromControl[i]).attr('id', id);
                        $(formLabel[i]).attr('for', id);
                        col++;
                    });

                    row++;
                    $(this).slideDown();
                    $('.select2-container').remove();
                    $('.select2.form-select').select2({
                        placeholder: 'Placeholder text'
                    });
                    $('.select2-container').css('width', '100%');
                    var $this = $(this);
                    select2Focus($this);
                    $('.form-repeater:first .form-select').select2({
                        dropdownParent: $(this).parent(),
                        placeholder: 'Placeholder text'
                    });
                    $('.position-relative .select2').each(function() {
                        $(this).select2({
                            dropdownParent: $(this).closest('.position-relative')
                        });
                    });
                }
            });
        }

        $('#selectType').on('change', function() {
            var selectedType = $(this).val();

            $('#selectSize option').each(function() {
                var optionType = $(this).data('type');
                if (optionType && optionType.includes(selectedType)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });

            $('#selectSize').val('');
        });
    });
</script>