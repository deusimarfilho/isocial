<div class="row-fluid sortable">
<div class="box span12">
<div class="box-header well" data-original-title>
<h2><i class="icon-edit"></i> Formul&aacute;rio candidato</h2>
<div class="box-icon">
<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
</div>
</div>
<div class="box-content">
<form class="form-horizontal" name="formpessoas" id="formpessoas" action="<?php echo $local; ?>index.php/Admin/pessoasCad/<?php echo urlencode($pes_nome); ?>/<?php echo urlencode($pes_mae); ?>/<?php echo urlencode($pes_pai); ?>/<?php echo $con_id; ?>/<?php echo $pes_rela_final; ?>/<?php echo $pes_fic; ?>/<?php echo $pagina; ?>/<?php echo $pes_antecedentes; ?>/<?php echo urlencode($buscaStr); ?>" method="post" enctype="multipart/form-data" onsubmit="return false;">
<input type="hidden" name="pes_id" id="pes_id" value="<?php echo $pessoasAt?$pessoasAt["pes_id"]:0; ?>" />
<input type="hidden" name="controle_coletas" id="controle_coletas" value="<?php if($pessoasAt){ echo is_array($pessoasAt["coletas"])?count($pessoasAt["coletas"]):0; }else { echo "0"; } ?>" />
<fieldset>
<ul class="nav nav-tabs" id="myTab">
	<li><a href="#dad" >Dados</a></li>
	<li><a href="#loca" >Locais</a></li>
	<li><a href="#cole" >Coletas</a></li>
	<li><a href="#rela" >Relatório</a></li>
</ul>
<?php if($pessoasAt){ ?>
<legend>
Candidato <?php echo $pessoasAt["pes_id"]; ?> 
<?php 
	if($pessoasAt["usu_id_ocupa"]!=$usuario["usu_id"]){
		echo '<span style="color:red;font-size:18px">O usuario '.$this->utilidades->mostrarAcentos($pessoasAt["usu_nome"]).' está analisando o candidato!</span>';
	}
?>
</legend>
<?php } ?>
<div id="myTabContent" class="tab-content">
<div class="tab-pane active" id="dad">
<div class="control-group">
  <label class="control-label" for="pes_foto">Foto</label>
  <div class="controls">
	<?php if($pessoasAt){ if($pessoasAt["pes_foto"]){ ?>
		<img src="<?php echo $local.$pessoasAt["pes_foto"]; ?>" width="120" />
	<?php }} ?>
	<input class="input-file uniform_on" id="pes_foto" name="pes_foto" type="file" />
	<span class="help-inline" id="msgpes_foto" style="color:red;font-size:16px">*Somente imagens jpg/png serão permitidas</span>
  </div>
</div>

<div class="control-group" id="campcon_id">
<label class="control-label" for="con_id">Concurso</label>
<div class="controls">
<select id="con_id" data-rel="chosen" name="con_id" onchange="desenhaGrupo(this.value)">
<option value="0">Selecione</option>
<?php if($concursos){ foreach($concursos as $con){ ?>
<option value="<?php echo $con["con_id"]; ?>" <?php if($pessoasAt){ if($pessoasAt["con_id"] == $con["con_id"]){ echo "selected='selected'"; }} ?> ><?php echo $this->utilidades->mostrarAcentos($con["con_nome"]); ?></option>
<?php }} ?>
</select>
<span class="help-inline" id="msgcon_id"></span>
</div>
</div>

<div class="control-group" id="campgru_id">
<label class="control-label" for="gru_id">Grupo</label>
<div class="controls" id="gru_id_div">
 <select id="gru_id" data-rel="chosen" name="gru_id" >
	<option value="0"><?php  echo $grupos?"Selecione":"Selecione concurso"; ?></option>
	<?php if($grupos){ foreach($grupos as $g){ ?>
	<option value="<?php echo $g["gru_id"]; ?>" <?php if($pessoasAt){ echo $pessoasAt["gru_id"]==$g["gru_id"]?"selected='selected'":""; } ?>><?php echo $this->utilidades->mostrarAcentos($g["gru_nome"]); ?></option>
	<?php }} ?>
