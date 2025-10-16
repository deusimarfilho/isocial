<div class="row-fluid sortable">

		<div class="box span12">

			<div class="box-header well" data-original-title>

				<h2><i class="icon-user"></i> estados </h2>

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
						<th>ID</th>
						<th>SIGLA</th>
						<th>NOME</th>
						<th>A&ccedil;&otilde;es</th>
					</tr>
					</thead>
					<tbody>
					<?php if($tab_est){ foreach($tab_est as $at){ ?>
						<tr style="font-size:11px">
							<td class="center"><?php echo $at["EST_ISN"]; ?></td>
							<td class="center"><?php echo $at["EST_SIG"]; ?></td>
							<td class="center"><?php echo $at["EST_NOM"]; ?></td>
							<td class="center">
							<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/tab_estForm/<?php echo $at["EST_ISN"]?>">
							<i class="icon-edit icon-white"></i>
							Editar
							</a>
							<a class="btn btn-danger" href="#" onclick="deleteTab_est(<?php echo $at["EST_ISN"]?>)">
							<i class="icon-trash icon-white"></i>
							Deletar
							</a>
							</td>
						</tr>
						<?php }} ?>
						</tbody>
					</table>  
				</div>
				<ul class="breadcrumb">
					<li>
						<button type="button" onclick="location.href='<?php echo $local; ?>index.php/Admin/tab_estForm'" class="btn btn-primary" >Novo Estado</button>						
					</li>
				</ul>
		</div><!--/span-->
</div><!--/row-->