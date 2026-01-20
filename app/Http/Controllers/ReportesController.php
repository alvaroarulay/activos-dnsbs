<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use App\Models\Actual;
use App\Models\CodigoContable;
use App\Models\Auxiliares;
use App\Models\Oficinas;
use App\Models\Responsables;
use App\Models\Unidadadmin;
use App\Models\Ciudad;
use App\Models\Establecimiento;
use App\Models\Logs;
use App\Models\Asignaciones;
use App\Models\actaAsignacion;
use App\Models\actaDevolucion;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Actualxlsexport;
use App\Exports\Asigdevxlsexport;
use App\Exports\Asigxlsexport;
use Jenssegers\Date\Date;
use Carbon\Carbon;

class ReportesController extends Controller
{
    public function activos(Request $request){
        $idrol = \Auth::user()->idrol;
        $unidad = $request->unidad;
        $idoficina = $request->idoficina;
        $idgrupo = $request->idgrupo;
        $idaux = $request->idaux;
        $fecha = Date::now();
        $grupos_contables = CodigoContable::all();
        $unidad1=Unidadadmin::where('unidad','=',$unidad)->first();
        $titulo='BIENES DE LA '.$unidad1->descrip;
        $fechaTitulo ='Al '.$fecha->format('l\\, j \\de F \\de Y');
        $fechDerecha = Date::now()->format('d/M/Y');
        $query = Actual::join('unidadadmin','actual.unidad','=','unidadadmin.unidad')
                ->join('oficina', function ($join) {
                    $join->on('unidadadmin.unidad', '=', 'oficina.unidad');
                    $join->on('actual.codofic', '=', 'oficina.codofic');
                })
                ->join('resp', function ($join) {
                            $join->on('unidadadmin.unidad', '=', 'resp.unidad');
                            $join->on('resp.codofic', '=', 'oficina.codofic');
                            $join->on('actual.codresp', '=', 'resp.codresp');
                            $join->on('actual.codofic', '=', 'resp.codofic');
                        })
                ->join('codcont','actual.codcont','=','codcont.codcont')
                ->join('auxiliar', function ($join) {
                    $join->on('unidadadmin.unidad', '=', 'auxiliar.unidad');
                    $join->on('auxiliar.codcont', '=', 'codcont.codcont');
                    $join->on('actual.codaux', '=', 'auxiliar.codaux');
                    $join->on('actual.codcont', '=', 'auxiliar.codcont');
                })
                ->select('actual.*', 'codcont.nombre','codcont.id as grupo_id','auxiliar.nomaux', 'oficina.nomofic', 'resp.*')->where('actual.unidad','=',$unidad);
        if($idoficina!=0){
            $codofic=Oficinas::find($idoficina);
            $query = $query->where('actual.codofic','=',$codofic->codofic);
        }
        if($idgrupo!=0){
            if($idaux!=0){
                $query = $query->where('actual.codcont','=',$idgrupo)->where('actual.codaux','=',$idaux);
            }
            $query = $query->where('actual.codcont','=',$idgrupo);
        }
        $rep = $query->orderby('actual.codigo', 'asc')->get();
        $reporte = $rep->groupby('grupo_id');
        $totales = $rep->groupBy('grupo_id')->map(function ($grupo) {
                return ['cantidad'=>$grupo->count('grupo_id')];
        });
         $pdf=Pdf::loadView('plantillapdf.reporteactivos',[
                'datos'=>$reporte,
                'grupos_contables'=>$grupos_contables,
                'fechaderecha'=>$fechDerecha,
                'fechatitulo'=>$fechaTitulo,
                'totales'=>$totales,
                'titulo'=>$titulo]);
            $pdf->set_paper('letter', 'portrait');
            return $pdf->stream();

    }
    public function activosxls(Request $request){
        $unidad = $request->unidad;
        $idoficina = $request->idoficina;
        $idgrupo = $request->idgrupo;
        $idaux = $request->idaux;
        return Excel::download(new Actualxlsexport($unidad,$idoficina,$idgrupo,$idaux), 'documento.xlsx');
    }
    public function asigdevpdf(Request $request){
        $idrol = \Auth::user()->idrol;
        $unidad = $request->unidad;
        $idoficina = $request->idoficina;
        $idresp = $request->idresp;
        $fechaini = $request->fechaini;
        $fechafin = $request->fechafin;
        $fecha = Date::now();
        $actuales = Actual::all();
        $unidad1=Unidadadmin::where('unidad','=',$unidad)->first();
        $titulo='TRANSFERENCIAS DE LA '.$unidad1->descrip;
        $fechaTitulo ='Al '.$fecha->format('l\\, j \\de F \\de Y');
        $fechDerecha = Date::now()->format('d/M/Y');
        $query = Asignaciones::join('actual', 'asignacion.codactual', '=', 'actual.id')
            ->join('oficina as ofi_ant', function ($join) {
                $join->on('asignacion.unidad', '=', 'ofi_ant.unidad');
                $join->on('asignacion.codofic', '=', 'ofi_ant.codofic');
            })
            ->join('oficina as ofi_act', function ($join) {
                $join->on('actual.unidad', '=', 'ofi_act.unidad');
                $join->on('actual.codofic', '=', 'ofi_act.codofic');
            })
            ->join('resp as resp_ant', function ($join) {
                        $join->on('asignacion.unidad', '=', 'resp_ant.unidad');
                        $join->on('asignacion.codofic', '=', 'resp_ant.codofic');
                        $join->on('asignacion.codresp', '=', 'resp_ant.codresp');
                    })
            ->join('resp as resp_act', function ($join) {
                        $join->on('actual.unidad', '=', 'resp_act.unidad');
                        $join->on('actual.codofic', '=', 'resp_act.codofic');
                        $join->on('actual.codresp', '=', 'resp_act.codresp');
                    })
            ->select('asignacion.codactual as id_actual',
            'ofi_ant.nomofic as nomofic_ant','ofi_act.nomofic as nomofic_act','resp_ant.nomresp as nomresp_ant','resp_ant.cargo as cargo_ant','resp_ant.ci as ci_ant',
            'resp_act.nomresp as nomresp_act','resp_act.cargo as cargo_act','resp_act.ci as ci_act',
                DB::raw("TO_CHAR(asignacion.created_at, 'DD/MM/YYYY HH24:MI') as fecha_asignacion"))
                ->where('asignacion.descripcion','=',0)
                ->where('actual.unidad','=',$unidad);
        if($idoficina!=0){
            $query = $query->where('asignacion.codofic','=',$idoficina);
        };
        if($idresp!=0){
            $query=$query->where('asignacion.codresp','=',$idresp);
        };
        if($fechaini!=0 && $fechafin!=0){
            $query=$query->whereBetween('asignacion.created_at', [
                Carbon::parse($fechaini)->startOfDay(),
                Carbon::parse($fechafin)->endOfDay()
            ]);
        };
        $rep = $query->orderby('asignacion.created_at', 'asc')->get();
        $reporte = $rep->groupby('id_actual');
        $totales = $rep->groupBy('id_actual')->map(function ($grupo) {
                return ['cantidad'=>$grupo->count('id_actual')];
        });
         $pdf=Pdf::loadView('plantillapdf.reportetransferencias',[
                'datos'=>$reporte,
                'actuales'=>$actuales,
                'fechaderecha'=>$fechDerecha,
                'fechatitulo'=>$fechaTitulo,
                'totales'=>$totales,
                'titulo'=>$titulo]);
            $pdf->set_paper('letter', 'portrait');
            return $pdf->stream();

    }
    public function asigdevxls(Request $request){
        $fecha = Date::now()->format('d-M-Y');
        $unidad = $request->unidad;
        $idoficina = $request->idoficina;
        $idresp = $request->idresp;
        $fechaini = $request->fechaini;
        $fechafin = $request->fechafin;
        return Excel::download(new Asigdevxlsexport($unidad,$idoficina,$idresp,$fechaini,$fechafin), 'transferencias'.$fecha.'.xlsx');
    }
    public function asigpdf(Request $request){
        $idrol = \Auth::user()->idrol;
        $unidad = $request->unidad;
        $idoficina = $request->idoficina;
        $idresp = $request->idresp;
        $fechaini = $request->fechaini;
        $fechafin = $request->fechafin;
        $fecha = Date::now();
        $actuales = Actual::all();
        $unidad1=Unidadadmin::where('unidad','=',$unidad)->first();
        $titulo='ASIGNACIONES DE LA '.$unidad1->descrip;
        $fechaTitulo ='Al '.$fecha->format('l\\, j \\de F \\de Y');
        $fechDerecha = Date::now()->format('d/M/Y');
        $query = Asignaciones::join('actual', 'asignacion.codactual', '=', 'actual.id')
            ->join('oficina', function ($join) {
                $join->on('asignacion.unidad', '=', 'oficina.unidad');
                $join->on('asignacion.codofic', '=', 'oficina.codofic');
            })
            ->join('resp', function ($join) {
                        $join->on('asignacion.unidad', '=', 'resp.unidad');
                        $join->on('asignacion.codofic', '=', 'resp.codofic');
                        $join->on('asignacion.codresp', '=', 'resp.codresp');
                    })
            ->select('actual.codigo','actual.descripcion','oficina.nomofic','resp.nomresp',
                DB::raw("TO_CHAR(asignacion.created_at, 'DD/MM/YYYY HH24:MI') as fecha_asignacion"))
                ->where('asignacion.descripcion','=',1)
                ->where('actual.unidad','=',$unidad);
        if($idoficina!=0){
            $query = $query->where('asignacion.codofic','=',$idoficina);
        };
        if($idresp!=0){
            $query=$query->where('asignacion.codresp','=',$idresp);
        };
        if($fechaini!=0 && $fechafin!=0){
            $query=$query->whereBetween('asignacion.created_at', [
                Carbon::parse($fechaini)->startOfDay(),
                Carbon::parse($fechafin)->endOfDay()
            ]);
        };
        $rep = $query->orderby('asignacion.created_at', 'asc')->get();
         $pdf=Pdf::loadView('plantillapdf.historialasig',[
                'datos'=>$rep,
                'actuales'=>$actuales,
                'fechaderecha'=>$fechDerecha,
                'fechatitulo'=>$fechaTitulo,
                'total'=>$rep->count(),
                'titulo'=>$titulo]);
            $pdf->set_paper('letter', 'portrait');
            return $pdf->stream();

    }
    public function asigxls(Request $request){
        $fecha = Date::now()->format('d-M-Y');
        $unidad = $request->unidad;
        $idoficina = $request->idoficina;
        $idresp = $request->idresp;
        $fechaini = $request->fechaini;
        $fechafin = $request->fechafin;
        return Excel::download(new Asigxlsexport($unidad,$idoficina,$idresp,$fechaini,$fechafin), 'transferencias'.$fecha.'.xlsx');
    }
}
