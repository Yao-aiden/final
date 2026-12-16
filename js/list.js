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
        columnDefs: [
            { targets: -1, orderable: false, searchable: false }
        ]
    });
}
