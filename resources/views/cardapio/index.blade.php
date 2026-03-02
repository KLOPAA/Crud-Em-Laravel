<link rel="stylesheet" href="/.app.css">

<h1 id="sss">
    Pizzaria Gualapa
</h1>

<h2 style="color: darkgreen">
    segue aqui a lista dos pedidos:
</h2>
<Table style="width: 100%">
    <tr>
        <td style="border: #0a0a0a 1px solid; background-color: #f53003" >
            ID
        </td>
        <td style="border: #0a0a0a 1px solid">
            Nome
        </td>
        <td style="border: #0a0a0a 1px solid; background-color: darkgreen">
            Descricao
        </td>
        <td style="border: #0a0a0a 1px solid; background-color: #f53003 ">
            Deletar um item
        </td>
        <td style="border: #0a0a0a 1px solid">
            Editar um item
        </td>
        <td style="border: #0a0a0a 1px solid;background-color: darkgreen ">
            Detalhes do item
        </td>
    </tr>

    @foreach($cardapio as $c)
        <Tr>
            <td style="border: #0a0a0a 1px solid; background-color: #f53003">
                {{ $c -> id  }}
            </td>
            <td style="border: #0a0a0a 1px solid">
                {{ $c -> nome  }}
            </td>
            <td style="border: #0a0a0a 1px solid; background-color: darkgreen">
                {{$c -> descricao}}
            </td>

            <td style="border: #0a0a0a 1px solid;background-color: #f53003" >
                <a href="{{route("cardapio.delete", $c -> id)}}">
                    X
                </a>
            </td>
            <td Style="border: #0a0a0a 1px solid">
                <a href="{{route("cardapio.edit", $c -> id)}}">
                    X
                </a>
            </td>
            <td Style="border: #0a0a0a 1px solid; background-color: darkgreen">
                <a href="{{route("cardapio.show", $c -> id)}}" >
                    X
                </a>
            </td>
        </Tr>
    @endforeach
</Table>

<button style="border-radius: 20%; color: #f53003">
    <a href="{{route("cardapio.create")}}">
        Adicionar um novo Pedido
    </a>
</button>
