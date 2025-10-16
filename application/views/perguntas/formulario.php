<div class="row-fluid sortable">
<div class="box span12">
<div class="box-header well" data-original-title>
<h2><i class="icon-edit"></i> Formul&aacute;rio perguntas</h2>
<div class="box-icon">
<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
</div>
</div>
<div class="box-content">
<form class="form-horizontal" name="formperguntas" id="formperguntas" action="<?php echo $local; ?>index.php/Admin/perguntasCad" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
<input type="hidden" name="per_id" id="per_id" value="<?php echo $perguntasAt?$perguntasAt["per_id"]:0; ?>" />
<fieldset>
<?php if($perguntasAt){ ?>
<legend>perguntas <?php echo $perguntasAt["per_id"]; ?></legend>
<?php } ?>
<div class="tab-pane active" id="dad">
<div class="control-group" id="campcon_id">
<label class="control-label" for="con_id">Concurso</label>
<div class="controls">
<select id="con_id" data-rel="chosen" name="con_id">
<?php if($concursos){ foreach($concursos as $con){ ?>
<option value="<?php echo $con["con_id"]; ?>" <?php if($perguntasAt){ if($perguntasAt["con_id"] == $con["con_id"]){ echo "selected='selected'"; }} ?> ><?php echo $this->utilidades->mostrarAcentos($con["con_nome"]); ?></option>
<?php }} ?>
</select>
<span class="help-inline" id="msgcon_id"></span>
</div>
</div>
<div class="control-group" id="campper_pergunta">
<label class="control-label" for="per_pergunta">Pergunta</label>
<div class="controls">
<textarea id="per_pergunta" rows="3" name="per_pergunta" style="width:350px;height:50px" ><?php if($perguntasAt){ echo $this->utilidades->mostrarAcentos($perguntasAt["per_pergunta"]); } ?></textarea>
<span class="help-inline" id="msgper_pergunta"></span>
</div>
</div>
<div class="control-group" id="campper_quant_resp">
<label class="control-label" for="per_quant_resp">Quantidade Respostas</label>
<div class="controls">
<select id="per_quant_resp" data-rel="chosen" name="per_quant_resp">
<?php for($i=1;$i<=30;$i++){ ?>
<option value="<?php echo $i; ?>" <?php if($perguntasAt){ if($perguntasAt["per_quant_resp"] == $i){ echo "selected='selected'"; }} ?> ><?php echo $i; ?></option>
<?php } ?>
</select>
<span class="help-inline" id="msgper_quant_resp"></span>
</div>
</div>
<div class="control-group" id="camploca_tipo">
<label class="control-label" for="loca_tipo">Tipo</label>
<div class="controls">
<select id="loca_tipo" data-rel="chosen" name="loca_tipo">
<?php $i=1; foreach($this->utilidades->getLocais() as $l){ ?>
<option value="<?php echo $i; ?>" <?php if($perguntasAt){ if($perguntasAt["loca_tipo"] == $i){ echo "selected='selected'"; }} ?> ><?php echo $l; ?></option>
<?php $i+=1; } ?>
</select>
<span class="help-inline" id="msgloca_tipo"></span>
</div>
</div>
<fieldset> <legend>Opções</legend></fieldset>
	<div class="control-group" id="campacu_criminal">
		<label class="control-label" for="acu_id">Opção</label>
		<div class="controls">
		<input class="input-xlarge focused " id="op" type="text" name="op" maxlength="80" placeholder="Opção" style="vertical-align:middle;margin-top:-20px"/>

		<i class="icon32 icon-dargray icon-plus" style="cursor:pointer;vertical-align:middle;margin-top:-20px" onclick="addOp()" title="Adicionar"></i>
		</div>
	</div>
	<span style="font-size:11px;color:red">*Adicione a opção.</span>
	<table class="table table-bordered table-striped table-condensed" id="tableaddOp">
		  <thead>
			  <tr style="background:#696969;color:#FFF8DC">
				  <th width="90%">Opção</th>
				  <th width="5%"></th>
			  </tr>
		  </thead>   
		  <tbody id="opsadd">
			<?php if($perguntasAt){ if($perguntasAt["opcoes"]){ 
					foreach($perguntasAt["opcoes"]  as $op){
			?>
				<tr>
					<td class="center"><?php echo $this->utilidades->mostrarAcentos($op["pero_op"]); ?></td>
					<td class="center">
						<i class="icon-trash" style="cursor:pointer" onclick="$(this).parent().parent().remove()" title="Remover"></i>
						<input type="hidden" value="<?php echo $this->utilidades->mostrarAcentos($op["pero_op"])."|$".$op["pero_id"]; ?>" name="opsadd[]" class="opsadd"/>
					</td>
				</tr>
			<?php }}} ?>
		  </tbody>
	</table> 

</div>
</div>
<div class="form-actions">
<button type="button" class="btn btn-primary" onclick="cadperguntas()">Salvar</button>
<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/perguntas'; ">Cancel</button>
</div>
</fieldset>
</form>
</div><!--/span-->
</div><!--/row-->
