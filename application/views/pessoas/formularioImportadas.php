<div class="row-fluid sortable">
<div class="box span12">
<div class="box-header well" data-original-title>
<h2><i class="icon-edit"></i> Formul&aacute;rio importação de candidatos</h2>
<div class="box-icon">
<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
</div>
</div>
<div class="box-content">
<form class="form-horizontal" name="formpessoas" id="formpessoas" action="<?php echo $local; ?>index.php/Admin/pessoasImportCad" method="post" enctype="multipart/form-data" onsubmit="return false;">
<fieldset>
<ul class="nav nav-tabs" id="myTab">
	<li><a href="#dad" >Dados</a></li>
</ul>
<div id="myTabContent" class="tab-content">
<div class="tab-pane active" id="dad" style="height:200px">
<div class="control-group" id="campcon_id">
<label class="control-label" for="con_id">Concurso</label>
<div class="controls">
<?php echo $this->utilidades->mostrarAcentos($concursosAt["con_nome"]); ?>
</div>
</div>

<div class="control-group">
  <label class="control-label" for="arquivo">Totalizadores</label>
  <div class="controls">
	<span class="label label-warning"><?php echo $total; ?> Total</span><br />
	<span class="label label-success"><?php echo $cadastrados; ?> Importados</span><br />
	<span class="label label-error"><?php echo $total-$cadastrados; ?> Existentes</span><br />
  </div>
</div>

</div>
<div class="form-actions">
	<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/pessoas'; ">Ok</button>
</div>
</fieldset>
</form>
</div>
</div><!--/span-->
</div><!--/row-->
