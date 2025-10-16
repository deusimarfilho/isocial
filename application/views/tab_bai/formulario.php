<div>
<ul class="breadcrumb">
<li>
<a href="#">Bairros</a>
</li>
</ul>
</div>	
<div class="row-fluid sortable">
<div class="box span12">
<div class="box-header well" data-original-title>
<h2><i class="icon-edit"></i> Formul&aacute;rio Bairros</h2>
<div class="box-icon">
<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
</div>
</div>
<div class="box-content">
<form class="form-horizontal" name="formtab_bai" id="formtab_bai" action="<?php echo $local; ?>index.php/Admin/tab_baiCad" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
<input type="hidden" name="BAI_ISN" id="BAI_ISN" value="<?php echo $tab_baiAt?$tab_baiAt["BAI_ISN"]:0; ?>" />
<fieldset>
<ul class="nav nav-tabs" id="myTab">
<li><a href="#dad">Dados</a></li>
</ul>
<?php if($tab_baiAt){ ?>
<legend>Bairro <?php echo $tab_baiAt["BAI_ISN"]; ?></legend>
<?php } ?>
<div id="myTabContent" class="tab-content" style="height:300px">
<div class="tab-pane active" id="dad">
	<div class="control-group" id="campEST_ISN">
		<label class="control-label" for="EST_ISN">Estado</label>
		<div class="controls">
		<select id="EST_ISN" data-rel="chosen" name="EST_ISN" onchange="desenhaCidLocais(this.value)">
		<option value="0" >ESTADO</option>
		<?php if($tab_est){ foreach($tab_est as $e){ ?>
			<option value="<?php echo $e["EST_ISN"]; ?>" <?php if($tab_baiAt){ if($tab_baiAt["EST_ISN"] == $e["EST_ISN"]){ echo "selected='selected'"; }} ?> ><?php echo $e["EST_NOM"]; ?></option>
		<?php }} ?>
		</select>
		<span class="help-inline" id="msgLOC_ISN"></span>
		</div>
	</div>
	<div class="control-group" id="campLOC_ISN">
		<label class="control-label" for="LOC_ISN">Cidade</label>
		<div class="controls" id="loc_isn_div">
		<select id="LOC_ISN" data-rel="chosen" name="LOC_ISN">
		<option value="0" >CIDADE</option>
		<?php if($tab_loc){ foreach($tab_loc as $tab){ ?>
			<option value="<?php echo $tab["LOC_ISN"]; ?>" <?php if($tab_baiAt){ if($tab_baiAt["LOC_ISN"] == $tab["LOC_ISN"]){ echo "selected='selected'"; }} ?> ><?php echo $tab["LOC_NOM"]; ?></option>
		<?php }} ?>
		</select>
		<span class="help-inline" id="msgLOC_ISN"></span>
		</div>
	</div>
<div class="control-group" id="campBAI_NOM_ABR">
<label class="control-label" for="BAI_NOM_ABR">Abreviado</label>
<div class="controls">
<input class="input-xlarge focused " id="BAI_NOM_ABR" type="text" value="<?php if($tab_baiAt){ echo $tab_baiAt["BAI_NOM_ABR"]; } ?>" name="BAI_NOM_ABR"  />
<span class="help-inline" id="msgBAI_NOM_ABR"></span>
</div>
</div>
<div class="control-group" id="campBAI_NOM_EXT">
<label class="control-label" for="BAI_NOM_EXT">Nome</label>
<div class="controls">
<input class="input-xlarge focused " id="BAI_NOM_EXT" type="text" value="<?php if($tab_baiAt){ echo $tab_baiAt["BAI_NOM_EXT"]; } ?>" name="BAI_NOM_EXT"  />
<span class="help-inline" id="msgBAI_NOM_EXT"></span>
</div>
</div>
</div>
</div>
<div class="form-actions">
<button type="button" class="btn btn-primary" onclick="cadtab_bai()">Salvar</button>
<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/tab_bai'; ">Cancel</button>
</div>
</fieldset>
</form>
</div>
</div><!--/span-->
</div><!--/row-->
