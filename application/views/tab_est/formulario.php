<div>
<ul class="breadcrumb">
<li>
<a href="#">tab_est</a>
</li>
</ul>
</div>	
<div class="row-fluid sortable">
<div class="box span12">
<div class="box-header well" data-original-title>
<h2><i class="icon-edit"></i> Formul&aacute;rio tab_est</h2>
<div class="box-icon">
<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
</div>
</div>
<div class="box-content">
<form class="form-horizontal" name="formtab_est" id="formtab_est" action="<?php echo $local; ?>index.php/Admin/tab_estCad" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
<input type="hidden" name="EST_ISN" id="EST_ISN" value="<?php echo $tab_estAt?$tab_estAt["EST_ISN"]:0; ?>" />
<fieldset>
<ul class="nav nav-tabs" id="myTab">
<li><a href="#dad">Dados</a></li>
</ul>
<?php if($tab_estAt){ ?>
<legend>Estado <?php echo $tab_estAt["EST_ISN"]; ?></legend>
<?php } ?>
<div id="myTabContent" class="tab-content">
<div class="tab-pane active" id="dad">
<div class="control-group" id="campEST_SIG">
<label class="control-label" for="EST_SIG">SIGLA</label>
<div class="controls">
<input class="input-xlarge focused " id="EST_SIG" type="text" value="<?php if($tab_estAt){ echo $tab_estAt["EST_SIG"]; } ?>" name="EST_SIG"  />
<span class="help-inline" id="msgEST_SIG"></span>
</div>
</div>
<div class="control-group" id="campEST_NOM">
<label class="control-label" for="EST_NOM">NOME</label>
<div class="controls">
<input class="input-xlarge focused " id="EST_NOM" type="text" value="<?php if($tab_estAt){ echo $tab_estAt["EST_NOM"]; } ?>" name="EST_NOM"  />
<span class="help-inline" id="msgEST_NOM"></span>
</div>
</div>
</div>
</div>
<div class="form-actions">
<button type="button" class="btn btn-primary" onclick="cadtab_est()">Salvar</button>
<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/tab_est'; ">Cancel</button>
</div>
</fieldset>
</form>
</div>
</div><!--/span-->
</div><!--/row-->
