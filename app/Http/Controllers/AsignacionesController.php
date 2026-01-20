<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asignaciones;
use App\Models\actaAsignacion;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Jenssegers\Date\Date;
use App\Models\Responsables;
use App\Models\Unidadadmin;

class AsignacionesController extends Controller
{
    public function index(Request $request){
        try{
            $asignaciones = Asignaciones::join('actual','asignacion.codactual','=','actual.id')
                    ->select('asignacion.descripcion','asignacion.created_at')
                    ->where('asignacion.codresp', '=', $request->codresp)
                    ->where('asignacion.codofic', '=', $request->codofic)
                    ->groupBy('asignacion.descripcion','asignacion.created_at')
                    ->paginate(10);
                    return [
                            'pagination' => [
                                'total'        => $asignaciones->total(),
                                'current_page' => $asignaciones->currentPage(),
                                'per_page'     => $asignaciones->perPage(),
                                'last_page'    => $asignaciones->lastPage(),
                                'from'         => $asignaciones->firstItem(),
                                'to'           => $asignaciones->lastItem(),
                            ],
                            'asignaciones'=>$asignaciones
                            ];
        }catch(\Exception $e){
            return response()->json(['error' => 'Error al cargar las asignaciones: ' . $e->getMessage()], 500);
        }
        
    }
    public function repAsignaciones(Request $request){
        $unidad = $request->unidad;
        $idoficina = $request->idoficina;
        $idresp=$request->idresp;
        $fechaini=$request->fechaini;
        $fechafin=$request->fechafin;
        $query = Asignaciones::join('actual','asignacion.codactual','=','actual.id')
            ->join('resp as resp_ant', function ($join) {
                $join->on('asignacion.unidad', '=', 'resp_ant.unidad');
                $join->on('asignacion.codresp', '=', 'resp_ant.codresp');
                $join->on('asignacion.codofic', '=', 'resp_ant.codofic');
            })
            ->join('oficina as ofi_ant', function ($join) {
                $join->on('asignacion.unidad', '=', 'ofi_ant.unidad');
                $join->on('asignacion.codofic', '=', 'ofi_ant.codofic');
            })
            ->join('resp as resp_act', function ($join) {
                $join->on('actual.unidad', '=', 'resp_act.unidad');
                $join->on('actual.codresp', '=', 'resp_act.codresp');
                $join->on('actual.codofic', '=', 'resp_act.codofic');
            })
            ->join('oficina as ofi_act', function ($join) {
                $join->on('actual.unidad', '=', 'ofi_act.unidad');
                $join->on('actual.codofic', '=', 'ofi_act.codofic');
            })
            ->select(
                'actual.codigo',
                'resp_ant.nomresp as resp_ant',
                'ofi_ant.nomofic as ofi_ant',
                'resp_act.nomresp as resp_act',
                'ofi_act.nomofic as ofi_act',
                'asignacion.usuario',
                DB::raw("TO_CHAR(asignacion.created_at, 'DD/MM/YYYY HH24:MI') as fecha_asignacion")
            )->where('asignacion.descripcion','=',0)->where('asignacion.unidad','=',$unidad);
        if($idoficina!=0){
            $query=$query->where('asignacion.codofic','=',$idoficina);
        };
        if($idresp!=0){
            $query=$query->where('asignacion.codresp','=',$idresp);
        };
        if($fechaini!=0 && $fechafin!=0){
            $query=$query->whereBetween('asignacion.created_at', [
                Carbon::parse($request->fechaini)->startOfDay(),
                Carbon::parse($request->fechafin)->endOfDay()
            ]);
        };
        $asignaciones=$query->orderby('asignacion.created_at','desc')->get();

        return response()->json(['asignaciones' => $asignaciones]);      

    }
    public function asigxresponsable(Request $request){
        $unidad = $request->unidad;
        $idoficina = $request->idoficina;
        $idresp=$request->idresp;
        $fechaini=$request->fechaini;
        $fechafin=$request->fechafin;
        $query = Asignaciones::join('actual','asignacion.codactual','=','actual.id')
            ->join('resp', function ($join) {
                $join->on('asignacion.unidad', '=', 'resp.unidad');
                $join->on('asignacion.codresp', '=', 'resp.codresp');
                $join->on('asignacion.codofic', '=', 'resp.codofic');
            })
            ->join('oficina', function ($join) {
                $join->on('asignacion.unidad', '=', 'oficina.unidad');
                $join->on('asignacion.codofic', '=', 'oficina.codofic');
            })
            ->select(
                'actual.codigo','actual.descripcion','resp.nomresp','resp.cargo','oficina.nomofic',
                DB::raw("TO_CHAR(asignacion.created_at, 'DD/MM/YYYY HH24:MI') as fecha_asignacion")
            )->where('asignacion.descripcion','=',1)->where('asignacion.unidad','=',$unidad);
        if($idoficina!=0){
            $query=$query->where('asignacion.codofic','=',$idoficina);
        };
        if($idresp!=0){
            $query=$query->where('asignacion.codresp','=',$idresp);
        };
        if($fechaini!=0 && $fechafin!=0){
            $query=$query->whereBetween('asignacion.created_at', [
                Carbon::parse($request->fechaini)->startOfDay(),
                Carbon::parse($request->fechafin)->endOfDay()
            ]);
        };
        $asignaciones=$query->orderby('asignacion.created_at','desc')->get();

        return response()->json(['asignaciones' => $asignaciones]);     
    }
    public function actaAsignaciones(Request $request){
        $codresp = $request->codresp;
        $codofic = $request->codofic;
        $id_asig = $request->id_asig;
        $unidad = $request->unidad;
        $descripunidad = Unidadadmin::where('unidad','=',$unidad)->first();
        Date::setLocale('es');
        $fechaTitulo = Date::now()->format('l j F Y');
        $fechDerecha = Date::now()->format('d/M/Y');
    
        $datos = Asignaciones::join('actual','actual.id','=','asignacion.codactual')
                               ->join('auxiliar',function ($join) {
                                    $join->on('actual.codaux', '=', 'auxiliar.codaux');
                                    $join->on('actual.codcont', '=', 'auxiliar.codcont');
                                })
            ->join('estado','actual.codestado','=','estado.id')
            ->join('unidadadmin','actual.unidad','=','unidadadmin.unidad')
            ->select('actual.codigo','actual.codaux','auxiliar.nomaux','estado.nomestado', 'actual.descripcion','actual.codcont')
            ->distinct()
            ->where('asignacion.id_asignacion','=',$id_asig)
            ->where('asignacion.descripcion','=',1)
            ->where('actual.unidad','=',$unidad)
            ->get();

        $total = $datos->count();

        $responsable = Responsables::join('oficina','resp.codofic','=','oficina.codofic')
                                    ->join('unidadadmin','resp.unidad','=','unidadadmin.unidad')
                                    ->select('resp.nomresp','oficina.nomofic','resp.cargo','oficina.codofic','resp.ci','unidadadmin.descrip as unidad')
                                    ->where('resp.unidad','=',$unidad)
                                    ->where('resp.codresp','=',$codresp)
                                    ->where('resp.codofic','=',$codofic)->first();
        
        $pdf=Pdf::loadView('plantillapdf.repAsignacion',['datos'=>$datos,'responsable'=>$responsable,'fechaTitulo'=>$fechaTitulo,'fechaDerecha'=>$fechDerecha,'total'=>$total,'unidad'=>$unidad,'desuni'=>$descripunidad]);
        $pdf->set_paper(array(0,0,800,617));
        return $pdf->stream();
    }
}
