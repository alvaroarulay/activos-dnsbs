<template>
  <main class="app-content">
    
    <div class="app-title row">
        <h4>Inventario Rápido</h4>
              <div class="col-md-8">
                  <h5><i class="bi bi-collection"></i> Unidad: {{ titulo }}</h5> 
              </div>
              <div class="col-md-4">
                  <select class="form-select" @change="onChangeUnidad($event)" v-model="idunidad" v-if="idrol==1">
                    <option :value=0>--Seleccione--</option>
                    <option v-for="unidad in arrayUnidad" :value="unidad.unidad" v-text="unidad.descrip"></option>
                  </select>
              </div>  
      </div>
     <div class="card border-primary mb-3">
            <div class="card-header text-bg-primary mb-3">Busqueda</div>
                <div class="card-body text-primary">
                    <div class="row">
                        <div class="col-md-6">
                               <label for="" class="form-label">Responsable</label>   
                                <v-select 
                                        :options="arrayResponsable" 
                                        v-model="responsableSeleccionado" 
                                        label="nomresp"
                                        :disabled="btnnew==1 || btnnew==2"
                                        @update:modelValue="buscarResponsable(responsableSeleccionado.id)"
                                        >
                                </v-select>
                            <div class="mb-3 has-success">
                                <label class="form-form-label">Nombre y Apellidos</label>
                                <input class="form-control" id="inputValid" type="text":disabled="btnnew==0" v-model="nomresp">
                                <div class="form-control-feedback text-secondary">{{ carresp }}</div>
                            </div>
                            <div class="mb-3 has-success">
                                <label class="form-form-label">Cargo</label>
                                <input type="text" class="form-control input-sm" :disabled="btnnew==0" v-model="cargo">
                                <div class="form-control-feedback text-secondary">{{ carcargo }}</div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-lg-6 col-12">
                                    <label for="" class="form-label">Carnet de Identidad</label>
                                    <div class="input-group mb-3 ">
                                        <input type="text" class="form-control input-sm" :disabled="btnnew==0" v-model="ci">
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 col-12">
                                     <label for="" class="form-label">Expedido en: </label>
                                    <div class="input-group mb-3 ">
                                        <select name="" id="" class="form-select" v-model="idciudad" :disabled="btnnew==0">
                                            <option :value=0>--Seleccione--</option>
                                            <option :value=1>CHUQUISACA</option>
                                            <option :value=2>LA PAZ</option>
                                            <option :value=3>COCHABAMBA</option>
                                            <option :value=4>ORURO</option>
                                            <option :value=5>POTOSI</option>
                                            <option :value=6>TARIJA</option>
                                            <option :value=7>SANTA CRUZ</option>
                                            <option :value=8>BENI</option>
                                            <option :value=9>PANDO</option>
                                            <option :value=11>QR</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                        <div class="tile">
                                <br>
                                <div class="tile-title-w-btn mb-3">
                                   <label for="" class="form-label title">Oficina</label>
                                    <div class="btn-group text-end" v-if="btnnew==1">
                                                <button class="btn btn-primary" href="#" @click="newoficina()" v-if="newofic==0"><i class="bi bi-plus-square fs-5"></i></button>
                                                <button class="btn btn-success" href="#" @click="saveoficina()" v-if="newofic==1"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy" viewBox="0 0 16 16">
                                                <path d="M11 2H9v3h2z"/>
                                                <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                                                </svg></button>
                                                <button class="btn btn-warning" href="#" @click="editoficina()" v-if="newofic==0"><i class="bi bi-pencil-square"></i></button>
                                                <button class="btn btn-success" href="#" @click="updateoficina()" v-if="newofic==2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy" viewBox="0 0 16 16">
                                                <path d="M11 2H9v3h2z"/>
                                                <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                                                </svg></button>
                                                <button class="btn btn-danger" href="#" @click="canceloficina()" v-if="newofic==1 || newofic==2"><i class="bi bi-x-circle"></i></button>
                                        </div> 
                                </div>
                            <div class="mb-3 has-success" v-if="btnnew==0 || newofic!=0 || btnnew==2">
                                <input type="text" class="form-control input-sm" :disabled="newofic==0 && btnnew !=1" v-model="oficina" >
                                <div class="form-control-feedback text-secondary">{{ carofic }}</div>
                            </div>
                            <v-select 
                                    :options="arrayOficina" 
                                    v-model="oficinaSeleccionada" 
                                    label="nomofic"
                                    @update:modelValue="oficina=oficinaSeleccionada.nomofic"
                                    v-if="newofic==0 && btnnew==1"
                                    >
                            </v-select>
                             </div>
                        </div>
                    </div>
                   
                </div>
                <div class="card-footer text-center d-grid gap-2 d-md-flex justify-content-md-end">
                    <button class="btn btn-primary me-md-2" type="button" @click="nuevoResp" v-if="btnnew==0"><i class="bi bi-plus-square"></i>Nuevo</button>
                    <button class="btn btn-warning me-md-2" type="button" @click="editarResp" v-if="btnnew==0"><i class="bi bi-pencil-square"></i>Editar</button>
                    <button class="btn btn-success me-md-2" type="button" v-if="btnnew==1" @click="saveResp"><i class="bi bi-floppy"></i>Guardar</button>
                    <button class="btn btn-warning me-md-2" type="button" v-if="btnnew==2" @click="updateResp"><i class="bi bi-floppy"></i>Actualizar</button>
                    <button class="btn btn-danger" type="button" @click="cancelResp" v-if="btnnew!=0"><i class="bi bi-x-square"></i>Cancelar</button>
                </div>
        </div> 
    <div class="row">
      <div class="col-md-12 col-12">
        <div class="card shadow-lg border-0 rounded-lg border-secondary">
      <div class="card-header bg-secondary text-white"> <i class="bi bi-receipt"></i><b> Activos a Inventariar</b></div>
      <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Ingrese un Código" v-model="codigo" @keyup.enter="buscarActivo()">
            </div>
            <div class="col-md-2">
              <button class="btn btn-secondary form-control btnagregar" type="button" @click="buscarActivo()"><i class="bi bi-plus-lg"></i> Agregar</button>
            </div>
            <div class="col-md-2"> 
              <button class="btn btn-info form-control btnagregar" type="button" @click="abrirModalActivos()"><i class="bi bi-search"></i> Buscar</button>
            </div>
          </div>
          <div class="table-responsive table-fixed mb-3">
              <table class="table table-bordered table-striped table-sm">
                  <thead>
                      <tr class="bg-info">
                          <th>Opciones</th>
                          <th>Código</th>
                          <th>Descripción</th>
                          <th>Responsable</th>
                          <th>Oficina</th>
                      </tr>
                  </thead>
                  <tbody v-if="arrayActivo.length">
                      <tr v-for="(detalle,index) in arrayActivo" :key="detalle.id">
                          <td>
                              <button  @click="eliminarDetalle(index)" type="button" class="btn btn-danger btn-sm">
                                <i class="bi bi-x-lg"></i></button>
                          </td>
                          <td v-text="detalle.codigo"></td>
                          <td v-text="detalle.descripcion"></td>
                          <td v-text="detalle.nomresp"></td>
                          <td v-text="detalle.nomofic"></td>
                      </tr>
                  </tbody>
                  <tbody v-else>
                      <tr>
                          <td colspan="5">
                              NO hay Activos agregados
                          </td>
                      </tr>
                  </tbody>                                    
              </table>
          </div>
          <div class="text-end">
              <b>Total: {{ cantidad }}</b>
            </div>
          </div>
          <div class="card-footer">
            <div class="row" v-if="listado==0">
              <div class="mb-3 col-md-3 form-group text-end">
              <button class="btn btn-primary form-control btnagregar" type="button" @click="registrarInventario()"><i class="bi bi-floppy2-fill"></i> Registrar Inventario</button>
              </div>
            </div>
            <div class="row" v-if="listado==1">
              <div class="mb-3 col-md-3 form-group text-end" v-for="(responsable,index) in arrayResponsable_ant" :key="responsable.codresp">
                <button class="btn btn-warning form-control btnagregar" type="button" @click="devoluciones(responsable.codresp, responsable.codofic)"><i class="bi bi-floppy2-fill"></i> Ver Devolución</button>
              </div>
              <div class="mb-3 col-md-3 form-group text-end">
                <button class="btn btn-success form-control btnagregar" type="button" @click="asignaciones()"><i class="bi bi-floppy2-fill"></i> Ver Asignación</button>
              </div>
              <div class="mb-3 col-md-3 form-group text-end">
                <button class="btn btn-info form-control btnagregar" type="button" @click="finalizar()"><i class="bi bi-floppy2-fill"></i> Finalizar</button>
              </div>
            </div>
          </div>
      </div>
      </div>
    </div>
    
    <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalactivo}" role="dialog" aria-labelledby="myModalLabel" style="overflow-y: scroll;">
          <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
              <div class="modal-content">
                  <div class="modal-header">
                      <h4 class="modal-title"> Buscar Activo</h4>
                      <button type="button" class="close btn btn-danger" @click="cerramodalActivo()" aria-label="Close" >
                      <span>×</span>
                      </button>
                  </div>
                  <div class="modal-body">                                
                    <div class="col-md-6">
                        <div class="input-group mb-3">
                        <select class="form-select col-md-3" v-model="criterio2">
                            <option value="codigo">Código</option>
                            <option value="codigosec">Código Secundario</option>
                            <option value="descripcion" selected>Descripción</option>
                        </select>
                        <input type="text" v-model="buscar" @keyup.enter="listarArticulo(1,buscar,criterio2)" class="form-control" placeholder="Texto a buscar">
                        <button type="submit" @click="listarArticulo(1,buscar,criterio2)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                        </div>
                      </div>
                      <div class="table-responsive">
                          <table class="table table-bordered table-striped table-sm">
                              <thead>
                                  <tr>
                                      <th>Opciones</th>
                                      <th>Codigo</th>
                                      <th>Descripción</th>
                                      <th>Estado</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <tr v-for="activo in arrayActivos" :key="activo.id">
                                      <td>
                                          <button type="button" @click="agregarActivo(activo)" class="btn btn-success btn-sm">
                                          <i class="fa fa-check"></i>
                                          </button>
                                      </td>
                                      <td v-text="activo.codigo"></td>
                                      <td v-text="activo.descripcion"></td>
                                      <td>
                                      <div v-if="activo.codestado==1">
                                          <span class="me-1 badge badge-pill bg-success">Bueno</span>
                                      </div>
                                      <div v-else-if="activo.codestado==2">
                                          <span class="me-1 badge badge-pill bg-warning">Regular</span>
                                      </div>
                                      <div v-else-if="activo.codestado==3">
                                          <span class="me-1 badge badge-pill bg-danger">Malo</span>
                                      </div>
                                  </td>
                                  </tr>                                
                              </tbody>
                          </table>
                          <nav>
                            <ul class="pagination">
                                <li class="page-item" v-if="pagination.current_page > 1">
                                    <a class="page-link" href="#" @click.prevent="cambiarPaginaArticulo(pagination.current_page - 1,buscar,criterio)">Ant</a>
                                </li>
                                <li class="page-item" v-for="page in pagesNumber" :key="page" :class="[page == isActived ? 'active' : '']">
                                    <a class="page-link" href="#" @click.prevent="cambiarPaginaArticulo(page,buscar,criterio)" v-text="page"></a>
                                </li>
                                <li class="page-item" v-if="pagination.current_page < pagination.last_page">
                                    <a class="page-link" href="#" @click.prevent="cambiarPaginaArticulo(pagination.current_page + 1,buscar,criterio)">Sig</a>
                                </li>
                            </ul>
                        </nav>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" @click="cerramodalActivo()">Cerrar</button>
                  </div>
              </div>
          </div>
              <!-- /.modal-content -->
    </div>
    <div class="modal fade" tabindex="-1" :class="{'mostrar' : modalpdf}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" data-target=".bd-example-modal-lg">
          <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl" role="document">
              <div class="modal-content">
                  <div class="modal-header">
                      <h4 class="modal-title">Documento Preliminar</h4>
                      <button type="button" class="close btn btn-sm btn-danger" @click="cerrarModalpdf()" aria-label="Close">
                          <span>×</span>
                      </button>
                  </div>
                  <div class="modal-body">
                        <iframe
                          :src="pdf"
                          frameBorder="0"
                          scrolling="auto"
                          height="768"
                          width="1024"
                      ></iframe>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" @click="cerrarModalpdf()">Cerrar</button>
                  </div>
              </div>
              <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
    </div>
  </main>
