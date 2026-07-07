<?php

namespace App\Http\Controllers;

use App\Models\TarjetaGrafica;
use Illuminate\Http\Request;

class TarjetaGraficaController extends Controller
{
    

        public function index()
        {
        $tarjetas = TarjetaGrafica::all();
        return view('tarjetas.index', compact('tarjetas'));
        }
        public function create()
        {
         return view('tarjetas.create');
        }
         public function store(Request $request)
        {
         TarjetaGrafica::create($request->all());
         return redirect()->route('tarjetas.index')
         ->with('sucess', 'Tarjeta grafica registrada correctamente.');
          }
         public function edit($id)
          {
          $tarjeta = TarjetaGrafica::findOrFail($id);
         return view('tarjetas.edit', compact('tarjeta'));
          }
          public function update(Request $request, $id)
          {
          $tarjeta = TarjetaGrafica::findOrFail($id);
          $tarjeta->update($request->all());
          return redirect()->route('tarjetas.index')
          ->with('success', 'Tarjeta grafica actualizada correctamente.');
           }
           public function destroy($id)
           {
           $tarjeta = TarjetaGrafica::findOrFail($id);
            $tarjeta->delete();
            return redirect()->route('tarjetas.index')
            ->with('success',' Tarjeta grafica eliminada correctamente');
        }
      }
