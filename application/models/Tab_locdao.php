<?php
class Tab_locdao extends CI_Model{
	
	private $lista;
	
	function __construct() { 
	 	parent::__construct();
	}
	
	function getAllEst($est,$ordem="LOC_ISN ASC") {
		 $sql = "SELECT * FROM tab_loc WHERE EST_ISN = $est ORDER BY $ordem";
		 $res = $this->db->query($sql);
		 $gru="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$gru[] = array('LOC_ISN'=>$array->LOC_ISN, 'EST_ISN'=>$array->EST_ISN, 'LOC_NOM'=>$array->LOC_NOM, 'LOC_NUM_CEP'=>$array->LOC_NUM_CEP, 'LOC_TIP_CEP'=>$array->LOC_TIP_CEP);
			   } 
		  }
		  return $gru;
	}
	
	function getTab_loc($est_isn){
		$sql = "select tab.*  from tab_loc tab where EST_ISN = ?";
		$res = $this->db->query($sql,array($est_isn));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("LOC_ISN"=>$array->LOC_ISN,"EST_ISN"=>$array->EST_ISN,"LOC_NOM"=>$array->LOC_NOM,"LOC_NUM_CEP"=>$array->LOC_NUM_CEP,"LOC_TIP_CEP"=>$array->LOC_TIP_CEP);
			} 
		}
		return $cli;
	}
	
	function getTab_locCamp($valor,$camp){
		$sql = "select loc.* from tab_loc loc inner join tab_est est on loc.EST_ISN = est.EST_ISN where $camp = ? ORDER BY LOC_NOM ASC";
		$res = $this->db->query($sql,array($valor));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("LOC_ISN"=>$array->LOC_ISN,"EST_ISN"=>$array->EST_ISN,"LOC_NOM"=>$array->LOC_NOM,"LOC_NUM_CEP"=>$array->LOC_NUM_CEP,"LOC_TIP_CEP"=>$array->LOC_TIP_CEP);
			} 
		}
		return $cli;
	}

	function getTab($LOC_ISN){
		$sql = "SELECT * FROM tab_loc WHERE LOC_ISN = ?";
		$res = $this->db->query($sql,array($LOC_ISN));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("LOC_ISN"=>$array->LOC_ISN,"EST_ISN"=>$array->EST_ISN,"LOC_NOM"=>$array->LOC_NOM,"LOC_NUM_CEP"=>$array->LOC_NUM_CEP,"LOC_TIP_CEP"=>$array->LOC_TIP_CEP);
			} 
		}
		return $cli;
	}

	function editar($LOC_ISN,$EST_ISN,$LOC_NOM,$LOC_NUM_CEP,$LOC_TIP_CEP){
		$sql = "UPDATE tab_loc SET EST_ISN = ?,LOC_NOM = ?,LOC_NUM_CEP = ?,LOC_TIP_CEP = ? WHERE LOC_ISN = ?";
		$this->db->query($sql,array($EST_ISN,$LOC_NOM,$LOC_NUM_CEP,$LOC_TIP_CEP,$LOC_ISN));
		return true;
	}

	function salvar($EST_ISN,$LOC_NOM,$LOC_NUM_CEP,$LOC_TIP_CEP){
		$id = $this->getIdUlt();
		$id+=1;
		$sql = "INSERT INTO tab_loc (LOC_ISN,EST_ISN,LOC_NOM,LOC_NUM_CEP,LOC_TIP_CEP) VALUES (?,?,?,?,?) ";
		$this->db->query($sql,array($id,$EST_ISN,$LOC_NOM,$LOC_NUM_CEP,$LOC_TIP_CEP));
		if($this->db->affected_rows()>0){
			return true;
		}else {
			return false;
		}
	}

	function delete($LOC_ISN){
		$sql = "DELETE FROM tab_loc WHERE LOC_ISN = ? ";
		$this->db->query($sql,array($LOC_ISN));
		return true;
	}
	
	function getIdUlt() {
		 $sql = "SELECT MAX(LOC_ISN) LOC_ISN FROM tab_loc ";
		 $res = $this->db->query($sql);
		 $gru=0;
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$gru = $array->LOC_ISN;
			   } 
		  }
		  return $gru;
	}
	
}
?>