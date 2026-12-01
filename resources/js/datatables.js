//datatable //search
import { DataTable } from 'simple-datatables';

export function initDataTables() {
    const tables = document.querySelectorAll('table[data-datatable]');
    if (!tables.length) {
        return;
    }

    tables.forEach((table) => {
        const paginate = table.dataset.datatablePaginate !== 'false';
        new DataTable(table, {
            searchable: true,
            sortable: true,
            paging: paginate,
            perPage: 10,
            perPageSelect: [10, 25, 50],
            labels: {
                placeholder: 'Cari di tabel...',
                perPage: 'Baris per halaman',
                noRows: 'Belum ada data untuk ditampilkan.',
                noResults: 'Data tidak ditemukan.',
                info: 'Menampilkan {start}-{end} dari {rows} data',
            },
        });
    });
}
