const cepInput = document.getElementById("cep");

cepInput.addEventListener("blur", function () {
  const cep = cepInput.value;

  fetch(`/cep/${cep}`)
    .then(res => res.json())
    .then(data => {
      const rua = data.logradouro || '';
      const bairro = data.bairro || '';
      const cidade = data.localidade || '';
      const estado = data.uf || '';

      document.getElementById("rua").value = rua;
      document.getElementById("bairro").value = bairro;
      document.getElementById("cidade").value = cidade;
      document.getElementById("estado").value = estado;

      const enderecoCompleto = `${rua}, ${bairro} - ${cidade}/${estado}`;

      document.getElementById("endereco").value = enderecoCompleto;

      console.log("Funcionando!");
    });
});
