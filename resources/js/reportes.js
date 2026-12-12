import { esOscuro } from './tema';
import { Chart, BarController, BarElement, LineController, LineElement, PointElement, DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend } from 'chart.js';

Chart.register(BarController, BarElement, LineController, LineElement, PointElement, DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend);

const P = { bosque: '#386641', medio: '#6A994E', lima: '#A7C957', tierra: '#B08968', salvia: '#DCE8B4' };
const datos = JSON.parse(document.getElementById('datos-reportes').textContent);
const lempiras = v => 'L ' + Number(v).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

Chart.defaults.font.family = 'ui-sans-serif, system-ui, sans-serif';
// Colores de texto, rejilla y bordes según el tema; los gráficos se actualizan al cambiarlo.
const tema = () => esOscuro()
    ? { texto: '#E6ECD3', rejilla: 'rgba(182,198,140,0.22)', borde: '#18462C', salvia: '#6F8844', bosque: '#E3EDB8', medio: '#8FB35A', lima: '#A7C957', tierra: '#D4B873' }
    : { texto: '#44403c', rejilla: 'rgba(0,0,0,0.1)', borde: '#ffffff', salvia: P.salvia, bosque: P.bosque, medio: P.medio, lima: P.lima, tierra: P.tierra };
Chart.defaults.color = tema().texto;
Chart.defaults.borderColor = tema().rejilla;
Chart.defaults.animation = matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 500 };
Chart.defaults.maintainAspectRatio = false;

const graficos = [];
const crear = (id, config) => {
    const el = document.getElementById(id);
    if (el) graficos.push({ chart: new Chart(el, config), config });
};

crear('graf-meses', {
    data: {
        labels: datos.meses.map(m => m.etiqueta),
        datasets: [
            { type: 'bar', label: 'Físico', data: datos.meses.map(m => m.fisico), backgroundColor: () => tema().tierra, stack: 'v' },
            { type: 'bar', label: 'Digital', data: datos.meses.map(m => m.digital), backgroundColor: () => tema().medio, stack: 'v' },
            { type: 'line', label: 'Total facturado', data: datos.meses.map(m => m.total), borderColor: () => tema().bosque, backgroundColor: () => tema().bosque, borderWidth: 2, pointRadius: 4, pointStyle: 'rectRot', tension: 0.25 },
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
            { label: 'Unidades', data: datos.categorias.map(c => c.unidades), backgroundColor: () => tema().medio },
            { label: 'Ingresos (L)', data: datos.categorias.map(c => c.ingresos), backgroundColor: () => tema().lima, borderColor: () => tema().bosque, borderWidth: 1, xAxisID: 'x1' },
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
        datasets: [{ data: [datos.lectura.sinIniciar, datos.lectura.enProgreso, datos.lectura.terminados], backgroundColor: c => [tema().salvia, tema().lima, tema().bosque][c.dataIndex], borderColor: () => tema().borde, borderWidth: 2 }],
    },
    options: { cutout: '62%', plugins: { legend: { position: 'bottom' } } },
});

// Al cambiar de tema se actualizan colores de texto y rejilla y se redibuja (las funciones de color se reevalúan).
window.addEventListener('tema-cambiado', () => {
    Chart.defaults.color = tema().texto;
    Chart.defaults.borderColor = tema().rejilla;
    graficos.forEach(({ chart }) => {
        const ejes = chart.options.scales ?? {};
        Object.values(ejes).forEach(eje => {
            eje.ticks = { ...eje.ticks, color: tema().texto };
            eje.grid = { ...eje.grid, color: tema().rejilla };
            if (eje.title) eje.title.color = tema().texto;
        });
        if (chart.options.plugins?.legend) chart.options.plugins.legend.labels = { color: tema().texto };
        chart.update();
    });
});
