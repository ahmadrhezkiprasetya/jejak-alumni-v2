//chart //dashboard
import Chart from 'chart.js/auto';

const palette = {
    surface: '#eaeff9',
    text: '#2d3a5a',
    soft: '#5b6888',
    muted: '#8a96b2',
    grid: 'rgba(138, 150, 178, 0.16)',
    primary: '#4f7cff',
    primaryLight: '#6c8cff',
    teal: '#1fc7b0',
    success: '#2fbf71',
    warning: '#f5a524',
    danger: '#f0566a',
    lavender: '#8c7dff',
};

export function initCharts() {
    const dataNode = document.getElementById('admin-charts-data');
    if (!dataNode) {
        return;
    }

    let payload;
    try {
        payload = JSON.parse(dataNode.textContent || '{}');
    } catch {
        return;
    }

    Chart.defaults.font.family = '"Plus Jakarta Sans", "Inter", system-ui, sans-serif';
    Chart.defaults.color = palette.soft;

    const gridOptions = {
        color: palette.grid,
        drawBorder: false,
    };

    const angkatanEl = document.getElementById('chart-angkatan');
    if (angkatanEl && payload.angkatan) {
        new Chart(angkatanEl, {
            type: 'bar',
            data: {
                labels: payload.angkatan.labels,
                datasets: [{
                    label: 'Jumlah Alumni',
                    data: payload.angkatan.values,
                    backgroundColor: palette.primary,
                    hoverBackgroundColor: palette.primaryLight,
                    borderWidth: 0,
                    borderRadius: 10,
                    borderSkipped: false,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, border: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: gridOptions, border: { display: false } },
                },
            },
        });
    }

    const jurusanEl = document.getElementById('chart-jurusan');
    if (jurusanEl && payload.jurusan) {
        new Chart(jurusanEl, {
            type: 'bar',
            data: {
                labels: payload.jurusan.labels,
                datasets: [{
                    label: 'Alumni',
                    data: payload.jurusan.values,
                    backgroundColor: [
                        palette.primary,
                        palette.lavender,
                        palette.teal,
                        palette.warning,
                        palette.danger,
                        palette.success,
                        palette.primaryLight,
                    ],
                    borderWidth: 0,
                    borderRadius: 10,
                    borderSkipped: false,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 }, grid: gridOptions, border: { display: false } },
                    y: { grid: { display: false }, border: { display: false } },
                },
            },
        });
    }

    const statusEl = document.getElementById('chart-status');
    if (statusEl && payload.status) {
        new Chart(statusEl, {
            type: 'doughnut',
            data: {
                labels: payload.status.labels,
                datasets: [{
                    data: payload.status.values,
                    backgroundColor: [palette.teal, palette.warning, palette.primary, palette.danger],
                    borderColor: palette.surface,
                    borderWidth: 4,
                    hoverOffset: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 16,
                        },
                    },
                },
            },
        });
    }

    const eventEl = document.getElementById('chart-event');
    if (eventEl && payload.event) {
        new Chart(eventEl, {
            type: 'bar',
            data: {
                labels: payload.event.labels,
                datasets: [{
                    label: 'Pendaftar',
                    data: payload.event.values,
                    backgroundColor: palette.teal,
                    hoverBackgroundColor: palette.success,
                    borderWidth: 0,
                    borderRadius: 10,
                    borderSkipped: false,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, border: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: gridOptions, border: { display: false } },
                },
            },
        });
    }
}
