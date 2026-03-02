<form action="{{route("cardapio.store")}}" method="post">
    @csrf
    <label for="nome">
        Nome
    </label><input id="nome" name="nome" style="background-color: darkgreen; color: white">
    <label for="descricao">
        Descrição
    </label><input id="descricao" name="descricao" style="background-color: darkgreen; color: white">

    <label for="preco">
        Preco
    </label><input id="preco" name="preco" style="background-color: darkgreen; color: white">

    <label for="disponibilidade">
        Disponibilidade
    </label><input id="disponibilidade" name="disponibilidade" style="background-color: darkgreen; color: white">

    <button style="background-color: #f53003">
        Enviar Informações
    </button>
</form>
