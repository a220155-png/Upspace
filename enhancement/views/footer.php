<!-- footer.php -->
    </div> <!-- Closes .row -->
  </div> <!-- Closes .container-fluid -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
      (function () {
          'use strict';
   
          // Get all forms with Bootstrap validation
          const forms = document.querySelectorAll('.needs-validation');
          console.log("validation script loaded, forms found:", forms.length);
   
          // Apply validation to each form
          Array.from(forms).forEach(function (form) {
              form.addEventListener('submit', function (event) {
   
                  if (!form.checkValidity()) {
                      event.preventDefault();
                      event.stopPropagation();
                  }
   
                  form.classList.add('was-validated');
   
              }, false);
          });
   
      })();
  </script>
</body>
</html>
