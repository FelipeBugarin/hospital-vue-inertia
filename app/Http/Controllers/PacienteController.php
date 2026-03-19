<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Paciente;

class PacienteController extends Controller
{
    public function index()
    {
        return Inertia::render('Pacientes/index', [
            'pacientes' => Paciente::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|min:3',
            'status' => 'required',
        ]);

        Paciente::create($request->all());

        return redirect()->back(); // O Inertia atualiza a lista magicamente
    }

    public function destroy($id)
    {
        Paciente::findOrFail($id)->delete();
        return redirect()->back(); // O Inertia atualiza a lista no Vue na hora!
    }

}
