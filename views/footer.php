        </div>
    </div>

</body>
</html>

<!-- JavaScript for Bootstrap Validation -->
<script>
    (function () {
        'use strict';

        // Get all forms with Bootstrap validation
        const forms = document.querySelectorAll('.needs-validation');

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
