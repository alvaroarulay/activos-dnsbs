<template>
    <main class="app-content">
   
    <div class="app-title row">
        <h4>Listado de Transferencias</h4>
         <div class="col-md-8">
            <h1><i class="bi bi-collection"></i> Unidad: {{ titulo }}</h1> 
            </div>
            <div class="col-md-4">
                <select class="form-select" @change="onChangeUnidad($event)" v-model="idunidad" v-if="idrol==1">
                    <option :value=0>--Seleccione--</option>
                    <option v-for="unidad in arrayUnidad" :value="unidad.unidad" v-text="unidad.descrip"></option>
                </select>
            </div>
    </div>
    
    <div class="row">
        <div class="col-md-12 justify-content-center">
            <div class="card border-secondary mb-3">
                <div class="card-header text-bg-secondary mb-3">Filtros</div>
                <div class="card-body text-primary">
                    <div class="row">
                        <div class="col-md-6">
                          <label for="" class="form-label">Oficina</label>
                            <div class="input-group mb-3 ">
                                <span class="input-group-text" id="oficina"><i class="bi bi-ticket"></i></span>
                                <select name="" aria-describedby="oficina" class="form-select" v-model="idoficina"  @change="onChangeOficina($event)">
                                    <option value="0">--Todas las Oficinas--</option>
                                    <option v-for="oficina in arrayOficinas" :key="oficina.id" :value="oficina.codofic">
                                        {{ oficina.nomofic }}
                                    </option>
                                </select>
                            </div>   
                        </div>
                        <div class="col-md-6">
                             <label for="" class="form-label">Responsable</label>
                            <div class="input-group mb-3 ">
                                <span class="input-group-text" id="grupo"><i class="bi bi-ticket"></i></span>
                                <select name="" aria-describedby="grupo" class="form-select" v-model="idresp"  @change="onChangeResponsable($event)">
                                    <option value="0">--Todos los Responsable--</option>
                                    <option v-for="responsable in arrayResponsables" :key="responsable.id" :value="responsable.codresp">
                                        {{ responsable.nomresp }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <label for="" class="form-label">Fecha Incial</label>
                            <div class="input-group mb-3">   
                                <span class="input-group-text" id="auxiliares"><i class="bi bi-calendar-range"></i></span>
                               <input type="date" name="" id="" class="form-control" v-model="fechainicial" @change="onChangeFechaini($event)">
                            </div>
                        </div>    
                        <div class="col-md-6 col-12">
                            <label for="" class="form-label">Fecha Final</label>
                            <div class="input-group mb-3">   
                                <span class="input-group-text" id="auxiliares"><i class="bi bi-calendar-range"></i></span>
                               <input type="date" name="" id="" class="form-control" v-model="fechafinal" @change="onChangeFechafin($event)">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center d-grid gap-2 d-md-flex justify-content-md-end">
                    <button class="btn btn-danger me-md-2" type="button" @click="pdfasigdev()" ><i class="bi bi-file-earmark-pdf"></i>Pdf</button> 
                    <button class="btn btn-success me-md-2" type="button" @click="excelasigdev()" ><i class="bi bi-file-earmark-excel"></i>Excel</button> 
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 justify-content-center">
            <div class="card border-info mb-3">
                <div class="card-header text-bg-info mb-3">Detalle</div>
                <div class="card-body text-primary">
                    <div class="tile-body table-responsive">
                        <DataTable :data="Asignaciones" :columns="columns" class="table table-striped table-bordered display"
                        :options="{ autowidth:true, dom:'Bfrtip', language:{
                            search:'Buscar', zeroRecords:'No hay registros que Mostrar',
                            info: 'Mostrando del _START_ a _END_ de _TOTAL_ registros',
                            infoFiltered: '(Filtrados de _MAX_ registros.)',
                            paginate:{first:'Primero', previous:'Anterior', next:'Siguiente', last:'Ultimo'}},
                            buttons:botones
                            }" 
                            >
                        <thead>
                            <tr>
                                <th>CÓDIGO</th>
                                <th>RESPONSABLE ANTERIOR</th>
                                <th>OFICINA ANTERIOR</th>
                                <th>RESPONSABLE ACTUAL</th>
                                <th>OFICINA ACTUAL</th>
                                <th>USUARIO</th>
                                <th>FECHA DE TRANSFERENCIA</th>
                            </tr>
                        </thead>
                        </DataTable>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>
</template>

