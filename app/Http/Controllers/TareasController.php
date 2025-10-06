<?php

namespace App\Http\Controllers;

use App\Models\Tareas;
use Illuminate\Http\Request;
use Validator;

class TareasController extends Controller
{
    public function getData() {
        $tareas = Tareas::all();
        return response()->json($tareas);
    }

    public function store(Request $request) {
        $tareas = Tareas::create($request->all());
        return response()->json($tareas);
    }

    public function update (Request $request, $id) {
        $tareas = Tareas::find($id);
        if (!$tareas) {
            return response()->json(['message' => 'Tarea no encontrada'], 404);
        }
        $tareas->update($request->all());
        return response()->json($tareas);
    }

    public function show($id) {
        $tareas = Tareas::find($id);
        if (!$tareas) {
            return response()->json(['message' => 'Tarea no encontrada'], 404);
        }
    }

    public function destroy ($id) {
        $tareas = Tareas::find($id);
        if (!$tareas) {
            return response()->json(['message' => 'Tarea no encontrada'], 404);
        }
        $tareas->delete();
        return response()->json(['message'=> 'Tarea eliminada exitosamente'], 200);
    }
}
