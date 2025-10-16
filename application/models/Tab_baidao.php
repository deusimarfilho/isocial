<?php
class Tab_baidao extends CI_Model{
	
	private $lista;
	
	function __construct() { 
	 	parent::__construct();
	}
	
	function getAllCid($cid,$ordem="LOC_ISN ASC") {
		 $sql = "SELECT * FROM tab_bai WHERE LOC_ISN = $cid ORDER BY $ordem";
		 $res = $this->db->query($sql);
		 $gru="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$gru[] = array('BAI_ISN'=>$array->BAI_ISN, 'LOC_ISN'=>$array->LOC_ISN, 'BAI_NOM_EXT'=>$array->BAI_NOM_EXT);
			   } 
		  }
		  return $gru;
	}
	
	function getTab_bai($loc_isn){
		$sql = "select tab.*  from tab_bai tab where tab.LOC_ISN = ?";
		$res = $this->db->query($sql,array($loc_isn));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("BAI_ISN"=>$array->BAI_ISN,"LOC_ISN"=>$array->LOC_ISN,"BAI_NOM_ABR"=>$array->BAI_NOM_ABR,"BAI_NOM_EXT"=>$array->BAI_NOM_EXT);
			} 
		}
		return $cli;
	}

	function getTab($BAI_ISN){
		$sql = "SELECT bai.*,est.EST_ISN FROM tab_bai bai inner join tab_loc loc on bai.LOC_ISN = loc.LOC_ISN inner join tab_est est on loc.EST_ISN = est.EST_ISN WHERE bai.BAI_ISN = ?";
		$res = $this->db->query($sql,array($BAI_ISN));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("BAI_ISN"=>$array->BAI_ISN,"LOC_ISN"=>$array->LOC_ISN,"BAI_NOM_ABR"=>$array->BAI_NOM_ABR,"BAI_NOM_EXT"=>$array->BAI_NOM_EXT,"EST_ISN"=>$array->EST_ISN);
			} 
		}
		return $cli;
	}

	function editar($BAI_ISN,$LOC_ISN,$BAI_NOM_ABR,$BAI_NOM_EXT){
		$sql = "UPDATE tab_bai SET LOC_ISN = ?,BAI_NOM_ABR = ?,BAI_NOM_EXT = ? WHERE BAI_ISN = ?";
		$this->db->query($sql,array($LOC_ISN,$BAI_NOM_ABR,$BAI_NOM_EXT,$BAI_ISN));
		return true;
	}

	function salvar($LOC_ISN,$BAI_NOM_ABR,$BAI_NOM_EXT){
		$id = $this->getIdUlt();
		$id+=1;
		$sql = "INSERT INTO tab_bai (BAI_ISN,LOC_ISN,BAI_NOM_ABR,BAI_NOM_EXT) VALUES (?,?,?,?) ";
		$this->db->query($sql,array($id,$LOC_ISN,$BAI_NOM_ABR,$BAI_NOM_EXT));
		if($this->db->affected_rows()>0){
			return true;
		}else {
			return false;
		}
	}

	function delete($BAI_ISN){
		$sql = "DELETE FROM tab_bai WHERE BAI_ISN = ? ";
		$this->db->query($sql,array($BAI_ISN));
		return true;
	}
	
	function getIdUlt() {
		 $sql = "SELECT MAX(BAI_ISN) BAI_ISN FROM tab_bai ";
		 $res = $this->db->query($sql);
		 $gru=0;
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$gru = $array->BAI_ISN;
			   } 
		  }
		  return $gru;
	}
	
}
?>