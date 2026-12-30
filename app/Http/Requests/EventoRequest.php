<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;


class EventoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $evento = $this->route('evento');

        $minVagas = $evento
        ? max(1, $evento->inscritos)
        : 1;

        return [
            'titulo' => ['required', 'string', 'max:150'],
            'tipo_id' => ['required', 'exists:tipos,id'],
            'local' => ['required', 'string', 'max:100'],
            'data' => $this->isMethod('POST')
                ? ['required', 'date', 'after_or_equal:today']
                : ['required', 'date'],
            'vagas' => ['required', 'integer', "min:$minVagas", 'max:500'],
            'descricao' => ['nullable', 'string', 'max:2000'],
        ];    
    }

    public function messages(): array
    {
        $evento = $this->route('evento');
        $minVagas = $evento
        ? max(1, $evento->inscritos)
        : 1;

        return [
            'required' => 'O campo :attribute é obrigatório.',
            'max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'integer' => 'O campo :attribute tem de ser um número inteiro.',
            'date' => 'O campo :attribute tem de conter uma data válida.',
            'data.after_or_equal' => 'A data não pode ser anterior a hoje.',
            'tipo_id.exists' => 'Escolhe um tipo da lista.',
            'vagas.min' => $evento
            ? "O número de vagas não pode ser inferior a $minVagas, correspondente ao número de inscritos."
            : 'Tem de existir pelo menos uma vaga.',
            'vagas.max' => 'O número máximo de vagas é 500.',
        ];
    }

    public function attributes(): array
    {
        return [
            'titulo' => 'título', 
            'tipo_id' => 'tipo', 
            'descricao' => 'descrição', 
            'vagas' => 'vagas',
            'local' => 'local',
            'data' => 'data',];
    }

}
