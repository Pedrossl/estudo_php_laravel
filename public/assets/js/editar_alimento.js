$("#editarAlimento").on('submit', function(e) {
    e.preventDefault();
    const id = $(this).data('id');
    const data = {
        nomeAlimento: $("#nomeAlimento").val(),
        tipoAlimento: $("#tipoAlimento").val(),
        quantidade: $("#quantidadeAlimento").val()
    };
    $.ajax({
        url: window.location.origin + "/api/alimentos/" + id,
        method: "PUT",
        data: data,
        success: function(response) {
            alert("Alimento atualizado com sucesso!");
            window.location.href = "/listar_alimentos";
        }
    });
});
