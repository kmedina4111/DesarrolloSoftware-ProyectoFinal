// Menú lateral. Un solo botón (#sidebar-toggle):
// - escritorio: contrae / expande el menú y recuerda el estado entre páginas
// - móvil: cierra el menú, que se abre con #sidebar-open (barra superior); Escape también lo cierra
(() => {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.getElementById('sidebar-open');
    const toggleBtn = document.getElementById('sidebar-toggle');
    const expandBtn = document.getElementById('sidebar-expand');
    if (!sidebar || !openBtn || !toggleBtn) return;

    const root = document.documentElement;
    const desktop = window.matchMedia('(min-width: 64rem)'); // mismo corte que lg: de Tailwind

    const setOpen = (open) => {
        sidebar.classList.toggle('is-open', open);
        openBtn.setAttribute('aria-expanded', String(open));
        (open ? toggleBtn : openBtn).focus();
    };

    const syncToggle = () => {
        const collapsed = root.classList.contains('sidebar-collapsed');
        const text = !desktop.matches ? 'Cerrar menú' : collapsed ? 'Expandir menú' : 'Contraer menú';
        toggleBtn.setAttribute('aria-expanded', String(desktop.matches ? !collapsed : sidebar.classList.contains('is-open')));
        toggleBtn.setAttribute('aria-label', text);
        toggleBtn.title = text;
        if (expandBtn) {
            const canExpand = desktop.matches && collapsed;
            expandBtn.disabled = !canExpand;
            expandBtn.title = canExpand ? 'Expandir menú' : 'Sendero Digital';
        }
    };

    openBtn.addEventListener('click', () => { setOpen(true); syncToggle(); });

    expandBtn?.addEventListener('click', () => {
        if (!desktop.matches || !root.classList.contains('sidebar-collapsed')) return;
        root.classList.remove('sidebar-collapsed');
        try { localStorage.setItem('sidebar', 'expanded'); } catch (e) { /* sin persistencia */ }
        syncToggle();
        toggleBtn.focus();
    });

    toggleBtn.addEventListener('click', () => {
        if (!desktop.matches) {
            setOpen(false);
        } else {
            const collapsed = root.classList.toggle('sidebar-collapsed');
            try { localStorage.setItem('sidebar', collapsed ? 'collapsed' : 'expanded'); } catch (e) { /* sin persistencia */ }
        }
        syncToggle();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (sidebar.classList.contains('is-open')) setOpen(false);
            document.querySelectorAll('details.user-menu[open], details.export-menu[open]').forEach((d) => { d.open = false; });
        }
    });

    document.addEventListener('click', (e) => {
        document.querySelectorAll('details.user-menu[open], details.export-menu[open]').forEach((d) => {
            if (!d.contains(e.target)) d.open = false;
        });
    });

    desktop.addEventListener('change', syncToggle);
    syncToggle();
})();
