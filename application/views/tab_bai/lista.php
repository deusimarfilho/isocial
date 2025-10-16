<div>
	<ul class="breadcrumb">
		<form class="form-horizontal" name="formUsuario" id="formUsuario" action="#" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
		<li>
			<select name="EST_ISN" id="EST_ISN" style="width:170px" onchange="desenhaCidLocais(this.value)" data-rel="chosen">
				<option value="0" <?php $EST_ISN?"":"selected='selected'"; ?>>ESTADO</option>
				<?php if($tab_est){ foreach($tab_est as $e){ ?>
				<option value="<?php echo $e["EST_ISN"]; ?>" <?php echo $EST_ISN==$e["EST_ISN"]?"selected='selected'":""; ?>><?php echo $e["EST_NOM"]; ?></option>
				<?php }} ?>
			</select>
		</li>
		<li id="loc_isn_div">
			<select name="LOC_ISN" id="LOC_ISN" style="width:170px" data-rel="chosen">
				<option value="0" <?php $LOC_ISN?"":"selected='selected'"; ?>>CIDADE</option>
				<?php if($tab_loc){ foreach($tab_loc as $l){ ?>
				<option value="<?php echo $l["LOC_ISN"]; ?>" <?php echo $LOC_ISN==$l["LOC_ISN"]?"selected='selected'":""; ?>><?php echo $l["LOC_NOM"]; ?></option>
				<?php }} ?>
			</select>
		</li>
		<li>
			<button type="button" class="btn btn-primary" onclick="window.location = localGer+'index.php/Admin/tab_bai/'+$('#EST_ISN').val()+'/'+$('#LOC_ISN').val();">BUSCAR</button>
		</li>
		</form>
	</ul>
</div>
<div class="row-fluid sortable">

		<div class="box span12">

			<div class="box-header well" data-original-title>

				<h2><i class="icon-user"></i> Bairros </h2>

				<div class="box-icon">

					<!--<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>-->

					<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>

					<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>

				</div>

			</div>

		<div class="box-content">
			<table class="table table-striped table-bordered bootstrap-datatable datatable">
				<thead>
					<tr>
						<th>ID</th>
						<th>ABREV.</th>
						<th>NOME</th>
						<th>A&ccedil;&otilde;es</th>
					</tr>
					</thead>
					<tbody>
					<?php if($tab_bai){ foreach($tab_bai as $at){ ?>
						<tr style="font-size:11px">
							<td class="center"><?php echo $at["BAI_ISN"]; ?></td>
							<td class="center"><?php echo $at["BAI_NOM_ABR"]; ?></td>
							<td class="center"><?php echo $at["BAI_NOM_EXT"]; ?></td>
							<td class="center">
							<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/tab_baiForm/<?php echo $at["BAI_ISN"]?>">
							<i class="icon-edit icon-white"></i>
							Editar
							</a>
							<a class="btn btn-danger" href="#" onclick="deleteTab_bai(<?php echo $at["BAI_ISN"]?>)">
							<i class="icon-trash icon-white"></i>
							Deletar
							</a>
							</td>
						</tr>
						<?php }} ?>
						</tbody>
					</table>  
				</div>
				<ul class="breadcrumb">
					<li>
						<button type="button" onclick="location.href='<?php echo $local; ?>index.php/Admin/tab_baiForm'" class="btn btn-primary" >Novo Bairro</button>						
					</li>
				</ul>
		</div><!--/span-->
</div><!--/row-->