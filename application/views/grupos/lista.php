<div class="row-fluid sortable">

		<div class="box span12">

			<div class="box-header well" data-original-title>

				<h2><i class="icon-user"></i> grupos </h2>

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
						<th>Concurso</th>
						<th>Grupo</th>
						<th>Criado</th>
						<th>A&ccedil;&otilde;es</th>
					</tr>
					</thead>
					<tbody>
					<?php if($grupos){ foreach($grupos as $at){ ?>
						<tr style="font-size:11px">
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["gru_id"]); ?></td>
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["con_nome"]); ?></td>
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["gru_nome"]); ?></td>
							<td class="center"><?php echo $this->utilidades->dataBr($at["gru_data_cad"],1); ?></td>
							<td class="center">
							<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/gruposForm/<?php echo $at["gru_id"]?>">
							<i class="icon-edit icon-white"></i>
							Editar
							</a>
							<a class="btn btn-danger" href="#" onclick="deleteGrupos(<?php echo $at["gru_id"]?>)">
							<i class="icon-trash icon-white"></i>
							Deletar
							</a>
							</td>
						</tr>
						<?php }} ?>
						</tbody>
					</table>  
				</div>
		</div><!--/span-->
		<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/gruposForm">
			<i class="icon-edit icon-white"></i>
			Novo
		</a>
</div><!--/row-->