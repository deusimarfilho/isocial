<div style="z-index:200;position:relative">
	<ul class="breadcrumb">
		<form class="form-horizontal" name="formUsuario" id="formUsuario" action="<?php echo $local; ?>index.php/Admin/pessoas" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
		<li>
			<input type="text" name="pes_nome" id="pes_nome" value="<?php echo $pes_nome?$pes_nome:""; ?>" style="width:170px" placeholder="Nome"/>
		</li>
		<li>
			<input type="text" name="pes_mae" id="pes_mae" value="<?php echo $pes_mae?$pes_mae:""; ?>" style="width:170px" placeholder="Mãe"/>
		</li>
		<li>
			<input type="text" name="pes_pai" id="pes_pai" value="<?php echo $pes_pai?$pes_pai:""; ?>" style="width:170px" placeholder="Pai"/>
		</li>
		<li>
			<select name="con_id" id="con_id" style="width:170px">
				<option value="0" <?php $con_id?"":"selected='selected'"; ?>>Concurso</option>
				<?php if($concursos){ foreach($concursos as $c){ ?>
				<option value="<?php echo $c["con_id"]; ?>" <?php echo $con_id==$c["con_id"]?"selected='selected'":""; ?>><?php echo $this->utilidades->mostrarAcentos($c["con_nome"]); ?></option>
				<?php }} ?>
			</select>
		</li>
		<li>
			<select name="pes_rela_final" id="pes_rela_final" style="width:100px">
				<option value="-1" <?php $pes_rela_final?"":"selected='selected'"; ?>>Relatorio</option>
				<?php $pos=0; foreach($this->utilidades->getRelaFinais() as $r){ ?>
				<option value="<?php echo $pos; ?>" <?php echo $pes_rela_final==$pos?"selected='selected'":""; ?>><?php echo $this->utilidades->mostrarAcentos($r); ?></option>
				<?php $pos+=1; } ?>
			</select>
		</li>
		<li>
			<select name="pes_fic" id="pes_fic" style="width:100px">
				<option value="-1" <?php $pes_fic?"":"selected='selected'"; ?>>FIC ONLINE</option>
				<option value="1" <?php echo $pes_fic==1?"selected='selected'":""; ?>>SIM</option>
				<option value="0" <?php echo $pes_fic==0?"selected='selected'":""; ?>>NAO</option>
			</select>
		</li>
		<li>
			<select name="pes_antecedentes" id="pes_antecedentes" style="width:100px">
				<option value="-1" <?php $pes_antecedentes?"":"selected='selected'"; ?>>ENTECEDENTE</option>
				<option value="1" <?php echo $pes_antecedentes==1?"selected='selected'":""; ?>>SIM</option>
				<option value="0" <?php echo $pes_antecedentes==0?"selected='selected'":""; ?>>NAO</option>
			</select>
		</li>
		<li>
			<button type="button" class="btn btn-primary" onclick="$('#content').parent().append('<div id=\'loading\' class=\'center\' style=\'position:absolute;position:fixed;left:50%;top:50%\'>Loading...<div class=\'center\'></div></div>');document.formUsuario.action = localGer+'index.php/Admin/pessoas';document.formUsuario.target = '_self';document.formUsuario.submit();">BUSCAR</button>
			<button type="button" class="btn btn-primary" onclick="document.formUsuario.action = localGer+'index.php/Admin/pessoasPDF';window.open('', 'Candidatos', 'width=600,height=400,resizeable,scrollbars');document.formUsuario.target = 'Candidatos';document.formUsuario.submit();">PDF</button>
			<button type="button" class="btn btn-primary" onclick="document.formUsuario.action = localGer+'index.php/Admin/pessoasExcel';window.open('', 'Candidatos', 'width=600,height=400,resizeable,scrollbars');document.formUsuario.target = 'Candidatos';document.formUsuario.submit();">Excel</button>
		</li>
		</form>
	</ul>
</div>

