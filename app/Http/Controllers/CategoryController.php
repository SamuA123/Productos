<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorias;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index()
    {
        $categorias = Categorias::all();
        return response()->json($categorias);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Para hacer post personalizado
     //$producto = new Productos();
     //$producto->name = $request->name;
     //$producto->description = $request->description;
     //$producto->price = $request->price;
     //$producto->stock = $request->stock;
     //$producto->category =$request->category;
    // $producto->image_url =$request->image_url;
     //$producto->save();

       $categoria = Categorias::create($request->all());
        return response()->json($categoria, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
         
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $categoria = Categorias::find($id);
        
        if (!$categoria) {
            return response()->json(['error' => 'Categoria no encontrado'], 404);
        }

        $categoria->update($request->all());
        return response()->json($categoria);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $categoria = Categorias::find($id);
        
        if (!$categoria) {
            return response()->json(['error' => 'Categoria no encontrado'], 404);
        }

        $categoria->delete();
        return response()->json(['message' => 'Categoria eliminado exitosamente']);
    }
}
