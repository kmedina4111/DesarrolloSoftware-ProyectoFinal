// Pagos: filtros automáticos, formulario lateral (registrar / validar / editar) y confirmación de anulación
(() => {
    // 1. Los filtros se aplican al cambiar un select o una fecha
    const filtros = document.getElementById('filtros');
    filtros?.querySelectorAll('select, input[type="date"]').forEach((el) => {
        el.addEventListener('change', () => filtros.requestSubmit());
    });

    // 2. Formulario lateral: "registrar" envía al controlador add; "editar" y "validar" al controlador update
    const form = document.getElementById('pago-form');
    const title = document.getElementById('pago-form-title');
    const sub = document.getElementById('pago-form-sub');
    const label = form.querySelector('.btn-label');
    const fileInput = document.getElementById('comprobante');
    const fileName = document.getElementById('comprobante-nombre');
    const actionNuevo = form.getAttribute('action');
    const actionEditar = form.dataset.actionEditar;
    const modos = {
        validar: { title: 'Validar pago', label: 'Validar pago' },
        editar: { title: 'Editar pago', label: 'Guardar cambios' },
    };

    const selectRow = (tr) => {
        document.querySelectorAll('tr.is-selected').forEach((r) => r.classList.remove('is-selected'));
        tr?.classList.add('is-selected');
    };

    // Llena el formulario con un pago. accion = 'validar' | 'editar' (con id) o vacío para un pago nuevo.
    const llenar = (pago, accion, tr = null) => {
        form.reset();
        ['id', 'estudiante_id', 'curso_id', 'monto', 'fecha', 'metodo'].forEach((k) => {
            if (pago[k] != null) form.elements[k].value = pago[k];
        });
        if (pago.id && modos[accion]) {
            form.action = actionEditar;
            form.elements.accion.value = accion;
            title.textContent = modos[accion].title;
            label.textContent = modos[accion].label;
            sub.textContent = `Pago seleccionado: ${pago.ref}`;
            if (pago.comprobante) fileName.textContent = 'Comprobante actual (se conserva si no adjuntas otro)';
        }
        selectRow(tr);
        form.elements.estudiante_id.focus();
    };

    // Después de un reset el formulario vuelve a "nuevo pago". reset() no restaura los input hidden
    // (asignarles .value cambia también su valor por defecto), así que se limpian a mano.
    form.addEventListener('reset', () => {
        form.elements.id.value = '';
        form.elements.accion.value = 'registrar';
        form.action = actionNuevo;
        title.textContent = 'Registrar pago';
        sub.textContent = 'Nuevo pago';
        label.textContent = 'Registrar pago';
        fileName.textContent = 'Ningún archivo';
        selectRow(null);
    });

    fileInput.addEventListener('change', () => {
        fileName.textContent = fileInput.files[0]?.name ?? 'Ningún archivo';
    });

    // Al elegir un curso en un pago nuevo, el monto se propone con su costo (si aún no se escribió uno)
    form.elements.curso_id.addEventListener('change', () => {
        const costo = form.elements.curso_id.selectedOptions[0]?.dataset.costo;
        if (costo && !form.elements.id.value && !form.elements.monto.value) form.elements.monto.value = costo;
    });

    document.getElementById('nuevo-pago').addEventListener('click', () => {
        form.reset();
        form.elements.estudiante_id.focus();
    });

    // Si el último envío falló, el servidor devuelve lo escrito en data-old para no perderlo
    if (form.dataset.old) {
        const old = JSON.parse(form.dataset.old);
        llenar(old, old.accion);
    }

    // 3. Acciones de cada fila (los datos del pago vienen en data-pago)
    const dialog = document.getElementById('anular-dialog');
    const dialogText = document.getElementById('anular-texto');
    const soles = (n) => `S/ ${Number(n).toFixed(2)}`;

    document.getElementById('pagos-tabla')?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-accion]');
        if (!btn) return;
        const tr = btn.closest('tr');
        const pago = JSON.parse(tr.dataset.pago);

        if (btn.dataset.accion === 'anular') {
            dialog.querySelector('input[name="id"]').value = pago.id;
            dialogText.textContent = `Se anulará el pago ${pago.ref} de ${pago.estudiante} por ${soles(pago.monto)}.`;
            dialog.showModal();
            return;
        }

        llenar(pago, btn.dataset.accion, tr);
    });
})();
