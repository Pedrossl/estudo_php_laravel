
function deletarAlimento(id){
    if(confirm("Deseja realmente excluir este alimento?")){
        $.ajax({
            url:window.location.origin+"/api/alimentos/"+id,
            method:"DELETE",
            success:function(){
                alert("Alimento excluído com sucesso!");
                location.reload();
            }
        });
    }
}

function redirecionarEdicao(id){
    window.location.href = "/editar_alimento/"+id;
}

function listarAlimentos(){
    $.ajax({
        url:window.location.origin+"/api/alimentos",
        method:"GET",
        success:function(alimentos){
            console.log(alimentos);
            const tbody = document.getElementById("listarComidas");
            alimentos.forEach((alimento, index) => {
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${alimento.nomeAlimento}</td>
                    <td>${alimento.tipoAlimento}</td>
                    <td>${alimento.quantidade} kcal</td>
                    <td class="text-center">
                        <a class="btn btn-sm btn-primary" onclick="redirecionarEdicao(${alimento.alimento_id})">Editar</a>
                        <a class="btn btn-sm btn-danger" onclick="deletarAlimento(${alimento.alimento_id})">Excluir</a>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }
    });
}
listarAlimentos()
