import { Chart, BarController, BarElement, DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip } from 'chart.js';

Chart.register(BarController, BarElement, DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip);

const datos = JSON.parse(document.getElementById('datos-reportes').textContent);
const lempiras = v => 'L ' + Number(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const corto = v => (v >= 1000 ? `${(v / 1000).toLocaleString('en-US', { maximumFractionDigits: 1 })} mil` : String(Math.round(v)));

// Los colores salen de las variables CSS (app.css), así cambian con el tema.
const color = nombre => getComputedStyle(document.documentElement).getPropertyValue(nombre).trim();

Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
Chart.defaults.font.size = 12;
Chart.defaults.animation = matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 500 };
Chart.defaults.maintainAspectRatio = false;
Object.assign(Chart.defaults.plugins.tooltip, { padding: 10, cornerRadius: 8, boxPadding: 4, usePointStyle: true });

const graficos = [];
const crear = (id, config) => {
    const el = document.getElementById(id);
    if (el) graficos.push(new Chart(el, config));
};
const pintarEjes = () => {
    Chart.defaults.color = color('--grafico-texto');
    Chart.defaults.borderColor = color('--grafico-rejilla');
};
pintarEjes();

// Total escrito sobre cada columna apilada o al final de cada barra horizontal.
const rotulos = {
    id: 'rotulos',
    afterDatasetsDraw(chart, _args, opciones) {
        if (!opciones.texto) return;
        const { ctx } = chart;
        const horizontal = chart.options.indexAxis === 'y';
        ctx.save();
        ctx.fillStyle = color('--grafico-texto');
        ctx.font = `600 11px ${Chart.defaults.font.family}`;
        ctx.textAlign = horizontal ? 'left' : 'center';
        ctx.textBaseline = horizontal ? 'middle' : 'bottom';
        chart.data.labels.forEach((_, i) => {
            const texto = opciones.texto(i);
            if (!texto) return;
            const barras = chart.data.datasets.map((_d, d) => chart.getDatasetMeta(d).data[i]);
            if (horizontal) ctx.fillText(texto, barras[0].x + 8, barras[0].y);
            else ctx.fillText(texto, barras[0].x, Math.min(...barras.map(b => b.y)) - 4);
        });
        ctx.restore();
    },
};

const punta = { topLeft: 4, topRight: 4, bottomLeft: 0, bottomRight: 0 };
const serie = (label, clave, variable) => ({
    label,
    data: datos.meses.map(m => m[clave]),
    backgroundColor: () => color(variable),
    // Solo el tramo de arriba lleva las esquinas redondeadas.
    borderRadius: c => (clave === 'digital' || !datos.meses[c.dataIndex]?.digital ? punta : 0),
    borderColor: () => color('--grafico-fondo'),
    borderWidth: clave === 'digital' ? { bottom: 2 } : 0,
    borderSkipped: false,
    maxBarThickness: 36,
    stack: 'v',
});

crear('graf-meses', {
    type: 'bar',
    data: { labels: datos.meses.map(m => m.etiqueta), datasets: [serie('Físico', 'fisico', '--serie-fisico'), serie('Digital', 'digital', '--serie-digital')] },
    options: {
        layout: { padding: { top: 18 } },
        interaction: { mode: 'index', intersect: false },
        scales: {
            x: { stacked: true, grid: { display: false } },
            y: { stacked: true, beginAtZero: true, border: { display: false }, ticks: { maxTicksLimit: 5, callback: v => 'L ' + corto(v) } },
        },
        plugins: {
            rotulos: { texto: i => (datos.meses[i].total > 0 && datos.meses.length <= 14 ? corto(datos.meses[i].total) : '') },
            tooltip: { callbacks: { label: c => `${c.dataset.label}: ${lempiras(c.parsed.y)}`, footer: items => `Total: ${lempiras(datos.meses[items[0].dataIndex].total)}` } },
        },
    },
    plugins: [rotulos],
});

crear('graf-categorias', {
    type: 'bar',
    data: {
        labels: datos.categorias.map(c => c.nombre),
        datasets: [{ label: 'Unidades', data: datos.categorias.map(c => c.unidades), backgroundColor: () => color('--serie-unica'), borderRadius: { topRight: 4, bottomRight: 4 }, maxBarThickness: 18 }],
    },
    options: {
        indexAxis: 'y',
        layout: { padding: { right: 56 } },
        scales: { x: { display: false, beginAtZero: true }, y: { grid: { display: false }, border: { display: false } } },
        plugins: {
            rotulos: { texto: i => `${datos.categorias[i].unidades} uds.` },
            tooltip: { callbacks: { label: c => [`${c.parsed.x} uds.`, lempiras(datos.categorias[c.dataIndex].ingresos)] } },
        },
    },
    plugins: [rotulos],
});

crear('graf-lectura', {
    type: 'doughnut',
    data: {
        labels: ['Sin iniciar', 'En progreso', 'Terminadas'],
        datasets: [{
            data: [datos.lectura.sinIniciar, datos.lectura.enProgreso, datos.lectura.terminados],
            backgroundColor: c => color(`--orden-${c.dataIndex + 1}`),
            borderColor: () => color('--grafico-fondo'),
            borderWidth: 2,
            hoverOffset: 4,
        }],
    },
    options: { cutout: '72%', layout: { padding: 4 } },
});

// Al cambiar de tema se releen los colores y se redibuja.
window.addEventListener('tema-cambiado', () => {
    pintarEjes();
    graficos.forEach(chart => {
        Object.values(chart.options.scales ?? {}).forEach(eje => {
            eje.ticks = { ...eje.ticks, color: color('--grafico-texto') };
            eje.grid = { ...eje.grid, color: color('--grafico-rejilla') };
        });
        // Sin animación: el cambio de tema se ve al instante.
        chart.update('none');
    });
});
