<div class="row-fluid sortable">

	<div class="box span12">

		<div class="box-header well" data-original-title>

			<h2><i class="icon-user"></i> concursos </h2>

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
						<th>Id</th>
						<th>Nome</th>
						<th>Ano</th>
						<th>Criado</th>
						<th>Estado</th>
						<th>Cidade</th>
						<th>Apoio</th>
						<th>Fic online</th>
						<th>A&ccedil;&otilde;es</th>
					</tr>
				</thead>
				<tbody>
					<?php if ($concursos) {
						foreach ($concursos as $at) { ?>
							<tr style="font-size:11px">
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["con_id"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["con_nome"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["con_ano"]); ?></td>
								<td class="center"><?php echo $this->utilidades->dataBr($at["con_data_cad"], 1); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["est_nom"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["loc_nom"]); ?></td>
								<td class="center"><?php echo $at["con_externo"] ? "SIM" : "NAO"; ?></td>
								<td class="center">
									<?php
									if ($at["con_fics_ini"] && $at["con_fics_fim"]) {
										echo '<span style="color:red">' . $this->utilidades->DataHoraBr($at["con_fics_ini"]) . ' até ' . $this->utilidades->DataHoraBr($at["con_fics_fim"]) . '</span>';
									} else {
										echo 'NÃO';
									}
									?>
								</td>
								<td class="center">
									<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/concursosForm/<?php echo $at["con_id"] ?>">
										<i class="icon-edit icon-white"></i>
										Editar
									</a>
									<a class="btn btn-danger" href="#" onclick="deleteConcursos(<?php echo $at["con_id"] ?>)">
										<i class="icon-trash icon-white"></i>
										Deletar
									</a>
								</td>
							</tr>
					<?php }
					} ?>
				</tbody>
			</table>
		</div>
	</div><!--/span-->
</div><!--/row-->