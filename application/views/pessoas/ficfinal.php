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
			<input type="hidden" name="token" id="token" value="<?php echo $token; ?>" />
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
					</table>
					
					<br /><br />
					<table border="0" width="40%" align="center" height="50">
						<tr>
							<th style="font-size:18px">
								OBSERVAÇÕES
							</th>
						</tr>
						<tr>
							<td height="2">&nbsp;</td>
						</tr>
						<tr>
							<td style="font-size:18px">
								ESPAÇO PARA ESCLARECER LACUNAS NO PREENCHIMENTO DESTA FIC, BEM COMO
PARA PRESTAR OUTRAS INFORMAÇÕES JULGADAS RELEVANTES PARA A
INVESTIGAÇÃO SOCIAL E FUNCIONAL:
							</td>
						</tr>
						<tr>
							<td height="2">&nbsp;</td>
						</tr>
						<tr>
							<th>
								<textarea id="pfic_obs" rows="3" name="pfic_obs" style="width:100%;height:120px"><?php echo $this->utilidades->mostrarAcentos($pfic_obs); ?></textarea>
							</th>
						</tr>
					</table>
					
					<br /><br />
					<table border="0" width="40%" align="center" height="50">
						<tr>
							<th style="font-size:18px">
								DECLARAÇÃO E AUTORIZAÇÃO
							</th>
						</tr>
						<tr>
							<td height="2">&nbsp;</td>
						</tr>
						<tr>
							<td style="font-size:16px;text-align:justify;">
								<p>&nbsp;&nbsp;&nbsp;&nbsp;DECLARO que li e respondi pessoalmente todas as perguntas contidas no
								presente formulário, sob as penas da lei, em conformidade com o Art. 299, do Código Penal
								Brasileiro, que todas as informações aqui prestadas são verdadeiras; não omiti fato algum
								que impossibilite meu ingresso ao cargo pretendido; não estou cumprindo sanção por
								inidoneidade aplicada por órgão e/ou entidade dos poderes de quaisquer dos entes federados.</p>
								<p>&nbsp;&nbsp;&nbsp;&nbsp;Autorizo a Coordenadoria de Inteligência (Coin), da Secretaria da Segurança
								Pública e Defesa Social (SSPDS), do Estado do Ceará, a realizar levantamento social e
								funcional sobre minha vida pessoal, para obter e/ou confirmar as informações prestadas,
								verificar se possuo idoneidade moral e conduta ilibada, imprescindíveis para o exercício das
								atribuições inerentes ao cargo pretendido, isentando de qualquer responsabilidade as pessoas,
								empresas e estabelecimentos de ensino que possam vir a prestar informações sobre minha
								pessoa.</p>
							</td>
						</tr>
						<tr>
							<td height="2">&nbsp;</td>
						</tr>
						<tr>
							<td align="right" style="font-size:16px;">
								<b><?php echo $dtt; ?></b>
							</td>
						</tr>
						<tr>
							<td height="2">&nbsp;</td>
						</tr>
						<tr>
							<td align="center">
								<input type="checkbox" name="confirm" id="confirm" value="1" class="obgc"><b style="color:red;cursor:pointer" onclick="$('#confirm').click();"> MARQUE PARA CONFIRMAR</b>
							</td>
						</tr>
					</table>
					
					<div class="control-group" id="camploc_isn">
					<label class="control-label" for="loc_isn"></label>
					<div class="controls" id="loc_isn_div">
					 
					 </div>
					</div>
					
				</div>
			</div>
			<div class="form-actions" id="buttonSave">
				<button type="button" class="btn btn-primary btn-lg" onclick="cadPasso()" style="float:right;width:25%;font-size:18px">FINALIZAR</button>
				<?php if($passo>1){ ?>
					<button type="button" class="btn btn-primary btn-lg" onclick="window.location = localGer+'index.php/Candidatos/ficha<?php echo $passo-1; ?>'; " style="float:right;width:25%;font-size:18px;margin-right:10px"><< ANTERIOR</button> 
				<?php } ?>
			</div>
			</fieldset>
		</form>
	</div>
</div><!--/span-->
</div><!--/row-->