</template>
<script>
import axios from 'axios';
export default {
data() {
  return {
    btnnew:0,responsableSeleccionado:{id:0,nomresp:'--Seleccione--'},newofic:0,arrayOficina:[],oficinaSeleccionada:{id:0,nomofic:'--Seleccione--'},
    idciudad:0,
    idoficina:0,
    arrayUnidad:[],
    idunidad:0,
    unidad:'',
    idrol:0,
    titulo:'',
    id_dev:0,
    id_asig:0,
    listado:0,
    pdf:'',
    modalpdf:0,
    ci:'',
    codigo:'',
    cantidad:0,
    arrayResponsable:[],
    arrayResponsableTodos:[],
    arrayResponsable_ant:[],
    codresp_ant:0,
    codofic_ant:0,
    arrayActivo:[],
    actuales:[],
    arrayActivos:[],
    oficina:'',
    codresp:0,
    codofic:0,
    nomresp:'',
    cargo:'',
    modal : 0,
    modalactivo:0,
    criterio:'nomresp',
    buscar: '', 
    criterio2 : 'descripcion',
    buscar : '',limresp:35,limofic:65,
    pagination : {
                      'total' : 0,
                      'current_page' : 0,
                      'per_page' : 0,
                      'last_page' : 0,
                      'from' : 0,
                      'to' : 0,
                  },
                  offset : 3,
  }
  
},
computed:{
    isActived: function(){
        return this.pagination.current_page;
    },
    //Calcula los elementos de la paginación
    pagesNumber: function() {
        if(!this.pagination.to) {
            return [];
        }
        
        var from = this.pagination.current_page - this.offset; 
        if(from < 1) {
            from = 1;
        }

        var to = from + (this.offset * 2); 
        if(to >= this.pagination.last_page){
            to = this.pagination.last_page;
        }  

        var pagesArray = [];
        while(from <= to) {
            pagesArray.push(from);
            from++;
        }
        return pagesArray;             

    },
     carresp() {
      const restantes = this.limresp - this.nomresp.length;
      return ` ${this.nomresp.length} / ${this.limresp} (${restantes} restantes)`;
    },
    carcargo() {
      const restantes = this.limresp - this.cargo.length;
      return `${this.cargo.length} / ${this.limresp} (${restantes} restantes)`;
    },
    carofic() {
      const restantes = this.limofic - this.oficina.length;
      return ` ${this.oficina.length} / ${this.limofic} (${restantes} restantes)`;
    }
},
methods: {
  onChangeUnidad(event){
      this.arrayArticulo = [];
      this.idunidad=(event.target.value);
      const res = this.arrayUnidad.find((unidad) => unidad.unidad == this.idunidad);
      this.titulo= res.descrip;
      this.arrayResponsable =[];
     this.cancelResp();
  },
  async buscarResponsables(unidad,id_resp){
        let me=this;
        unidad=unidad?unidad:this.idunidad;
        var url= '/responsable/buscarresp?unidad='+unidad;
        try{
            const response = await axios.get(url);
            me.arrayResponsable = response.data.responsables;
            console.log(response);
            if(id_resp){
                me.responsableSeleccionado=me.arrayResponsable.find(resp=>resp.id==id_resp);
            }
        }
        catch(e){
            console.log(e);
        }
    },
    async buscarResponsable(id){
            let me=this;
            let respuesta= await me.arrayResponsable.find(responsable => responsable.id == id);
            me.ci = respuesta.ci;
            me.codresp = respuesta.codresp;
            me.codofic = respuesta.codofic;
            me.nomresp = respuesta.nomresp;
            me.cargo = respuesta.cargo;
            me.oficina = respuesta.nomofic;
            me.idciudad=respuesta.cod_exp;
            me.idoficina = respuesta.idofic;
        },
    nuevoResp(){
            this.codresp='';
            this.ci='';
            this.nomresp='';
            this.cargo='';
            this.oficina='';
            this.codofic='';
            this.responsableSeleccionado=null;
            this.btnnew=1;
            this.idciudad=0;
            this.arrayActivos=[];
            this.listarOficinas(this.idunidad);
        },
     editarResp(){
            let me=this;
            if(this.responsableSeleccionado==null||this.responsableSeleccionado.id==0){
                Swal.fire('Seleccione un responsable','','warning');
                return;
            }
            me.buscarResponsable(this.responsableSeleccionado.id);
            me.btnnew=2;
            me.listarOficinas(this.idunidad,this.idoficina);
        },
    cancelResp(){
            this.arrayActivos=[];
            this.btnnew=0;
            this.newofic=0;
            this.buscarResponsables(this.idunidad);
            this.responsableSeleccionado={id:0,nomresp:'--Seleccione--'};
            this.nomresp='';
            this.cargo='';
            this.ci='';
            this.oficina='';
            this.oficinaSeleccionada={id:0,nomofic:'--Seleccione--'};
            this.idciudad=0;
        },
      async saveResp(){
            let me=this;
            if(this.ci.trim()=='' || this.nomresp.trim()=='' || this.cargo.trim()=='' || this.oficinaSeleccionada==null || this.idciudad==0){
                Swal.fire('Complete los campos','Todos los campos con (*) son requeridos','warning');
                return;
            }
            try {
                const response = await axios.post('/responsable/registrar', {
                    ci: me.ci,
                    nomresp: me.nomresp.toUpperCase(),
                    cargo: me.cargo.toUpperCase(),
                    id_ofic: me.oficinaSeleccionada.id,
                    cod_exp: me.idciudad,
                    unidad:me.idunidad,
                });
                Swal.fire(response.data.message,'','success');
                console.log(response);
                me.btnnew=0;
                me.buscarResponsables(this.idunidad,response.data.idresp);
                setTimeout(function() {
                console.log("Esto se ejecuta después de 3 segundos.");
                // Llama a la siguiente función aquí
                me.buscarResponsable(response.data.idresp);
                }, 3000); // 3000 milisegundos = 3 segundos
                
                
            } catch (error) {
                console.error("Error al guardar responsable:", error);
                Swal.fire('Error al guardar responsable','','error');
            }
        },
        async updateResp(){
            let me=this;
            if(this.ci.trim()=='' || this.nomresp.trim()=='' || this.cargo.trim()=='' || this.oficina.trim()=='' || this.idciudad==0){
                Swal.fire('Complete los campos','','warning');
                return;
            }
            this.btnnew=2;
            this.listarOficinas(this.idunidad);
            this.oficinaSeleccionada=this.arrayOficina.find(ofi => ofi.nomofic == this.oficina) || null;
            try {
                const response = await axios.put('/responsable/actualizar', {
                    id: me.responsableSeleccionado.id,
                    ci: me.ci,
                    nomresp: me.nomresp.toUpperCase(),
                    cargo: me.cargo.toUpperCase(),
                    codofic: me.oficinaSeleccionada.codofic,
                    cod_exp: me.idciudad
                });
                Swal.fire(response.data.message,'','success');
                me.btnnew=0;
                me.buscarResponsables(response.data.id);
            } catch (error) {
                console.error("Error al actualizar responsable:", error);
                Swal.fire('Error al actualizar responsable','','error');
            }
        },
     async listarOficinas(unidad,id_ofic){
            let me=this;
            try {
                const response = await axios.get('/oficinas/listarrap?unidad='+unidad);
                me.arrayOficina = response.data.oficinas;
                if(id_ofic){
                    me.oficinaSeleccionada=me.arrayOficina.find(ofi => ofi.id == id_ofic );
                }
            } catch (error) {
                console.error("Error al cargar oficinas:", error);
            }
        },
        newoficina(){
            this.newofic=1;
            this.oficina='';
        },
        async saveoficina(){
            let me = this;
            if(me.oficina==null || me.oficina==''){
                Swal.fire('Ingrese una Oficina','','error');
                return;
            }  
            try {
            const response = await axios.post('/oficinas/registrar',{
                'idunidad':me.idunidad,
                'nomofic':me.oficina.toUpperCase(),
            });
            me.listarOficinas(me.idunidad,response.data.idoficina);
            Swal.fire(response.data.message,'','success');
            me.newofic=0;
            } catch (error) {
                Swal.fire('no se pudo guardar Oficina','','error');
            }
        },  
        editoficina(){
            this.newofic=2;
        },
        canceloficina(){
            this.newofic=0
        },
  cambiarPaginaArticulo(page,buscar,criterio2){
      let me = this;
      //Actualiza la página actual
      me.pagination.current_page = page;
      //Envia la petición para visualizar la data de esa página
      me.listarArticulo(page,buscar,criterio2);
  },
  listarArticulo (page,buscar,criterio2){
      let me = this;
      var url = '/actuales/inventario?page=' + page + '&buscar='+ buscar + '&criterio='+ criterio2 + '&unidad=' + me.idunidad;
      axios.get(url).then( (response) =>{
        var respuesta= response.data;
        me.arrayActivos = respuesta.actuales.data;
        me.pagination= respuesta.pagination;
      })
      .catch( (error) =>{
          console.log(error);
      });
  },
  buscarActivo(){
    let me=this;
    if(this.codigo.length==0){
      swal.fire('Ingrese un Código!!!','','info')
    }else{
      
      var url = '/actuales/buscarActivos?filtro=' + me.codigo + '&unidad=' + me.idunidad;
      axios.get(url).then((res)=>{
       
        if (res.data.actuales.length === 0) {Swal.fire('No se encontro Activo!','','error') }
        else{
            me.actuales= res.data.actuales;
          if(me.encuentra(res.data.actuales[0].codigo)){Swal.fire('Ese Activo ya se encuentra agregado!','','error')}
          else{
              me.arrayActivo.push(...res.data.actuales);
              me.cantidad= me.arrayActivo.length;
              me.codigo = '';
              me.codigo.value.focus();
            }
          }
        }
    ).catch((error)=> {
        console.log(error);
      }); 
    }
  },
  encuentra(cod){
      var sw=false;
      if(this.arrayActivo.find((element) => element.codigo == cod)){
          sw=true;
      }
      return sw;
  },
  encuentraResp(codresp,codofic,unidad){
      var sw=true;
      if(this.arrayResponsable_ant.find((element) => element.codresp == codresp && element.codofic == codofic && element.unidad == unidad)){
          sw=false;
      }
      return sw;
  },
  eliminarDetalle(index){
      let me = this;
      me.arrayActivo.splice(index, 1);
      me.cantidad -=1;
  },
  cerrarModal(){
      this.modal=0;
      this.arrayResponsableTodos=[];
      this.arrayArticulos=[];
      this.buscar='';
      this.criterio='descripcion';
  }, 
  cerramodalActivo(){
      this.modalactivo=0;
      this.arrayActivos=[];
      this.buscar='';
      this.criterio='descripcion';
  }, 
  abrirModal(){  
    this.criterio="nomresp";
      this.modal = 1;
      this.listarResponsable(1,this.buscar,this.criterio);
      
  },
  abrirModalActivos(){
    this.modalactivo=1;
    this.listarArticulo (1,this.buscar,this.criterio2);
  },
  agregarDetalleModal(data){
    if(data.estado==1 || data.estado==null){
      this.ci=data.ci;
      this.nomresp=data.nomresp;
      this.cargo=data.cargo;
      this.oficina=data.nomofic;
      this.modal=0;
      this.codresp = data.codresp;
      this.codofic = data.codofic;
    }
    else{
      Swal.fire('El Responsable no se encuentra activo!!','','error');
    }
    
  },
  agregarActivo(data){
    let me = this;
    if(me.encuentra(data.codigo)){
        Swal.fire('Ese Activo ya se encuentra agregado!','','error')
        }
        else{
           me.arrayActivo.push({
            id:data.id,
            codigo: data.codigo,
            descripcion: data.descripcion,
            nomresp : data.nomresp,
            nomofic : data.nomofic,
          });
          if(me.encuentraResp(data.codresp,data.codofic,data.unidad)){
            me.arrayResponsable_ant.push({
              id:data.id,
              codresp:data.codresp,
              codofic:data.codofic,
              unidad:data.unidad,
            });
          }
          
          me.cantidad= me.arrayActivo.length;
        }
   
  },
  registrarInventario(){
    let me = this;
    if(me.arrayActivo.length==0){swal.fire('Ingrese un Activo','','info');}
    else
    {
      if(me.codresp==0){swal.fire('Selecciona un Responsable','','info');}
      else{
        let me = this;
        me.listado=1;
        axios.put('/actual/actualizarasingacion',{
            'data' : me.arrayActivo,
            'codresp2' : me.codresp,
            'codofic2' : me.codofic,
            'unidad' : me.idunidad
        }).then((response)=>{
          let me = this;
          me.id_dev=response.data.id_dev;
          me.id_asig=response.data.id_asig;
          swal.fire('Datos Guardados',response.data.message,'success');
        }).catch((error)=>{
            console.log(error);
        });
          
      }
    }
  },
  asignaciones(){
    let me = this;
      me.pdf =('/asignaciones/actaAsignaciones?codofic=' + me.codofic + '&codresp='+ me.codresp +  '&unidad=' + me.idunidad + '&id_asig=' + me.id_asig);
      me.modalpdf = 1;
  },
  devoluciones(codresp, codofic){
    let me = this;
    me.pdf = ('/devoluciones/actaDevoluciones?codofic=' + codofic + '&codresp='+ codresp + '&unidad=' + me.idunidad + '&id_dev=' + me.id_dev);
    me.modalpdf = 1;
  },
  finalizar(){
    this.listado=0;
    this.arrayResponsable_ant=[];
    this.reset();
  },
  cerrarModalpdf(){
    this.modalpdf = 0;
    this.pdf = '';
  },
  reset(){
    let me =this;
    me.ci='';
    me.codigo='';
    me.cantidad=0;
    me.arrayResponsable=[];
    me.arrayResponsableTodos=[];
    me.arrayActivo=[];
    me.actuales=[];
    me.arrayActivos=[];
    me.oficina='';
    me.codresp=0;
    me.codofic=0;
    me.nomresp='';
    me.cargo='';
    me.modal = 0;
    me.modalactivo=0;
    me.criterio='nomresp';
    me.buscar= ''; 
    me.criterio2 = 'descripcion';
    me.buscar = '';
  },
  listarUnidad (){
          let me=this;
          var url= '/unidad/select';
          axios.get(url).then( (response) =>{
          var respuesta= response.data;
          me.arrayUnidad = respuesta.unidad;
          me.idrol = respuesta.idrol;
        if(me.idrol!=1){
            me.titulo = respuesta.titulo;
            me.buscarResponsables(me.unidad);
        }
      })
      .catch( (error)=> {
          console.log(error);
      });
  },
},
mounted() {
  this.listarUnidad();
  this.buscarResponsables();
}
}
</script>
<style>
.table-fixed {
max-height: 150px;
overflow-y: auto;
position: relative;
}

.table-fixed thead th,
.table-fixed tfoot th {
  position: sticky;
  top: 0;
  background: #fff; /* Fondo blanco para los encabezados */
  z-index: 1; /* Asegura que los encabezados estén por encima del contenido */
  align-items: center;
}
.table-fixed thead th {
  top: 0; /* Encabezado fijo en la parte superior */
}

.table-fixed tfoot th {
  bottom: 0; /* Pie fijo en la parte inferior */
}
</style>  