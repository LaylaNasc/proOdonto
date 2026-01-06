(function () {
  document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector('form[data-is-admin-editado]');
    const croInput = document.getElementById("cro_uf");
    if (!form || !croInput) return;

    const isAdminEditado = form.dataset.isAdminEditado === "1";
    const roleChecks = document.querySelectorAll(".js-role");

    function hasRoleNome(nome) {
      nome = (nome || "").toLowerCase();
      for (const el of roleChecks) {
        const roleNome = (el.dataset.roleNome || "").toLowerCase();
        if (el.checked && roleNome === nome) return true;
      }
      return false;
    }

    // Regra:
    // - Admin editado: CRO sempre readOnly e NÃO limpa valor
    // - Não-admin: CRO readOnly se não for dentista. Só limpa quando o usuário DESMARCAR dentista.
    let lastIsDentista = null;

    function syncCroState() {
      if (isAdminEditado) {
        croInput.readOnly = true;
        return;
      }

      // Se não tiver checkboxes, não mexe (evita limpar indevidamente)
      if (!roleChecks.length) return;

      const isDentista = hasRoleNome("dentista");
      croInput.readOnly = !isDentista;

      // Só limpa quando houve transição dentista -> não dentista
      if (lastIsDentista === true && isDentista === false) {
        croInput.value = "";
      }

      lastIsDentista = isDentista;
    }

    roleChecks.forEach((el) => el.addEventListener("change", syncCroState));
    syncCroState();
  });
})();
