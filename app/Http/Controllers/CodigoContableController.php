<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CodigoContable;
use App\Models\Auxiliares;
use App\Models\Unidadadmin;
use App\Models\Responsables;
use App\Models\Oficinas;
use XBase\TableCreator;
use XBase\TableEditor;
use XBase\TableReader;
use Illuminate\Support\Facades\DB;

class CodigoContableController extends Controller
{
    public function index()
    {
       $codigos = CodigoContable::all();
        return [ 'codigos' => $codigos];
    }
    public function grupos(Request $request)
    {
        $unidad=$request->unidad;
        $idoficina=$request->idoficina;
        $query = CodigoContable::join('actual','actual.codcont','=','codcont.id')->select('codcont.*')
                ->where('actual.unidad','=',$unidad);
        if($idoficina!=0){
            $codofic=Oficinas::find($idoficina);
            $query = $query->where('actual.codofic','=',$codofic->codofic);
        }
        $codigos=$query->groupby('codcont.id')->distinct()->orderBy('codcont.id','asc')->get();
        return [ 'codigos' => $codigos];
    }
    public function auxiliar(Request $request){
        if(isset($request->id)){
            $unidad = Unidadadmin::where('estado','=','1')->first();
            $auxiliares= Auxiliares::where([
                ['codcont', '=', $request->id],
                ['unidad', '=', $unidad->unidad],
            ])->get();
            $codconts = CodigoContable::where('codcont','=', $request->id)->first();
            return response()->json(
                [
                    'auxiliares'=>$auxiliares,
                    'codconts'=>$codconts,
                    'unidad' => $unidad,
                    'success' => true
                ]
                );
        }else
        {
            return response()->json(
                [
                   'success' => false,
                ]
                );
        }
    }
    public function update(Request $request)
    {
          try {
            $codcont = CodigoContable::findOrFail($request->id);
            $codcont->codigo=$request->codigo;
            $codcont->observ=$request->observ;
            $codcont->save();
            return response()->json(['message' => 'Datos Actualizados Correctamente!!!']);
         } catch (Exception $e) {
             return response()->json(['message' => 'Excepción capturada: '+  $e->getMessage()]);
         }
    }
    public function codcontxbajas(Request $request)
    {
        $unidad=$request->unidad;
        $idoficina=$request->idoficina;
        $query = CodigoContable::join('bajas','bajas.codcont','=','codcont.id')->select('codcont.*')
                ->where('bajas.unidad','=',$unidad);
        if($idoficina!=0){
            $codofic=Oficinas::find($idoficina);
            $query = $query->where('bajas.codofic','=',$codofic->codofic);
        }
        $codigos=$query->groupby('codcont.id')->distinct()->orderBy('codcont.id','asc')->get();
        return [ 'codigos' => $codigos];
    }
}
