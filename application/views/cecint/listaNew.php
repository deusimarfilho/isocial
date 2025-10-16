<div class="row-fluid sortable">

	<div class="box span12">

		<div class="box-header well" data-original-title>

			<h2><i class="icon-user"></i> IS - Investigação Social </h2>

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
						<th>Agente</th>
						<th>Assunto</th>
						<th>Data</th>
						<th>Origem</th>
						<th>Destino</th>
						<th>Cargo</th>
						<th>Nome</th>
						<th>Nome de Guerra</th>
						<th>Matricula</th>
						<th>Recomendação Coleta</th>
						<th>Recomendação Entrevista</th>


						<th>Ações</th>
					</tr>
				</thead>
				<tbody>
					<?php if ($cecint) {
						foreach ($cecint as $at) { ?>
							<tr style="font-size:11px">
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["agente"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["assunto"]); ?></td>
								<td class="center"><?php echo $this->utilidades->dataBr($at["data_ini"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["origem"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["destino"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["posto"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["nome"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["guerra"]); ?></td>
								<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["matricula"]); ?></td>
								<td class="center">
									<?php
									$status = $this->utilidades->mostrarAcentos($at["status_is"]);
									if ($status == "SEM ALTERACAO" | $status == "APTO") {
										echo '<span style="color: green; font-weight: bold;">' . $status . '</span>';
									} elseif ($status == "INAPTO" | $status == "COM ALTERACAO") {
										echo '<span style="color: red; font-weight: bold;">' . $status . '</span>';
									} else {
										echo '<span>' . $status . '</span>'; // Para outros status, sem formatação
									}
									?>
								</td>
								<td class="center">
									<?php
									$status = $this->utilidades->mostrarAcentos($at["status_entre"]);
									if ($status == "APTO") {
										echo '<span style="color: green; font-weight: bold;">' . $status . '</span>';
									} elseif ($status == "INAPTO") {
										echo '<span style="color: red; font-weight: bold;">' . $status . '</span>';
									} else {
										echo '<span>' . $status . '</span>'; // Para outros status, sem formatação
									}
									?>
								</td>

								<td class="center">
									<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/cecintFormNew/<?php echo $at["is_id"] ?>">
										<i class="icon-edit icon-white"></i>
										Editar
									</a>
									<a class="btn btn-danger" href="#" onclick="deleteCecint(<?php echo $at["is_id"] ?>)">
										<i class="icon-trash icon-white"></i>
										Deletar
									</a>
									<a class="btn btn-success" href="#" onclick="verFichaimpr('<?php echo $local; ?>index.php/admin/isPDFNew/<?php echo $at['is_id'] ?>')">
										<i class="icon-zoom-in icon-white"></i> Relatório PM
									</a>
									<a class="btn btn-success" href="#" onclick="verFichaimpr('<?php echo $local; ?>index.php/admin/isPDFCivilNew/<?php echo $at['is_id'] ?>')">
										<i class="icon-zoom-in icon-white"></i> Relatório
									</a>
								</td>
							</tr>
					<?php }
					} ?>
				</tbody>
			</table>
			<script>
				function deleteCecint(id) {
					if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
						window.location = localGer + "index.php/Admin/deleteCecint/" + id;
					}
				}
			</script>
		</div>
	</div><!--/span-->
</div><!--/row-->