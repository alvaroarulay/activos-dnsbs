<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use App\Models\Bajas;

class BajasController extends Controller
{
    public function repBajas(Request $request)
    {   
        $idrol = \Auth::user()->idrol;
        $unidad = $request->unidad;
        $idgrupo = $request->idgrupo;
        $idaux = $request->idaux;
        $idoficina = $request->idoficina;
        $query = Bajas::join('oficina', function ($join) {
                                    $join->on('bajas.unidad', '=', 'oficina.unidad');
                                    $join->on('bajas.codofic', '=', 'oficina.codofic');
                                })
                                ->join('resp', function ($join) {
                                            $join->on('bajas.unidad', '=', 'resp.unidad');
                                            $join->on('bajas.codresp', '=', 'resp.codresp');
                                            $join->on('bajas.codofic', '=', 'resp.codofic');
                                        })
                                ->join('codcont','bajas.codcont','=','codcont.codcont')
                                ->join('auxiliar', function ($join) {
                                    $join->on('bajas.codaux', '=', 'auxiliar.codaux');
                                    $join->on('bajas.codcont', '=', 'auxiliar.codcont');
                                })
                                ->select('bajas.id','bajas.unidad','bajas.codigo','codcont.nombre',
                                'auxiliar.nomaux','oficina.nomofic','resp.nomresp',
                                'bajas.descrip','bajas.motivo',DB::raw("CONCAT(bajas.dia,'/',bajas.mes,'/',bajas.año) as fec_inc"),
                                DB::raw("CONCAT(bajas.d_baja,'/',bajas.m_baja,'/',bajas.a_baja) as fec_baj"),
                                'bajas.resolucion');        
        if($idrol == 1){
            $bajas = $query->where('bajas.unidad','=',$unidad)->distinct()->get();
        }else{
            $bajas = $query->where('bajas.unidad','=',\Auth::user()->unidad)->distinct()->get();  
        }
        if($request->idoficina!=0){
            $bajas = $query->where('bajas.codofic','=',$idoficina)->get();
        }
        if($idgrupo!=0){
            $bajas = $query->where('bajas.codcont','=',$idgrupo)->get();
        }
        if($idaux!=0 && $idgrupo!=0){
            $bajas = $query->where('bajas.codcont','=',$idgrupo)->where('bajas.codaux','=',$idaux)->get();
        }
        return response()->json(['bajas'=>$bajas]);
    }
}
