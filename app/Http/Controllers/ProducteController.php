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
        $productes = Producte::where('actiu', true)->orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::with('categoria')->where('actiu', true)->where('plataforma', $plataforma)->orderBy('nom')->get();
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
        $request->merge(['sku'=>strtoupper($request->input('sku',''))]);
        $prefix = substr($request->input('plataforma',''),0,3);

        $validated = $request->validate([
            'sku'=>['required','unique:productes,sku','max:12', 'regex:/^'.preg_quote($prefix,'/').'-\d{4,8}$/'],
            'nom'=>['required','max:100'],
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'preu_venda'=>['gt:0'],
            'categoria_id' => ['required','exists:categories,id']
        ]);

        Producte::create($validated);

        return redirect()->route('productes.index')->with('success', 'Producte creat');
    }

    public function show (Producte $producte)
    {
        return view('productes.show',compact('producte'));
    }

    public function edit (Producte $producte)
    {
        return view('productes.edit', [
            'plataformes' => Plataforma::cases(),
            'categories' => Categoria::all(),
            'producte' => $producte
        ]);
    }

    public function update (Producte $producte, Request $request)
    {
        $validated = $request->validate([
            'nom'=>['required','max:100'],
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'preu_venda'=>['gt:0'],
            'categoria_id' => ['required','exists:categories,id']
        ]);

        $producte->update($validated);

        return redirect()->route('productes.index')->with('success', 'Producte editat');
    }

    public function inactius()
    {
        $productes = Producte::where('actiu', false)->orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.inactius', compact('productes', 'plataformes'));
    }

    public function desactivar (Producte $producte)
    {
        $producte->actiu = false;
        $producte->save();

        return redirect()->route('productes.index')->with('error', 'Producte desactivat');
    }

    public function reactivar (Producte $producte)
    {
        $producte->actiu = true;
        $producte->save();

        return redirect()->route('productes.index')->with('success', 'Producte reactivat');
    }
}
