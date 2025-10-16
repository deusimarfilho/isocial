<div class="row-fluid sortable">
<div class="box span12">
<div class="box-header well" data-original-title>
<h2><i class="icon-edit"></i> Formul&aacute;rio grupos</h2>
<div class="box-icon">
<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
</div>
</div>
<div class="box-content">
<form class="form-horizontal" name="formgrupos" id="formgrupos" action="<?php echo $local; ?>index.php/Admin/gruposCad" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
<input type="hidden" name="gru_id" id="gru_id" value="<?php echo $gruposAt?$gruposAt["gru_id"]:0; ?>" />
<input type="hidden" name="pessoasdentro" id="pessoasdentro" value="" />
<fieldset>
<?php if($gruposAt){ ?>
<legend>grupos <?php echo $gruposAt["gru_id"]; ?></legend>
<?php } ?>

<div class="tab-pane active" id="dad">
<div class="control-group" id="campcon_id">
<label class="control-label" for="con_id">Concurso</label>
<div class="controls">
<select id="con_id" data-rel="chosen" name="con_id">
<?php if($concursos){ foreach($concursos as $con){ ?>
<option value="<?php echo $con["con_id"]; ?>" <?php if($gruposAt){ if($gruposAt["con_id"] == $con["con_id"]){ echo "selected='selected'"; }} ?> ><?php echo $this->utilidades->mostrarAcentos($con["con_nome"]); ?></option>
<?php }} ?>
</select>
<span class="help-inline" id="msgcon_id"></span>
</div>
</div>
<div class="control-group" id="campgru_nome">
<label class="control-label" for="gru_nome">Nome</label>
<div class="controls">
<input class="input-xlarge focused " id="gru_nome" type="text" value="<?php if($gruposAt){ echo $this->utilidades->mostrarAcentos($gruposAt["gru_nome"]); } ?>" name="gru_nome" maxlength="80" />
<span class="help-inline" id="msggru_nome"></span>
</div>
</div>

</div>
<div class="form-actions">
<button type="button" class="btn btn-primary" onclick="cadgrupos()">Salvar</button>
<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/grupos'; ">Cancel</button>
</div>
</fieldset>
</form>
</div>
</div><!--/span-->
</div><!--/row-->
