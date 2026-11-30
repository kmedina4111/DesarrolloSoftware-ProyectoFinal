// Estudiantes: filtros automáticos, formulario lateral (nuevo / editar) y confirmación de baja
(() => {
    // 1. Los filtros se aplican al cambiar un select o una fecha
    const filtros = document.getElementById('filtros');
    filtros?.querySelectorAll('select, input[type="date"]').forEach((el) => {
        el.addEventListener('change', () => filtros.requestSubmit());
    });

    // 2. Formulario lateral: "nuevo" envía al controlador add, "editar" al controlador update
    const form = document.getElementById('estudiante-form');
    const title = document.getElementById('estudiante-form-title');
    const label = form.querySelector('.btn-label');
    const actionNuevo = form.getAttribute('action');
    const actionEditar = form.dataset.actionEditar;

    const selectRow = (tr) => {
        document.querySelectorAll('tr.is-selected').forEach((r) => r.classList.remove('is-selected'));
        tr?.classList.add('is-selected');
    };

    // Llena el formulario con un estudiante; si trae id, pasa a modo edición
    const llenar = (est, tr = null) => {
        form.reset();
        ['id', 'nombre', 'dni', 'correo', 'celular', 'estado'].forEach((k) => {
            form.elements[k].value = est[k] ?? (k === 'estado' ? 'pendiente' : '');
        });
        if (est.id) {
            form.action = actionEditar;
            title.textContent = 'Editar estudiante';
            label.textContent = 'Guardar cambios';
        }
        selectRow(tr);
        form.elements.nombre.focus();
    };

    // Después de un reset el formulario vuelve a "nuevo". reset() no restaura los input hidden
    // (asignarles .value cambia también su valor por defecto), así que el id se limpia a mano.
    form.addEventListener('reset', () => {
        form.elements.id.value = '';
        form.action = actionNuevo;
        title.textContent = 'Nuevo estudiante';
        label.textContent = 'Registrar';
        selectRow(null);
    });

    document.getElementById('nuevo-estudiante').addEventListener('click', () => {
        form.reset();
        form.elements.nombre.focus();
    });

    // Si el último envío falló, el servidor devuelve lo escrito en data-old para no perderlo
    if (form.dataset.old) llenar(JSON.parse(form.dataset.old));

    // 3. Acciones de cada fila (los datos vienen en data-estudiante)
    const dialog = document.getElementById('eliminar-dialog');
    const dialogText = document.getElementById('eliminar-texto');

    document.getElementById('estudiantes-tabla')?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-accion]');
        if (!btn) return;
        const tr = btn.closest('tr');
        const est = JSON.parse(tr.dataset.estudiante);

        if (btn.dataset.accion === 'eliminar') {
            dialog.querySelector('input[name="id"]').value = est.id;
            dialogText.textContent = `Se eliminará a ${est.nombre} (DNI ${est.dni}).`;
            dialog.showModal();
            return;
        }

        llenar(est, tr);
    });
})();
