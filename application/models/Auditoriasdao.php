<?php 
class Auditoriasdao extends CI_Model{

	function __construct() { 
		parent::__construct();
	}

	function getAuditorias(){
		$sql = "select aud.*,usu.usu_nome  from auditorias aud left join  usuarios usu on aud.usu_id = usu.usu_id ";
		$res = $this->db->query($sql);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("au_id"=>$array->au_id,"au_data"=>$array->au_data,"au_local"=>$array->au_local,"usu_id"=>$array->usu_id,"au_text"=>$array->au_text,
				"usu_nome"=>$array->usua_nome);
			} 
		}
		return $cli;
	}
	
	function getAuditoriasBusc($ini,$fim,$au_local,$usu_id,$usu_subnivel=-1){
		$vars = array(1);
		$sql = "select aud.*,usu.usu_nome,usu.usu_subnivel  from auditorias aud left join  usuarios usu on aud.usu_id = usu.usu_id where 1=? ";
		if($usu_subnivel>3){
			$sql.=" and usu.usu_subnivel = {$usu_subnivel} ";
		}
		if($ini && $fim){
			$sql.=" and DATE(aud.au_data) >= ? and DATE(aud.au_data) <= ? ";
			$vars[] = $ini;
			$vars[] = $fim;
		}else if($ini){
			$sql.=" and DATE(aud.au_data) >= ? ";
			$vars[] = $ini;
		}else if($fim){
			$sql.=" and DATE(aud.au_data) <= ? ";
			$vars[] = $fim;
		}
		if($au_local){
			$sql.=" AND aud.au_local like '{$au_local}' ";
			
		}
		if($usu_id){
			$sql.=" AND aud.usu_id = ? ";
			$vars[] = $usu_id;
		}
		$sql.=" order by au_data desc";
		$res = $this->db->query($sql,$vars);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("au_id"=>$array->au_id,"au_data"=>$array->au_data,"au_local"=>$array->au_local,"usu_id"=>$array->usu_id,"au_text"=>$array->au_text,
				"usu_nome"=>$array->usua_nome,"usu_subnivel"=>$array->usu_subnivel);
			} 
		}
		return $cli;
	}

	function getAud($au_id){
		$sql = "SELECT * FROM auditorias WHERE au_id = ?";
		$res = $this->db->query($sql,array($au_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("au_id"=>$array->au_id,"au_data"=>$array->au_data,"au_local"=>$array->au_local,"usu_id"=>$array->usu_id,"au_text"=>$array->au_text);
			} 
		}
		return $cli;
	}

	function editar($au_id,$au_data,$au_local,$usu_id,$au_text){
		$sql = "UPDATE auditorias SET au_data = ?,au_local = ?,usu_id = ?,au_text = ? WHERE au_id = ?";
		$this->db->query($sql,array($au_data,$au_local,$usu_id,$au_text,$au_id));
		return true;
	}

	function salvar($au_data,$au_local,$usu_id,$au_text,$usua_nome){
		$sql = "INSERT INTO auditorias (au_data,au_local,usu_id,au_text,usua_nome) VALUES (?,?,?,?,?) ";
		$this->db->query($sql,array($au_data,$au_local,$usu_id,$au_text,$usua_nome));
		if($this->db->affected_rows()>0){
			return true;
		}else {
			return false;
		}
	}

	function delete($au_id){
		$sql = "DELETE FROM auditorias WHERE au_id = ? ";
		$this->db->query($sql,array($au_id));
		return true;
	}
}


?>