</select>
 </div>
</div>
<div class="control-group" id="campest_isn">
<label class="control-label" for="est_isn">Natural Estado</label>
<div class="controls">
  <select id="est_isn" name="est_isn" data-rel="chosen" onchange="desenhaCidade(this.value)">
	<option value="0">Selecione</option>
	<?php if($estados){ foreach($estados as $est){ ?>
	<option value="<?php echo $est["EST_ISN"]; ?>" <?php if($pessoasAt){ echo $pessoasAt["est_isn"]==$est["EST_ISN"]?"selected='selected'":""; } ?>><?php echo $est["EST_NOM"]; ?></option>
	<?php }} ?>
  </select>
</div>
</div>
<div class="control-group" id="camploc_isn">
<label class="control-label" for="loc_isn">Natural Cidade</label>
<div class="controls" id="loc_isn_div">
 <select id="loc_isn" data-rel="chosen" name="loc_isn" >
	<option value="0"><?php  echo $cidades?"Selecione":"Selecione Estado"; ?></option>
	<?php if($cidades){ foreach($cidades as $cid){ ?>
	<option value="<?php echo $cid["LOC_ISN"]; ?>" <?php if($pessoasAt){ echo $pessoasAt["loc_isn"]==$cid["LOC_ISN"]?"selected='selected'":""; } ?>><?php echo $cid["LOC_NOM"]; ?></option>
	<?php }} ?>
</select>
 </div>
</div>

<div class="control-group" id="camppes_cargo">
	<label class="control-label" for="pes_cargo">Cargo</label>
	<div class="controls">
		<input class="input-xlarge focused " id="pes_cargo" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_cargo"]); } ?>" name="pes_cargo" maxlength="255" />
		<span class="help-inline" id="msgpes_cargo"></span>
	</div>
</div>

<div class="control-group" id="camppes_envelope">
<label class="control-label" for="pes_envelope">Envelope</label>
<div class="controls">
<input class="input-xlarge focused " id="pes_envelope" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_envelope"]); } ?>" name="pes_envelope" maxlength="45" />
<span class="help-inline" id="msgpes_envelope"></span>
</div>
</div>
<div class="control-group" id="camppes_matricula">
<label class="control-label" for="pes_matricula">Inscrição</label>
<div class="controls">
<input class="input-xlarge focused " id="pes_matricula" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_matricula"]); } ?>" name="pes_matricula" maxlength="45" />
<span class="help-inline" id="msgpes_matricula"></span>
</div>
</div>
<div class="control-group" id="camppes_nome">
<label class="control-label" for="pes_nome">Nome</label>
<div class="controls">
<input class="input-xlarge focused " id="pes_nome" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_nome"]); } ?>" name="pes_nome" maxlength="80" />
<span class="help-inline" id="msgpes_nome"></span>
</div>
</div>
<div class="control-group" id="camppes_nasc">
<label class="control-label" for="pes_nasc">Nascimento</label>
<div class="controls">
  <input class="input-xlarge dat" id="pes_nasc" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->dataBr($pessoasAt["pes_nasc"]); } ?>" name="pes_nasc">
  <span class="help-inline" id="msgpes_nasc"></span>
</div>
</div>
<div class="control-group" id="camppes_cpf">
<label class="control-label" for="pes_cpf">Cpf</label>
<div class="controls">
<input class="input-xlarge focused cpf" id="pes_cpf" type="text" value="<?php if($pessoasAt){ echo $pessoasAt["pes_cpf"]; } ?>" name="pes_cpf" maxlength="20" />
<span class="help-inline" id="msgpes_cpf"></span>
</div>
</div>
<div class="control-group" id="camppes_rg">
<label class="control-label" for="pes_rg">RG</label>
<div class="controls">
<input class="input-xlarge focused" id="pes_rg" type="text" value="<?php if($pessoasAt){ echo $pessoasAt["pes_rg"]; } ?>" name="pes_rg" maxlength="20" />
<span class="help-inline" id="msgpes_rg"></span>
</div>
</div>
<div class="control-group" id="camppes_mae">
<label class="control-label" for="pes_mae">Mãe</label>
<div class="controls">
<input class="input-xlarge focused " id="pes_mae" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_mae"]); } ?>" name="pes_mae" maxlength="80" />
<span class="help-inline" id="msgpes_mae"></span>
</div>
</div>
<div class="control-group" id="camppes_pai">
<label class="control-label" for="pes_pai">Pai</label>
<div class="controls">
<input class="input-xlarge focused " id="pes_pai" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_pai"]); } ?>" name="pes_pai" maxlength="80" />
<span class="help-inline" id="msgpes_pai"></span>
</div>
</div>

