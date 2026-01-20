

<html>
<head>
	<style>
	@page {
		margin: 0cm 0cm;
	}
	body{
		font-family: 'consolas', sans-serif;
		margin-top: 3.5cm;
		margin-left: 0.7cm;
		margin-right: 0.7cm;
		margin-bottom: 1cm;
		width: 21.59cm;
	}
	hr{
		margin: 0;
		border-top: 1px solid rgb(0, 0, 0);
	}
	#customers {
		border-collapse: collapse;
		font-size: 5pt;
	}
	#customers td, #customers th {
		padding: 5px;
		border: 1px solid #000;
	}
	#customers th {
		text-align: left;
		background-color: #ddd;
		color: black;
	}
	#customers thead { display: table-header-group; }
	.eslogan{
		font-size: xx-small;
		font-style: italic;
	}
	#cabecera tr td{
		margin:0;
		padding:0;
		font-size: 6pt;
	}
	header {
		position: fixed;
		top: 1cm;
		left: 1cm;
		right: 1cm;
		height: 3cm;
		}
	footer {
		position: absolute;
		bottom: 0cm;
		left: 0.5cm;
		right: 0cm;
		height: 1.5cm;
	}
	footer table{
		width: 29cm;
		border-collapse: collapse;
		border:solid, 1px;
	}
	.page-break {
	    page-break-after: always;
	}
</style>
</head>
<body>
	<header>
		<div style="width: 18cm; height: 3cm;">
            <table>
                <tr>
                    <td>
                        <div style="width: 4cm; height: 2.5cm; text-align: center;">
                            <img src="img/sistema.png" alt="" style="width: auto; height: 1.5cm; ">
                        </div>
                    </td>
                    <td>
                        <div style="width: 14cm; height: 2.2cm;">
                            <p style="margin-top: 0.5cm; text-align: center;" >
                               <b>DIRECCIÓN NACIONAL DE SALUD Y BIENESTAR SOCIAL</b>
                                <br>
                                <b style="font-size: 8pt;">{{$titulo}}</b>
                                <br>
                                <b style="font-size: 6pt;">{{$fechatitulo}} </b>
                            </p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
	</header>
	<main>
		<table id="customers">
			<thead>
				<tr style="border: 1px solid ;">
					<th style="width: 0.5cm; text-align:center;">NRO.</th>
					<th style="width: 1cm; text-align:center;">CÓDIGO SECUNDARIO</th>
					<th style="width: 2cm; text-align:center;">CÓDIGO</th>
					<th style="width: 2cm; text-align:center;">GRUPO CONTABLE</th>
					<th style="width: 1cm; text-align:center;">AUXILIAR</th>
					<th style="width: 3.5cm; text-align:center;">DESCRIPCIÓN</th>
					<th style="width: 1cm; text-align:center;">ESTADO</th>
					<th style="width: 1cm; text-align:center;">FECHA DE INCORPORACIÓN</th>
					<th style="width: 1.5cm; text-align:center;">OFICINA</th>
					<th style="width: 3.5cm; text-align:center;">RESPONSABLE</th>
				</tr>
			</thead>
			<tbody>
				<?php
              $contador = 1;
				?>
				@foreach ($grupos_contables as $grupo)
					@if(isset($datos[$grupo->id]))
					<tr>
						<td style="text-align:center;" colspan="10"><b>GRUPO CONTABLE: {{$grupo->id . ' - ' . $grupo->nombre}}</b></td>
					</tr>
				@foreach ($datos[$grupo->id] as $dato)
					<tr>
						<td style="text-align: center;">{{$contador++}}</td>
						<td style="text-align: center;">{{$dato['codigosec']}}</td>
						<td style="text-align: center;">{{$dato['codigo']}}</td>
						<td style="text-align: center;">{{$dato['nombre']}}</td>
						<td style="text-align: center;">{{$dato['nomaux']}}</td>
						<td>{{$dato['descripcion']}}</td>
                        @if($dato['codestado']==1)
                        <td style="text-align: center;">BUENO</td>
                        @elseif($dato['codestado']==2)
                        <td style="text-align: center;">REGULAR</td>
                        @else
                        <td style="text-align: center;">MALO</td>
                        @endif
						<td style="text-align: center;">{{$dato['dia'].'/'.$dato['mes'].'/'.$dato['año']}}</td>
						<td>{{$dato['nomofic']}}</td>
						<td>
							<b> NOMBRE: </b> {{$dato['nomresp']}}
							<b> CARGO: </b> {{$dato['cargo']}}
							<b> CARNET: </b> {{$dato['ci']}}
						</td>
					</tr>
				@endforeach
                    <tr>
						<td colspan="9" style="text-align:right;"><strong>SUBTOTAL {{$grupo->id . ' - ' . $grupo->nombre}}:</strong></td>
						<td style="text-align:right;"><strong>CANTIDAD: {{number_format($totales[$grupo->id]['cantidad'], 0, ',', '.')}}</strong></td>
					</tr>
				@endif
				@endforeach
			</tbody>
		</table>
		
	</main>
	<script type="text/php">
    if ( isset($pdf) ) {
			$pdf->page_script('
				$font = $fontMetrics->get_font("Arial, Helvetica, sans-serif", "NORMAL");
				$pdf->text(530, 20, "Página: $PAGE_NUM de $PAGE_COUNT", $font, 7);
			');
		}
	</script>
</body>
</html>