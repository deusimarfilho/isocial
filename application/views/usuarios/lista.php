<?php if($usuario["usu_nivel"]>1){ ?>
<script type="text/javascript">
alert("Acesso negado");
window.location = "<?php echo $local; ?>index.php/Admin/inicio";
</script>
<?php die; } ?>					
			<div class="row-fluid sortable">		
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-user"></i> Agentes </h2> 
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
								  <th class="hidden-phone">Login</th>
								  <th class="hidden-phone">Nivel</th>
								  <th class="hidden-phone">SubNivel</th>
								  <th>A&ccedil;&otilde;es</th>
							  </tr>
						  </thead>   
						  <tbody>
							<?php if($usuarios){ foreach($usuarios as $at){ ?>
							<tr style="font-size:11px">
								<td class="center"><?php echo $utilidades->mostrarAcentos($at["usu_nome"]); ?></td>
								<td class="center"><?php echo $utilidades->mostrarAcentos($at["usu_login"]); ?></td>
								<td class="center hidden-phone"><?php echo $utilidades->getNivel($at["usu_nivel"]); ?></td>
								<td class="center hidden-phone"><?php echo $utilidades->getSubNivel($at["usu_subnivel"]); ?></td>
								<td class="center">
									<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/usuarioForm/<?php echo $at["usu_id"]?>">
										<i class="icon-edit icon-white"></i>  
										Editar                                            
									</a>
									<a class="btn btn-success" href="<?php echo $local; ?>index.php/Admin/expulsarUsu/<?php echo $at["usu_id"]?>">
										<i class="icon-remove icon-white"></i>
										Liberar candidatos
									</a>
									<a class="btn btn-danger" href="#" onclick="deleteUsuario(<?php echo $at["usu_id"]?>)">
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