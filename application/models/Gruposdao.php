<?php 
class gruposdao extends CI_Model{

	function __construct() { 
		parent::__construct();
	}

	function getGrupos($usu_subnivel=-1){
		$sql = "select gru.*,con.con_nome  from grupos gru inner join  concursos con on gru.con_id = con.con_id ";
		if($usu_subnivel>3){
			$sql.=" where con.con_externo = 1 and (con.con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con.con_subniveis))";
		}
		$res = $this->db->query($sql);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){				
				$cli[] = array("gru_id"=>$array->gru_id,"con_id"=>$array->con_id,"gru_nome"=>$array->gru_nome,"gru_data_cad"=>$array->gru_data_cad,
				"con_nome"=>$array->con_nome);
			} 
		}
		return $cli;
	}
	
	function getGruposConcurso($con_id,$usu_subnivel=-1){
		$sql = "select gru.*,con.con_nome  from grupos gru 
				inner join  concursos con on gru.con_id = con.con_id 
				where con.con_id = ?";
		if($usu_subnivel>3){
			$sql.=" and con.con_externo = 1 and (con.con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con.con_subniveis))";
		}
		$res = $this->db->query($sql,array($con_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){				
				$cli[] = array("gru_id"=>$array->gru_id,"con_id"=>$array->con_id,"gru_nome"=>$array->gru_nome,"gru_data_cad"=>$array->gru_data_cad,
				"con_nome"=>$array->con_nome);
			} 
		}
		return $cli;
	}
	
	function getPessoasGrupo($gru_id){
		$sql = "select * from pessoas where gru_id = ?";
		$res = $this->db->query($sql,array($gru_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("pes_id"=>$array->pes_id,"pes_nome"=>$array->pes_nome,"pes_cpf"=>$array->pes_cpf,"pes_mae"=>$array->pes_mae,
				"pes_pai"=>$array->pes_pai,"pes_data_cad"=>$array->pes_data_cad,"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn);
			} 
		}
		return $cli;
	}

	function getGru($gru_id,$usu_subnivel=-1){
		$sql = "SELECT gru.* FROM grupos gru 
				inner join  concursos con on gru.con_id = con.con_id 
				WHERE gru.gru_id = ?";
		if($usu_subnivel>3){
			$sql.=" and con.con_externo = 1 and (con.con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con.con_subniveis))";
		}
		$res = $this->db->query($sql,array($gru_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$dentro = $this->getPessoasGrupo($array->gru_id);
				$cli = array("gru_id"=>$array->gru_id,"con_id"=>$array->con_id,"gru_nome"=>$array->gru_nome,
				"gru_data_cad"=>$array->gru_data_cad,"pessoas"=>$dentro);
			} 
		}
		return $cli;
	}

	function editar($gru_id,$con_id,$gru_nome,$pessoas){
		$sql = "UPDATE grupos SET con_id = ?,gru_nome = ? WHERE gru_id = ?";
		$this->db->query($sql,array($con_id,$gru_nome,$gru_id));
		return true;
	}

	function salvar($con_id,$gru_nome,$pessoas){
		$sql = "INSERT INTO grupos (con_id,gru_nome,gru_data_cad) VALUES (?,?,?) ";
		$res = $this->db->query($sql,array($con_id,$gru_nome,date("Y-m-d H:i:s")));
		$gru_id = $this->db->insert_id($res);
		if($gru_id>0){
			return true;
		}else {
			return false;
		}
	}

	function delete($gru_id){
		$sql = "DELETE FROM grupos WHERE gru_id = ? ";
		$this->db->query($sql,array($gru_id));
		return true;
	}
	
	function pessoasGrupo($gru_id,$pessoas){
		$in = "(0";
		if($pessoas){
			foreach($pessoas as $p){
				$p = explode("|$",$p);
				if(@$p[0]>0){
					if($p[2]==0){
						$sql = "INSERT INTO grupos_pessoas (gru_id, pes_id, gp_mat, gp_data_cad) VALUES (?, ?, ?, ?) ";
						$res = $this->db->query($sql,array($gru_id,$p[0],$p[1],date("Y-m-d H:i:s")));
						$id = $this->db->insert_id($res);
						$in.=",".$id;
					}else {
						$sql = "UPDATE grupos_pessoas SET gp_mat = ? WHERE gp_id = ?";
						$this->db->query($sql,array($p[1],$p[2]));
						$in.=",".$p[2];
					}
				}
			}
		}
		$in.=")";
		//deleta o que não estiverem na lista
		$sql = "DELETE FROM grupos_pessoas WHERE gru_id = ? AND gp_id NOT IN ".$in;
		$this->db->query($sql,array($gru_id));
	}
}


?>