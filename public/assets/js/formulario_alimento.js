$("#cadastroAlimento").on('submit',function(e){
    e.preventDefault();
    const data = {
        nomeAlimento:$("#nomeAlimento").val(),
        tipoAlimento:$("#tipoAlimento").val(),
        quantidade:$("#quantidadeAlimento").val()
    }
    console.log(data);
    $.ajax({
        url:window.location.origin+"/api/alimentos",
        method:"POST",
        data:data,
        success:function(response){
            console.log(response);
        }
    })
} )
