// Analíticas: gráfico de barras de ingresos mensuales en Canvas + botón de impresión
(() => {
    document.getElementById('btn-imprimir-analiticas')?.addEventListener('click', () => {
        window.print();
    });

    const canvas = document.getElementById('chart-ingresos');
    if (!canvas) return;

    const series = JSON.parse(canvas.dataset.series || '[]');
    if (!series.length) return;

    const draw = () => {
        const rect = canvas.getBoundingClientRect();
        if (!rect.width || !rect.height) return;

        const dpr = window.devicePixelRatio || 1;
        canvas.width = Math.round(rect.width * dpr);
        canvas.height = Math.round(rect.height * dpr);

        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);

        const w = rect.width;
        const h = rect.height;
        const pad = { top: 28, right: 16, bottom: 38, left: 62 };
        const plotW = w - pad.left - pad.right;
        const plotH = h - pad.top - pad.bottom;

        const maxVal = Math.max(...series.map((s) => s.total), 1);
        const step = Math.ceil(maxVal / 4 / 100) * 100 || 100;
        const topVal = step * 4;

        ctx.clearRect(0, 0, w, h);
        ctx.font = '11px system-ui, -apple-system, sans-serif';

        // Líneas guía horizontales y eje Y
        for (let i = 0; i <= 4; i++) {
            const val = step * i;
            const y = pad.top + plotH - (val / topVal) * plotH;
            ctx.strokeStyle = '#e9ecef';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(pad.left, y);
            ctx.lineTo(w - pad.right, y);
            ctx.stroke();

            ctx.fillStyle = '#6c757d';
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';
            ctx.fillText(`S/ ${val.toLocaleString('es-PE')}`, pad.left - 10, y);
        }

        // Barras con bordes redondeados superiores
        const palette = ['#7c5cff', '#3b82f6', '#f97316', '#22c55e'];
        const slot = plotW / series.length;
        const barW = Math.min(56, Math.max(18, slot * 0.52));

        series.forEach((s, idx) => {
            const barH = Math.max(4, (s.total / topVal) * plotH);
            const x = pad.left + idx * slot + (slot - barW) / 2;
            const y = pad.top + plotH - barH;
            const r = Math.min(8, barW / 2, barH);

            ctx.fillStyle = palette[idx % palette.length];
            ctx.beginPath();
            ctx.moveTo(x, y + barH);
            ctx.lineTo(x, y + r);
            ctx.quadraticCurveTo(x, y, x + r, y);
            ctx.lineTo(x + barW - r, y);
            ctx.quadraticCurveTo(x + barW, y, x + barW, y + r);
            ctx.lineTo(x + barW, y + barH);
            ctx.closePath();
            ctx.fill();

            // Monto sobre la barra
            ctx.fillStyle = '#212529';
            ctx.font = 'bold 11px system-ui, -apple-system, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';
            ctx.fillText(`S/ ${s.total.toLocaleString('es-PE', { maximumFractionDigits: 0 })}`, x + barW / 2, y - 6);

            // Etiqueta del mes + cantidad de pagos
            ctx.fillStyle = '#6c757d';
            ctx.font = '11px system-ui, -apple-system, sans-serif';
            ctx.textBaseline = 'top';
            ctx.fillText(s.etiqueta, x + barW / 2, pad.top + plotH + 8);
            ctx.fillStyle = '#adb5bd';
            ctx.font = '10px system-ui, -apple-system, sans-serif';
            ctx.fillText(`${s.pagos} pago${s.pagos === 1 ? '' : 's'}`, x + barW / 2, pad.top + plotH + 22);
        });
    };

    draw();
    window.addEventListener('resize', draw);
})();
