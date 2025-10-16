<div class="container-fluid">
		<div class="row-fluid">
		
			<div class="row-fluid">
				<div class="span12 center login-header">
					<h2>INFORME UMA SENHA PARA O PRIMEIRO ACESSO</h2>
				</div><!--/span-->
			</div><!--/row-->
			
			<div class="row-fluid">
				<div class="well span5 center login-box">
					<div class="alert alert-info">
						Informe uma senha para setar
					</div>
					<form class="form-horizontal" action="#" name="formPin" method="post" onsubmit="false">
						<fieldset>
							
							<div class="input-prepend" title="Senha" data-rel="tooltip">
								<span class="add-on"><i class="icon-lock"></i></span><input autofocus class="input-large span10" name="pin" id="pin" type="password" value="" autocomplete="off" onblur="testaSenha(this.value)"/>
							</div>
							<div class="clearfix"></div>
							<div class="input-prepend" title="Repetir" data-rel="tooltip">
								<span class="add-on"><i class="icon-lock"></i></span><input class="input-large span10" name="pinrep" id="pinrep" type="password" value="" autocomplete="off"/>
							</div>
							<div class="clearfix"></div>
							<div class="input-prepend" data-rel="tooltip">
									<div style="font-size:16px;float:left"> Letra </div><div style="float:left;color:green;margin-left:5px" id="maius"></div>
									<div style="font-size:16px;float:left;margin-left:10px;"> Número </div><div style="float:left;color:green;margin-left:5px" id="nume"></div>
									<div style="font-size:16px;float:left;margin-left:10px;"> Especial </div><div style="float:left;color:green;margin-left:5px" id="espe"></div>
							</div>
							<p class="center span5">
							<button type="button" class="btn btn-primary" onclick="cadPin()">Salvar</button>
							</p>
						</fieldset>
					</form>
					
				</div><!--/span-->
			</div><!--/row-->
				</div><!--/fluid-row-->
		
	</div><!--/.fluid-container-->

	<!-- external javascript
	================================================== -->
	<!-- Placed at the end of the document so the pages load faster -->