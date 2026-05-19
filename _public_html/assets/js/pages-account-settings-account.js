/**
 * Account Settings - Account
 */

'use strict';

document.addEventListener('DOMContentLoaded', function () {
  const fileInput = document.querySelector('.account-file-input'),
        resetFileInput = document.querySelector('.account-image-reset'),
        accountUserImage = document.getElementById('uploadedAvatar');

    if (accountUserImage) {
        const resetImage = accountUserImage.src;
        fileInput.onchange = () => {
            if (fileInput.files[0]) {
                accountUserImage.src = URL.createObjectURL(fileInput.files[0]);
            }
        };
        resetFileInput.onclick = () => {
            fileInput.value = '';
            accountUserImage.src = resetImage;
        };
    }

    // Form Validation
    const formAccSettings = document.querySelector('#formAccountSettings');
    if (formAccSettings) {
        formAccSettings.addEventListener('submit', function (event) {
            event.preventDefault(); // Prevent default form submission

            // Simple validation, extendable as needed
            const firstname = document.querySelector('#firstname').value.trim();
            const lastname = document.querySelector('#lastname').value.trim();
            const email = document.querySelector('#email').value.trim();

            if (!firstname || !lastname || !email) {
                alert('Semua kolom wajib diisi.');
                return;
            }

            // Jika semua validasi lolos, submit form
            formAccSettings.submit();
        });
    }
});

// Select2 (jquery)
$(function () {
  var select2 = $('.select2');
  // For all Select2
  if (select2.length) {
    select2.each(function () {
      var $this = $(this);
      select2Focus($this);
      $this.wrap('<div class="position-relative"></div>');
      $this.select2({
        dropdownParent: $this.parent()
      });
    });
  }
});
