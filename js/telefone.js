document.getElementById('telefone').addEventListener('input', function (e) {
  let value = e.target.value.replace(/\D/g, ''); // Remove tudo que não for número
  
  if (value.length > 11) {
    value = value.slice(0, 11); // Limita a 11 dígitos
  }

  // Aplica a formatação dinamicamente (DDD + 9 dígitos ou 8 dígitos)
  if (value.length > 10) {
    // Formato Celular: (XX) XXXXX-XXXX
    value = value.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
  } else if (value.length > 6) {
    // Formato Fixo/Em andamento: (XX) XXXX-XXXX
    value = value.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
  } else if (value.length > 2) {
    // Apenas DDD digitado: (XX) XXXX
    value = value.replace(/^(\d{2})(\d{0,5}).*/, '($1) $2');
  } else if (value.length > 0) {
    // Começando a digitar o DDD: (XX
    value = value.replace(/^(\d*)/, '($1');
  }

  e.target.value = value;
});