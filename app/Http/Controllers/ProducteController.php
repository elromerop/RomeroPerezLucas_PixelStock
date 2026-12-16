<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::with('categoria')->where('plataforma', $plataforma)->orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes', 'plataforma'));
    }

    public function create ()
    {
        return view('productes.create', [
            'plataformes' => Plataforma::cases(),
            'categories' => Categoria::all()
        ]);
    }

    public function store (Request $request)
    {
        $validated = $request->validate([
            'sku'=>['required','max:12','unique:productes,sku'],
            'nom'=>['required','max:100'],
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'preu_venda'=>['gt:0'],
            'categoria_id' => ['required','exists:categories,id']
        ]);

        $validated['sku'] = strtoupper($validated['sku']);

        Producte::create($validated);

        return redirect()->route('productes.index')->with('success', 'Producte creat');
    }
}
