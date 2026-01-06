(function () {
    const croInput = document.getElementById('cro_uf');
    const croHint  = document.getElementById('croHint');
    const roleChecks = Array.from(document.querySelectorAll('.js-role-checkbox'));

        function selectedRoleNames() {
            return roleChecks
                .filter(ch => ch.checked)
                .map(ch => (ch.dataset.roleNome || '').toLowerCase());
        }

        function applyCroRule() {
            const roles = selectedRoleNames();
            const hasDentista = roles.includes('dentista');

            if (hasDentista) {
                croInput.disabled = false;
                croInput.required = true;
                croHint.textContent = 'Obrigatório para o perfil Dentista.';
                return;
            }

            croInput.required = false;
            croInput.value = '';
            croInput.disabled = true;
            croHint.textContent = 'Preencha apenas se o perfil incluir Dentista.';
        }

        applyCroRule();

        roleChecks.forEach(ch => ch.addEventListener('change', applyCroRule));
})();
