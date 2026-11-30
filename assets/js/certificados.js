// Certificación: filtros automáticos, formulario lateral (emitir / regenerar) con requisitos y confirmación de anulación
(() => {
    // 1. Los filtros se aplican al cambiar un select
    const filtros = document.getElementById('filtros');
    filtros?.querySelectorAll('select').forEach((el) => {
        el.addEventListener('change', () => filtros.requestSubmit());
    });

    // 2. Formulario lateral: "emitir" envía al controlador add; "regenerar" al controlador update
    const form = document.getElementById('certificado-form');
    const aprobarForm = document.getElementById('aprobar-form');
    const title = document.getElementById('certificado-form-title');
    const sub = document.getElementById('certificado-form-sub');
    const label = form.querySelector('.btn-label');
    const submit = form.querySelector('button[type="submit"]');
    const preview = document.getElementById('codigo-preview');
    const previewText = preview.textContent;
    const reqPago = document.getElementById('req-pago');
    const reqAprobado = document.getElementById('req-aprobado');
    const actionNuevo = form.getAttribute('action');
    const actionEditar = form.dataset.actionEditar;
    const requisitos = JSON.parse(form.dataset.requisitos || '{}');

    const setReq = (el, texto, valor) => {
        el.textContent = `${texto}: ${valor === undefined ? '—' : valor ? 'Sí' : 'No'}`;
        el.classList.toggle('badge-si', valor === true);
        el.classList.toggle('badge-no', valor === false);
    };

    // Solo se puede emitir con pago validado y curso aprobado (el servidor debe comprobarlo también)
    const checkRequisitos = () => {
        const eid = form.elements.estudiante_id.value;
        const cid = form.elements.curso_id.value;
        const modoRegenerar = form.elements.accion.value === 'regenerar';
        const parElegido = Boolean(eid && cid);
        const r = parElegido ? (requisitos[`${eid}-${cid}`] || { pago: false, aprobado: false }) : null;

        setReq(reqPago, 'Pago validado', r?.pago);
        setReq(reqAprobado, 'Curso aprobado', r?.aprobado);
        submit.disabled = modoRegenerar ? false : !(r?.pago && r?.aprobado);

        if (aprobarForm) {
            const mostrarAprobar = !modoRegenerar && Boolean(r?.pago && !r?.aprobado);
            aprobarForm.hidden = !mostrarAprobar;
            aprobarForm.elements.estudiante_id.value = mostrarAprobar ? eid : '';
            aprobarForm.elements.curso_id.value = mostrarAprobar ? cid : '';
        }
    };

    form.elements.estudiante_id.addEventListener('change', checkRequisitos);
    form.elements.curso_id.addEventListener('change', checkRequisitos);

    const selectRow = (tr) => {
        document.querySelectorAll('tr.is-selected').forEach((r) => r.classList.remove('is-selected'));
        tr?.classList.add('is-selected');
    };

    const cargarRegenerar = (cert, tr = null) => {
        form.reset();
        setTimeout(() => {
            form.action = actionEditar;
            form.elements.id.value = cert.id;
            form.elements.estudiante_id.value = cert.estudiante_id;
            form.elements.curso_id.value = cert.curso_id;
            form.elements.estudiante_id.disabled = true;
            form.elements.curso_id.disabled = true;
            if (cert.fecha) form.elements.fecha.value = cert.fecha;
            form.elements.accion.value = 'regenerar';
            title.textContent = 'Regenerar certificado';
            sub.textContent = `Certificado seleccionado: ${cert.codigo}`;
            label.textContent = 'Regenerar certificado';
            preview.textContent = cert.codigo;
            selectRow(tr);
            checkRequisitos();
            form.elements.fecha.focus();
        });
    };

    // Después de un reset el formulario vuelve a "emitir". reset() no restaura los input hidden
    // (asignarles .value cambia también su valor por defecto), así que se limpian a mano.
    form.addEventListener('reset', () => {
        form.elements.id.value = '';
        form.elements.accion.value = 'emitir';
        form.action = actionNuevo;
        form.elements.estudiante_id.disabled = false;
        form.elements.curso_id.disabled = false;
        title.textContent = 'Emitir certificado';
        sub.textContent = 'Requiere pago validado y curso aprobado';
        label.textContent = 'Emitir certificado';
        preview.textContent = previewText;
        selectRow(null);
        setTimeout(checkRequisitos); // los selects se restablecen después del evento reset
    });

    document.getElementById('nuevo-certificado').addEventListener('click', () => {
        form.reset();
        form.elements.estudiante_id.focus();
    });

    // Si el último envío falló o se acaba de aprobar un curso, vuelve a llenar el formulario desde data-old
    if (form.dataset.old) {
        const old = JSON.parse(form.dataset.old);
        if (old.id && old.accion === 'regenerar') {
            cargarRegenerar(old);
        } else {
            if (old.estudiante_id) form.elements.estudiante_id.value = old.estudiante_id;
            if (old.curso_id) form.elements.curso_id.value = old.curso_id;
            if (old.fecha) form.elements.fecha.value = old.fecha;
            checkRequisitos();
        }
    }

    // 3. Acciones de cada fila (los datos vienen en data-certificado)
    const dialog = document.getElementById('anular-dialog');
    const dialogText = document.getElementById('anular-texto');

    document.getElementById('certificados-tabla')?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-accion]');
        if (!btn) return;
        const tr = btn.closest('tr');
        const cert = JSON.parse(tr.dataset.certificado);

        if (btn.dataset.accion === 'anular') {
            dialog.querySelector('input[name="id"]').value = cert.id;
            dialogText.textContent = `Se anulará el certificado ${cert.codigo} de ${cert.estudiante}.`;
            dialog.showModal();
            return;
        }

        // Regenerar: mismo estudiante y curso, nueva fecha de emisión
        cargarRegenerar(cert, tr);
    });
})();
