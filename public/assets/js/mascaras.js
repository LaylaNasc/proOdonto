(function () {
  function applyMasks() {
    if (typeof window.jQuery === 'undefined') return;
    if (typeof jQuery.fn.mask === 'undefined') return;

    if ($('#telefone').length) {
      const phoneBehavior = (val) =>
        val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-0000';

      const phoneOptions = {
        onKeyPress: function (val, e, field, options) {
          field.mask(phoneBehavior(val), options);
        }
      };

      $('#telefone').mask(phoneBehavior, phoneOptions);
    }

    if ($('#cpf').length) {
        $('#cpf').mask('000.000.000-00');
    }

if ($('#cro_uf').length) {
  $('#cro_uf').mask('CRO-SS 000000', {
    translation: { 'S': { pattern: /[A-Za-z]/ } },
    onKeyPress: function(val, e, field) {
      field.val(val.toUpperCase());
    }
  });
}

}

  document.addEventListener('DOMContentLoaded', applyMasks);

  setTimeout(applyMasks, 50);
})();
