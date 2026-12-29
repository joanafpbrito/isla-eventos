<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Models\Evento;
use App\Models\Tipo;
use Illuminate\Http\RedirectResponse;

class EventoController extends Controller
{
    public function index(Request $request): View
    {
        $tipo = $request->query('tipo');
        $hoje = date('Y-m-d');
        $eventos = Evento::with('tipo')
            ->orderBy('data')
            ->get();

        $tiposDisponiveis = Tipo::orderBy('nome')->get();

        $proximos = $eventos->filter(function ($evento) use ($hoje) {
            return $evento->data >= $hoje;
        });

        if ($tipo === 'proximos') {

            $listaEventos = $proximos;

        } elseif ($tipo) {

            $listaEventos = $eventos->filter(function ($evento) use ($tipo) {
                return $evento->tipo_id == $tipo;
            });

        } else {

            $listaEventos = $eventos;

        }

        $tipoSelecionado = null;

        if ($tipo && $tipo !== 'proximos') {
            $tipoSelecionado = $tiposDisponiveis->firstWhere('id', $tipo);
        }

        return view('eventos.index', [
            'eventos' => $listaEventos,
            'tipo' => $tipo === 'proximos'
                ? 'Próximos'
                : ($tipoSelecionado->nome ?? 'Todos'),
            'tiposDisponiveis' => $tiposDisponiveis
        ]);
    }

    public function create(): View
    {
        return view('eventos.create', [
            'evento' => new Evento(),
            'tipos' => Tipo::orderBy('nome')->get(),
        ]);
    }

     /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'tipo_id' => ['required', 'exists:tipos,id'],
            'data' => ['required', 'date', 'after_or_equal:today'],
            'local' => ['required', 'string', 'max:100'],
            'vagas' => ['required', 'integer', 'min:1', 'max:500'],
            'descricao' => ['nullable', 'string', 'max:2000'],
        ]);
        $evento = Evento::create($dados);

        return redirect()->route('eventos.show', $evento)
            ->with('sucesso', 'Evento criado.');
    }

    public function show(int $id): View
    {
        $evento = Evento::with('tipo')->find($id);

        if ($evento === null) {
            abort(404);
        }

        return view('eventos.show', [
            'evento' => $evento
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
