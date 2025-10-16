<div class="row-fluid sortable">

		<div class="box span12">

			<div class="box-header well" data-original-title>

				<h2><i class="icon-user"></i> perguntas </h2>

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
						<th>Pergunta</th>
						<th>Opcões</th>
						<th>Respostas</th>
						<th>Tipo</th>
						<th>A&ccedil;&otilde;es</th>
					</tr>
					</thead>
					<tbody>
					<?php if($perguntas){ foreach($perguntas as $at){ ?>
						<tr style="font-size:11px">
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["per_id"]); ?></td>
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["con_nome"]); ?></td>
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["per_pergunta"]); ?></td>
							<td class="center"><?php echo $at["per_opcoes"]?"SIM":"NÃO"; ?></td>
							<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["per_quant_resp"]); ?></td>
							<td class="center"><?php echo $this->utilidades->getTipoLocal($at["loca_tipo"]); ?></td>
							<td class="center">
							<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/perguntasForm/<?php echo $at["per_id"]?>">
							<i class="icon-edit icon-white"></i>
							Editar
							</a>
							<a class="btn btn-danger" href="#" onclick="deletePerguntas(<?php echo $at["per_id"]?>)">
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
</div><!--/row-->