<div class="row-fluid sortable" >

		<div class="box span12">

			<div class="box-header well" data-original-title>

				<h2><i class="icon-user"></i> Candidatos <?php echo $titulo; ?></h2>

				<div class="box-icon">

					<!--<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>-->

					<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>

					<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>

				</div>

			</div>

		<div class="box-content">
			<table class="table table-striped table-bordered bootstrap-datatable" id="dadosTable">
				<thead>
					<tr>
						<?php if($usuario["usu_nivel"]>1){ ?><th>Cadastro</th><?php } ?>
						<?php if($usuario["usu_nivel"]==1 && ($usuario["usu_subnivel"]==1 || $usuario["usu_subnivel"]==4)){ ?><th>Relatorio</th><th>Notificação</th><?php } ?>
						<th>Envelope</th>
						<th>Incrição</th>
						<th>Nome</th>
						<th>CPF</th>
						<th>Mãe</th>
						<th>Nasc.</th>
						<th>Estado</th>
						<th>Grupo</th>
						<?php if($usuario["usu_nivel"]==1){ ?>
						<th>Detalhes</th>
						<?php } ?>
						<th>Antecedentes</th>
						<th>A&ccedil;&otilde;es</th>
					</tr>
					</thead>
					<tbody>
					<?php if($pessoas){ $posicao = 1;  foreach($pessoas as $at){ ?>
						<tr style="font-size:11px
							<?php 
								if($usuario["usu_nivel"]==1){ 
									switch($at["pes_rela_final"]){
										case 1:
											$cor = "blue";
											break;
										case 2:
											$cor = "red";
											break;
										case 3:
											$cor = "green";
											break;
										case 4:
											$cor = "pink";
											break;
										case 5:
											$cor = "brown";
											break;
										default:
											$cor = "black";
									}
									echo ';color:'.$cor; 
								} 
							?>">
							<?php if($usuario["usu_nivel"]>1){ ?>
								<td class="center" >
									<select style="border: 1px solid <?php echo $at["pes_completo"]?"green":"red"; ?>;width:120px" name="ctl_<?php echo $at["pes_id"]; ?>" id="ctl_<?php echo $at["pes_id"]; ?>" style="width:110px" onchange="checkCtl(<?php echo $at["pes_id"]; ?>,this,this.value)">
										<option style="color:red" value="0" <?php if($at["pes_completo"]==0){ echo "selected='selected'"; } ?>>INCOMPLETO</option>
										<option style="color:green" value="1" <?php if($at["pes_completo"]==1){ echo "selected='selected'"; } ?>>COMPLETO</option>
									</select>
								</td>
							<?php } ?>
							<?php if($usuario["usu_nivel"]==1 && ($usuario["usu_subnivel"]==1 || $usuario["usu_subnivel"]==4)){ ?>							
							<td class="center">
								<select name="rel_<?php echo $at["pes_id"]; ?>" id="rel_<?php echo $at["pes_id"]; ?>" style="width:110px" onchange="checkRel(<?php echo $at["pes_id"]; ?>,this,this.value,<?php if($at["pes_rela"] && $at["pes_rela_final"]==0 && $usuario["usu_nivel"]==1){ echo '1'; }else { echo "0"; } ?>)">
									<?php $pos =0; foreach($this->utilidades->getRelaFinais() as $r){ ?>
									<option value="<?php echo $pos; ?>" <?php if($pos==$at["pes_rela_final"]){ echo "selected='selected'"; } ?>><?php echo $r; ?></option>
									<?php $pos+=1; } ?>
								</select>
								<?php if($at["pes_aviso"]){ echo '<br /><span style="font-size:10px" class="pisca2">'.$this->utilidades->mostrarAcentos($at["pes_aviso"]).'</span>'; } ?>
							</td>
							<td class="center" id="localNotificacao_<?php echo $at["pes_id"]; ?>">
								<?php echo $this->utilidades->mostrarAcentos($at["pes_notificacao"]); ?> <i class="icon-pencil" style="cursor:pointer" onclick="editNotificacao(<?php echo $at["pes_id"]; ?>,'<?php echo $at["pes_notificacao"]; ?>')"></i>
							</td>
							<?php } ?>
							<td class="center" ><?php echo $at["pes_envelope"]; ?></td>
							<td class="center <?php if($at["pes_rela"] && $at["pes_rela_final"]==0 && $usuario["usu_nivel"]==1){ echo 'pisca'; } ?>" >
								<?php 
									echo $this->utilidades->mostrarAcentos($at["pes_matricula"]); 
									if($at["pes_fic"]){
										echo '<br /><span style="color:blue;font-size:10px">FIC ONLINE PREENCHIDA</span>';
									}else {
										echo '<br /><span style="color:red;font-size:10px">SEM FIC ONLINE</span>';
									}
									if($at["pes_nota"]>0){
										echo '<br /><span style="color:purple;font-size:10px">Nota: '.$at["pes_nota"].'</span>';
									}
								?>
							</td>
							<td class="center <?php if($at["pes_rela"] && $at["pes_rela_final"]==0 && $usuario["usu_nivel"]==1){ echo 'pisca'; } ?>" >
								<?php 
									echo $this->utilidades->mostrarAcentos($at["pes_nome"]); 
									echo $at["pes_cargo"]?"<br /><span style='color:red'>(".$at["pes_cargo"].")</span>":"";
									echo $at["pes_email"]?"<br /><span style='color:blue'>".$at["pes_email"]."</span>":"";
									echo $at["pes_fone"]?"<br /><span style='color:green'>".$at["pes_fone"]."</span>":"";
								?>
							</td>
							<td class="center <?php if($at["pes_rela"] && $at["pes_rela_final"]==0 && $usuario["usu_nivel"]==1){ echo 'pisca'; } ?>" ><?php echo $at["pes_cpf"]; ?></td>
							<td class="center <?php if($at["pes_rela"] && $at["pes_rela_final"]==0 && $usuario["usu_nivel"]==1){ echo 'pisca'; } ?>" ><?php echo $this->utilidades->mostrarAcentos($at["pes_mae"]); ?></td>
							<td class="center <?php if($at["pes_rela"] && $at["pes_rela_final"]==0 && $usuario["usu_nivel"]==1){ echo 'pisca'; } ?>" ><?php echo $this->utilidades->dataBr($at["pes_nasc"]); ?></td>
							<td class="center <?php if($at["pes_rela"] && $at["pes_rela_final"]==0 && $usuario["usu_nivel"]==1){ echo 'pisca'; } ?>" ><?php echo $this->utilidades->mostrarAcentos($at["loc_nom"]."/".$at["est_nom"]); ?></td>
							<td class="center <?php if($at["pes_rela"] && $at["pes_rela_final"]==0 && $usuario["usu_nivel"]==1){ echo 'pisca'; } ?>" ><?php echo $this->utilidades->mostrarAcentos($at["gru_nome"]); ?></td>
							<?php if($usuario["usu_nivel"]==1){ ?>
							<td class="center" <?php if(!$at["pes_rela"]){ echo 'style="border:1px solid black"'; } ?>>
								<label style='color:green;cursor:pointer' onclick="popup2('<?php echo $local; ?>index.php/Admin/popupRelatorio/<?php echo $at["pes_id"]; ?>',600,600)">VerRelatorio</label>
								Cadastrou: <?php echo $this->utilidades->mostrarAcentos($at["usu_nome"]); ?><br />
								Coletou: <?php echo $this->utilidades->mostrarAcentos($at["coletores"]); ?><br />
								Relatou: <?php echo $this->utilidades->mostrarAcentos($at["pes_audi_rela"]); ?>
							</td>
							<?php } ?>
							<td class="center" <?php if(!$at["pes_rela"]){ echo 'style="border:1px solid black"'; } ?>>
								<?php 
									if($at["pes_antecedentes"]){
										echo $this->utilidades->mostrarAcentos(str_replace("$$","->",str_replace("@","<br />","->".$at["pes_antecedentes"])));
										echo "Coletado ".$this->utilidades->dataBr($at["pes_data_ant"],1);
									}
								?>
							</td>
							<td class="center">
							<a class="btn btn-info" name="candidato<?php echo $at["pes_id"]?>" href="javascript:void(0);" onclick="window.location = '<?php echo $local; ?>index.php/Admin/pessoasForm/<?php echo $at["pes_id"]?>/<?php echo urlencode($pes_nome); ?>/<?php echo urlencode($pes_mae); ?>/<?php echo urlencode($pes_pai); ?>/<?php echo $con_id; ?>/<?php echo $pes_rela_final; ?>/<?php echo $pes_fic; ?>/<?php echo $this->utilidades->mostraPagina($posicao,100); ?>/<?php echo $pes_antecedentes; ?>/'+escape($('.dataTables_filter input').val());">
							<i class="icon-edit icon-white"></i>
							Editar
							</a>
							
							<a class="btn btn-success" href="<?php echo $local; ?>index.php/Admin/quiz/<?php echo $at["pes_id"]?>" target="_blank">
							<i class="icon-question-sign icon-white"></i>
							Quiz
							</a>
							<?php if($at["pes_fic"]){ ?>
							<a class="btn btn-success" href="<?php echo $local; ?>index.php/Admin/ficonline/<?php echo $at["pes_id"]?>" target="_blank">
								<i class="icon-question-sign icon-white"></i>
								FIC ONLINE
							</a>
							<?php } ?>
							<a class="btn btn-success" href="javascript:void(0);" onclick="window.location = '<?php echo $local; ?>index.php/Admin/responderQuiz/<?php echo $at["pes_id"]?>/<?php echo urlencode($pes_nome); ?>/<?php echo urlencode($pes_mae); ?>/<?php echo urlencode($pes_pai); ?>/<?php echo $con_id; ?>/<?php echo $pes_rela_final; ?>/<?php echo $pes_fic; ?>/<?php echo $this->utilidades->mostraPagina($posicao,100); ?>/<?php echo $pes_antecedentes; ?>/'+escape($('.dataTables_filter input').val())+'/<?php echo $pes_antecedentes; ?>';">
								<i class="icon-file icon-white"></i>
								Responder Quiz
							</a>
							
							<a class="btn btn-success" href="<?php echo $local; ?>index.php/Admin/baixarTodasColetas/<?php echo $at["pes_id"]?>">
							<i class="icon-download-alt icon-white"></i>
							Baixar Coletas
							</a>
							
							<a class="btn btn-success" href="javascript:void(0);" onclick="getAntecedentsSip(<?php echo $at["pes_id"]?>,0)">
								<i class="icon-search icon-white"></i>
								Antecedentes
							</a>
							<?php if($usuario["usu_nivel"]==1){ ?>
							<a class="btn btn-danger" href="#" onclick="deletePessoas(<?php echo $at["pes_id"]?>)">
							<i class="icon-trash icon-white"></i>
							Deletar
							</a>
							<?php } ?>
							</td>
						</tr>
						<?php $posicao+=1; }} ?>
						</tbody>
					</table>  
				</div>
		</div><!--/span-->
</div><!--/row-->
<script type="text/javascript">
$(function (){
	setInterval('doBlink()',480);
	setInterval('doBlink2()',480);
	table = $('#dadosTable').dataTable({
			"sDom": "<'row-fluid'<'span6'l><'span6'f>r>t<'row-fluid'<'span12'i><'span12 center'p>>",
			"sPaginationType": "bootstrap",
			"aaSorting": [],
			"iDisplayLength": 100,
			"oSearch": {"sSearch": "<?php echo $buscaStr?$buscaStr:""; ?>"},
			"oLanguage": {
			"sLengthMenu": "_MENU_ Registros por página"
		} 
	});
	table.fnPageChange(<?php echo $pagina; ?>,true);
});

function doBlink2(){
    $(".pisca2").each(function (){
		if($(this).css("color")=="rgb(255, 0, 0)" || $(this).css("color")=="#FF0000"){
			$(this).css("color","rgb(0, 0, 255)");
		}else {
			$(this).css("color","#FF0000");
		}
	});
}
</script>