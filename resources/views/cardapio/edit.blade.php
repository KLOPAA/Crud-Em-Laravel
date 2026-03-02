<form action="{{route("cardapio.update", $achar -> id)}}" method="post">
    @method("put")
    @csrf
    <label for="nome">
        Nome
    </label><input value="{{$achar -> nome}}" id="nome" name="nome" style="background-color: darkgreen; color: white">
    <label for="descricao">
        Descrição
    </label><input value="{{$achar -> descricao}}" id="descricao" name="descricao" style="background-color: darkgreen; color: white">

    <label for="preco">
        Preco
    </label><input value="{{$achar -> preco}}" id="preco" name="preco" style="background-color: darkgreen; color: white">

    <label for="disponibilidade">
        Disponibilidade
    </label><input value="{{$achar -> disponibilidade}}" id="disponibilidade" name="disponibilidade" style="background-color: darkgreen; color: white">

    <button style="background-color: #f53003">
        Enviar Informações
    </button>
</form>
