import { Chart, BarController, BarElement, LineController, LineElement, PointElement, DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend } from 'chart.js';

Chart.register(BarController, BarElement, LineController, LineElement, PointElement, DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend);

const P = { bosque: '#386641', medio: '#6A994E', lima: '#A7C957', tierra: '#B08968', salvia: '#DCE8B4' };
const datos = JSON.parse(document.getElementById('datos-reportes').textContent);
const lempiras = v => 'L ' + Number(v).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

Chart.defaults.font.family = 'ui-sans-serif, system-ui, sans-serif';
Chart.defaults.color = '#44403c';
Chart.defaults.animation = matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 500 };
Chart.defaults.maintainAspectRatio = false;

const crear = (id, config) => {
    const el = document.getElementById(id);
    if (el) new Chart(el, config);
};

crear('graf-meses', {
    data: {
        labels: datos.meses.map(m => m.etiqueta),
        datasets: [
            { type: 'bar', label: 'Físico', data: datos.meses.map(m => m.fisico), backgroundColor: P.tierra, stack: 'v' },
            { type: 'bar', label: 'Digital', data: datos.meses.map(m => m.digital), backgroundColor: P.medio, stack: 'v' },
            { type: 'line', label: 'Total facturado', data: datos.meses.map(m => m.total), borderColor: P.bosque, backgroundColor: P.bosque, borderWidth: 2, pointRadius: 4, pointStyle: 'rectRot', tension: 0.25 },
        ],
    },
    options: {
        scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { callback: v => 'L ' + v } } },
        plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => `${c.dataset.label}: ${lempiras(c.parsed.y)}` } } },
    },
});

crear('graf-categorias', {
    type: 'bar',
    data: {
        labels: datos.categorias.map(c => c.nombre),
        datasets: [
            { label: 'Unidades', data: datos.categorias.map(c => c.unidades), backgroundColor: P.medio },
            { label: 'Ingresos (L)', data: datos.categorias.map(c => c.ingresos), backgroundColor: P.lima, borderColor: P.bosque, borderWidth: 1, xAxisID: 'x1' },
        ],
    },
    options: {
        indexAxis: 'y',
        scales: { x: { beginAtZero: true, position: 'bottom', title: { display: true, text: 'Unidades' } }, x1: { beginAtZero: true, position: 'top', grid: { drawOnChartArea: false }, title: { display: true, text: 'Ingresos (L)' } } },
        plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => c.dataset.xAxisID === 'x1' ? lempiras(c.parsed.x) : `${c.parsed.x} uds.` } } },
    },
});

crear('graf-lectura', {
    type: 'doughnut',
    data: {
        labels: ['Sin iniciar', 'En progreso', 'Terminados'],
        datasets: [{ data: [datos.lectura.sinIniciar, datos.lectura.enProgreso, datos.lectura.terminados], backgroundColor: [P.salvia, P.lima, P.bosque], borderColor: '#fff', borderWidth: 2 }],
    },
    options: { cutout: '62%', plugins: { legend: { position: 'bottom' } } },
});