<div class="control-group" id="camppes_email">
	<label class="control-label" for="pes_email">Email</label>
	<div class="controls">
		<input class="input-xlarge focused " id="pes_email" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_email"]); } ?>" name="pes_email" maxlength="255" />
		<span class="help-inline" id="msgpes_email"></span>
	</div>
</div>

<div class="control-group" id="camppes_fone">
	<label class="control-label" for="pes_fone">Fone</label>
	<div class="controls">
		<input class="input-xlarge focused tel" id="pes_fone" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_fone"]); } ?>" name="pes_fone" maxlength="255" />
		<span class="help-inline" id="msgpes_fone"></span>
	</div>
</div>

<div class="control-group" id="camppes_senha_fic">
	<label class="control-label" for="pes_senha_fic">Senha FIC</label>
	<div class="controls">
		<input class="input-xlarge focused" id="pes_senha_fic" type="text" value="<?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_senha_fic"]); } ?>" name="pes_senha_fic" maxlength="255" />
		<span class="help-inline" id="msgpes_senha_fic"></span>
	</div>
</div>

<div class="control-group" id="camppes_nota">
	<label class="control-label" for="pes_nota">Nota</label>
	<div class="controls">
		<input class="input-xlarge focused" id="pes_nota" type="text" value="<?php if($pessoasAt){ echo str_replace(".",",",$pessoasAt["pes_nota"]); } ?>" name="pes_nota" maxlength="9" onkeypress="return validaNumeros(this,event)"/>
		<span class="help-inline" id="msgpes_nota"></span>
	</div>
</div>

</div>

<div class="tab-pane active" id="loca">
<fieldset> <legend> Locais do candidato
<div class="control-group">
	<div class="control-group" id="campest_isn_loc">
	<label class="control-label" for="est_isn_loc">Estado</label>
	<div class="controls">
	  <select id="est_isn_loc" name="est_isn_loc" data-rel="chosen" onchange="desenhaCidadeLocal(this.value)">
		<option value="0">Selecione</option>
		<?php if($estados){ foreach($estados as $est){ ?>
		<option value="<?php echo $est["EST_ISN"]; ?>"><?php echo $est["EST_NOM"]; ?></option>
		<?php }} ?>
	  </select>
	</div>
	</div>
	<div class="control-group" id="camploc_isn_loc">
	<label class="control-label" for="loc_isn_loc">Cidade</label>
	<div class="controls" id="loc_isn_div_loc">
	 <select id="loc_isn_loc" data-rel="chosen" name="loc_isn_loc" >
		<option value="0">Selecione</option>
	 </select>
	 </div>
	</div>
	<div class="control-group" id="campbai_isn_loc">
	<label class="control-label" for="bai_isn_loc">Bairro</label>
	<div class="controls" id="bai_isn_div_loc">
	 <select id="bai_isn_loc" data-rel="chosen" name="bai_isn_loc" >
		<option value="0">Selecione</option>
	</select>
	 </div>
	</div>
	<div class="control-group" >
	<label class="control-label" for="loca_tipo">Tipo</label>
	<div class="controls">
	  <select id="loca_tipo" name="loca_tipo" data-rel="chosen" >
		<option value="1">Residencial</option>
		<option value="2">Trabalho</option>
		<option value="3">Estudo</option>
	  </select>
	</div>
	</div>
	<label class="control-label" for="loca_end">Nome</label>
	<div class="controls">
	  <input class="input-xlarge focused " id="loca_nome" type="text" value="" name="loca_nome" maxlength="80" />
	  (Empresa,Nome da escola etc)
	</div>
	<label class="control-label" for="loca_end">Endereço</label>
	<div class="controls">
	  <input class="input-xlarge focused " id="loca_end" type="text" value="" name="loca_end" maxlength="255" />

	</div>
	<label class="control-label" for="loca_peri">Periodo</label>
	<div class="controls">
	  <input class="input-xlarge" id="loca_peri_ini" type="text" value="" name="loca_peri_ini" placeholder="Ano Inicio" style="width:60px" onkeypress="return validaNumeros2(this,event)" maxlength="4" />
	   <input class="input-xlarge" id="loca_peri_fim" type="text" value="" name="loca_peri_fim" placeholder="Ano Fim" style="width:60px" onkeypress="return validaNumeros2(this,event)" maxlength="4" />
	  <input class="input-xlarge" id="loca_tempo" type="text" value="" name="loca_tempo" placeholder="Tempo" style="width:110px" maxlength="45" />
  
	</div>	
	
	