<script>
import axios from 'axios';
import DataTable from 'datatables.net-vue3';
import DataTableLib from 'datatables.net-bs5';
import Buttons from 'datatables.net-buttons-bs5';
import ButtonsHtml5 from 'datatables.net-buttons/js/buttons.html5';
import print from 'datatables.net-buttons/js/buttons.print';
import 'datatables.net-responsive-bs5';
import JsZip from 'jszip';
window.JSZip = JsZip;
DataTable.use(DataTableLib);
DataTable.use(ButtonsHtml5);
DataTable.use(print);
DataTable.use(Buttons);
export default {
    components: {DataTable},
    data (){
        const hoy = new Date();
        const fechafinal = hoy.toLocaleDateString('en-CA'); 
        const ayer = new Date();
        ayer.setDate(hoy.getDate() - 1);
        const fechainicial = ayer.toLocaleDateString('en-CA');
        return {
        Asignaciones : null,
        arrayTitulos:[],
        columns : [
            {data:'codigo'},
            {data:'resp_ant'},
            {data:'ofi_ant'},
            {data:'resp_act'},
            {data:'ofi_act'},
            {data:'usuario'},
            {data:'fecha_asignacion'},
            ],
        botones:[
            
            {
                title: 'Reporte de Transferencias',
                extend: 'print',
                text: '<i class="fa fa-print"></i> Imprimir',
                className: 'btn btn-dark'
            },
            {
                title: 'Reporte de Transferencias',
                extend: 'copy',
                text: '<i class="fa fa-copy"></i> Copiar',
                className: 'btn btn-warning'
            },
        ],
        arrayUnidad:[],
        idunidad:0,
        idrol:0,
        titulo:'',
        unidad:'',
        pdf:'',
        fechafinal,
        fechainicial,
        arrayOficinas:[],idoficina:0,
        arrayResponsables:[],idresp:0,
        }  
    },
    methods : {
         listarUnidad (){
                let me=this;
                var url= '/unidad/select';
                axios.get(url).then( (response) =>{
                var respuesta= response.data;
                me.arrayUnidad = respuesta.unidad;
                me.unidad = respuesta.idunidad;
                me.idrol = respuesta.idrol;
                if(me.idrol!=1){
                    me.titulo = respuesta.titulo;
                    me.listarOficina(me.unidad);
                    me.buscarHistorial(me.unidad,me.idoficina,me.idresp,me.fechainicial,me.fechafinal);
                }
            })
            .catch( (error)=> {
                console.log(error);
            });
        },
        onChangeUnidad(event){
            if(event.target.value==0){
                this.idoficina=0;
                this.arrayOficinas=[];
                this.Asignaciones=[];
                this.titulo='';
                this.arrayResponsables=[];
                this.idresp=0;
                return
            }
            this.idunidad=event.target.value;
            const res = this.arrayUnidad.find((unidad) => unidad.unidad == this.idunidad);
            this.unidad= res.unidad?res.unidad:'';
            this.titulo=res.descrip;
            this.idoficina=0;
            this.idresp=0;
            const hoy = new Date();
            this.fechafinal = hoy.toLocaleDateString('en-CA'); // YYYY-MM-DD en hora local

            const ayer = new Date();
            ayer.setDate(hoy.getDate() - 1);
            this.fechainicial = ayer.toLocaleDateString('en-CA');

            this.listarOficina(this.unidad);
            this.buscarHistorial(this.unidad,this.idoficina,this.idresp,this.fechainicial,this.fechafinal);
        },
        async listarOficina(unidad){
            try{
                const response = await axios.get('/oficinas/listarxasignacion?unidad='+unidad);
                this.arrayOficinas=response.data.oficinas;
            }catch(e){console.log(e)}            
        },
        onChangeOficina(e){
            if(this.unidad==''){
                swal.fire('Seleccione una Dirección','','error');
                return;
            };
            this.idoficina = e.target.value;
            this.idresp=0;
            const hoy = new Date();
            this.fechafinal = hoy.toLocaleDateString('en-CA'); 

            const ayer = new Date();
            ayer.setDate(hoy.getDate() - 1);
            this.fechainicial = ayer.toLocaleDateString('en-CA');
            this.buscarHistorial(this.unidad,this.idoficina,this.idresp,this.fechainicial,this.fechafinal);
            this.listarResponsables(this.unidad,this.idoficina);
        },
         async listarResponsables(unidad,idoficina){
            console.log(unidad,idoficina);
            try{
                const response = await axios.get('/responsables/listarxasignacion?unidad='+unidad+'&idoficina='+idoficina);
                this.arrayResponsables=response.data.responsables;
            }catch(e){console.log(e)}            
        },
        onChangeResponsable(e){
            this.idresp = e.target.value;
            this.buscarHistorial(this.unidad,this.idoficina,this.idresp,this.fechainicial,this.fechafinal);
        },
        onChangeFechaini(e){
            this.fechainicial=e.target.value;
            if(this.fechainicial>this.fechafinal){swal.fire('La Fecha Final debe ser igual o superior','','error');return;}
            this.buscarHistorial(this.unidad,this.idoficina,this.idresp,this.fechainicial,this.fechafinal);
        },
        onChangeFechafin(e){
            this.fechafinal=e.target.value;
            if(this.fechainicial>this.fechafinal){swal.fire('La Fecha Final debe ser igual o superior','','error');return;}
            this.buscarHistorial(this.unidad,this.idoficina,this.idresp,this.fechainicial,this.fechafinal);
        },
        async buscarHistorial(unidad,idoficina,idresp,fechaini,fechafin){
            let me=this;
            var url = '/asignaciones/repAsignaciones?unidad='+unidad+'&idoficina='+idoficina+'&idresp='+idresp+'&fechaini='+fechaini+'&fechafin='+fechafin;
            try{
                const response =await axios.get(url);
                me.Asignaciones= response.data.asignaciones; 
            }catch(e){
                console.log(e);
            }
            
        },
         pdfasigdev(){
            if(this.unidad==''){
                swal.fire('Seleccione una Dirección','','error');
                return;
            }
            try {
                this.pdf = '/reportes/repasigdevpdf?unidad='+this.unidad+'&idoficina='+this.idoficina+'&idresp='+this.idresp+'&fechaini='+this.fechainicial+'&fechafin='+this.fechafinal;
                window.open(this.pdf, '_blank');
            }catch(error) {console.error('Error al obtener los pdf:', error);}
        },
        excelasigdev(){
            if(this.unidad==''){
                swal.fire('Seleccione una Dirección','','error');
                return;
            }
            try {
                const archivo= '/reportes/repasigdevxls?unidad='+this.unidad+'&idoficina='+this.idoficina+'&idresp='+this.idresp+'&fechaini='+this.fechainicial+'&fechafin='+this.fechafinal;
                window.open(archivo, '_blank');
            }catch(error) {console.error('Error al obtener los archivos:', error);}
        }
    },
    mounted() {
        this.listarUnidad();
    }
}
</script>
<style>  
   @import 'datatables.net-bs5';
</style>
