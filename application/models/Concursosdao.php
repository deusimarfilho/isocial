<?php 
class concursosdao extends CI_Model{

	function __construct() { 
		parent::__construct();
	}

	function getConcursos($usu_subnivel=-1){
		$sql = "select con.*,est.EST_NOM,loc.LOC_NOM from concursos con 
				left join tab_est est on con.est_isn = est.EST_ISN 
				left join tab_loc loc on con.loc_isn = loc.LOC_ISN ";
		if($usu_subnivel>3){
			$sql.=" where con_externo = 1 and (con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con_subniveis))";
		}
		$res = $this->db->query($sql);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("con_id"=>$array->con_id,"con_nome"=>$array->con_nome,"con_ano"=>$array->con_ano,"con_data_cad"=>$array->con_data_cad,
				"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,"loc_nom"=>$array->LOC_NOM,"est_nom"=>$array->EST_NOM,"con_externo"=>$array->con_externo,
				"con_fics_ini"=>$array->con_fics_ini,"con_fics_fim"=>$array->con_fics_fim);
			} 
		}
		return $cli;
	}

	function getCon($con_id,$usu_subnivel=-1){
		$sql = "SELECT * FROM concursos WHERE con_id = ?";
		if($usu_subnivel>3){
			$sql.=" and con_externo = 1 and (con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con_subniveis))";
		}
		$res = $this->db->query($sql,array($con_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$usuarios = $this->getUsuariosConcurso($array->con_id);
				$oficios = $this->getOficios($array->con_id);
				$certs = $this->getDocumentosFic($array->con_id);
				$con_subniveisArray = array();
				if($array->con_subniveis){
					$con_subniveisArray = explode(",",$array->con_subniveis);
				}
				$cli = array("con_id"=>$array->con_id,"con_nome"=>$array->con_nome,"con_ano"=>$array->con_ano,"con_data_cad"=>$array->con_data_cad,
				"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,"usuarios"=>$usuarios,"oficios"=>$oficios,"con_externo"=>$array->con_externo,
				"con_fics_ini"=>$array->con_fics_ini,"con_fics_fim"=>$array->con_fics_fim,"certs"=>$certs,"con_subniveis"=>$array->con_subniveis,
				"con_subniveisArray"=>$con_subniveisArray);
			} 
		}
		return $cli;
	}
	
	function getUsuariosConcurso($con_id){
		$sql = "select usu.* from concurso_usuario cu
				inner join usuarios usu on cu.usu_id = usu.usu_id 
				where cu.con_id = ?";
		$res = $this->db->query($sql,array($con_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array('usu_id'=>$array->usu_id,'usu_nome'=>$array->usu_nome,'usu_login'=>$array->usu_login,'usu_nivel'=>$array->usu_nivel,'usu_subnivel'=>$array->usu_subnivel);
			} 
		}
		return $cli;
	}

	function editar($con_id,$con_nome,$con_ano,$est_isn,$loc_isn,$usuarios,$usu_id,$dig_id,$dig_nome,$controle_digs,$con_externo,$con_fics_ini=NULL,$con_fics_fim=NULL,$cert_nome="",$cert_txt="",$controle_certs=0,$cert_id="",$cert_obg="",$con_subniveis=NULL){
		$sql = "UPDATE concursos SET con_nome = ?,con_ano = ?,est_isn = ?,loc_isn = ?,con_externo = ?,con_fics_ini = ?, con_fics_fim = ?, con_subniveis = ? WHERE con_id = ?";
		$this->db->query($sql,array($con_nome,$con_ano,$est_isn,$loc_isn,$con_externo,$con_fics_ini,$con_fics_fim,$con_subniveis,$con_id));
		$this->usuariosConcurso($con_id,$usuarios);
		$this->oficiosConcurso($con_id,$usu_id,$dig_nome,$dig_id,$controle_digs);
		$this->certsConcurso($con_id,$usu_id,$cert_nome,$cert_txt,$cert_id,$controle_certs,$cert_obg);
		return true;
	}

	function salvar($con_nome,$con_ano,$con_data_cad,$est_isn,$loc_isn,$usuarios,$usu_id,$dig_id,$dig_nome,$controle_digs,$con_externo,$con_fics_ini=NULL,$con_fics_fim=NULL,$cert_nome="",$cert_txt="",$controle_certs=0,$cert_id="",$cert_obg="",$con_subniveis=NULL){
		$sql = "INSERT INTO concursos (con_nome,con_ano,con_data_cad,est_isn,loc_isn,con_externo,con_fics_ini,con_fics_fim,con_subniveis) VALUES (?,?,?,?,?,?,?,?,?) ";
		$res = $this->db->query($sql,array($con_nome,$con_ano,$con_data_cad,$est_isn,$loc_isn,$con_externo,$con_fics_ini,$con_fics_fim,$con_subniveis));
		$con_id = $this->db->insert_id($res);
		if($con_id>0){
			$this->usuariosConcurso($con_id,$usuarios);
			$this->oficiosConcurso($con_id,$usu_id,$dig_nome,$dig_id,$controle_digs);
			$this->certsConcurso($con_id,$usu_id,$cert_nome,$cert_txt,$cert_id,$controle_certs,$cert_obg);
			return $con_id;
		}else {
			return false;
		}
	}

	function delete($con_id){
		if($this->permiteDelete($con_id)){
			$this->deleteOficiosExcluidosConcursos($con_id,"(0)");
			$sql = "DELETE FROM concursos WHERE con_id = ? ";
			$this->db->query($sql,array($con_id));
		}
		return true;
	}
	
	function permiteDelete($con_id){
		//verifcia se a pessoas tem registros para impedir a deleção
		$deleta = true;
		$sql = "SELECT con_id FROM pessoas WHERE con_id = ?";
		$res = $this->db->query($sql,array($con_id));
		if($res->num_rows()>0){
			$deleta = false;
		}
		//daqui para baixo verifica se é para deletar
		if($deleta){
			$sql = "SELECT con_id FROM perguntas WHERE con_id = ?";
			$res = $this->db->query($sql,array($con_id));
			if($res->num_rows()>0){
				$deleta = false;
			}
		}
		return $deleta;
	}
	
	function usuariosConcurso($con_id,$usuarios){
		$in = "(0";
		if($usuarios){
			foreach($usuarios as $u){
				$sql = "SELECT cosu_id FROM concurso_usuario WHERE con_id = ? and usu_id = ?";
				$res = $this->db->query($sql,array($con_id,$u));
				if($res->num_rows()>0){
					$in.=",".$u; 
				}else {
					$sql = "INSERT INTO concurso_usuario (usu_id, con_id) VALUES (?, ?) ";
					$res = $this->db->query($sql,array($u,$con_id));
					$id = $this->db->insert_id($res);
					$in.=",".$u;
				}
			}
		}
		$in.=")";
 
		//deleta o que não estiverem na lista
		$sql = "DELETE FROM concurso_usuario WHERE con_id = ? AND usu_id NOT IN ".$in;
		 $this->db->query($sql,array($con_id)); 
	}
	
	function getOficios($con_id){
		$sql = "SELECT ofi.*,usu.usu_nome FROM oficios ofi
				left join usuarios usu on ofi.usu_id = usu.usu_id
				WHERE ofi.con_id = ? order by ofi.of_id desc";
		$res = $this->db->query($sql,array($con_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli[] = array("of_id"=>$array->of_id,"of_nome"=>$array->of_nome,"of_data_cad"=>$array->of_data_cad,"of_img"=>$array->of_img,
				"usu_id"=>$array->usu_id,"con_id"=>$array->con_id,"usu_nome"=>$array->usu_nome);
			} 
		}
		return $cli;
	}
	
	function getOficio($of_id){
		$sql = "SELECT * FROM oficios WHERE of_id = ?";
		$res = $this->db->query($sql,array($of_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli = array("of_id"=>$array->of_id,"of_nome"=>$array->of_nome,"of_data_cad"=>$array->of_data_cad,"of_img"=>$array->of_img,
				"usu_id"=>$array->usu_id,"con_id"=>$array->con_id);
			} 
		}
		return $cli;
	}
	
	function deleteOficiosExcluidosConcursos($con_id,$gru){
		$sql = "SELECT of_img FROM oficios WHERE con_id = ? and of_id not in ".$gru;
		$res = $this->db->query($sql,array($con_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				@unlink($array->of_img);
			} 
		}
		return $cli;
	}
	
	function oficiosConcurso($con_id,$usu_id,$of_nomes,$of_ids,$controle_ofs){
		//configura o upload pelo framework
		 $config['upload_path'] = './oficios/';
		 $config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		 $config['max_size'] = '10000';
		 $config['max_width'] = '5000';
		 $config['max_height'] = '5000';
		 $config['encrypt_name'] = true;
		 $this->load->library('upload', $config);		
		$in = "(0";
		for($d=1;$d<=$controle_ofs;$d++){
			if(@$of_ids[$d]==0 || @$of_ids[$d]>0){
				if(@$of_ids[$d]==0){
					if(@$_FILES["dig_foto_".$d]["type"]){
						if ($this->upload->do_upload("dig_foto_".$d)){
							$datad = $this->upload->data();
							$imagemCamd = "oficios/".$datad["file_name"];
							$sql = "INSERT INTO oficios (of_nome, of_data_cad, of_img, usu_id, con_id) VALUES (?,?, ?, ?, ?) ";
							$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($of_nomes[$d]),date("Y-m-d H:i:s"),$imagemCamd,$usu_id,$con_id));
							$dig_id = $this->db->insert_id($res);
							if($dig_id>0){
								$in.=",".$dig_id;
							}else {
								@unlink($imagemCamd);
							}
						}
					}
				}else {
					//captura a coleta em separado
					$coleta = $this->getOficio($of_ids[$d]);
					if($coleta){
						if(@$_FILES["dig_foto_".$d]["type"]){
							if ($this->upload->do_upload("dig_foto_".$d)){
								$datad = $this->upload->data();
								$imagemCamd = "oficios/".$datad["file_name"];
								$sql = "UPDATE oficios SET of_nome = ?,usu_id = ?, of_img = ? WHERE con_id = ? AND of_id = ? ";
								$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($of_nomes[$d]),$usu_id,$imagemCamd,$con_id,$of_ids[$d]));
								@unlink($coleta["of_img"]);
							}
						}else if($coleta["of_nome"]!=$this->utilidades->ajustaAcentos($of_nomes[$d])){
							$sql = "UPDATE oficios SET of_nome = ?,usu_id = ? WHERE con_id = ? AND of_id = ? ";
							$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($of_nomes[$d]),$usu_id,$con_id,$of_ids[$d]));
						}
						$in.=",".$of_ids[$d];
					}
				}
			}
		}
		$in.=")";
		//deleta o que não estiverem na lista
		$this->deleteOficiosExcluidosConcursos($con_id,$in);
		$sql = "DELETE FROM oficios WHERE con_id = ? AND of_id NOT IN ".$in;
		$this->db->query($sql,array($con_id));
	}
	
	function getGraficoTotalConcursos($ano){
		$sql = "select con.con_id,con.con_nome,COUNT(pes.pes_id) as total from concursos con 
				inner join pessoas pes on con.con_id = pes.con_id 
				where con.con_ano = ?
				group by con.con_id order by total desc";
		$res = $this->db->query($sql,array($ano));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("con_id"=>$array->con_id,"con_nome"=>$array->con_nome,"total"=>$array->total);
			} 
		}
		return $cli;
	}
	
	function getGraficoTotalSituacaoConcursos($ano){
		$sql = "select con_id,con_nome from concursos
				where con_ano = ? order by con_data_cad asc";
		$res = $this->db->query($sql,array($ano));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$situacao = array(0,0,0,0,0,0);
				$situacao[0] = $this->getQuantidadeSituacaoPessoasConcurso($array->con_id,0);
				$situacao[1] = $this->getQuantidadeSituacaoPessoasConcurso($array->con_id,1);
				$situacao[2] = $this->getQuantidadeSituacaoPessoasConcurso($array->con_id,2);
				$situacao[3] = $this->getQuantidadeSituacaoPessoasConcurso($array->con_id,3);
				$situacao[4] = $this->getQuantidadeSituacaoPessoasConcurso($array->con_id,4);
				$situacao[5] = $this->getQuantidadeSituacaoPessoasConcurso($array->con_id,5);
				$cli[] = array("con_id"=>$array->con_id,"con_nome"=>$array->con_nome,"situacao"=>$situacao);
			} 
		}
		return $cli;
	}
	
	function getQuantidadeSituacaoPessoasConcurso($con_id,$pes_rela_final){
		$sql = "select COUNT(pes_id) as total from pessoas
				where con_id = ? and pes_rela_final = ?";
		$res = $this->db->query($sql,array($con_id,$pes_rela_final));
		$cli=0;
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli = $array->total;
			} 
		}
		return $cli;
	}
	
	function getDocumentosFic($con_id){
		  $sql = "SELECT * FROM concursos_docs_fics WHERE con_id = ? ";
		  $res = $this->db->query($sql,array($con_id));
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$cli[] = array("cdf_id"=>$array->cdf_id,"con_id"=>$array->con_id,"cdf_nome"=>$array->cdf_nome,"cdf_label"=>$array->cdf_label,"cdf_obg"=>$array->cdf_obg);
			   } 
		  }
		  return $cli;
	}
	
	function certsConcurso($con_id,$usu_id,$cert_nome,$cert_txt,$cert_id,$controle_certs,$cdf_obg){
		$in = "(0";
		for($d=1;$d<=$controle_certs;$d++){
			if(@$cert_id[$d]==0 || @$cert_id[$d]>0){
				$obgAt = 0;
				if(@$cdf_obg[$d]){
					$obgAt = 1;
				}
				if(@$cert_id[$d]==0){					
					if(@$cert_nome[$d] && @$cert_txt[$d]){
						$sql = "INSERT INTO concursos_docs_fics (con_id, cdf_nome, cdf_label,cdf_obg) VALUES (?,?,?,?) ";
						$res = $this->db->query($sql,array($con_id,$this->utilidades->ajustaAcentos($cert_nome[$d]),$this->utilidades->ajustaAcentos($cert_txt[$d]),$obgAt));
						$cdf_id = $this->db->insert_id($res);
						if($cdf_id>0){
							$in.=",".$cdf_id;
						}
					}				
				}else {
					$sql = "UPDATE concursos_docs_fics SET cdf_nome = ?,cdf_label = ?, cdf_obg = ? WHERE con_id = ? AND cdf_id = ? ";
					$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($cert_nome[$d]),$this->utilidades->ajustaAcentos($cert_txt[$d]),$obgAt,$con_id,$cert_id[$d]));
					$in.=",".$cert_id[$d];
				}
			}
		}
		$in.=")";
		$sql = "DELETE FROM concursos_docs_fics WHERE con_id = ? AND cdf_id NOT IN ".$in;
		$this->db->query($sql,array($con_id));
	}
	
}
?>