</div>
 <button type="button" class="btn btn-primary" onclick="addLocaPes()">Adicionar +</button>
</legend></fieldset>
<span style="font-size:11px;color:red"></span>
	<table class="table table-bordered table-striped table-condensed" >
		  <thead>
			  <tr style="background:#696969;color:#FFF8DC">
				   <th width="10%">Tipo</th>
				  <th width="20%">Nome</th>
				  <th width="40%">Endereço</th>
				  <th width="25%">Periodo</th>
				  <th width="5%"></th>
			  </tr>
		  </thead>   
		  <tbody id="addlocapes">
			<?php 
				if($pessoasAt){
					if($pessoasAt["locais"]){
						foreach($pessoasAt["locais"]  as $l){
			?>
				<tr>
					<td class="center"><?php echo $this->utilidades->getTipoLocal($l["loca_tipo"]); ?></td>
					<td class="center"><?php echo $this->utilidades->mostrarAcentos($l["loca_nome"]); ?></td>
					<td class="center"><?php echo $this->utilidades->mostrarAcentos($l["loca_end"].", ".$l["BAI_NOM_EXT"]." ".$l["LOC_NOM"].", ".$l["EST_NOM"]); ?></td>
					<td class="center"><?php echo ($l["loca_ini"]&&$l["loca_ini"]?$l["loca_ini"]." - ".$l["loca_fim"]:"")." ".$l["loca_tempo"]; ?></td>
					<td class="center">
						<i class="icon-trash" style="cursor:pointer" onclick="$(this).parent().parent().remove()" title="Remover"></i>
						<input type="hidden" value="<?php echo $l["est_isn"]."|$".$l["loc_isn"]."|$".$l["bai_isn"]."|$".$this->utilidades->mostrarAcentos($l["loca_nome"])."|$".$this->utilidades->mostrarAcentos($l["loca_end"])."|$".$l["loca_ini"]."|$".$l["loca_fim"]."|$".$l["loca_tipo"]."|$".$l["loca_id"]."|$".$l["loca_tempo"]; ?>" name="addlocapes[]" class="addlocapes"/>
					</td>
				</tr>
			<?php }}} ?>
		  </tbody>
	</table> 
	<!-- fim locais -->
</div>

