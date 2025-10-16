<?php if($usuario["usu_nivel"]!=1){ ?>
<script type="text/javascript">
alert("Acesso negado");
window.location = "<?php echo $local; ?>index.php/Admin/inicio";
</script>
<?php die; } ?>					
<div>
	<ul class="breadcrumb">
		<form class="form-horizontal" name="formBusc" id="formBusc" action="#" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
		<li>
			<input type="text" name="ini" id="ini" value="<?php echo $ini?$ini:""; ?>" style="width:90px"  class="datepicker dtt"/>
		</li>
		<li>
			<input type="text" name="fim" id="fim" value="<?php echo $fim?$fim:""; ?>" style="width:90px"  class="datepicker dtt"/>
		</li>
		<li>
			<select name="au_local" id="au_local" style="width:130px">
				<option value="0">LOCAL</option>
				<option value="USUARIOS" <?php echo $au_local=="USUARIOS"?"selected='selected'":""; ?>>USUARIOS</option>
				<option value="CANDIDATOS" <?php echo $au_local=="CANDIDATOS"?"selected='selected'":""; ?>>CANDIDATOS</option>
				<option value="CONCURSOS" <?php echo $au_local=="CONCURSOS"?"selected='selected'":""; ?>>CONCURSOS</option>
			</select>
		</li>
		<li>
			<select name="usu_id" id="usu_id" style="width:170px" >
				<option value="0" <?php $usu_id?"":"selected='selected'"; ?>>USUARIO</option>
				<?php if($usuarios){ foreach($usuarios as $u){ ?>
				<option value="<?php echo $u["usu_id"]; ?>" <?php echo $usu_id==$u["usu_id"]?"selected='selected'":""; ?>><?php echo $u["usu_nome"]; ?></option>
				<?php }} ?>
			</select>
		</li>
		<li>
			<button type="button" class="btn btn-primary" onclick="buscAuditorias()">BUSCAR</button>
		</li>
		</form>
	</ul>
</div>
<div class="row-fluid sortable">

		<div class="box span12">

			<div class="box-header well" data-original-title>

				<h2><i class="icon-user"></i> auditorias </h2>

				<div class="box-icon">

					<!--<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>-->

					<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>

					<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>

				</div>

			</div>

		<div class="box-content">
			<table class="table table-striped table-bordered bootstrap-datatable datatable">
				<thead>
					<tr>
						<th>Data</th>
						<th>Local</th>
						<th>Agente</th>
						<th>Log</th>
					</tr>
					</thead>
					<tbody>
					<?php if($auditorias){ foreach($auditorias as $at){ ?>
						<tr style="font-size:11px">
							<td class="center"><?php echo $this->utilidades->dataBr($at["au_data"],1); ?></td>
							<td class="center"><?php echo $at["au_local"]; ?></td>
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["usu_nome"]."(".$this->utilidades->getSubNivel($at["usu_subnivel"]).")"); ?></td>
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["au_text"]); ?></td>
						</tr>
						<?php }} ?>
						</tbody>
					</table>  
				</div>
		</div><!--/span-->
</div><!--/row-->