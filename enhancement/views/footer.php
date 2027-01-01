<!-- footer.php -->
</div> <!-- Closes .row -->
</div> <!-- Closes .container-fluid -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.min.js"></script>

<!-- DataTables Bootstrap 5 -->
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/3.2.5/js/dataTables.buttons.min.js"></script>

<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.bootstrap5.min.js"></script>

<!-- JSZip -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<!-- Excel Export -->
<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.html5.min.js"></script>

<script>
    $(document).ready(function () {

        function initialiseTable(tableId, title) {

            if ($(tableId).length) {

                $(tableId).DataTable({

                    autoWidth: false,
                    searching: true,
                    ordering: true,
                    paging: true,
                    pageLength: 10,
                    lengthMenu: [5, 10, 25, 50, 100],

                    layout: {
                        top2End: {
                            buttons: [
                                {
                                    extend: 'excelHtml5',
                                    text: '<i class="bi bi-file-earmark-excel me-1"></i> Export to Excel',
                                    className: 'btn-success',
                                    title: title + ' List',
                                    filename: title,

                                    exportOptions: {
                                        columns: ':not(:last-child)'
                                    }
                                }
                            ]
                        },

                        topStart: 'pageLength',
                        topEnd: 'search',
                        bottomStart: 'info',
                        bottomEnd: 'paging'
                    },

                    columnDefs: [
                        {
                            targets: -1,
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
            }
        }

        initialiseTable('#productTable', 'Products');
        initialiseTable('#customerTable', 'Customers');
        initialiseTable('#staffTable', 'Staffs');
        initialiseTable('#orderTable', 'Orders');

    });
</script>

<!-- Bootstrap Form Validation -->
<script>
    (function () {
        'use strict';

        const forms = document.querySelectorAll('.needs-validation');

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
