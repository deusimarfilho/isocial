	<div class="row-fluid sortable">
		<div class="box span12">
			<div class="box-header well" data-original-title>
				<h2><i class="icon-edit"></i> Formul&aacute;rio Agente</h2>
				<div class="box-icon">
					<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
					<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
				</div>
			</div>
			<div class="box-content">
				<form class="form-horizontal" name="formUsuario" id="formUsuario" action="<?php echo $local; ?>index.php/Admin/usuarioCad" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
					<input type="hidden" name="usu_id" id="usu_id" value="<?php echo $usuarioAt ? $usuarioAt["usu_id"] : 0; ?>" />
					<input type="hidden" name="senha_ant" id="senha_ant" value="<?php echo $usuarioAt ? $usuarioAt["usu_senha"] : ""; ?>" />

					<fieldset>
						<?php if ($usuarioAt) { ?>
							<legend>Agente <?php echo $usuarioAt["usu_id"]; ?></legend>
						<?php } ?>
						<div class="control-group" id="campusu_nome">
							<label class="control-label" for="usu_nome">Nome</label>
							<div class="controls">
								<input class="input-xlarge focused" id="usu_nome" type="text" value="<?php if ($usuarioAt) {
																											echo $this->utilidades->mostrarAcentos($usuarioAt["usu_nome"]);
																										} ?>" name="usu_nome">
								<span class="help-inline" id="msgusu_nome"></span>
							</div>
						</div>
						<div class="control-group" id="campusu_login">
							<label class="control-label" for="usu_login">Login</label>
							<div class="controls">
								<input class="input-xlarge focused" id="usu_login" type="text" value="<?php if ($usuarioAt) {
																											echo $this->utilidades->mostrarAcentos($usuarioAt["usu_login"]);
																										} ?>" name="usu_login">
								<span class="help-inline" id="msgusu_login"></span>
							</div>
						</div>
						<div class="control-group" id="campusu_senha">
							<label class="control-label" for="usu_senha">Senha</label>
							<div class="controls">
								<input class="input-xlarge focused" id="usu_senha" type="password" value="<?php if ($usuarioAt) {
																												echo $usuarioAt["usu_senha"];
																											} ?>" name="usu_senha" onblur="testaSenha(this.value)">
								<span class="help-inline" id="msgusu_senha"></span>
								<div style="width:90%">
									<div style="font-size:16px;float:left"> Letra </div>
									<div style="float:left;color:green;margin-left:5px" id="maius"></div>
									<div style="font-size:16px;float:left;margin-left:10px;"> Número </div>
									<div style="float:left;color:green;margin-left:5px" id="nume"></div>
									<div style="font-size:16px;float:left;margin-left:10px;"> Especial </div>
									<div style="float:left;color:green;margin-left:5px" id="espe"></div>
								</div>
							</div>

						</div>

						<div class="control-group" id="campusu_nivel">
							<label class="control-label" for="usu_nivel">Nivel</label>
							<div class="controls">
								<select id="usu_nivel" data-rel="chosen" name="usu_nivel">
									<?php if ($utilidades->getNiveis()) {
										$pos = 1;
										foreach ($utilidades->getNiveis() as $n) { ?>
											<option value="<?php echo $pos; ?>" <?php if ($usuarioAt) {
																					if ($usuarioAt["usu_nivel"] == $pos) {
																						echo "selected='selected'";
																					}
																				} ?>><?php echo $n; ?></option>
									<?php $pos += 1;
										}
									} ?>
								</select>
								<span class="help-inline" id="msgusu_nivel"></span>
							</div>
						</div>

						<div class="control-group" id="campusu_subnivel">
							<label class="control-label" for="usu_subnivel">SubNivel</label>
							<div class="controls">
								<select id="usu_subnivel" data-rel="chosen" name="usu_subnivel">
									<?php if ($utilidades->getSubNiveis()) {
										$pos = 0;
										foreach ($utilidades->getSubNiveis() as $n) { ?>
											<option value="<?php echo $pos; ?>" <?php if ($usuarioAt) {
																					if ($usuarioAt["usu_subnivel"] == $pos) {
																						echo "selected='selected'";
																					}
																				} ?>><?php echo $n; ?></option>
									<?php $pos += 1;
										}
									} ?>
								</select>
								<span class="help-inline" id="msgusu_subnivel"></span>
							</div>
						</div>

						<div class="form-actions">
							<button type="button" class="btn btn-primary" onclick="cadUsuario()">Salvar</button>
							<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/usuarios'; ">Cancel</button>
						</div>
					</fieldset>
				</form>

			</div>
		</div><!--/span-->

	</div><!--/row-->
	<!--/row-->