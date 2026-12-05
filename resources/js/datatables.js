//yajra //datatable //search
import $ from 'jquery';
import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';

window.$ = window.jQuery = $;

export function initDataTables() {
    const yajraTables = document.querySelectorAll('table[data-yajra-url]');
    if (!yajraTables.length) {
        return;
    }

    yajraTables.forEach((table) => {
        const ajaxUrl = table.dataset.yajraUrl;
        const columns = JSON.parse(table.dataset.yajraColumns || '[]');
        const filterSelector = table.dataset.filterForm;
        const filterForm = filterSelector ? document.querySelector(filterSelector) : null;

        const dt = new DataTable(table, {
            processing: true,
            serverSide: true,
            ajax: {
                url: ajaxUrl,
                data: (d) => {
                    if (!filterForm) {
                        return;
                    }
                    const formData = new FormData(filterForm);
                    for (const [key, value] of formData.entries()) {
                        d[key] = value;
                    }
                },
            },
            columns,
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                processing: 'Memuat data...',
                search: 'Cari:',
                searchPlaceholder: 'Ketik kata kunci...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data tersedia',
                infoFiltered: '(disaring dari _MAX_ total data)',
                zeroRecords: 'Data tidak ditemukan.',
                emptyTable: 'Belum ada data untuk ditampilkan.',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya',
                },
            },
        });

        if (filterForm) {
            filterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                dt.ajax.reload();
            });
            filterForm.querySelectorAll('select').forEach((sel) => {
                sel.addEventListener('change', () => dt.ajax.reload());
            });
        }
    });
}
