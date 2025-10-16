<div class="row-fluid sortable">
<div class="box span12" >
	<div class="box-header well" data-original-title>
		<h2><i class="icon-edit"></i> FICHA DE INFORMAÇÕES CONFIDENCIAIS - FIC</h2>
	</div>
	<div class="box-content">
		<form class="form-horizontal" name="formcad1" id="formcad1" action="#" method="post" enctype="multipart/form-data" onsubmit="return false;">
			<input type="hidden" name="ip" id="ip" value="" />
			<input type="hidden" name="porta" id="porta" value="" />
			<input type="hidden" name="passocad" id="passocad" value="<?php echo $passo; ?>" />
			<fieldset>
			<ul class="nav nav-tabs">
				<li <?php if($passo==1){ echo 'class="active"'; } ?>><a href="javascript:void(0);" <?php if($passo==1){ echo 'style="color:red;font-size:18px"'; } ?>>INFORMAÇÕES PESSOAIS</a></li>
				<li <?php if($passo==2){ echo 'class="active"'; } ?>><a href="javascript:void(0);" <?php if($passo==2){ echo 'style="color:red;font-size:18px"'; } ?>>INFORMAÇÕES DE FAMILIARES</a></li>
				<li <?php if($passo==3){ echo 'class="active"'; } ?>><a href="javascript:void(0);" <?php if($passo==3){ echo 'style="color:red;font-size:18px"'; } ?>>ENDEREÇOS</a></li>
				<li <?php if($passo==4){ echo 'class="active"'; } ?>><a href="javascript:void(0);" <?php if($passo==4){ echo 'style="color:red;font-size:18px"'; } ?>>EMPREGO(S)</a></li>
				<li <?php if($passo==5){ echo 'class="active"'; } ?>><a href="javascript:void(0);" <?php if($passo==5){ echo 'style="color:red;font-size:18px"'; } ?>>DADOS ESCOLARES</a></li>
				<li <?php if($passo==6){ echo 'class="active"'; } ?>><a href="javascript:void(0);" <?php if($passo==6){ echo 'style="color:red;font-size:18px"'; } ?>>ANTECEDENTES</a></li>
				<li <?php if($passo==7){ echo 'class="active"'; } ?>><a href="javascript:void(0);" <?php if($passo==7){ echo 'style="color:red;font-size:18px"'; } ?>>CERTIDÕES</a></li>
				<li <?php if($passo==8){ echo 'class="active"'; } ?>><a href="javascript:void(0);" <?php if($passo==8){ echo 'style="color:red;font-size:18px"'; } ?>>DECLARAÇÃO E AUTORIZAÇÃO</a></li>
			</ul>

			<legend>
				<?php echo '<center style="color:red;font-size:18px">'.$this->utilidades->mostrarAcentos($usuario["con_nome"]).'</center>'; ?>
			</legend>

			<div id="myTabContent" class="tab-content">
				<div class="tab-pane active" id="dad">
					<table border="1" width="40%" align="center" height="80">
						<tr>
							<th style="font-size:20px">
								DECLARAÇÕES FALSAS E/OU
								OMISSÕES PODERÃO ACARRETAR A
								EXCLUSÃO DO CANDIDATO
							</th>
						</tr>
					</table><br />
					<center>Nº DE INSCRIÇÃO</center>
					<table border="1" width="30%" align="center" height="50">
						<tr>
							<?php 
								for($i=0;$i<strlen($usuario["pes_matricula"]);$i++){
									echo '<th style="font-size:18px">'.$usuario["pes_matricula"][$i].'</th>';
								}
							?>
						</tr>
					</table><br />
					<table border="1" width="20%" align="center" height="50">
						<tr>
							<th>
								<?php if($usuario){ if($usuario["pes_foto"]){ ?>
									<img src="<?php echo $local.$usuario["pes_foto"]; ?>" width="120" />
								<?php }else { echo '<span class="help-inline" id="msgpes_foto" style="color:red;font-size:16px">Envie uma foto de rosto pelo campo abaixo!</span>'; }} ?>
							</th>
						</tr>
						<tr>
							<th>
								<input class="input-file uniform_on" id="pes_foto" name="pes_foto" type="file" />
								<span class="help-inline" id="msgpes_foto" style="color:red;font-size:12px">*Somente imagens jpg/png serão permitidas</span>
							</th>
						</tr>
					</table><br />
					<?php
						if($campos){
							foreach($campos as $c){
								echo $this->utilidades->criaCamposForm($c["nome"],$this->utilidades->mostrarAcentos($c["valor"]),$c["tipo"],$c["mask"],$c["tam"],$c["obg"]);
							}
						}
					?>
				</div>
			</div>
			<div class="form-actions" id="buttonSave">
				<button type="button" class="btn btn-primary btn-lg" onclick="cadPasso()" style="float:right;width:25%;font-size:18px">PRÓXIMO >></button>
				<?php if($passo>1){ ?>
					<button type="button" class="btn btn-primary btn-lg" onclick="window.location = localGer+'index.php/Candidatos/ficha<?php echo $passo-1; ?>'; " style="float:right;width:25%;font-size:18px;margin-right:10px"><< ANTERIOR</button> 
				<?php } ?>
			</div>
			</fieldset>
		</form>
	</div>
</div><!--/span-->
</div><!--/row-->
