<div class="container-fluid">
		<div class="row-fluid">
		
			<div class="row-fluid">
				<div class="span12 center login-header">
					<h2>Investigação Social</h2>
				</div><!--/span-->
			</div><!--/row-->
			
			<div class="row-fluid">
				<div class="well span5 center login-box">
					<div class="alert alert-info">
						Informe seu login e senha.
					</div>
					<form class="form-horizontal" action="<?=$local?>index.php/Admin/inicio" method="post">
						<fieldset>
							
							<div class="input-prepend" title="Login" data-rel="tooltip">
								<span class="add-on"><i class="icon-user"></i></span><input autofocus class="input-large span10" name="login" id="login" type="text" value="" />
							</div>
							<div class="clearfix"></div>

							<div class="input-prepend" title="Senha" data-rel="tooltip">
								<span class="add-on"><i class="icon-lock"></i></span><input class="input-large span10" name="senha" id="senha" type="password" value="" />
							</div>
							<div class="clearfix"></div>
							<div class="form-group has-feedback">
								<img src="<?php echo $local; ?>index.php/welcome/captcha" alt="código captcha" /> 
							 </div>
							<div class="form-group has-feedback">
								<input type="text" id="captcha" name="captcha" class="form-control" placeholder="Digite a imagem." autocomplete="off"/>            
							 </div>
							<div class="clearfix"></div>

							<p class="center span5">
							<button type="submit" class="btn btn-primary">Login</button>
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
	