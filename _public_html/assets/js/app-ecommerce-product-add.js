/**
 * App eCommerce Add Product Script
 */
'use strict';

//Javascript to handle the e-commerce product add page

(function () {
  // Comment editor

  const commentEditor = document.querySelector('.comment-editor'),
  datepickerList = document.querySelectorAll('.dob-picker');
  let quill;

  if (commentEditor) {
    quill = new Quill(commentEditor, {
      modules: {
        toolbar: '.comment-toolbar'
      },
      placeholder: 'Product Description',
      theme: 'snow'
    });
  }

  // Flat Picker Birth Date
  if (datepickerList) {
    datepickerList.forEach(function (datepicker) {
      datepicker.flatpickr({
        monthSelectorType: 'static'
      });
    });
  }

  // Handle form submission
  const form = document.querySelector('form'); // Ganti dengan selector form Anda

  if (form) {
    form.addEventListener('submit', function (e) {
      // Update hidden input with content from Quill editor
      const descriptionInput = document.getElementById('description-input');
      descriptionInput.value = quill.root.innerHTML; // Get the content as HTML
    });
  }

})();

