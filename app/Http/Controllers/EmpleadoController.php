<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;
use Inertia\Inertia;


class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $query = auth()->user()->empleados();

        if ($request->search) {
            $query->where('nombre', 'like', '%' . $request->search . '%');
        }

        $empleados = $query
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Empleados/Index', [
            'empleados' => $empleados,
            'filters' => $request->only('search'),
        ]);
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',

            'email' => 'nullable|email|unique:empleados,email,',
            'puesto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:255',
            'calle' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:255',
            'colonia' => 'nullable|string|max:255',
            'codigo_postal' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'estado' => 'nullable|string|max:255',
            'pais' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
            'fecha_ingreso' => 'nullable|date',
            'status' => 'nullable|in:activo,inactivo',
        ],
        );

        $data['user_id'] = auth()->id();

        if (!isset($data['status'])) {
            $data['status'] = 'activo';
        }

        Empleado::create($data);

        return redirect()->route('empleados.index');
    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function update(Request $request, Empleado $empleado)
    {
        
        if ($empleado->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'nombre' => 'sometimes|string|max:255',

            'email' => 'sometimes|nullable|email|max:255',
            'puesto' => 'sometimes|nullable|string|max:255',
            'telefono' => 'sometimes|nullable|string|max:255',
            'calle' => 'sometimes|nullable|string|max:255',
            'numero' => 'sometimes|nullable|string|max:255',
            'colonia' => 'sometimes|nullable|string|max:255',
            'codigo_postal' => 'sometimes|nullable|string|max:255',
            'ciudad' => 'sometimes|nullable|string|max:255',
            'estado' => 'sometimes|nullable|string|max:255',
            'pais' => 'sometimes|nullable|string|max:255',
            'departamento' => 'sometimes|nullable|string|max:255',
            'fecha_ingreso' => 'sometimes|nullable|date',
            'status' => 'sometimes|nullable|in:activo,inactivo',
        ]);

        $empleado->update($data);

        return redirect()->route('empleados.index');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        if($empleado->user_id !== auth()->id()){
            abort(403);
        }

        $empleado->delete();

        return back();
    }
}
