<script>
    if (typeof window.toggleEditPanel !== 'function') {
        window.toggleEditPanel = function (panelId, forceState = null) {
            const panel = document.getElementById(panelId);
            if (!panel) return;

            if (forceState === true) {
                panel.classList.remove('hidden');
                return;
            }
            if (forceState === false) {
                panel.classList.add('hidden');
                return;
            }

            panel.classList.toggle('hidden');
        };
    }
</script>