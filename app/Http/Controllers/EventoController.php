<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\EventoRequest;
use App\Models\Evento;
use App\Models\Tipo;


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
    public function store(EventoRequest $request): RedirectResponse
    {
        $evento = Evento::create($request->validated());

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
    public function edit(Evento $evento)
    {
        $evento = Evento::findOrFail($id);

        return view('eventos.edit', [
            'evento' => $evento,
            'tipos' => Tipo::orderBy('nome')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EventoRequest $request, Evento $evento)
    {
        $evento->update($request->validated());

        return redirect()->route('eventos.show', $evento)
            ->with('sucesso', 'Evento atualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evento $evento)
    {
        $evento->delete();

        return redirect()->route('eventos.index')
            ->with('sucesso', 'Evento apagado.');
    }
}
