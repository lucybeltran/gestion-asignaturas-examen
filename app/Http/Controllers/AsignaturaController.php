<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asignatura;

class AsignaturaController extends Controller
{
    // Listar todas las asignaturas
    public function listar()
    {
        return response()->json(Asignatura::all());
    }

    // Crear asignaturas nuevas
    public function crear(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'nivel' => 'required|string',
        ]);

        $asignatura = Asignatura::create($data);

        return response()->json([
            'mensaje' => 'Asignatura creada correctamente',
            'asignatura' => $asignatura
        ]);
    }

    // Vista con todas las asignaturas
    public function vista()
    {
        $asignaturas = Asignatura::all();
        return view('asignaturas', compact('asignaturas'));
    }
}
