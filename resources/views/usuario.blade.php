<form method='POST' action='/usuario/salvar'>
    @csrf
    <h1>Cadastro de Usuário</h1>
    nome: <input type='text' name='nome' id='nome'><br><br>
    email: <input type='text' name='email' id='email'><br><br>
    CEP: <input type='text' name='cep' id='cep'><br><br>
    rua: <input type='text' name='rua' id='rua' readonly><br><br>
    bairro: <input type='text' name='bairro' id='bairro'><br><br>
    cidade: <input type='text' name='cidade' id='cidade'><br><br>
    estado: <input type='text' name='estado' id='estado'><br><br>
    <button>Salvar</button>
</form>

<script>
    document.getElementById('cep').addEventListener('blur', function(){
        let cep = this.value.replace(/\D/g, '');
        if(cep.length == 8){
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(r => r.json())
                .then(d => {
                    if(d.erro){alert('CEP invalido');
                    return;}
                    document.getElementById('rua').value = d.logradouro;
                    document.getElementById('bairro').value = d.bairro;
                    document.getElementById('cidade').value = d.localidade;
                    document.getElementById('estado').value = d.uf;
                });
        }    });
             
</script>

<style>
    body{
        font-family: Arial, Helvetica, sans-serif;
        background-color: #130061;
        color: white;

        
    }

   input {
    padding: 10px;
    border-radius: 5px;
    border: none;
    text-align: center;
}
        
    form {
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center; 
    justify-content: center; 
    border: 2px solid #c3c3c3;
    width: 300px;
    margin-left: 600px;

}

h1{
    text-align: center;
    color: white;
}

button{
    padding: 10px 20px;
    border-radius: 5px;
    border: none;
    background-color: #bfff00;
    color: black;
    cursor: pointer;
    
}
