<div class="container-fluid">
	<div class="row-fluid">

		<div class="row-fluid">
			<div class="span12 center login-header">
				<h2>SSPDS - SISTEMA DE INVESTIGAÇÕES SOCIAIS</h2>
			</div><!--/span-->
		</div><!--/row-->
		<center style="color:red;font-size:18px"><b>O acesso do candidato ao Sistema de Investigação Social ficará disponível <br /> exclusivamente no período e horário estipulados no edital do concurso.</b></center>
		<br>
		<div class="row-fluid">
			<div class="well span5 center login-box">
				<div class="alert alert-info">
					Informe o seu número de inscrição no concurso e o seu CPF
				</div>
				<form class="form-horizontal" action="<?= $local ?>index.php/Candidatos/logar" method="post">
					<fieldset>

						<div class="input-prepend" title="Inscrição" data-rel="tooltip">
							<span class="add-on"><i class="icon-user"></i></span><input autofocus class="input-large span10" name="inc" id="inc" type="text" value="" autocomplete="off" />
						</div>
						<div class="clearfix"></div>
						<div class="input-prepend" title="CPF" data-rel="tooltip">
							<span class="add-on"><i class="icon-user"></i></span><input autofocus class="input-large span10 cpf" name="cpf" id="cpf" type="text" value="" autocomplete="off" />
						</div>
						<div class="clearfix"></div>

						<div class="form-group has-feedback">
							<img src="<?php echo $local; ?>index.php/welcome/captcha" alt="código captcha" />
						</div>
						<div class="form-group has-feedback">
							<input type="text" id="captcha" name="captcha" class="form-control" placeholder="Digite a imagem." autocomplete="off" />
						</div>
						<div class="clearfix"></div>

						<p class="center span5">
							<button type="submit" class="btn btn-primary">Entrar</button>
						</p>
					</fieldset>
				</form>

			</div><!--/span-->
		</div><!--/row-->
		<center style="color:red;font-size:18px"><b>Em caso de dúvidas/suporte cecint@sspds.ce.gov.br ou Whatsapp (85)3224-1810</b></center>
	</div><!--/fluid-row-->

</div><!--/.fluid-container-->

<!-- external javascript
	================================================== -->
<!-- Placed at the end of the document so the pages load faster -->