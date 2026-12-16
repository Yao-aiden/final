const table = document.querySelector('table[data-list]');

if (table && window.jQuery && $.fn.DataTable) {
    // The PHP fallback spans all columns. DataTables renders its own empty row.
    $(table).find('tbody td[colspan]').closest('tr').remove();

    $(table).DataTable({
        order: [],
        pageLength: 10,
        searching: true,
        ordering: true,
        paging: true,
        layout: {
            top2End: {
                buttons: [{
                    extend: 'excelHtml5',
                    text: 'Export to Excel',
                    className: 'btn-success',
                    filename: table.dataset.list,
                    sheetName: table.dataset.list,
                    title: null,
                    exportOptions: {
                        columns: ':not(:last-child)',
                        modifier: { search: 'applied', order: 'applied', page: 'all' },
                        escapeExcelFormula: true
                    }
                }]
            }
        },
        columnDefs: [
            { targets: -1, orderable: false, searchable: false }
        ]
    });
}
