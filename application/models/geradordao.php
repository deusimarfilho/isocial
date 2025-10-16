<?php
class geradordao extends CI_Model{
	private $lista;
	
	function __construct() { 
		parent::__construct();
	}
	
	function getCampos($tabela){
		$sql = "describe ".$tabela;
		$res = $this->db->query($sql);
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){ 
					$cli[] = array('Field'=>$array->Field, 'Type'=>$array->Type, 'Null'=>$array->Null, 'Key'=>$array->Key,'Extra'=>$array->Extra);
			   } 
		  }
		  return $cli;
	}
	
	function criaController($campos,$tabela,$num,$banco){
		//cria o controle da listagem
		$control = 'function '.$tabela.'(){<br />';
		$control.= '&nbsp;$this->load->model("'.$tabela.'dao");<br />';
		$control.= '&nbsp;$this->data["'.$tabela.'"] = $this->'.$tabela.'dao->get'.ucfirst($tabela).'();<br />';
		//se existe relacionamento com outras tabelas pega os dados pelo nome do campo
		if($campos){
			foreach($campos as $c){
				if(preg_match("/int/",$c["Type"])){
					$foreig = $this->getForeign($banco,$c["Field"],$tabela);
					if($foreig){
						$control.= '&nbsp;$this->load->model("'.$foreig.'dao");<br />';
						$control.= '&nbsp;$this->data["'.$foreig.'"] = $this->'.$foreig.'dao->get'.ucfirst($foreig).'();<br />';
					}
				}
			}
		}
		//fim do relacionamento
		$control.= '&nbsp;$this->data["msnucli"] = "men_'.$num.'";<br />';
		$control.= '&nbsp;$this->load->view("'.$tabela.'/lista",$this->data);<br />';
		$control.= '}<br /><br />';
		$control.= 'function '.$tabela.'Form(){<br />';
		$control.= '&nbsp;$this->load->model("'.$tabela.'dao");<br />';
		//cria o controle do formulario
		$control.= '&nbsp;$this->data["'.$tabela.'At"] = "";<br />';
		$control.= '&nbsp;if($this->uri->segment("3") && is_numeric($this->uri->segment("3"))){<br />';
		$control.= '&nbsp;&nbsp;$this->data["'.$tabela.'At"] = $this->'.$tabela.'dao->get'.ucfirst(substr($tabela,0,3)).'($this->uri->segment("3"));<br />';
		$control.= '&nbsp;}<br />';
		//se existe relacionamento com outras tabelas pega os dados pelo nome do campo
		if($campos){
			foreach($campos as $c){
				if(preg_match("/int/",$c["Type"])){
					$foreig = $this->getForeign($banco,$c["Field"],$tabela);
					if($foreig){
						$control.= '&nbsp;$this->load->model("'.$foreig.'dao");<br />';
						$control.= '&nbsp;$this->data["'.$foreig.'"] = $this->'.$foreig.'dao->get'.ucfirst($foreig).'();<br />';
					}
				}
			}
		}
		//fim do relacionamento
		$control.= '&nbsp;$this->data["msnucli"] = "men_'.$num.'";<br />';
		$control.= '&nbsp;$this->load->view("'.$tabela.'/formulario",$this->data);<br />';
		$control.= '}<br /><br />';
		//cria o controle do cadastro
		$control.= 'function '.$tabela.'Cad(){<br />';
		$control.= '&nbsp;$this->load->model("'.$tabela.'dao");<br />';
		$control.= '&nbsp;if($this->input->post("'.$campos[0]["Field"].'",TRUE) > 0){<br />';
		
		$control.= '&nbsp;&nbsp;$'.$tabela.'At = $this->'.$tabela.'dao->get'.ucfirst(substr($tabela,0,3)).'($this->input->post("'.$campos[0]["Field"].'",TRUE));<br />';
		$control.= '&nbsp;&nbsp;if($'.$tabela.'At){<br />';
		$control.= '&nbsp;&nbsp;&nbsp;$this->'.$tabela.'dao->editar(';
		if($campos){
			for($i=0;$i<count($campos);$i++){
				if(preg_match("/varchar|blob|text/",$campos[$i]["Type"])){
					$control.= '$this->utilidades->ajustaAcentos($this->input->post("'.$campos[$i]["Field"].'",TRUE))';
				}else if(preg_match("/decimal/",$campos[$i]["Type"])){
					$control.= 'str_replace(",",".",str_replace(".","",$this->input->post("'.$campos[$i]["Field"].'",TRUE)))';
				}else if(preg_match("/date|datetime/",$campos[$i]["Type"])){
					$control.= '$this->utilidades->dataAm($this->input->post("'.$campos[$i]["Field"].'",TRUE))';
				}else {
					$control.= '$this->input->post("'.$campos[$i]["Field"].'",TRUE)';
				}
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		$control.= ');<br />';
		$control.= '&nbsp;&nbsp;$msg = "Dados alterados com sucesso!";<br />';
		$control.= '&nbsp;&nbsp;}<br />';		
		$control.= '&nbsp;}else {<br />';
		
		$control.= '&nbsp;&nbsp;&nbsp;$ret = $this->'.$tabela.'dao->salvar(';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				if(preg_match("/varchar|blob|text/",$campos[$i]["Type"])){
					$control.= '$this->utilidades->ajustaAcentos($this->input->post("'.$campos[$i]["Field"].'",TRUE))';
				}else if(preg_match("/decimal/",$campos[$i]["Type"])){
					$control.= 'str_replace(",",".",str_replace(".","",$this->input->post("'.$campos[$i]["Field"].'",TRUE)))';
				}else if(preg_match("/date|datetime/",$campos[$i]["Type"])){
					$control.= '$this->utilidades->dataAm($this->input->post("'.$campos[$i]["Field"].'",TRUE))';
				}else {
					$control.= '$this->input->post("'.$campos[$i]["Field"].'",TRUE)';
				}
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		$control.= ');<br />';
		$control.= '&nbsp;&nbsp;if($ret){<br />';
		$control.= '&nbsp;&nbsp;$msg = "Dados cadastrados com sucesso!";<br />';
		$control.= '&nbsp;&nbsp;}else {<br />';
		$control.= '&nbsp;&nbsp;$msg = "Erro ao cadastrar dados!";<br />';
		$control.= '&nbsp;&nbsp;}<br />';
		$control.= '&nbsp;}<br />';
		$control.= '&nbsp;&nbsp;print("<script type=\'text/javascript\'>alert(\'".$msg."\');window.location = \'".$this->data["local"]."index.php/Admin/'.$tabela.'\';</script>");<br />';
		$control.= '&nbsp;&nbsp;redirect($this->data["local"]."index.php/Admin/'.$tabela.'",\'refresh\');<br />';
		$control.= '&nbsp;&nbsp;die;<br />';
		$control.= '}<br /><br />';
		//controle para deletar
		$control.= 'function delete'.ucfirst($tabela).'($id){<br />';
		$control.= '&nbsp;$this->load->model("'.$tabela.'dao");<br />';
		$control.= '&nbsp;&nbsp;$this->'.$tabela.'dao->delete($id);<br />';
		$control.= '&nbsp;&nbsp;print("<script type=\'text/javascript\'>alert(\'Registro deletado com sucesso!\');window.location = \'".$this->data["local"]."index.php/Admin/'.$tabela.'\';</script>");<br />';
		$control.= '&nbsp;&nbsp;redirect($this->data["local"]."index.php/Admin/'.$tabela.'",\'refresh\');<br />';
		$control.= '&nbsp;&nbsp;die;<br />';
		$control.= '}<br />';
		
		return $control;
	}
	
	function getForeign($banco,$campo,$tabela){
		$sql = "SELECT TABLE_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '{$banco}' AND COLUMN_NAME = '{$campo}'
AND TABLE_NAME <> '{$tabela}' AND LOCATE('{$tabela}',TABLE_NAME)<1 AND LOCATE('_',TABLE_NAME)<1 AND TABLE_NAME like '".substr($campo,0,3)."%'";
		$res = $this->db->query($sql);
		$cli="";
		if($res->num_rows()>0){
		   foreach($res->result() as $array){ 				
				$cli = $array->TABLE_NAME;
		   } 
		}
	  return $cli;
	}
	
	function criaModel($campos,$tabela,$num,$banco){
		//cria o controle da listagem
		$control = 'class '.$tabela.'dao extends CI_Model{<br /><br />';
		$control.= '&nbsp;function __construct() { <br />';
		$control.= '&nbsp;&nbsp;parent::__construct();<br />';
		$control.= '&nbsp;}<br /><br />';
		
		$control.= '&nbsp;function get'.ucfirst($tabela).'(){<br />';
		$prot = true;
		$foreig = "";		
		$sql1 = 'select '.substr($tabela,0,3).'.*';
		$sql2 = ' from '.$tabela.' '.substr($tabela,0,3);
		//se existe relacionamento com outras tabelas pega os dados pelo nome do campo
		if($campos){
			foreach($campos as $c){
				if(preg_match("/int/",$c["Type"])){
					$foreig = $this->getForeign($banco,$c["Field"],$tabela);
					if($foreig){
						$prot = false;
						$camposforeig = $this->getCampos($foreig);
						foreach($camposforeig as $cf){
							if(preg_match("/_nome/",$cf["Field"])){
								$sql1.= ','.substr($foreig,0,3).'.'.$cf["Field"];
								if($c["Key"]=="MUL"){
									$sql2.= ' inner join  '.$foreig.' '.substr($foreig,0,3).' on '.substr($tabela,0,3).'.'.$c["Field"].' = '.substr($foreig,0,3).'.'.$c["Field"].' ';
								}else {
									$sql2.= ' left join  '.$foreig.' '.substr($foreig,0,3).' on '.substr($tabela,0,3).'.'.$c["Field"].' = '.substr($foreig,0,3).'.'.$c["Field"].' ';
								}
							}
						}
					}
				}
			}
		}
		//fim do relacionamento
		if($prot){
			$control.= '&nbsp;&nbsp;$sql = "SELECT * FROM '.$tabela.' ";<br />';
		}else {
			$control.= '&nbsp;&nbsp;$sql = "'.$sql1.' '.$sql2.'";<br />';
		}
		$control.= '&nbsp;&nbsp;$res = $this->db->query($sql);<br />';
		$control.= '&nbsp;&nbsp;$cli="";<br />';
		$control.= '&nbsp;&nbsp;if($res->num_rows()>0){<br />';
		$control.= '&nbsp;&nbsp;&nbsp;foreach($res->result() as $array){<br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;$cli[] = array(';
		if($campos){
			for($i=0;$i<count($campos);$i++){
				$control.= '"'.$campos[$i]["Field"].'"=>$array->'.$campos[$i]["Field"];
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		for($i=0;$i<count($campos);$i++){
			//inicio foreig
			if(preg_match("/int/",$campos[$i]["Type"])){
				$foreig = $this->getForeign($banco,$campos[$i]["Field"],$tabela);
				if($foreig){
					$camposforeig = $this->getCampos($foreig);
					foreach($camposforeig as $cf){
						if(preg_match("/_nome/",$cf["Field"])){
							$control.= ',"'.$cf["Field"].'"=>$array->'.$cf["Field"];
						}
					}
				}
			}
			//fim foreig
		}
		$control.= ');<br />';
		
		$control.= '&nbsp;&nbsp;&nbsp;} <br />';
		$control.= '&nbsp;&nbsp;}<br />';
		$control.= '&nbsp;&nbsp;return $cli;<br />';
		$control.= '&nbsp;}<br /><br />';
		
		$control.= '&nbsp;function get'.ucfirst(substr($tabela,0,3)).'($'.$campos[0]["Field"].'){<br />';
		$control.= '&nbsp;&nbsp;$sql = "SELECT * FROM '.$tabela.' WHERE '.$campos[0]["Field"].' = ?";<br />';
		$control.= '&nbsp;&nbsp;$res = $this->db->query($sql,array($'.$campos[0]["Field"].'));<br />';
		$control.= '&nbsp;&nbsp;$cli="";<br />';
		$control.= '&nbsp;&nbsp;if($res->num_rows()>0){<br />';
		$control.= '&nbsp;&nbsp;&nbsp;foreach($res->result() as $array){ <br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;$cli = array(';
		if($campos){
			for($i=0;$i<count($campos);$i++){
				$control.= '"'.$campos[$i]["Field"].'"=>$array->'.$campos[$i]["Field"];
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		$control.= ');<br />';
		$control.= '&nbsp;&nbsp;&nbsp;} <br />';
		$control.= '&nbsp;&nbsp;}<br />';
		$control.= '&nbsp;&nbsp;return $cli;<br />';
		$control.= '&nbsp;}<br /><br />';
		
		$control.= '&nbsp;function editar(';
		if($campos){
			for($i=0;$i<count($campos);$i++){
				$control.= '$'.$campos[$i]["Field"];
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		$control.= '){<br />';
		$control.= '&nbsp;&nbsp;$sql = "UPDATE '.$tabela.' SET ';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				$control.= $campos[$i]["Field"].' = ?';
				if($i<(count($campos)-1)){
					$control.= ',';
				}				
			}
		}
		$control.= ' WHERE '.$campos[0]["Field"].' = ?";<br />';
		$control.= '&nbsp;&nbsp;$this->db->query($sql,array(';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				$control.= '$'.$campos[$i]["Field"].',';				
			}
		}
		$control.= '$'.$campos[0]["Field"].'));<br />';
		$control.= '&nbsp;&nbsp;return true;<br />';
	    $control.= '&nbsp;}<br /><br />';
		
		$control.= '&nbsp;function salvar(';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				$control.= '$'.$campos[$i]["Field"];
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		$control.= '){<br />';
		$control.= '&nbsp;&nbsp;$sql = "INSERT INTO '.$tabela.' (';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				$control.= $campos[$i]["Field"];
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		$control.= ') VALUES (';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				$control.= '?';
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		$control.= ') ";<br />';
		$control.= '&nbsp;&nbsp;$this->db->query($sql,array(';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				$control.= '$'.$campos[$i]["Field"];
				if($i<(count($campos)-1)){
					$control.= ',';
				}
			}
		}
		$control.= '));<br />';
		$control.= '&nbsp;&nbsp;if($this->db->affected_rows()>0){<br />';
		$control.= '&nbsp;&nbsp;&nbsp;return true;<br />';
		$control.= '&nbsp;&nbsp;}else {<br />';
		$control.= '&nbsp;&nbsp;&nbsp;return false;<br />';
		$control.= '&nbsp;&nbsp;}<br />';
	    $control.= '&nbsp;}<br /><br />';
		
		$control.= '&nbsp;function delete($'.$campos[0]["Field"].'){<br />';
		$control.= '&nbsp;&nbsp;$sql = "DELETE FROM '.$tabela.' WHERE '.$campos[0]["Field"].' = ? ";<br />';
		$control.= '&nbsp;&nbsp;$this->db->query($sql,array($'.$campos[0]["Field"].'));<br />';
		$control.= '&nbsp;&nbsp;return true;<br />';
	    $control.= '&nbsp;}<br />';
		
		$control.= '}<br /><br />';
		
		return $control;
	}
	
	function criaViewLista($campos,$tabela,$num,$banco){
		$control = '';
		$control.= '<div class="row-fluid sortable"><br /><br />';	
		$control.= '&nbsp;&nbsp;<div class="box span12"><br /><br />';
		$control.= '&nbsp;&nbsp;&nbsp;<div class="box-header well" data-original-title><br /><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;<h2><i class="icon-user"></i> '.$tabela.' </h2><br /><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;<div class="box-icon"><br /><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<!--<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>--><br /><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a><br /><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a><br /><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;</div><br /><br />';
		$control.= '&nbsp;&nbsp;&nbsp;</div><br /><br />';
		
		$control.= '&nbsp;&nbsp;<div class="box-content"><br />';
		$control.= '&nbsp;&nbsp;&nbsp;<table class="table table-striped table-bordered bootstrap-datatable datatable"><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;<thead><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<tr><br />';
		if($campos){
			foreach($campos as $c){
				if(preg_match("/int/",$c["Type"]) && $c["Field"]!=$campos[0]["Field"]){
					$foreig = $this->getForeign($banco,$c["Field"],$tabela);
					if($foreig){
						$camposforeig = $this->getCampos($foreig);
						foreach($camposforeig as $cf){
							if(preg_match("/_nome/",$cf["Field"])){
								$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<th>'.$cf["Field"].'</th><br />';
							}
						}
					}else {
						$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<th>'.$c["Field"].'</th><br />';
					}
				}else {
					$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<th>'.$c["Field"].'</th><br />';
				}
			}
		}
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<th>A&ccedil;&otilde;es</th><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</tr><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</thead><br />';   
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<tbody><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php if($'.$tabela.'){ foreach($'.$tabela.' as $at){ ?><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<tr style="font-size:11px"><br />';
		if($campos){
			foreach($campos as $c){
				if(preg_match("/datetime/",$c["Type"])){
					$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<td class="center"><?php echo $this->utilidades->dataBr($at["'.$c["Field"].'"],1); ?></td><br />';
				}else if(preg_match("/date/",$c["Type"])){
					$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<td class="center"><?php echo $this->utilidades->dataBr($at["'.$c["Field"].'"]); ?></td><br />';
				}else if(preg_match("/decimal/",$c["Type"])){
					$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<td class="center"><?php echo $this->utilidades->formataMoeda($at["'.$c["Field"].'"]); ?></td><br />';
				}else if(preg_match("/int/",$c["Type"]) && $c["Field"]!=$campos[0]["Field"]){
					$foreig = $this->getForeign($banco,$c["Field"],$tabela);
					if($foreig){
						$camposforeig = $this->getCampos($foreig);
						foreach($camposforeig as $cf){
							if(preg_match("/_nome/",$cf["Field"])){
								$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["'.$cf["Field"].'"]); ?></td><br />';
							}
						}
					}else {
						$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["'.$c["Field"].'"]); ?></td><br />';
					}
				}else {
					
					$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<td class="center"><?php echo $this->utilidades->mostrarAcentos($at["'.$c["Field"].'"]); ?></td><br />';
				}
			}
		}
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<td class="center"><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a class="btn btn-info" href="<?php echo $local; ?>index.php/Admin/'.$tabela.'Form/<?php echo $at["'.$campos[0]["Field"].'"]?>"><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="icon-edit icon-white"></i><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Editar<br />';                                           
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a class="btn btn-danger" href="#" onclick="delete'.ucfirst($tabela).'(<?php echo $at["'.$campos[0]["Field"].'"]?>)"><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="icon-trash icon-white"></i><br />'; 
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Deletar<br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</tr><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php }} ?><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</tbody><br />';
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</table>  <br />';          
		$control.= '&nbsp;&nbsp;&nbsp;&nbsp;</div><br />';
		$control.= '&nbsp;&nbsp;</div><!--/span--><br /></div><!--/row-->';
		return $control;
	}
	
	function criaViewFormulario($campos,$tabela,$num,$banco){
		$control = '';
		$control.= '<div class="row-fluid sortable"><br />';
		$control.= '<div class="box span12"><br />';
		$control.= '<div class="box-header well" data-original-title><br />';
		$control.= '<h2><i class="icon-edit"></i> Formul&aacute;rio '.$tabela.'</h2><br />';
		$control.= '<div class="box-icon"><br />';
		$control.= '<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a><br />';
		$control.= '<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a><br />';
		$control.= '</div><br />';
	    $control.= '</div><br />';			
		$control.= '<div class="box-content"><br />';
		$control.= '<form class="form-horizontal" name="form'.$tabela.'" id="form'.$tabela.'" action="<?php echo $local; ?>index.php/Admin/'.$tabela.'Cad" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;"><br />';
		$control.= '<input type="hidden" name="'.$campos[0]["Field"].'" id="'.$campos[0]["Field"].'" value="<?php echo $'.$tabela.'At?$'.$tabela.'At["'.$campos[0]["Field"].'"]:0; ?>" /><br />';
		$control.= '<fieldset><br />';
		$control.= '<ul class="nav nav-tabs" id="myTab"><br />';
		$control.= '<li><a href="#dad">Dados</a></li><br />';
		$control.= '</ul><br />';
		$control.= '<?php if($'.$tabela.'At){ ?><br />';
		$control.= '<legend>'.$tabela.' <?php echo $'.$tabela.'At["'.$campos[0]["Field"].'"]; ?></legend><br />';
		$control.= '<?php } ?><br />';
		$control.= '<div id="myTabContent" class="tab-content"><br />';
		$control.= '<div class="tab-pane active" id="dad"><br />';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				
				$control.= '<div class="control-group" id="camp'.$campos[$i]["Field"].'"><br />';
				$control.= '<label class="control-label" for="'.$campos[$i]["Field"].'">'.$campos[$i]["Field"].'</label><br />';
				$control.= '<div class="controls"><br />';
				$mascara = "";
				$class = "";
				//seleciona o elemento html para o campo
				if(preg_match("/varchar|var/",$campos[$i]["Type"])){
					$tamanho = explode("(",$campos[$i]["Type"]);
					$tamanho = str_replace(")","",$tamanho[1]);
					//coloca as mascaras
					if(preg_match("/_fone/",$campos[$i]["Field"])){
						$mascara = 'onkeypress="FormataFonImei(\''.$campos[$i]["Field"].'\',12,this,\'form'.$tabela.'\')"';
					}else if(preg_match("/_cpf/",$campos[$i]["Field"])){
						$class = "cpf";						
					}
					$control.= '<input class="input-xlarge focused '.$class.'" id="'.$campos[$i]["Field"].'" type="text" value="<?php if($'.$tabela.'At){ echo $this->utilidades->mostrarAcentos($'.$tabela.'At["'.$campos[$i]["Field"].'"]); } ?>" name="'.$campos[$i]["Field"].'" maxlength="'.$tamanho.'" '.$mascara.'/><br />';
				}else if(preg_match("/text/",$campos[$i]["Type"])){
					if(preg_match("/_senha/",$campos[$i]["Field"])){
						$control.= '<input class="input-xlarge focused '.$class.'" id="'.$campos[$i]["Field"].'" type="password" value="<?php if($'.$tabela.'At){ echo $'.$tabela.'At["'.$campos[$i]["Field"].'"]; } ?>" name="'.$campos[$i]["Field"].'" '.$mascara.'/><br />';
					}else {
						$control.= '<textarea id="'.$campos[$i]["Field"].'" rows="3" name="'.$campos[$i]["Field"].'" style="width:350px;height:50px" '.$mascara.'><?php if($'.$tabela.'At){ echo $this->utilidades->mostrarAcentos($'.$tabela.'At["'.$campos[$i]["Field"].'"]); } ?><textarea><br />';
					}
				}else if(preg_match("/datetime|date/",$campos[$i]["Type"])){
					$class = "datepicker dtt";
					$control.= '<input class="input-xlarge focused '.$class.'" id="'.$campos[$i]["Field"].'" type="text" value="<?php if($'.$tabela.'At){ echo $this->utilidades->dataBr($'.$tabela.'At["'.$campos[$i]["Field"].'"]); } ?>" name="'.$campos[$i]["Field"].'" '.$mascara.'/><br />';
				}else if(preg_match("/tinyint/",$campos[$i]["Type"])){
					$control.= '<select id="'.$campos[$i]["Field"].'" data-rel="chosen" name="'.$campos[$i]["Field"].'"><br />';
					for($x=0;$x<5;$x++){
						$control.= '<option value="'.$x.'" <?php if($'.$tabela.'At){ if($'.$tabela.'At["'.$campos[$i]["Field"].'"] == '.$x.'){ echo "selected=\'selected\'"; }} ?> >valor '.$x.'</option><br />';
					}
					$control.= '</select><br />';
				}else if(preg_match("/decimal/",$campos[$i]["Type"])){
					//$mascara = 'onkeypress="return validaNumeros(this, event);"';
					$class.= 'valores';
					$control.= '<input class="input-xlarge focused '.$class.'" id="'.$campos[$i]["Field"].'" type="text" value="<?php if($'.$tabela.'At){ echo $utilidades->formataMoeda($'.$tabela.'At["'.$campos[$i]["Field"].'"]); } ?>" name="'.$campos[$i]["Field"].'" '.$mascara.' maxlength="10"/><br />';
				
				}else if(preg_match("/int/",$campos[$i]["Type"])){
					$foreig = $this->getForeign($banco,$campos[$i]["Field"],$tabela);
					if($foreig){
						$camposforeig = $this->getCampos($foreig);
						$nomeCampForeig = "";
						foreach($camposforeig as $cf){
							if(preg_match("/_nome/",$cf["Field"])){
								$nomeCampForeig = $cf["Field"];
							}
						}
						$control.= '<select id="'.$campos[$i]["Field"].'" data-rel="chosen" name="'.$campos[$i]["Field"].'"><br />';
						$control.= '<?php if($'.$foreig.'){ foreach($'.$foreig.' as $'.substr($foreig,0,3).'){ ?><br />';
						$control.= '<option value="<?php echo $'.substr($foreig,0,3).'["'.$campos[$i]["Field"].'"]; ?>" <?php if($'.$tabela.'At){ if($'.$tabela.'At["'.$campos[$i]["Field"].'"] == $'.substr($foreig,0,3).'["'.$campos[$i]["Field"].'"]){ echo "selected=\'selected\'"; }} ?> ><?php echo $this->utilidades->mostrarAcentos($'.substr($foreig,0,3).'["'.$nomeCampForeig.'"]); ?></option><br />';
						$control.= '<?php }} ?><br />';
						$control.= '</select><br />';
					}else {
						$control.= '<input class="input-xlarge focused '.$class.'" id="'.$campos[$i]["Field"].'" type="text" value="<?php if($'.$tabela.'At){ echo $'.$tabela.'At["'.$campos[$i]["Field"].'"]; } ?>" name="'.$campos[$i]["Field"].'" '.$mascara.' /><br />';
					
					}
				}else {
					$control.= '<input class="input-xlarge focused '.$class.'" id="'.$campos[$i]["Field"].'" type="text" value="<?php if($'.$tabela.'At){ echo $this->utilidades->mostrarAcentos($'.$tabela.'At["'.$campos[$i]["Field"].'"]); } ?>" name="'.$campos[$i]["Field"].'" '.$mascara.' /><br />';
				
				}
				//fim da seleção
				$control.= '<span class="help-inline" id="msg'.$campos[$i]["Field"].'"></span><br />';
				$control.= '</div><br />';
				$control.= '</div><br />';
				
			}
		}
		//fim tab dad
		$control.= '</div><br />';
		//fim tab content
		$control.= '</div><br />';			  
		$control.= '<div class="form-actions"><br />';
		$control.= '<button type="button" class="btn btn-primary" onclick="cad'.$tabela.'()">Salvar</button><br />';
		$control.= '<button type="reset" class="btn" onclick="window.location = \'<?php echo $local; ?>index.php/Admin/'.$tabela.'\'; ">Cancel</button><br />';
		$control.= '</div><br />';
		$control.= '</fieldset><br />';
		$control.= '</form><br />';
		$control.= '</div><br />';
		$control.= '</div><!--/span--><br />';
		$control.= '</div><!--/row--><br />';
		return $control;
	}
	
	function criaJs($campos,$tabela,$num,$banco){
		$control = '';
		$control.= 'function delete'.ucfirst($tabela).'(id){<br />';
		$control.= 'if(confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")){<br />';
		$control.= 'window.location = localGer+"index.php/Admin/delete'.ucfirst($tabela).'/"+id;<br />';
		$control.= '}<br />';
		$control.= '}<br /><br />';
		
		$control.= 'function cad'.$tabela.'(){<br />';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				$control.= '$("#camp'.$campos[$i]["Field"].'").attr("class","control-group");<br />';
			}
		}		
		$control.= '$(".help-inline").html("");<br />';
		if($campos){
			for($i=1;$i<count($campos);$i++){
				if(preg_match("/int/",$campos[$i]["Type"])){
					$control.= 'if($("#'.$campos[$i]["Field"].'").val()<1){<br />';
				}else if(!preg_match("/tinyint/",$campos[$i]["Type"])){
					$control.= 'if(!$("#'.$campos[$i]["Field"].'").val()){<br />';
				}
				$control.= '$("#msg'.$campos[$i]["Field"].'").html("Campo obrigatório!");<br />';
				$control.= '$("#camp'.$campos[$i]["Field"].'").attr("class","control-group error");<br />';
				$control.= 'alert("Campo '.$campos[$i]["Field"].' obrigatório!");<br />';
				$control.= '$("#'.$campos[$i]["Field"].'").focus();<br />';
				$control.= 'return false;<br />';
				$control.= '}else ';
				
				if(preg_match("/_email/",$campos[$i]["Field"])){
					$control.= 'if(!validaEmailBO($("#'.$campos[$i]["Field"].'"))){<br />';
					$control.= '$("#msg'.$campos[$i]["Field"].'").html("Email invalido!");<br />';
					$control.= '$("#camp'.$campos[$i]["Field"].'").attr("class","control-group error");<br />';
					$control.= 'alert("Campo '.$campos[$i]["Field"].' inválido!");<br />';
					$control.= '$("#'.$campos[$i]["Field"].'").focus();<br />';
					$control.= 'return false;<br />';
					$control.= '}else ';
				}
			}
		}
		$control.= '{<br />';
		$control.= 'document.form'.$tabela.'.submit();<br />';
		$control.= '}<br />';		
	    $control.= '}<br />';
		
		return $control;
	}
	
	function getTabelas($banco){
		//pega todos os campos por tabela
		$sql = "SELECT * FROM information_schema.tables WHERE table_schema = ?";
		$res = $this->db->query($sql,array($banco));
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){ 
					$colunas = $this->getColunas($array->TABLE_NAME);
					$cli[] = array('tabela'=>$array->TABLE_NAME,'colunas'=>$colunas);
			   } 
		  }
		  return $cli;
	}
	
	function getColunas($tabela){
		//pega todos os campos por tabela
		$sql = "SHOW COLUMNS FROM {$tabela}";
		$res = $this->db->query($sql);
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){ 					
					$cli[] = array('campo'=>$array->Field,'tipo'=>$array->Type,'nulo'=>$array->Null,'chave'=>$array->Key,'padrao'=>$array->Default);
			   } 
		  }
		  return $cli;
	}
	
	function executaSql($sql){
		$res = $this->db->query($sql);
	}
	
}
?>