// Certificado imprimible: botón de impresión / guardar PDF
(() => {
    document.getElementById('btn-imprimir')?.addEventListener('click', () => {
        window.print();
    });
})();
