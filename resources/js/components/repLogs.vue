<template>
    <main class="app-content">
   
    <div class="app-title row">
        <h4>Listado de Bajas</h4>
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
                        <div class="col-md-4">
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
                        <div class="col-md-4">
                             <label for="" class="form-label">Grupo Contable</label>
                            <div class="input-group mb-3 ">
                                <span class="input-group-text" id="grupo"><i class="bi bi-ticket"></i></span>
                                <select name="" aria-describedby="grupo" class="form-select" v-model="idgrupo"  @change="onChangeGrupo($event)">
                                    <option value="0">--Todos los Grupos--</option>
                                    <option v-for="grupo in arrayGrupos" :key="grupo.id" :value="grupo.id">
                                        {{ grupo.id + ' - ' + grupo.nombre }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="" class="form-label">Auxiliares</label>
                            <div class="input-group mb-3">   
                                <span class="input-group-text" id="auxiliares"><i class="bi bi-ticket"></i></span>
                                <select name="" id="" aria-describedby="auxiliares" class="form-select" v-model="idauxiliar" @change="onChangeAuxiliar($event)">
                                    <option value="0">--Todos los Auxiliares--</option>
                                    <option v-for="auxiliar in arrayAuxiliar" :key="auxiliar.id" :value="auxiliar.codaux">
                                        {{auxiliar.nomaux }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center d-grid gap-2 d-md-flex justify-content-md-end">
                    <button class="btn btn-danger me-md-2" type="button" @click="pdfbajas()" ><i class="bi bi-file-earmark-pdf"></i>Pdf</button> 
                    <button class="btn btn-success me-md-2" type="button" @click="excelbajas()" ><i class="bi bi-file-earmark-excel"></i>Excel</button> 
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
                <DataTable :data="Articulos" :columns="columns" class="table table-striped table-bordered display"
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
                            <th>UNIDAD</th>
                            <th>CÓDIGO</th>
                            <th>DESCRIPCIÓN</th>
                            <th>GRUPO CONTABLE</th>
                            <th>AUXILIAR</th>
                            <th>FECHA DE INCORPORACIÓN</th>
                            <th>FECHA DE BAJA</th>
                            <th>MOTIVO</th>
                            <th>RESOLUCIÓN</th>
                            <th>OFICINA</th>
                            <th>RESPONSABLE</th>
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
import 'datatables.net-responsive-bs5';
import JsZip from 'jszip';


window.JSZip = JsZip;
DataTable.use(DataTableLib);

export default {
    components: {DataTable},
    data (){
        return {
        Articulos : null,
        codigo:false,
        arrayTitulos:[],
        columns : [
            {data:'unidad'},
            {data:'codigo'},
            {data:'descrip'},
            {data:'nombre'},
            {data:'nomaux'},
            {data:'fec_inc'},
            {data:'fec_baj'},
            {data:'motivo'},
            {data:'resolucion'},
            {data:'nomofic'},
            {data:'nomresp'}
            ],
         botones:[
            
            {
                title: 'Reporte de Activos',
                extend: 'print',
                text: '<i class="fa fa-print"></i> Imprimir',
                className: 'btn btn-dark'
            },
            {
                title: 'Reporte de Activos',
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
        arrayOficinas:[],arrayGrupos:[],arrayAuxiliar:[],idoficina:0,idgrupo:0,idauxiliar:0,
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
                    me.listarbajas(me.unidad,me.idoficina,me.idgrupo,me.idauxiliar);
                    me.titulo = respuesta.titulo;
                    me.listarOficina(me.unidad);
                    me.listarGrupo(me.unidad,me.idoficina);
                    me.listarAuxiliar(me.unidad,me.idoficina,me.idgrupo)
                }
            })
            .catch( (error)=> {
                console.log(error);
            });
        },
        async listarbajas (unidad,idoficina,idgrupo,idauxiliar){
            try{
            idoficina = idoficina?idoficina:0;
            idgrupo = idgrupo?idgrupo:0;
            idauxiliar = idauxiliar?idauxiliar:0;
            const response = await axios.get('/bajas/repbajas?unidad='+unidad+'&idoficina='+idoficina+'&idgrupo='+idgrupo+'&idaux='+idauxiliar);
            this.Articulos = response.data.bajas;
                }catch(error){
                console.log(error)
            }
        },
        onChangeUnidad(event){
            if(event.target.value==0){
                this.idoficina=0;
                this.idgrupo=0;
                this.idauxiliar=0;
                this.arrayAuxiliar=[];
                this.arrayGrupos=[];
                this.arrayOficinas=[];
                this.Articulos=[];
                this.titulo='';
                return
            }
            this.idunidad=event.target.value;
            const res = this.arrayUnidad.find((unidad) => unidad.unidad == this.idunidad);
            this.unidad= res.unidad?res.unidad:'';
            this.titulo=res.descrip;
            this.idoficina=0;
            this.idgrupo=0;
            this.idauxiliar=0;
            this.listarOficina(this.unidad);
            this.listarGrupo(this.unidad);
            this.listarbajas(this.unidad,this.idoficina,this.idgrupo,this.idauxiliar);
        },
        async listarOficina(unidad){
            try{
                const response = await axios.get('/oficinas/listarxbajas?unidad='+unidad);
                this.arrayOficinas=response.data.oficinas;
            }catch(e){console.log(e)}            
        },
        onChangeOficina(e){
            this.idoficina = e.target.value;
            this.idgrupo = 0;
            this.idauxiliar=0;
            this.Articulos=[];
            this.listarGrupo(this.unidad,this.idoficina);
            this.listarbajas(this.unidad,this.idoficina,this.idgrupo,this.idauxiliar);
        },
        async listarGrupo(unidad,idoficina){
            const codofic = idoficina?idoficina:this.idoficina;
            try{
                const response = await axios.get('/contable/bajas?unidad='+unidad+'&idoficina='+codofic);
                this.arrayGrupos = response.data.codigos;
            }catch(error){
                console.log(error);
            }
        },
        onChangeGrupo(e){
            this.idgrupo = e.target.value;
            this.idauxiliar=0;
            this.Articulos=[];
            this.listarAuxiliar(this.unidad,this.idoficina,this.idgrupo);
            this.listarbajas(this.unidad,this.idoficina,this.idgrupo,this.idauxiliar);
        },
        async listarAuxiliar(unidad,idoficina,idgrupo){
            try{
                const response = await axios.get('/auxiliares/listarxbajas?unidad='+unidad+'&idoficina='+idoficina+'&grupo='+idgrupo);
                this.arrayAuxiliar=response.data.auxiliares;
            }catch(e){console.log(e)}            
        },
        onChangeAuxiliar(e){
            this.idauxiliar=e.target.value;
            this.Articulos=[];
            this.listarbajas(this.unidad,this.idoficina,this.idgrupo,this.idauxiliar);
        },
        pdfbajas(){
            if(this.unidad==''){
                swal.fire('Seleccione una Dirección','','error');
                return;
            }
            try {
                this.pdf = '/reportes/repbajaspdf?unidad='+this.unidad+'&idoficina='+this.idoficina+'&idgrupo='+this.idgrupo+'&idaux='+this.idauxiliar;
                window.open(this.pdf, '_blank');
            }catch(error) {console.error('Error al obtener los pdf:', error);}
        },
        excelbajas(){
            try {
                const archivo= '/reportes/repbajasxls?unidad='+this.unidad+'&idoficina='+this.idoficina+'&idgrupo='+this.idgrupo+'&idaux='+this.idauxiliar;
                window.open(archivo, '_blank');
            }catch(error) {console.error('Error al obtener los archivos:', error);}
        }
    },
    mounted() {
        try {
            this.listarUnidad();
            
        } catch (error) {
            console.error('Error en el gancho mounted:', error);
        }
    }
}
</script>
<style>  
   @import 'datatables.net-bs5';
</style>