<div class="tab-pane active" id="cole">
<!--Coletas-->
<fieldset> <legend> Coletas, Pesquisas sobre o candidato  <button type="button" class="btn btn-primary" onclick="addColeta()">Adicionar +</button></legend></fieldset>
<span style="font-size:11px;color:red">*Somente fotos jpg/png/pdf</span>
	<table class="table table-bordered table-striped table-condensed" >
		  <thead>
			  <tr style="background:#696969;color:#FFF8DC">
				  <th width="30%">Arquivo</th>
				  <th width="65%">Nome</th>
				  <th width="5%"></th>
			  </tr>
		  </thead>   
    <tbody id="addcoletas">
		<?php 
			if($pessoasAt){ 
				if($pessoasAt["coletas"]){
					$pos = 1;
					foreach($pessoasAt["coletas"]  as $c){
		?>
			<tr>
				<td class="center">
				<?php if(preg_match("/jpg|png|JPG|JPEG|PNG/i", $c["col_img"])){ ?>
					<img src="<?php echo $local.$c["col_img"]; ?>" title="<?php echo $this->utilidades->mostrarAcentos($c["col_nome"]); ?>" width="120" />
				<?php }else if(preg_match("/pdf|PDF/i", $c["col_img"])){ ?>
					<img src="<?php echo $local."assets/images/pdf.png"; ?>" title="<?php echo $this->utilidades->mostrarAcentos($c["col_nome"]); ?>" width="120" />
				<?php } ?>
				<?php if(!$c["cdf_id"]){ ?>
				<input class="input-file uniform_on" name="coleta_foto_<?php echo $pos; ?>" type="file" />
				<?php }else { echo '<span style="color:red;font-size:11px">*Enviado pelo candidato.</span>'; } ?>
				<a href="<?php echo $local; ?>index.php/Admin/baixarColeta/<?php echo $c["col_id"]; ?>" title="ARQUIVO">BAIXAR</a>
				</td>
				<td class="center">
					<input class="input-xlarge focused " type="text" value="<?php echo $this->utilidades->mostrarAcentos($c["col_nome"]); ?>" name="coleta_nome[<?php echo $pos; ?>]" maxlength="255" placeholder="Nome" <?php if($c["cdf_id"]){ echo 'readonly'; }?>/>
				</td>
				<td class="center">
					<?php if(!$c["cdf_id"]){ ?>
					<i class="icon-trash" style="cursor:pointer" onclick="removeColeta(<?php echo $pos; ?>,$(this).parent().parent());" title="Remover"></i>
					<?php } ?>
					<input type="hidden" value="<?php echo $c["col_id"]; ?>" name="coleta_id[<?php echo $pos; ?>]" class="addcoletas"/>
				</td>
			</tr>
		<?php $pos+=1;}}} ?>
    </tbody>
</table>
<!-- fim coletas -->
</div>

<div class="tab-pane active" id="rela">
<!--Relatorio-->
<div class="control-group" id="camppes_rela">
  <label class="control-label" for="pes_rela">Relatório</label>
  <div class="controls">
	<textarea id="pes_rela" rows="3" name="pes_rela" style="width:650px;height:400px" class="cleditor"><?php if($pessoasAt){ echo $this->utilidades->mostrarAcentos($pessoasAt["pes_rela"]); } ?></textarea>
	<span class="help-inline" id="msgpes_rela"></span>
  </div>
</div>
<!-- fim do relatorio -->
</div>

</div>
<div class="form-actions" id="buttonSave">
<?php 
	$mostraButton = true;
	if($pessoasAt){
		if($pessoasAt["usu_id_ocupa"]!=$usuario["usu_id"]){
			$mostraButton = false;
			echo '<span style="color:red;font-size:18px">O usuario '.$this->utilidades->mostrarAcentos($pessoasAt["usu_nome"]).' está analisando o candidato!</span>';
		}
	}
	if($mostraButton){
?>
	<button type="button" class="btn btn-primary" onclick="cadpessoas()" >Salvar</button>
<?php }  ?>
<button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/Admin/pessoas/<?php echo urlencode($pes_nome); ?>/<?php echo urlencode($pes_mae); ?>/<?php echo urlencode($pes_pai); ?>/<?php echo $con_id; ?>/<?php echo $pes_rela_final; ?>/<?php echo $pes_fic; ?>/<?php echo $pagina; ?>/<?php echo $pes_antecedentes; ?>/<?php echo urlencode($buscaStr); ?><?php echo $pessoasAt?"/#candidato".$pessoasAt["pes_id"]:""; ?>'; ">Cancel</button>
</div>
</fieldset>
</form>
</div>
</div><!--/span-->
</div><!--/row-->
