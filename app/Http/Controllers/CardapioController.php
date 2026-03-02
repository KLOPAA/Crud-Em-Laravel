<?php

namespace App\Http\Controllers;

use App\Models\Cardapio;
use Illuminate\Http\Request;

class CardapioController extends Controller
{
    public function index()
    {
        $cardapio = Cardapio::all();

        return view("cardapio.index",compact("cardapio"));
    }

    public function create()
    {

        return view("cardapio.create");
    }
    public function store(Request $request)
    {
        $validar = $request -> validate([
            "nome" => 'required|string',
            "descricao" => 'required|string',
            "preco" => 'required|integer',
            "disponibilidade" => 'required|string',
        ]);

        Cardapio::create($validar);

        return redirect(route("cardapio.index"));
    }
    public function delete(int $id)
    {
        $achar = Cardapio::find($id);
        $achar->delete();
        return redirect(route("cardapio.index"));
    }

    public function edit(int $id)
    {
        $achar = Cardapio::find($id);
        return view("cardapio.edit",compact("achar"));
    }

    public function update(Request $request, int $id)
    {
        $achar = Cardapio::find($id);
        $validar = $request -> validate([
            "nome" => "required|string",
            "descricao" => "required|string",
            "preco" => "required|integer",
            "disponibilidade" => "required|string",
        ]);

        $achar->update($validar);

        return redirect(route("cardapio.index"));
    }

    public function show(int $id)
    {
        $achar = Cardapio::find($id);
        return view("cardapio.show",compact("achar"));
    }
}
