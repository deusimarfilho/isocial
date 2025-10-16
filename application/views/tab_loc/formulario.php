<div>
<ul class="breadcrumb">
<li>
<a href="#">Cidades</a>
</li>
</ul>
</div>	
<div class="row-fluid sortable">
<div class="box span12">
<div class="box-header well" data-original-title>
<h2><i class="icon-edit"></i> Formul&aacute;rio Cidades</h2>
<div class="box-icon">
<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
</div>
</div>
<div class="box-content">
<form class="form-horizontal" name="formtab_loc" id="formtab_loc" action="<?php echo $local; ?>index.php/Admin/tab_locCad" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
<input type="hidden" name="LOC_ISN" id="LOC_ISN" value="<?php echo $tab_locAt?$tab_locAt["LOC_ISN"]:0; ?>" />
<fieldset>
<ul class="nav nav-tabs" id="myTab">
<li><a href="#dad">Dados</a></li>
</ul>
<?php if($tab_locAt){ ?>
<legend>cidade <?php echo $tab_locAt["LOC_ISN"]; ?></legend>
<?php } ?>
<div id="myTabContent" class="tab-content">
<div class="tab-pane active" id="dad">
<div class="control-group" id="campEST_ISN">
<label class="control-label" for="EST_ISN">Estado</label>
<div class="controls">
<select id="EST_ISN" data-rel="chosen" name="EST_ISN">
<?php if($tab_est){ foreach($tab_est as $tab){ ?>
<option value="<?php echo $tab["EST_ISN"]; ?>" <?php if($tab_locAt){ if($tab_locAt["EST_ISN"] == $tab["EST_ISN"]){ echo "selected='selected'"; }} ?> ><?php echo $tab["EST_NOM"]; ?></option>
<?php }} ?>
</select>
<span class="help-inline" id="msgEST_ISN"></span>
</div>
</div>
<div class="control-group" id="campLOC_NOM">
<label class="control-label" for="LOC_NOM">NOME</label>
<div class="controls">
<input class="input-xlarge focused " id="LOC_NOM" type="text" value="<?php if($tab_locAt){ echo $tab_locAt["LOC_NOM"]; } ?>" name="LOC_NOM"  />
<span class="help-inline" id="msgLOC_NOM"></span>
</div>
</div>
<div class="control-group" id="campLOC_NUM_CEP">
<label class="control-label" for="LOC_NUM_CEP">CEP</label>
<div class="controls">
<input class="input-xlarge focused " id="LOC_NUM_CEP" type="text" value="<?php if($tab_locAt){ echo $tab_locAt["LOC_NUM_CEP"]; } ?>" name="LOC_NUM_CEP"  />
<span class="help-inline" id="msgLOC_NUM_CEP"></span>
</div>
</div>
<div class="control-group" id="campLOC_TIP_CEP">
	<input type="hidden" name="LOC_TIP_CEP" id="LOC_TIP_CEP" value="<?php echo $tab_locAt?$tab_locAt["LOC_TIP_CEP"]:1; ?>" />
</div>
</div>
</div>
<div class="form-actions">
<button type="button" class="btn btn-primary" onclick="cadtab_loc()">Salvar</button>
<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/tab_loc'; ">Cancel</button>
</div>
</fieldset>
</form>
</div>
</div><!--/span-->
</div><!--/row-->
