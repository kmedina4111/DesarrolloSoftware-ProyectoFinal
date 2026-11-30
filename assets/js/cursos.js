// Cursos: filtros automáticos, formulario lateral (nuevo / editar) y confirmación de desactivar / eliminar
(() => {
    // 1. Los filtros se aplican al cambiar un select
    const filtros = document.getElementById('filtros');
    filtros?.querySelectorAll('select').forEach((el) => {
        el.addEventListener('change', () => filtros.requestSubmit());
    });

    // 2. Formulario lateral: "registrar" envía al controlador add; "editar" al controlador update
    const form = document.getElementById('curso-form');
    const title = document.getElementById('curso-form-title');
    const label = form.querySelector('.btn-label');
    const actionNuevo = form.getAttribute('action');
    const actionEditar = form.dataset.actionEditar;

    const selectRow = (tr) => {
        document.querySelectorAll('tr.is-selected').forEach((r) => r.classList.remove('is-selected'));
        tr?.classList.add('is-selected');
    };

    // Llena el formulario con un curso. Si trae id entra en modo edición; si no, mantiene modo creación.
    const llenar = (curso, tr = null) => {
        form.reset();
        ['id', 'nombre', 'descripcion', 'modalidad', 'semanas', 'costo', 'cupo'].forEach((k) => {
            form.elements[k].value = curso[k] ?? '';
        });
        form.elements.activo.checked = Boolean(Number(curso.activo));
        if (curso.id) {
            form.action = actionEditar;
            form.elements.accion.value = 'editar';
            title.textContent = 'Editar curso';
            label.textContent = 'Guardar cambios';
        }
        selectRow(tr);
        form.elements.nombre.focus();
    };

    // Después de un reset el formulario vuelve a "nuevo curso". reset() no restaura los input hidden
    // (asignarles .value cambia también su valor por defecto), así que se limpian a mano.
    form.addEventListener('reset', () => {
        form.elements.id.value = '';
        form.elements.accion.value = 'registrar';
        form.action = actionNuevo;
        title.textContent = 'Nuevo curso';
        label.textContent = 'Crear curso';
        selectRow(null);
    });

    document.getElementById('nuevo-curso').addEventListener('click', () => {
        form.reset();
        form.elements.nombre.focus();
    });

    // Si el último envío falló, el servidor devuelve lo escrito en data-old para no perderlo
    if (form.dataset.old) {
        llenar(JSON.parse(form.dataset.old));
    }

    // 3. Acciones de cada fila (los datos vienen en data-curso)
    const dialog = document.getElementById('quitar-dialog');
    const dialogBadge = document.getElementById('quitar-matriculas');
    const dialogText = document.getElementById('quitar-texto');
    const btnDesactivar = dialog.querySelector('button[value="desactivar"]');
    const btnEliminar = dialog.querySelector('button[value="eliminar"]');

    document.getElementById('cursos-tabla')?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-accion]');
        if (!btn) return;
        const tr = btn.closest('tr');
        const curso = JSON.parse(tr.dataset.curso);

        if (btn.dataset.accion === 'quitar') {
            // Con matrículas no se puede eliminar; el servidor comprueba también pagos y certificados
            const n = Number(curso.inscritos) || 0;
            const activo = Boolean(Number(curso.activo));
            dialog.querySelector('input[name="id"]').value = curso.id;
            dialogBadge.textContent = `Matrículas: ${n}`;
            if (n > 0) {
                dialogText.textContent = activo
                    ? `El curso ${curso.nombre} tiene ${n} matrícula(s) registrada(s); no se puede eliminar, solo desactivar.`
                    : `El curso ${curso.nombre} tiene ${n} matrícula(s) registrada(s) y ya está inactivo.`;
            } else {
                dialogText.textContent = activo
                    ? `El curso ${curso.nombre} no tiene matrículas; puede desactivarse o eliminarse si no tiene pagos ni certificados.`
                    : `El curso ${curso.nombre} ya está inactivo y no tiene matrículas; puede eliminarse si no tiene pagos ni certificados.`;
            }
            btnDesactivar.disabled = !activo;
            btnEliminar.disabled = n > 0;
            dialog.showModal();
            return;
        }

        llenar(curso, tr);
    });
})();
