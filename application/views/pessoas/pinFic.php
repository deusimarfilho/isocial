<div class="container-fluid">
		<div class="row-fluid">
		
			<div class="row-fluid">
				<div class="span12 center login-header">
					<h2>INFORME SUA SENHA DE ACESSO</h2>
				</div><!--/span-->
			</div><!--/row-->
			
			<div class="row-fluid">
				<div class="well span5 center login-box">
					<div class="alert alert-info">
						Informe sua senha de acesso
					</div>
					<form class="form-horizontal" action="<?php echo $local; ?>index.php/Candidatos/pinFicCad" name="formPin" method="post" onsubmit="false">
						<fieldset>
							
							<div class="input-prepend" title="Senha" data-rel="tooltip">
								<span class="add-on"><i class="icon-lock"></i></span><input autofocus class="input-large span10" name="pin" id="pin" type="password" value="" autocomplete="off" />
							</div>
							<div class="clearfix"></div>
							<p class="center span5">
							<button type="submit" class="btn btn-primary" >Acessar</button>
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