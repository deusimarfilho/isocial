<div class="row-fluid sortable">
	<div class="box span12">
		<div class="box-header well" data-original-title>
			<h2><i class="icon-edit"></i> Formul&aacute;rio concursos</h2>
			<div class="box-icon">
				<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
				<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
			</div>
		</div>
		<div class="box-content">
			<form class="form-horizontal" name="formconcursos" id="formconcursos" action="<?php echo $local; ?>index.php/Admin/concursosCad" method="post" enctype="multipart/form-data" onsubmit="return false;">
				<input type="hidden" name="con_id" id="con_id" value="<?php echo $concursosAt ? $concursosAt["con_id"] : 0; ?>" />
				<input type="hidden" name="controle_digs" id="controle_digs" value="<?php if ($concursosAt) {
																						echo is_array($concursosAt["oficios"]) ? count($concursosAt["oficios"]) : 0;
																					} else {
																						echo "0";
																					} ?>" />
				<input type="hidden" name="controle_certs" id="controle_certs" value="<?php if ($concursosAt) {
																							echo is_array($concursosAt["certs"]) ? count($concursosAt["certs"]) : 0;
																						} else {
																							echo "0";
																						} ?>" />
				<fieldset>
					<?php $mostraSelectApoio = false;
					if ($concursosAt) {
						if ($concursosAt["con_externo"]) {
							$mostraSelectApoio = true;
						} ?>
						<legend>concursos <?php echo $concursosAt["con_id"]; ?></legend>
					<?php } ?>
					<div class="tab-pane active" id="dad">
						<div class="control-group" id="camprel_ler_imagem">
							<label class="control-label" for="prel_ler_imagem">Apoio Externo</label>
							<div class="controls">
								<input data-no-uniform="true" type="checkbox" class="iphone-toggle2" name="con_externo" id="con_externo" value="1" <?php if ($concursosAt) {
																																						echo $concursosAt["con_externo"] ? "checked='checked'" : "";
																																					} ?> onchange="verificaApoio()" />
							</div>
						</div>
						<div class="control-group" id="campcon_subniveis" <?php if (!$mostraSelectApoio) {
																				echo 'style="display:none"';
																			} ?>>
							<label class="control-label" for="con_subniveis">Apoio SubAgência</label>
							<div class="controls">
								<select name="con_subniveis[]" id="con_subniveis" size="10" multiple="multiple" data-rel="chosen" style="width:450px;font-family:arial; font-size:12px; color: #003366;">
									<?php
									$subN = $this->utilidades->getSubNiveisId();
									if ($subN) {
										if ($concursosAt) {
											if ($concursosAt["con_subniveisArray"]) {
												foreach ($concursosAt["con_subniveisArray"] as $sa) {
													echo '<option value="' . $sa . '" selected>' . $this->utilidades->getSubNivel($sa) . '</option>';
												}
											}
										}
										foreach ($subN as $s) {
											if (!in_array($s, $concursosAt["con_subniveisArray"])) {
												echo '<option value="' . $s . '">' . $this->utilidades->getSubNivel($s) . '</option>';
											}
										}
									}
									?>
								</select>
								<span class="help-inline" id="msgcon_subniveis"></span>
							</div>
						</div>

						<div class="control-group" id="campcon_nome">
							<label class="control-label" for="con_nome">Nome</label>
							<div class="controls">
								<input class="input-xlarge focused " id="con_nome" type="text" value="<?php if ($concursosAt) {
																											echo $this->utilidades->mostrarAcentos($concursosAt["con_nome"]);
																										} ?>" name="con_nome" maxlength="255" />
								<span class="help-inline" id="msgcon_nome"></span>
							</div>
						</div>
						<div class="control-group" id="campcon_ano">
							<label class="control-label" for="con_ano">Ano</label>
							<div class="controls">
								<input class="input-xlarge focused " id="con_ano" type="text" value="<?php if ($concursosAt) {
																											echo $concursosAt["con_ano"];
																										} ?>" name="con_ano" onkeypress="return validaNumeros2(this, event)" />
								<span class="help-inline" id="msgcon_ano"></span>
							</div>
						</div>
						<div class="control-group" id="campest_isn">
							<label class="control-label" for="est_isn">Estado</label>
							<div class="controls">
								<select id="est_isn" name="est_isn" data-rel="chosen" onchange="desenhaCidade(this.value)">
									<option value="0">Selecione</option>
									<?php if ($estados) {
										foreach ($estados as $est) { ?>
											<option value="<?php echo $est["EST_ISN"]; ?>" <?php if ($concursosAt) {
																								echo $concursosAt["est_isn"] == $est["EST_ISN"] ? "selected='selected'" : "";
																							} ?>><?php echo $est["EST_NOM"]; ?></option>
									<?php }
									} ?>
								</select>
							</div>
						</div>
						<div class="control-group" id="camploc_isn">
							<label class="control-label" for="loc_isn">Cidade</label>
							<div class="controls" id="loc_isn_div">
								<select id="loc_isn" data-rel="chosen" name="loc_isn">
									<option value="0"><?php echo $cidades ? "Selecione" : "Selecione Estado"; ?></option>
									<?php if ($cidades) {
										foreach ($cidades as $cid) { ?>
											<option value="<?php echo $cid["LOC_ISN"]; ?>" <?php if ($concursosAt) {
																								echo $concursosAt["loc_isn"] == $cid["LOC_ISN"] ? "selected='selected'" : "";
																							} ?>><?php echo $cid["LOC_NOM"]; ?></option>
									<?php }
									} ?>
								</select>
							</div>
						</div>

						<fieldset>
							<legend></legend>
							<legend> FIC ONLINE

								<div class="control-group" id="campcon_fics_ini">
									<label class="control-label" for="con_fics_ini">Inicio</label>
									<div class="controls">
										<input type="datetime-local" id="con_fics_ini" type="text" value="<?php if ($concursosAt) {
																												echo $concursosAt["con_fics_ini"];
																											} ?>" name="con_fics_ini" />
										<span class="help-inline" id="msgcon_fics_ini"></span>
									</div>
								</div>

								<div class="control-group" id="camcon_fics_fim">
									<label class="control-label" for="con_fics_fim">Final</label>
									<div class="controls">
										<input type="datetime-local" id="con_fics_fim" type="text" value="<?php if ($concursosAt) {
																												echo $concursosAt["con_fics_fim"];
																											} ?>" name="con_fics_fim" />
										<span class="help-inline" id="msgcon_fics_fim"></span>
									</div>
								</div>

								CERTIDÕES DO CONCURSO FIC <button type="button" class="btn btn-primary" onclick="addCertFic()">Adicionar +</button>
							</legend>
						</fieldset>
						<table class="table table-bordered table-striped table-condensed">
							<thead>
								<tr style="background:#696969;color:#FFF8DC">
									<th width="5%">Obrigatório</th>
									<th width="20%">Nome</th>
									<th width="70%">Texto</th>
									<th width="5%"></th>
								</tr>
							</thead>
							<tbody id="addcerts">
								<?php
								if ($concursosAt) {
									if ($concursosAt["certs"]) {
										$pos = 1;
										foreach ($concursosAt["certs"]  as $c) {
								?>
											<tr>
												<td class="center">
													<select name="cert_obg[<?php echo $pos; ?>]" style="width:100%">
														<option value="0">NÃO</option>
														<option value="1" <?php if ($c["cdf_obg"] == 1) {
																				echo 'selected="selected"';
																			} ?>>SIM</option>
													</select>
												</td>
												<td class="center">
													<input class="input-xlarge focused " type="text" value="<?php echo $this->utilidades->mostrarAcentos($c["cdf_nome"]); ?>" name="cert_nome[<?php echo $pos; ?>]" maxlength="255" placeholder="Nome" />
												</td>
												<td class="center">
													<input class="input-xlarge focused " type="text" value="<?php echo $this->utilidades->mostrarAcentos($c["cdf_label"]); ?>" name="cert_txt[<?php echo $pos; ?>]" placeholder="Texto" style="width:90%" />
												</td>
												<td class="center">
													<i class="icon-trash" style="cursor:pointer" onclick="removeCertFic(<?php echo $pos; ?>,$(this).parent().parent());" title="Remover"></i>
													<input type="hidden" value="<?php echo $c["cdf_id"]; ?>" name="cert_id[<?php echo $pos; ?>]" class="addcerts" />
												</td>
											</tr>
								<?php $pos += 1;
										}
									}
								} ?>
							</tbody>
						</table>
						<br />
				</fieldset>
				<fieldset>
					<legend> Agentes
						<div class="control-group" id="camppes_is">
							<label class="control-label" for="pes_id">Agente</label>
							<div class="controls">
								<select id="pes_id" name="pes_id" data-rel="chosen">
									<?php if ($usuarios) {
										foreach ($usuarios as $u) { ?>
											<option value="<?php echo $u["usu_id"]; ?>"><?php echo $this->utilidades->mostrarAcentos($u["usu_nome"] . " ( " . $this->utilidades->getSubNivel($u["usu_subnivel"]) . " )"); ?></option>
									<?php }
									} ?>
								</select>
							</div>
						</div>
						<button type="button" class="btn btn-primary" onclick="addPessoaConcurso()">Adicionar +</button>
					</legend>
				</fieldset>
				<span style="font-size:11px;color:red"></span>
				<table class="table table-bordered table-striped table-condensed">
					<thead>
						<tr style="background:#696969;color:#FFF8DC">
							<th width="90%">Agente</th>
							<th width="10%"></th>
						</tr>
					</thead>
					<tbody id="addPesCon">
						<?php
						if ($concursosAt) {
							if ($concursosAt["usuarios"]) {
								foreach ($concursosAt["usuarios"]  as $u) {
						?>
									<tr>
										<td class="center"><?php echo $this->utilidades->mostrarAcentos($u["usu_nome"] . "(" . $this->utilidades->getSubNivel($u["usu_subnivel"]) . ")"); ?></td>
										<td class="center">
											<i class="icon-trash" style="cursor:pointer" onclick="$(this).parent().parent().remove()" title="Remover"></i>
											<input type="hidden" value="<?php echo $u["usu_id"]; ?>" name="addPesCon[]" class="addPesCon" />
										</td>
									</tr>
						<?php }
							}
						} ?>
					</tbody>
				</table>
				<br /><br /><br />
				<!--Digitalizações -->
				<fieldset>
					<legend> Oficios digitalizados <button type="button" class="btn btn-primary" onclick="addDig()">Adicionar +</button></legend>
				</fieldset>
				<span style="font-size:11px;color:red">*Somente fotos jpg/png/pdf</span>
				<table class="table table-bordered table-striped table-condensed">
					<thead>
						<tr style="background:#696969;color:#FFF8DC">
							<th width="30%">Arquivo</th>
							<th width="65%">Nome</th>
							<th width="5%"></th>
						</tr>
					</thead>
					<tbody id="adddigs">
						<?php
						if ($concursosAt) {
							if ($concursosAt["oficios"]) {
								$pos = 1;
								foreach ($concursosAt["oficios"]  as $c) {
						?>
									<tr>
										<td class="center">
											<?php if (preg_match("/jpg|png|JPG|PNG/i", $c["of_img"])) { ?>
												<img src="<?php echo $local . $c["of_img"]; ?>" title="<?php echo $this->utilidades->mostrarAcentos($c["of_nome"]); ?>" width="120" />
											<?php } else if (preg_match("/pdf|PDF/i", $c["of_img"])) { ?>
												<img src="<?php echo $local . "assets/images/pdf.png"; ?>" title="<?php echo $this->utilidades->mostrarAcentos($c["of_nome"]); ?>" width="120" />
											<?php } ?>
											<input class="input-file uniform_on" name="dig_foto_<?php echo $pos; ?>" type="file" />
											<a href="<?php echo $local; ?>index.php/Admin/baixarOfs/<?php echo $c["of_id"]; ?>" title="ARQUIVO">BAIXAR</a>
										</td>
										<td class="center"><input class="input-xlarge focused " type="text" value="<?php echo $this->utilidades->mostrarAcentos($c["of_nome"]); ?>" name="dig_nome[<?php echo $pos; ?>]" maxlength="255" placeholder="Nome" /></td>
										<td class="center">
											<i class="icon-trash" style="cursor:pointer" onclick="removeDig(<?php echo $pos; ?>,$(this).parent().parent());" title="Remover"></i>
											<input type="hidden" value="<?php echo $c["of_id"]; ?>" name="dig_id[<?php echo $pos; ?>]" class="adddigs" />
										</td>
									</tr>
						<?php $pos += 1;
								}
							}
						} ?>
					</tbody>
				</table>
				<!-- fim coletas -->

		</div>
		<div class="form-actions">
			<button type="button" class="btn btn-primary" onclick="cadconcursos()">Salvar</button>
			<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/concursos'; ">Cancel</button>
		</div>
		</fieldset>
		</form>
	</div>
</div><!--/span-->
</div><!--/row-->
<script type="text/javascript">
	$(function() {
		$('.iphone-toggle2').iphoneStyle({
			onChange: function(elem, data) {
				if (data) {
					$("#campcon_subniveis").css('display', 'block');
				} else {
					$("#campcon_subniveis").css('display', 'none');
				}
			}
		});
	});
</script>