<?php
class Tab_estdao extends CI_Model{
	
	private $lista;
	
	function __construct() { 
	 	parent::__construct();
	}
	
	function getAll($ordem="EST_ISN ASC") {
		 $sql = "SELECT * FROM tab_est ORDER BY $ordem";
		 $res = $this->db->query($sql);
		 $gru="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$gru[] = array('EST_ISN'=>$array->EST_ISN, 'EST_SIG'=>$array->EST_SIG, 'EST_NOM'=>$array->EST_NOM);
			   } 
		  }
		  return $gru;
	}
	
	function getTab_est(){
		$sql = "SELECT * FROM tab_est ";
		$res = $this->db->query($sql);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("EST_ISN"=>$array->EST_ISN,"EST_SIG"=>$array->EST_SIG,"EST_NOM"=>$array->EST_NOM);
			} 
		}
		return $cli;
	}

	function getTab($EST_ISN){
		$sql = "SELECT * FROM tab_est WHERE EST_ISN = ?";
		$res = $this->db->query($sql,array($EST_ISN));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("EST_ISN"=>$array->EST_ISN,"EST_SIG"=>$array->EST_SIG,"EST_NOM"=>$array->EST_NOM);
			} 
		}
		return $cli;
	}

	function editar($EST_ISN,$EST_SIG,$EST_NOM){
		$sql = "UPDATE tab_est SET EST_SIG = ?,EST_NOM = ? WHERE EST_ISN = ?";
		$this->db->query($sql,array($EST_SIG,$EST_NOM,$EST_ISN));
		return true;
	}

	function salvar($EST_SIG,$EST_NOM){
		$id = $this->getIdUlt();
		$id+=1;
		$sql = "INSERT INTO tab_est (EST_ISN,EST_SIG,EST_NOM) VALUES (?,?,?) ";
		$this->db->query($sql,array($id,$EST_SIG,$EST_NOM));
		if($this->db->affected_rows()>0){
			return true;
		}else {
			return false;
		}
	}
	
	function getIdUlt() {
		 $sql = "SELECT MAX(EST_ISN) EST_ISN FROM tab_est ";
		 $res = $this->db->query($sql);
		 $gru=0;
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$gru = $array->EST_ISN;
			   } 
		  }
		  return $gru;
	}

	function delete($EST_ISN){
		$sql = "DELETE FROM tab_est WHERE EST_ISN = ? ";
		$this->db->query($sql,array($EST_ISN));
		return true;
	}
	
}
?>