<?php 
class perguntasdao extends CI_Model{

	function __construct() { 
		parent::__construct();
	}

	function getPerguntas($usu_subnivel=-1){
		$sql = "select per.*,con.con_nome  from perguntas per 
				inner join  concursos con on per.con_id = con.con_id  ";
		if($usu_subnivel>3){
			$sql.=" where con.con_externo = 1 and (con.con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con.con_subniveis))";
		}
		$res = $this->db->query($sql);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("per_id"=>$array->per_id,"per_pergunta"=>$array->per_pergunta,"per_opcoes"=>$array->per_opcoes,
				"per_quant_resp"=>$array->per_quant_resp,"con_id"=>$array->con_id,"loca_tipo"=>$array->loca_tipo,"con_nome"=>$array->con_nome);
			} 
		}
		return $cli;
	}
	
	function getPerguntasTipos($con_id,$tipo){
		$sql = "select per.*,con.con_nome  from perguntas per 
				inner join  concursos con on per.con_id = con.con_id
				where per.con_id = ? and per.loca_tipo = ? ";
		$res = $this->db->query($sql,array($con_id,$tipo));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$opcoes = $this->getOpcoesPergunta($array->per_id);
				$cli[] = array("per_id"=>$array->per_id,"per_pergunta"=>$array->per_pergunta,"per_opcoes"=>$array->per_opcoes,
				"per_quant_resp"=>$array->per_quant_resp,"con_id"=>$array->con_id,"loca_tipo"=>$array->loca_tipo,"con_nome"=>$array->con_nome,
				"opcoes"=>$opcoes);
			} 
		}
		return $cli;
	}
	
	function getOpcoesPergunta($per_id){
		$sql = "select *  from perguntas_opcoes where per_id = ? ";
		$res = $this->db->query($sql,array($per_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("pero_id"=>$array->pero_id,"per_id"=>$array->per_id,"pero_op"=>$array->pero_op);
			} 
		}
		return $cli;
	}

	function getPer($per_id,$usu_subnivel=-1){
		$sql = "SELECT per.* FROM perguntas per 
				inner join  concursos con on per.con_id = con.con_id
				WHERE per.per_id = ?";
		if($usu_subnivel>3){
			$sql.=" and con.con_externo = 1 and (con.con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con.con_subniveis))";
		}
		$res = $this->db->query($sql,array($per_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$opcoes = $this->getOpcoes($array->per_id);
				$cli = array("per_id"=>$array->per_id,"per_pergunta"=>$array->per_pergunta,"per_opcoes"=>$array->per_opcoes,
				"per_quant_resp"=>$array->per_quant_resp,"con_id"=>$array->con_id,"loca_tipo"=>$array->loca_tipo,"opcoes"=>$opcoes);
			} 
		}
		return $cli;
	}
	
	function getOpcoes($per){
		$sql = "select * from perguntas_opcoes where per_id = ? ";
		$res = $this->db->query($sql,array($per));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("pero_id"=>$array->pero_id,"pero_op"=>$array->pero_op,"per_id"=>$array->per_id);
			} 
		}
		return $cli;
	}

	function editar($per_id,$per_pergunta,$per_opcoes,$per_quant_resp,$con_id,$loca_tipo,$opcoes){
		$sql = "UPDATE perguntas SET per_pergunta = ?,per_opcoes = ?,per_quant_resp = ?,con_id = ?,loca_tipo = ? WHERE per_id = ?";
		$this->db->query($sql,array($per_pergunta,$per_opcoes,$per_quant_resp,$con_id,$loca_tipo,$per_id));
		$this->opPergunta($per_id,$opcoes);
		return true;
	}

	function salvar($per_pergunta,$per_opcoes,$per_quant_resp,$con_id,$loca_tipo,$opcoes){
		$sql = "INSERT INTO perguntas (per_pergunta,per_opcoes,per_quant_resp,con_id,loca_tipo) VALUES (?,?,?,?,?) ";
		$res = $this->db->query($sql,array($per_pergunta,$per_opcoes,$per_quant_resp,$con_id,$loca_tipo));
		$per_id = $this->db->insert_id($res);
		if($per_id>0){
			$this->opPergunta($per_id,$opcoes);
			return true;
		}else {
			return false;
		}
	}

	function delete($per_id){
		$sql = "DELETE FROM perguntas WHERE per_id = ? ";
		$this->db->query($sql,array($per_id));
		return true;
	}
	
	function opPergunta($per_id,$opcoes){
		$in = "(0";
		if($opcoes){
			foreach($opcoes as $o){
				$op = explode("|$",$o);
				if(@$op[0]){
					if($op[1]==0){
						$sql = "INSERT INTO perguntas_opcoes (per_id, pero_op) VALUES (?, ?) ";
						$res = $this->db->query($sql,array($per_id,$this->utilidades->ajustaAcentos($op[0])));
						$id = $this->db->insert_id($res);
						$in.=",".$id;
					}else {
						$sql = "UPDATE perguntas_opcoes SET pero_op = ? WHERE pero_id = ?";
						$this->db->query($sql,array($this->utilidades->ajustaAcentos($op[0]),$op[1]));
						$in.=",".$op[1];
					}
				}
			}
		}
		$in.=")";
		//deleta o que não estiverem na lista
		$sql = "DELETE FROM perguntas_opcoes WHERE per_id = ? AND pero_id NOT IN ".$in;
		$this->db->query($sql,array($per_id));
	}
}


?>