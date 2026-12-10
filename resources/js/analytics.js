import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const root = document.getElementById('analytics');

// Ambil warna dari variabel CSS tema yang sedang aktif
const css = (name) =>
    getComputedStyle(document.documentElement).getPropertyValue(name).trim();

// '#2563eb' + alpha -> '#2563eb33' (hanya untuk warna hex 6 digit)
const withAlpha = (color, alpha) =>
    /^#[0-9a-f]{6}$/i.test(color) ? color + alpha : color;

let charts = [];

function build() {
    charts.forEach((chart) => chart.destroy());
    charts = [];

    const data = JSON.parse(root.dataset.charts);

    const primary = css('--primary') || '#2563eb';
    const text    = css('--text') || '#0f172a';
    const muted   = css('--muted') || '#64748b';
    const border  = css('--border') || '#e2e8f0';

    Chart.defaults.color = muted;
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;

    const grid = { color: border };
    const base = { responsive: true, maintainAspectRatio: false };

    // Menampilkan NILAI di ujung batang / titik garis
    const valueLabels = {
        id: 'valueLabels',
        afterDatasetsDraw(chart) {
            const { ctx } = chart;
            const horizontal = chart.options.indexAxis === 'y';

            ctx.save();
            ctx.font = '600 12px sans-serif';
            ctx.fillStyle = text;
            ctx.textBaseline = 'middle';

            chart.data.datasets.forEach((dataset, i) => {
                chart.getDatasetMeta(i).data.forEach((element, index) => {
                    const value = dataset.data[index];
                    if (value === null || value === undefined) return;

                    if (horizontal) {
                        ctx.textAlign = 'left';
                        ctx.fillText(value, element.x + 6, element.y);
                    } else {
                        ctx.textAlign = 'center';
                        ctx.fillText(value, element.x, element.y - 12);
                    }
                });
            });

            ctx.restore();
        },
    };

    const title = (label) => ({
        display: true,
        text: label,
        color: text,
        font: { weight: '700', size: 13 },
    });

    // GRAFIK 1 (batang horizontal): Enrollment per Course
    charts.push(new Chart(document.getElementById('chartPerCourse'), {
        type: 'bar',
        data: {
            labels: data.perCourse.labels,
            datasets: [{
                label: 'Jumlah enrollment',
                data: data.perCourse.data,
                backgroundColor: primary,
                borderRadius: 6,
            }],
        },
        options: {
            ...base,
            indexAxis: 'y',
            layout: { padding: { right: 28 } },
            plugins: {
                title: title('Jumlah enrollment per course'),
                legend: { position: 'bottom', labels: { color: text } },
            },
            scales: {
                x: { grid, beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Jumlah enrollment' } },
                y: { grid: { display: false } },
            },
        },
        plugins: [valueLabels],
    }));

    // GRAFIK 2 (garis): Trend Enrollment 6 bulan
    charts.push(new Chart(document.getElementById('chartMonthly'), {
        type: 'line',
        data: {
            labels: data.monthly.labels,
            datasets: [{
                label: 'Enrollment per bulan',
                data: data.monthly.data,
                borderColor: primary,
                backgroundColor: withAlpha(primary, '33'),
                pointBackgroundColor: primary,
                pointRadius: 4,
                fill: true,
                tension: 0.3,
            }],
        },
        options: {
            ...base,
            layout: { padding: { top: 18 } },
            plugins: {
                title: title('Trend enrollment 6 bulan terakhir'),
                legend: { position: 'bottom', labels: { color: text } },
            },
            scales: {
                x: { grid, title: { display: true, text: 'Bulan' } },
                y: { grid, beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Jumlah enrollment' } },
            },
        },
        plugins: [valueLabels],
    }));

    // Tambahan (donat): status course
    charts.push(new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: data.status.labels,
            datasets: [{
                data: data.status.data,
                backgroundColor: ['#16a34a', '#f59e0b', '#dc2626'],
                borderColor: css('--surface') || '#ffffff',
                borderWidth: 3,
            }],
        },
        options: {
            ...base,
            cutout: '62%',
            plugins: { legend: { position: 'bottom', labels: { color: text } } },
        },
    }));
}

if (root) {
    build();

    // Grafik ikut berganti warna ketika tema (5 warna) diganti
    new MutationObserver(build).observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme'],
    });
}
