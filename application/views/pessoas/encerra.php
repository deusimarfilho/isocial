<div class="row-fluid sortable">
<div class="box span12" >
	<div class="box-header well" data-original-title>
		<h2><i class="icon-edit"></i> FICHA DE INFORMAÇÕES CONFIDENCIAIS - FIC</h2>
	</div>
	<div class="box-content">
		<form class="form-horizontal" name="formcad1" id="formcad1" action="#" method="post" enctype="multipart/form-data" onsubmit="return false;">
			<fieldset>			

			<legend>
				<?php echo '<center style="color:red;font-size:18px">'.$this->utilidades->mostrarAcentos($usuario["con_nome"]).'</center>'; ?>
			</legend>

			<div id="myTabContent" class="tab-content">
				<div class="tab-pane active" id="dad">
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
					<br />
					<table border="0" width="40%" align="center" height="50">
						<tr>
							<th style="font-size:18px">
								ORIENTAÇÕES FINAIS A RESPEITO DA INVESTIGAÇÃO SOCIAL
							</th>
						</tr>
						<tr>
							<td height="2">&nbsp;</td>
						</tr>
						<tr>
							<td style="font-size:16px;text-align:justify;">
								<p>&nbsp;&nbsp;&nbsp;&nbsp;As alterações ocorridas, nas informações aqui relatadas, no decorrer da Investigação Social- IS,
devem ser comunicadas de imediato à COIN através do email cecint@sspds.ce.gov.br.</p>
							</td>
						</tr>
						<tr>
							<td height="2">&nbsp;</td>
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
				<button type="button" class="btn btn-primary btn-lg" onclick="window.location = localGer+'index.php/Candidatos/sair';" style="float:right;width:25%;font-size:18px">SAIR</button>				
			</div>
			</fieldset>
		</form>
	</div>
</div><!--/span-->
</div><!--/row-->
