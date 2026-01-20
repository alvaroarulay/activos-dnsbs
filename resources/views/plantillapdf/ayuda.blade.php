<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Manual Institucional</title>
  <style type="text/css">
    @page {
		margin: 0cm 0cm;
	}
	body{
		font-family: 'arial', sans-serif;
		margin-top: 4.5cm;
		margin-left: 1cm;
		margin-right: 2cm;
		margin-bottom: 2cm;
		width: 18.5cm;
	}
	hr{
		margin: 0;
		border-top: 1px solid rgb(0, 0, 0);
	}
	#customers {
		border-collapse: collapse;
        margin-top: 0.2cm;
		font-size: 6pt;
	}
	#customers td {
		padding: 5px;
		border-top: 1px solid #ddd;
	}
	#customers th{
		text-align: left;
		background-color: #ddd;
		color: black;
	}
	.eslogan{
		font-size: xx-small;
		font-style: italic;
	}
    #cabecera{
        height: 1cm;
        margin-top: 0.1cm;
        margin-bottom: 0.1;
        padding: 0;
    }
	#cabecera tr td{
		margin:0;
		padding:0;
	}
	header {
		position: fixed;
		top: 1cm;
		left: 1cm;
		right: 1cm;
		height: 4cm;
		}

		/** Definir las reglas del pie de página **/
	footer {
		position: fixed;
		bottom: 0cm;
		left: 1.5cm;
		right: 0cm;
		height: 1cm;
    font-size: xx-small;
    color:gray;
    text-align: center;
	}
	.page-break {
	    page-break-after: always;
	}
    h1 { font-size: 16pt; color: #003366; border-bottom: 1px solid #999999; }
    h2 { font-size: 12pt; color: #003366; margin-top: 20px; }
    h3 { font-size: 10pt; color: #006699; margin-top: 15px; }
    p { margin: 8px 0; text-align: justify; font-size: small; line-height: 1.5; }
    .epic-image {
            text-align: center;       /* Centra la imagen */
            margin: 15px 0;           /* Espaciado arriba y abajo */
            }

            .epic-image img {
            max-width: 70%;           /* Ajusta al ancho de la página */
            height: auto;             /* Mantiene proporción */
            border: 1px solid #999999;/* Marco gris */
            padding: 4px;
            background: #f9f9f9;      /* Fondo suave */
            }

            .epic-caption {
            font-size: 10pt;
            color: #555555;
            margin-top: 5px;
            font-style: italic;       /* Texto en cursiva */
            }
  </style>
</head>
<body>
 <header>
        <div style="width: 17.59cm; height: 3cm;">
            <table>
                <tr>
                    <td>
                        <div style="width: 3cm; height: 3cm; text-align: center;">
                            <img src="img/logoprincipal.jpg" alt="" style="width: auto; height: 2.5cm; ">
                           
                        </div>
                    </td>
                    <td>
                        <div style="width: 11.59cm; height: 3cm;">
                           <p style="margin: 0.1cm; text-align: center; padding: 0;" ><b>POLICIA BOLIVIANA</b></p>
                            <p style="font-size: 8pt; margin: 0; text-align: center; padding: 0;">COMANDO GENERAL</p>
                            <p style="font-size: 8pt; margin: 0; text-align: center; padding: 0;"><b>DIRECCIÓN NACIONAL DE SALUD Y BIENESTAR SOCIAL</b></p>
                            <p style="margin: 0.1cm; text-align: center; padding: 0" ><b>MANUAL INSTITUCIONAL</b></p>
                        </div>
                    </td>
                    <td>
                        <div style="width: 3cm; height: 1cm; ">
                            <p style="font-size: xx-small; margin: 0.1cm; text-align: right;"><b>Página:</b></p>
                            
                        </div>
                    </td>
                </tr>
            </table>
	    </div>
      <hr>
    </header>
    
<main>
<p>Este manual describe de manera narrativa las principales funcionalidades del sistema de gestión de activos fijos, organizadas por épicas y sus historias de usuario.</p>

<h2>A: Inicio de Sesión</h2>
<p>
Ingrese al sistema utilizando las credenciales asignadas por el Responsable de Activos Fijos. 
Una vez dentro, tendrá la posibilidad de actualizar su contraseña para garantizar mayor seguridad en el acceso.
</p>
<div class="epic-image">
  <img src="{{ asset('img/01.png') }}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 1: Interfaz de Inicio de Sesión</div>
</div>


<h2>B: Migración de Datos</h2>
<p>Seleccione en el Menu de la izquierda "Base de Datos"</p>
<div class="epic-image">
  <img src="{{ asset('img/02.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 2: Interfaz de Migración de Datos</div>
</div>

<p>
El sistema permite generar una copia de seguridad del sistema SAAF mediante el botón <strong>Generar Backup</strong>. 
Al ejecutar esta acción, descargara un archivo SQL para resguardo institucional.
</p>
<div class="epic-image">
  <img src="{{ asset('img/0202.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 3: Generar una copia de seguridad</div>
</div>
<p>
<strong>Importante:</strong> esta operación genera un registro con los datos de la fecha y hora para restaurar posteriormente.
</p>
<p>
El sistema permite aplicar una copia de seguridad previamente generada mediante el botón <strong>naranja en la lista </strong>. 
Al ejecutar esta acción, se reemplazarán por completo los registros de activos, oficinas, responsables y auxiliares 
con el contenido de la copia seleccionada.
</p>
<div class="epic-image">
  <img src="{{ asset('img/0201.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 4: Restaurar Base de Datos del sistema SAAF</div>
</div>
<p>
<strong>Importante:</strong> esta operación no afecta ni restaura la base de datos del sistema VSIAF, 
sino únicamente la información gestionada dentro de la plataforma actual.
</p>
<p>
En esta sección el usuario Administrador puede cargar un archivo sql previamente generado con el botón <strong>Seleccionar Archivo </strong>. 
Al precionar el botón <strong> Subir </strong> copiara este archivo al Servidor y creará un nuevo registro en la lista.
</p>
<div class="epic-image">
  <img src="{{ asset('img/0203.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 5: Subir Backup Base de Datos del sistema SAAF</div>
</div>
<p>
En esta sección el usuario Administrador puede cargar un archivo .zip con el backup generado del VSIAF con el botón <strong>Subir Zip </strong>. 
copiará y remplazará todos los archivos DBF en el servidor, al precionar el botón <strong>Procesar</strong> remplazará toda la información de la base del sistema SAAF con 
los datos del backup,
Al precionar el botón <strong> Actualizar </strong> procederá a actualizar las base del VSIAF en sus tablas DBF para posterior pueda descargarlo con el boton <strong>Descargar</strong>.
</p>
<div class="epic-image">
  <img src="{{ asset('img/0204.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 6: Subir y Descargar Backup VSIAF</div>
</div>
<p>
<h2>C: Gestión de Activos Fijos</h2>
<p>Seleccione en el Menu de la izquierda "Activos Fijos"</p>
<div class="epic-image">
  <img src="{{ asset('img/03.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 6: Interfaz de Activos Fijos</div>
</div>
<p>El botón <strong>Buscar</strong> busca un activo por su <strong>Código, Código Secundario y Descripción</strong> la lista se actualizará con los resultados de la busqueda
, con el botón <strong>Nuevo</strong> cambiará de vista para ingresar o incorporar un nuevo activo(s).
</p>
<div class="epic-image">
  <img src="{{ asset('img/0301.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 7: Interfaz Incorporación de Activos Fijos</div>
</div>
<p><strong>Importante: </strong>observe que al seleccionar el <strong>grupo contable, auxiliar y oficina</strong> generará un codigo automatico para la incorporación de activos fijos, deberá llenar todos los campos,
se validara todos aquellos que sean obligatorios.</p>
<h2>D: Inventario Rápido</h2>
<p>Seleccione en el Menu de la izquierda "Inventario Rapido"</p>
<div class="epic-image">
  <img src="{{ asset('img/0302.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 8: Interfaz de Inventario Rapido/div>
</div>
<p>puede buscar reponsables con los carnets de los mismos, o buscarlos por nombre con el botón <strong>buscar</strong>, en la parte derecha puede buscar activos por su <strong>código, descripción</strong>
despues de revision presionar el boton <strong>registrar inventario</strong></p>
<div class="epic-image">
  <img src="{{ asset('img/0303.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 9: Interfaz de Inventario Rapido/div>
</div>
<p><strong>Importante: </strong>Observe que la vista cambio aparecen 3 botones, <strong>ver devolución</strong> si los activos tenian un responsable anterior, <strong>ver asignación</strong> muestra 
la asignación actual en PDF, Finalmente <strong>Finalizar</strong> devuelve a la lista con la información actualizada.</p>
<h2>E: Gestión de Auxiliares</h2>
<p>Seleccione en el Menu de la izquierda "Auxiliares"</p>
<div class="epic-image">
  <img src="{{ asset('img/04.png')}}" alt="Gestión de Activos Fijos">
  <div class="epic-caption">Figura 10: Interfaz de Auxiliares</div>
</div>
<p>en este modulo tenemos la lista de grupos contables segun D.S. 24081 los cuales son unicos y no editables, cada grupo contable tiene auxiliares que se ven en la lista a la 
    izquierda, con el boton <strong>naranja</strong> puede editar el auxiliar, con el boton <strong>celeste</strong> puede crear un nuevo auxiliar.
 </p>
 <p><strong>Importante</strong> los auxiliares son unicos no pueden haber dos iguales en distintos grupos contables, el sistema marcara error al crear</p>
<h2>F: Gestión de Responsables</h2>
<p>
En el menú de la izquierda seleccione la opción <strong>Oficinas y Responsables</strong>.
</p>
<div class="epic-image">
  <img src="{{ asset('img/05.png')}}" alt="Gestión de Responsables">
  <div class="epic-caption">Figura 11: Interfaz de Oficinas y Responsables</div>
</div>
<p>
Para visualizar la lista de responsables, primero debe definir la ubicación seleccionando la <strong>Ciudad</strong>, 
la <strong>Unidad Administrativa</strong>, el <strong>Establecimiento</strong> y la <strong>Oficina</strong>.
</p>
<p>
Si desea localizar a un responsable específico, utilice el botón <strong>Buscar</strong>, 
lo que le permitirá filtrar la información de manera precisa.
</p>
<p>
En esta sección también dispone de acciones adicionales: 
puede <strong>crear</strong> nuevos responsables, <strong>editar</strong> los existentes y 
consultar los <strong>activos asignados</strong> a cada uno de ellos.
</p>


<h2>G: Asignaciones</h2>
<p>
En el menú de la izquierda seleccione la opción <strong>Asignaciones</strong>.
</p>
<div class="epic-image">
  <img src="{{ asset('img/06.png')}}" alt="Interfaz de Asignaciones">
  <div class="epic-caption">Figura 12: Interfaz de Asignaciones</div>
</div>
<p>
Este módulo permite realizar la transferencia de activos entre responsables. 
La transferencia puede efectuarse de manera <strong>masiva</strong>, incluyendo todos los activos de un responsable, 
o de forma <strong>individual</strong>, seleccionando ítems específicos.
</p>
<p>
Para iniciar el proceso, debe seleccionar un <strong>responsable de origen</strong> y un <strong>responsable de destino</strong>. 
La búsqueda de responsables puede realizarse ingresando el <strong>Carnet de Identidad</strong> o utilizando el botón <strong>Buscar</strong> 
para acceder a la lista completa.
</p>
<p>
Una vez seleccionado el responsable, el sistema mostrará automáticamente los activos que tiene asignados, 
facilitando la transferencia y garantizando la trazabilidad de la operación.
</p>

<h2>H: Usuarios</h2>
<p>
En el menú de la izquierda seleccione la opción <strong>Usuarios</strong>.
</p>
<div class="epic-image">
  <img src="{{ asset('img/07.png')}}" alt="Interfaz de Usuarios">
  <div class="epic-caption">Figura 13: Interfaz de Usuarios</div>
</div>
<p>
Este módulo está disponible únicamente para los <strong>Administradores</strong>. 
Aquí se gestiona la lista de usuarios del sistema, incluyendo la <strong>creación de nuevos perfiles</strong>, 
la <strong>asignación de roles</strong> y la <strong>edición de información existente</strong>. 
De esta manera se garantiza un control adecuado de accesos y responsabilidades dentro de la plataforma.
</p>

<h2>I: Reportes</h2>
<p>
En el menú de la izquierda seleccione la opción <strong>Reportes</strong>.
</p>
<div class="epic-image">
  <img src="{{ asset('img/08.png')}}" alt="Interfaz de Reportes">
  <div class="epic-caption">Figura 14: Interfaz de Reportes</div>
</div>
<p>
En esta sección se generan los <strong>reportes institucionales</strong> a partir de las distintas tablas de la base de datos. 
Los reportes permiten visualizar información consolidada sobre activos, responsables, oficinas y auxiliares, 
facilitando la toma de decisiones y el cumplimiento de auditorías internas y externas.
</p>
          </main>
<footer>
  Manual Institucional – Unidad de Activos Fijos<br>
  Documento oficial de referencia para usuarios y administradores
</footer>
<script type="text/php">
		if ( isset($pdf) ) {
			$pdf->page_script('
				$font = $fontMetrics->get_font("Arial, Helvetica, sans-serif", "NORMAL");
				$pdf->text(535, 62, "$PAGE_NUM de $PAGE_COUNT", $font, 7);
			');
		}
</script>
</body>
</html>