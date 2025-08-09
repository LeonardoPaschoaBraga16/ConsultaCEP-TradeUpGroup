function consultarCep(){
    const cep = document.getElementById('cep').value.trim();
    const resultado = document.getElementById('resultado');
    resultado.innerHTML = 'Carregando...';

    const mapa = document.getElementById('mapa');
    mapa.innerHTML = '';

    if(!cep){
        resultado.innerHTML = `<p style="color: red;">Informe um CEP valido</p>`;
        return;
    }

    fetch(`api.php?cep=${cep}`)
        .then(response => response.json()).then(data => {
            if (data.erro) {
                resultado.innerHTML = `<p style="color: red;">${data.erro}</p>`;
                return;
            }

            resultado.innerHTML = `
                <ul class="flex">
                    <li> <p>Cep: ${data.cep}</p>
                    <li> <p>Logradouro: ${data.logradouro}</p>
                    <li> <p>Bairro: ${data.bairro}</p>
                    <li> <p>Localidade: ${data.localidade}</p>
                    <li> <p>UF: ${data.uf}</p>
                </ul>
            `;

            mapa.innerHTML = `
                <iframe style="border:0" width="400" height="300" loading="lazy" allowfullscreen
                src="${data.mapa}"</iframe>
            `
        })
        .catch(() => {
            resultado.innerHTML = `<p style="color: red;">Erro ao consultar o CEP</p>`
        })
}
