<?php 
class pessoasdao extends CI_Model{

	function __construct() { 
		parent::__construct();
	}

	function getPessoas($usu_subnivel=-1){
		$sql = "select pes.*,est.EST_NOM,loc.LOC_NOM,con.con_nome,gru.gru_nome  from pessoas pes 
				left join concursos con on pes.con_id = con.con_id
				left join grupos gru on pes.gru_id = gru.gru_id
				left join tab_est est on pes.est_isn = est.EST_ISN 
				left join tab_loc loc on pes.loc_isn = loc.LOC_ISN				
				";
		if($usu_subnivel>3){
			$sql.=" where con.con_externo = 1 and (con.con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con.con_subniveis))";
		}
		$res = $this->db->query($sql);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("pes_id"=>$array->pes_id,"pes_nome"=>$array->pes_nome,"pes_cpf"=>$array->pes_cpf,"pes_mae"=>$array->pes_mae,
				"pes_pai"=>$array->pes_pai,"pes_data_cad"=>$array->pes_data_cad,"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,
				"loc_nom"=>$array->LOC_NOM,"est_nom"=>$array->EST_NOM,"gru_id"=>$array->gru_id,"con_id"=>$array->con_id,"pes_nasc"=>$array->pes_nasc,
				"pes_envelope"=>$array->pes_envelope,"pes_matricula"=>$array->pes_matricula,"usu_id"=>$array->usu_id,"con_nome"=>$array->con_nome,
				"pes_rela"=>$array->pes_rela,"pes_rg"=>$array->pes_rg,"pes_audi_rela"=>$array->pes_audi_rela,"pes_cargo"=>$array->pes_cargo,
				"pes_email"=>$array->pes_email,"pes_fone"=>$array->pes_fone,"pes_senha_fic"=>$array->pes_senha_fic);
			} 
		}
		return $cli;
	}
	
	function getPessoasFiltro($con_id,$pes_nome,$pes_mae,$pes_pai,$str_con_id,$usu_nivel,$pes_rela_final,$usu_subnivel=-1,$pes_ficc=-1,$pes_antecedentes=-1){
		$vars = array();
		$sql = "select pes.*,est.EST_NOM,loc.LOC_NOM,con.con_nome,gru.gru_nome,usu.usu_nome  from pessoas pes 
				left join concursos con on pes.con_id = con.con_id
				left join grupos gru on pes.gru_id = gru.gru_id
				left join usuarios usu on pes.usu_id = usu.usu_id
				left join tab_est est on pes.est_isn = est.EST_ISN 
				left join tab_loc loc on pes.loc_isn = loc.LOC_ISN	where 1=1 ";
		if($usu_subnivel>3){
			$sql.=" and con.con_externo = 1 and (con.con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con.con_subniveis))";
		}
		if($usu_nivel!=1){
			$sql.=" and pes.con_id in ({$str_con_id}) ";
		}
		if($con_id){
			$sql.=" and pes.con_id = ? ";
			$vars[] = $con_id;
		}
		if($pes_rela_final>-1){
			$sql.=" and pes.pes_rela_final = ? ";
			$vars[] = $pes_rela_final;
		}
		if($pes_nome){
			$sql.=" and lower(pes.pes_nome) like '%".mb_strtolower($pes_nome)."%' ";
		}
		if($pes_mae){
			$sql.=" and lower(pes.pes_mae) like '%".mb_strtolower($pes_mae)."%' ";
		}
		if($pes_pai){
			$sql.=" and lower(pes.pes_pai) like '%".mb_strtolower($pes_pai)."%' ";
		}
		if($pes_antecedentes>-1){
			if($pes_antecedentes){
				$sql.=" and not lower(pes.pes_antecedentes) like '%SEM ANTECEDENTES%' ";
			}else {
				$sql.=" and (lower(pes.pes_antecedentes) like '%SEM ANTECEDENTES%' or pes.pes_antecedentes is null or pes.pes_antecedentes like '') ";
			}
		}
		$sql.=" order by pes.pes_nome asc ";
		$res = $this->db->query($sql,$vars);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$pes_fic = $this->getFic($array->pes_id);
				//filra pela fic online caso seja ordenado
				$passa = true;
				if($pes_ficc>-1){
					$passa = false;
					if($pes_ficc==1 && $pes_fic){
						$passa = true;
					}else if($pes_ficc==0 && !$pes_fic){
						$passa = true;
					}
				}
				if($passa){
					$coletores = $this->getColetores($array->pes_id);
					$cli[] = array("pes_id"=>$array->pes_id,"pes_nome"=>$array->pes_nome,"pes_cpf"=>$array->pes_cpf,"pes_mae"=>$array->pes_mae,
					"pes_pai"=>$array->pes_pai,"pes_data_cad"=>$array->pes_data_cad,"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,
					"loc_nom"=>$array->LOC_NOM,"est_nom"=>$array->EST_NOM,"gru_id"=>$array->gru_id,"con_id"=>$array->con_id,"pes_nasc"=>$array->pes_nasc,
					"pes_envelope"=>$array->pes_envelope,"pes_matricula"=>$array->pes_matricula,"usu_id"=>$array->usu_id,"usu_nome"=>$array->usu_nome
					,"con_nome"=>$array->con_nome,"pes_rela"=>$array->pes_rela,"pes_rela_final"=>$array->pes_rela_final,"pes_rg"=>$array->pes_rg
					,"coletores"=>$coletores,"gru_nome"=>$array->gru_nome,"pes_audi_rela"=>$array->pes_audi_rela,"pes_completo"=>$array->pes_completo,
					"pes_notificacao"=>$array->pes_notificacao,"pes_aviso"=>$array->pes_aviso,"pes_cargo"=>$array->pes_cargo,
					"pes_email"=>$array->pes_email,"pes_fone"=>$array->pes_fone,"pes_fic"=>$pes_fic,"pes_senha_fic"=>$array->pes_senha_fic,
					"pes_data_ant"=>$array->pes_data_ant,"pes_antecedentes"=>$array->pes_antecedentes,"pes_nota"=>$array->pes_nota);
				}
			} 
		}
		return $cli;
	}
	
	function getColetores($pes_id){
		$sql = "select col.usu_id,usu.usu_nome from coletas col 
				left join usuarios usu on col.usu_id = usu.usu_id where col.pes_id = ? group by col.usu_id";
		$res = $this->db->query($sql,array($pes_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli.= $array->usu_nome.", ";
			} 
		}
		return $cli;
	}

	function getPes($pes_id,$str_con_id=0,$usu_nivel=1,$usu_subnivel=-1){
		$sql = "SELECT pes.*,est.EST_NOM,loc.LOC_NOM,con.con_nome,gru.gru_nome,usu.usu_nome  FROM pessoas pes
				left join concursos con on pes.con_id = con.con_id
				left join grupos gru on pes.gru_id = gru.gru_id
				left join tab_est est on pes.est_isn = est.EST_ISN 
				left join tab_loc loc on pes.loc_isn = loc.LOC_ISN
				left join usuarios usu on pes.usu_id_ocupa = usu.usu_id
				WHERE pes_id = ?";
		if($usu_subnivel>3){
			$sql.=" and con.con_externo = 1 and (con.con_subniveis is NULL or FIND_IN_SET({$usu_subnivel},con.con_subniveis))";
		}
		if($usu_nivel!=1){
			$sql.=" and pes.con_id in ({$str_con_id}) ";
		}
		$res = $this->db->query($sql,array($pes_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$locais = $this->getLocaisPessoa($array->pes_id);
				$locaisAgrupados = $this->getTodosLocaisPessoaAgrupado($array->pes_id);
				$residencias = $this->getLocaisPessoaAgrupado($array->pes_id,1);
				$trabalhos = $this->getLocaisPessoaAgrupado($array->pes_id,2);
				$estudos = $this->getLocaisPessoaAgrupado($array->pes_id,3);
				$coletas = $this->getColetasPessoa($array->pes_id);
				$digitalizacoes = $this->getDigitalizacoesPessoa($array->pes_id);
				$respostas = $this->getRespostasPessoa($array->pes_id);
				$pes_fic = $this->getFic($array->pes_id);
				$cli = array("pes_id"=>$array->pes_id,"pes_nome"=>$array->pes_nome,"pes_cpf"=>$array->pes_cpf,"pes_mae"=>$array->pes_mae,
				"pes_pai"=>$array->pes_pai,"pes_data_cad"=>$array->pes_data_cad,"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,
				"gru_id"=>$array->gru_id,"con_id"=>$array->con_id,"pes_nasc"=>$array->pes_nasc,	"pes_envelope"=>$array->pes_envelope,
				"pes_matricula"=>$array->pes_matricula,"usu_id"=>$array->usu_id,"pes_rela"=>$array->pes_rela,"locais"=>$locais,"coletas"=>$coletas,
				"pes_foto"=>$array->pes_foto,"con_nome"=>$array->con_nome,"gru_nome"=>$array->gru_nome,"loc_nom"=>$array->LOC_NOM,"est_nom"=>$array->EST_NOM,
				"residencias"=>$residencias,"trabalhos"=>$trabalhos,"estudos"=>$estudos,"locaisAgrupados"=>$locaisAgrupados,"respostas"=>$respostas,
				"usu_id_ocupa"=>$array->usu_id_ocupa,"usu_nome"=>$array->usu_nome,"pes_rg"=>$array->pes_rg,"pes_audi_rela"=>$array->pes_audi_rela,
				"pes_rela_rua"=>$array->pes_rela_rua,"digitalizacoes"=>$digitalizacoes,"pes_cargo"=>$array->pes_cargo,
				"pes_email"=>$array->pes_email,"pes_fone"=>$array->pes_fone,"pes_fic"=>$pes_fic,"pes_senha_fic"=>$array->pes_senha_fic,
				"pes_data_ant"=>$array->pes_data_ant,"pes_antecedentes"=>$array->pes_antecedentes,"pes_nota"=>$array->pes_nota);
			} 
		}
		return $cli;
	}

	function editar($pes_id,$pes_nome,$pes_cpf,$pes_mae,$pes_pai,$est_isn,$loc_isn,$con_id,$gru_id,$pes_envelope,$pes_matricula,$pes_nasc,$pes_rela,$locais,$coletas_nomes,$coletas_ids,$usu_id,$controle_coletas,$pes_foto_ant,$pes_rg,$pes_audi_rela,$alteraRelatorio,$pes_cargo=NULL,$pes_email=NULL,$pes_fone=NULL,$pes_senha_fic=NULL,$pes_nota=0){
		//configura o upload pelo framework
		 $config['upload_path'] = './coletas/';
		 $config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		 $config['max_size'] = '1000000';
		 $config['max_width'] = '5000';
		 $config['max_height'] = '5000';
		 $config['encrypt_name'] = true;
		 $this->load->library('upload', $config);
		if ($this->upload->do_upload("pes_foto")){
			@unlink($pes_foto_ant);
			$dataf = $this->upload->data();
			$pes_foto_ant = "coletas/".$dataf["file_name"];				
		 }
		if(!$est_isn){ $est_isn=NULL; }
		if(!$loc_isn){ $loc_isn=NULL; }
		if(!$gru_id){ $gru_id=NULL; }
		$sql = "UPDATE pessoas SET pes_nome = ?,pes_cpf = ?,pes_mae = ?,pes_pai = ?,est_isn = ?,loc_isn = ?,con_id = ?,gru_id = ?,pes_envelope = ?,pes_matricula = ?,pes_nasc = ?,pes_rela = ?,pes_foto = ?, pes_rg = ?, pes_audi_rela = ?,pes_cargo = ?, pes_email= ?, pes_fone = ?, pes_senha_fic = ?, pes_nota = ? WHERE pes_id = ?";
		$this->db->query($sql,array($pes_nome,$pes_cpf,$pes_mae,$pes_pai,$est_isn,$loc_isn,$con_id,$gru_id,$pes_envelope,$pes_matricula,$pes_nasc,$pes_rela,$pes_foto_ant,$pes_rg,$pes_audi_rela,$pes_cargo,$pes_email,$pes_fone,$pes_senha_fic,$pes_nota,$pes_id));
		$this->locaisPessoa($pes_id,$usu_id,$locais);
		$this->coletasPessoa($pes_id,$usu_id,$coletas_nomes,$coletas_ids,$controle_coletas);
		if($alteraRelatorio){
			$sql = "UPDATE pessoas SET pes_rela_final = ? WHERE pes_id = ?";
			$this->db->query($sql,array(0,$pes_id));
		}
		return true;
	}

	function salvar($pes_nome,$pes_cpf,$pes_mae,$pes_pai,$est_isn,$loc_isn,$con_id,$gru_id,$pes_envelope,$pes_matricula,$pes_nasc,$pes_rela,$locais,$coletas_nomes,$coletas_ids,$usu_id,$controle_coletas,$pes_rg,$pes_audi_rela,$pes_cargo=NULL,$pes_email=NULL,$pes_fone=NULL,$pes_senha_fic=NULL,$pes_nota=0){
		//configura o upload pelo framework
		 $config['upload_path'] = './coletas/';
		 $config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		 $config['max_size'] = '10000000';
		 $config['max_width'] = '5000';
		 $config['max_height'] = '5000';
		 $config['encrypt_name'] = true;
		 $this->load->library('upload', $config);
		 $imagemCamf = NULL;
		if ($this->upload->do_upload("pes_foto")){
			$dataf = $this->upload->data();
			$imagemCamf = "coletas/".$dataf["file_name"];
		 }
		if(!$est_isn){ $est_isn=NULL; }
		if(!$loc_isn){ $loc_isn=NULL; }
		if(!$gru_id){ $gru_id=NULL; }
		$sql = "INSERT INTO pessoas (pes_nome,pes_cpf,pes_mae,pes_pai,pes_data_cad,est_isn,loc_isn,con_id,gru_id,pes_envelope,pes_matricula,pes_nasc,pes_rela,usu_id,pes_foto,pes_rg,pes_audi_rela,pes_cargo,pes_email,pes_fone,pes_senha_fic,pes_nota) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
		$res = $this->db->query($sql,array($pes_nome,$pes_cpf,$pes_mae,$pes_pai,date("Y-m-d H:i:s"),$est_isn,$loc_isn,$con_id,$gru_id,$pes_envelope,$pes_matricula,$pes_nasc,$pes_rela,$usu_id,$imagemCamf,$pes_rg,$pes_audi_rela,$pes_cargo,$pes_email,$pes_fone,$pes_senha_fic,$pes_nota));
		$pes_id = $this->db->insert_id($res);
		if($pes_id>0){
			$this->locaisPessoa($pes_id,$usu_id,$locais);
			$this->coletasPessoa($pes_id,$usu_id,$coletas_nomes,$coletas_ids,$controle_coletas);
			return $pes_id;
		}else {
			@unlink($imagemCamf);
			return false;
		}
	}
	
	function locaisPessoa($pes_id,$usu_id,$locais){
		$in = "(0";
		if($locais){
			foreach($locais as $l){
				$l = explode("|$",$l);
				if(@$l[0]>0){
					if($l[8]==0){
						$sql = "INSERT INTO locais (loca_end, est_isn, loc_isn, bai_isn, loca_ini, loca_fim, loca_nome, loca_tipo, pes_id,usu_id,loca_data_cad,loca_tempo) VALUES (?,?,?,?, ?, ?, ?,?, ?, ?, ?,?) ";
						$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($l[4]),$l[0],$l[1],$l[2],$l[5],$l[6],$this->utilidades->ajustaAcentos($l[3]),$l[7],$pes_id,$usu_id,date("Y-m-d H:i:s"),$this->utilidades->ajustaAcentos($l[9])));
						$id = $this->db->insert_id($res);
						$in.=",".$id;
					}else {
						$in.=",".$l[8];
					}
				}
			}
		}
		$in.=")";
		//deleta o que não estiverem na lista
		$sql = "DELETE FROM locais WHERE pes_id = ? AND loca_id NOT IN ".$in;
		$this->db->query($sql,array($pes_id));
	}
	
	function coletasPessoa($pes_id,$usu_id,$coletas_nomes,$coletas_ids,$controle_coletas){
		//configura o upload pelo framework
		 $config['upload_path'] = './coletas/';
		 $config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		 $config['max_size'] = '10000000';
		 $config['max_width'] = '5000';
		 $config['max_height'] = '5000';
		 $config['encrypt_name'] = true;
		 $this->load->library('upload', $config);		
		$in = "(0";
		for($d=1;$d<=$controle_coletas;$d++){
			if(@$coletas_ids[$d]==0 || @$coletas_ids[$d]>0){
				if(@$coletas_ids[$d]==0){
					if(@$_FILES["coleta_foto_".$d]["type"]){
						if ($this->upload->do_upload("coleta_foto_".$d)){
							$datad = $this->upload->data();
							$imagemCamd = "coletas/".$datad["file_name"];
							$sql = "INSERT INTO coletas (col_img, col_nome, col_data_cad, usu_id, pes_id) VALUES (?,?, ?, ?, ?) ";
							$res = $this->db->query($sql,array($imagemCamd,$this->utilidades->ajustaAcentos($coletas_nomes[$d]),date("Y-m-d H:i:s"),$usu_id,$pes_id));
							$col_id = $this->db->insert_id($res);
							if($col_id>0){
								$in.=",".$col_id;
							}else {
								@unlink($imagemCamd);
							}
						}
					}
				}else {
					//captura a coleta em separado
					$coleta = $this->getColetaPessoa($coletas_ids[$d]);
					if($coleta){
						if(@$_FILES["coleta_foto_".$d]["type"]){
							if ($this->upload->do_upload("coleta_foto_".$d)){
								$datad = $this->upload->data();
								$imagemCamd = "coletas/".$datad["file_name"];
								$sql = "UPDATE coletas SET col_nome = ?,usu_id = ?, col_img = ? WHERE pes_id = ? AND col_id = ? ";
								$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($coletas_nomes[$d]),$usu_id,$imagemCamd,$pes_id,$coletas_ids[$d]));
								@unlink($coleta["col_img"]);
							}
						}else if($coleta["col_nome"]!=$this->utilidades->ajustaAcentos($coletas_nomes[$d])){
							$sql = "UPDATE coletas SET col_nome = ?,usu_id = ? WHERE pes_id = ? AND col_id = ? ";
							$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($coletas_nomes[$d]),$usu_id,$pes_id,$coletas_ids[$d]));
						}
						$in.=",".$coletas_ids[$d];
					}
				}
			}
		}
		$in.=")";
		//deleta o que não estiverem na lista
		$this->deleteColetasExcluidasPessoa($pes_id,$in);
		$sql = "DELETE FROM coletas WHERE pes_id = ? AND col_id NOT IN ".$in;
		$this->db->query($sql,array($pes_id));
	}
	
	function getColetaPessoa($col_id){
		$sql = "SELECT * FROM coletas WHERE col_id = ?";
		$res = $this->db->query($sql,array($col_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("col_id"=>$array->col_id,"col_img"=>$array->col_img,"col_nome"=>$array->col_nome,"col_data_cad"=>$array->col_data_cad,
				"usu_id"=>$array->usu_id,"pes_id"=>$array->pes_id);
			} 
		}
		return $cli;
	}
	
	function getDigitalizacaoPessoa($dig_id){
		$sql = "SELECT * FROM digitalizacoes WHERE dig_id = ?";
		$res = $this->db->query($sql,array($dig_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli = array("dig_id"=>$array->dig_id,"dig_nome"=>$array->dig_nome,"dig_data_cad"=>$array->dig_data_cad,"dig_img"=>$array->dig_img,
				"usu_id"=>$array->usu_id,"pes_id"=>$array->pes_id);
			} 
		}
		return $cli;
	}
	
	function getRespostasPessoa($pes_id){
		$sql = "SELECT * FROM respostas WHERE pes_id = ? order by resp_ordem asc ";
		$res = $this->db->query($sql,array($pes_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli[] = array("resp_id"=>$array->resp_id,"pes_id"=>$array->pes_id,"per_id"=>$array->per_id,"resp_resp"=>$array->resp_resp,
				"resp_ordem"=>$array->resp_ordem,"pero_id"=>$array->pero_id,"loca_id"=>$array->loca_id);
			} 
		}
		return $cli;
	}
	
	function getColetasPessoa($pes_id){
		$sql = "SELECT col.*,usu.usu_nome FROM coletas col
				left join usuarios usu on col.usu_id = usu.usu_id
				WHERE col.pes_id = ? order by col.col_id desc";
		$res = $this->db->query($sql,array($pes_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli[] = array("col_id"=>$array->col_id,"col_img"=>$array->col_img,"col_nome"=>$array->col_nome,"col_data_cad"=>$array->col_data_cad,
				"usu_id"=>$array->usu_id,"pes_id"=>$array->pes_id,"usu_nome"=>$array->usu_nome,"cdf_id"=>$array->cdf_id);
			} 
		}
		return $cli;
	}
	
	function getDigitalizacoesPessoa($pes_id){
		$sql = "SELECT dig.*,usu.usu_nome FROM digitalizacoes dig
				left join usuarios usu on dig.usu_id = usu.usu_id
				WHERE dig.pes_id = ? order by dig.dig_id desc";
		$res = $this->db->query($sql,array($pes_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli[] = array("dig_id"=>$array->dig_id,"dig_nome"=>$array->dig_nome,"dig_data_cad"=>$array->dig_data_cad,"dig_img"=>$array->dig_img,
				"usu_id"=>$array->usu_id,"pes_id"=>$array->pes_id,"usu_nome"=>$array->usu_nome);
			} 
		}
		return $cli;
	}
	
	function deleteColetasExcluidasPessoa($pes_id,$gru){
		$sql = "SELECT col_img FROM coletas WHERE pes_id = ? and col_id not in ".$gru;
		$res = $this->db->query($sql,array($pes_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				@unlink($array->col_img);
			} 
		}
		return $cli;
	}
	
	function deleteDigitalizacoesExcluidasPessoa($pes_id,$gru){
		$sql = "SELECT dig_img FROM digitalizacoes WHERE pes_id = ? and dig_id not in ".$gru;
		$res = $this->db->query($sql,array($pes_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				@unlink($array->dig_img);
			} 
		}
		return $cli;
	}

	function delete($pes_id){
		if($this->permiteDelete($pes_id)){
			$this->deleteColetasExcluidasPessoa($pes_id,"(0)");
			$this->deleteDigitalizacoesExcluidasPessoa($pes_id,"(0)");
			$sql = "DELETE FROM pessoas WHERE pes_id = ? ";
			$this->db->query($sql,array($pes_id));
		}
		return true;
	}
	
	function permiteDelete($pes_id){
		//verifcia se a pessoa tem registros para impedir a deleção
		$deleta = true;
		$sql = "SELECT pes_id FROM coletas WHERE pes_id = ?";
		$res = $this->db->query($sql,array($pes_id));
		if($res->num_rows()>0){
			$deleta = false;
		}
		//daqui para baixo verifica se é para deletar
		if($deleta){
			$sql = "SELECT pes_id FROM digitalizacoes WHERE pes_id = ?";
			$res = $this->db->query($sql,array($pes_id));
			if($res->num_rows()>0){
				$deleta = false;
			}
		}
		if($deleta){
			$sql = "SELECT pes_id FROM locais WHERE pes_id = ?";
			$res = $this->db->query($sql,array($pes_id));
			if($res->num_rows()>0){
				$deleta = false;
			}
		}
		if($deleta){
			$sql = "SELECT pes_id FROM respostas WHERE pes_id = ?";
			$res = $this->db->query($sql,array($pes_id));
			if($res->num_rows()>0){
				$deleta = false;
			}
		}
		return $deleta;
	}
	
	function getLocaisPessoa($pes_id,$tipo=0){
		$sql = "SELECT loca.*,est.EST_NOM,loc.LOC_NOM,bai.BAI_NOM_EXT FROM locais loca
				left join tab_est est on loca.est_isn = est.EST_ISN 
				left join tab_loc loc on loca.loc_isn = loc.LOC_ISN
				left join tab_bai bai on loca.bai_isn = bai. BAI_ISN
				WHERE loca.pes_id = ?";
		$arr = array($pes_id);
		if($tipo>0){
			$sql.=' and loca.loca_tipo = ? ';
			$arr[] = $tipo;
		}
		$sql.=' order by loca.loca_id desc ';
		$res = $this->db->query($sql,$arr);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli[] = array("loca_id"=>$array->loca_id,"loca_end"=>$array->loca_end,"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,
				"bai_isn"=>$array->bai_isn,"loca_ini"=>$array->loca_ini,"loca_fim"=>$array->loca_fim,"loca_nome"=>$array->loca_nome
				,"loca_tipo"=>$array->loca_tipo,"pes_id"=>$array->pes_id,"usu_id"=>$array->usu_id,"loca_data_cad"=>$array->loca_data_cad
				,"EST_NOM"=>$array->EST_NOM,"LOC_NOM"=>$array->LOC_NOM,"BAI_NOM_EXT"=>$array->BAI_NOM_EXT,"loca_tempo"=>$array->loca_tempo);
			} 
		}
		return $cli;
	}
	
	function getTodosLocaisPessoaAgrupado($pes_id){
		$sql = "SELECT loca.est_isn,est.EST_NOM FROM locais loca
				inner join tab_est est on loca.est_isn = est.EST_ISN 
				WHERE loca.pes_id = ? group by loca.est_isn order by est.EST_NOM asc";
		$res = $this->db->query($sql,array($pes_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cidades = $this->getLocaisPessoaAgrupadoCidades($array->est_isn,$pes_id,0);
				$cli[] = array("est_isn"=>$array->est_isn,"EST_NOM"=>$array->EST_NOM,"cidades"=>$cidades);
			} 
		}
		return $cli;
	}
	
	function getLocaisPessoaAgrupado($pes_id,$tipo){
		$sql = "SELECT loca.est_isn,est.EST_NOM FROM locais loca
				inner join tab_est est on loca.est_isn = est.EST_ISN 
				WHERE loca.pes_id = ? and loca.loca_tipo = ? group by loca.est_isn";
		$res = $this->db->query($sql,array($pes_id,$tipo));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cidades = $this->getLocaisPessoaAgrupadoCidades($array->est_isn,$pes_id,$tipo);
				$cli[] = array("est_isn"=>$array->est_isn,"EST_NOM"=>$array->EST_NOM,"cidades"=>$cidades);
			} 
		}
		return $cli;
	}
	
	function getLocaisPessoaAgrupadoCidades($est_isn,$pes_id,$tipo){
		$var = array($pes_id,$est_isn);
		$sql = "SELECT loca.loc_isn,loc.LOC_NOM FROM locais loca
				inner join tab_loc loc on loca.loc_isn = loc.LOC_ISN 
				WHERE loca.pes_id = ? and loca.est_isn = ? ";
		if($tipo>0){
			$sql.=" and loca.loca_tipo = ?";
			$var[] = $tipo;
			
		}
		$sql.=" group by loca.loc_isn order by loc.LOC_NOM asc";
		$res = $this->db->query($sql,$var);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$locais = $this->getLocaisPessoaAgrupadoLocais($array->loc_isn,$pes_id,$tipo);
				$cli[] = array("loc_isn"=>$array->loc_isn,"LOC_NOM"=>$array->LOC_NOM,"locais"=>$locais);
			} 
		}
		return $cli;
	}
	
	function getLocaisPessoaAgrupadoLocais($loc_isn,$pes_id,$tipo){
		$var = array($pes_id,$loc_isn);
		$sql = "SELECT loca.*,est.EST_NOM,loc.LOC_NOM,bai.BAI_NOM_EXT FROM locais loca
				left join tab_est est on loca.est_isn = est.EST_ISN 
				left join tab_loc loc on loca.loc_isn = loc.LOC_ISN
				left join tab_bai bai on loca.bai_isn = bai. BAI_ISN
				WHERE loca.pes_id = ? and loca.loc_isn = ?   ";
		if($tipo>0){
			$sql.=" and loca.loca_tipo = ?";
			$var[] = $tipo;
			
		}
		$sql.=" order by loca.loca_tipo asc, loca.loca_id desc ";
		$res = $this->db->query($sql,$var);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$agentesReponderam = $this->getAgentesResponderamLocal($array->loca_id);
				$cli[] = array("loca_id"=>$array->loca_id,"loca_end"=>$array->loca_end,"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,
				"bai_isn"=>$array->bai_isn,"loca_ini"=>$array->loca_ini,"loca_fim"=>$array->loca_fim,"loca_nome"=>$array->loca_nome
				,"loca_tipo"=>$array->loca_tipo,"pes_id"=>$array->pes_id,"usu_id"=>$array->usu_id,"loca_data_cad"=>$array->loca_data_cad
				,"EST_NOM"=>$array->EST_NOM,"LOC_NOM"=>$array->LOC_NOM,"BAI_NOM_EXT"=>$array->BAI_NOM_EXT,"loca_tempo"=>$array->loca_tempo,
				"agentesReponderam"=>$agentesReponderam);
			} 
		}
		return $cli;
	}
	
	function getAgentesResponderamLocal($loca_id){
		$sql = "SELECT usu.usu_id,usu.usu_nome,usu.usu_cargo,usu.usu_mat FROM usuarios usu
				inner join respostas resp on usu.usu_id = resp.usu_id 
				WHERE resp.loca_id = ? group by usu.usu_id order by usu.usu_nome ";
		$res = $this->db->query($sql,array($loca_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli[] = array("usu_id"=>$array->usu_id,"usu_nome"=>$array->usu_nome,"usu_cargo"=>$array->usu_cargo,"usu_mat"=>$array->usu_mat);
			} 
		}
		return $cli;
	}
	
	function verificaCPF($pes_cpf,$pes_id,$con_id,$pes_cargo=NULL){
		$var = array($pes_cpf,$pes_id);
		$sql = "select pes_id from pessoas where pes_cpf like ? and pes_id <> ?";
		if($con_id>0){
			$sql.=" and con_id = ?";
			$var[] = $con_id;
		}
		if($pes_cargo!=NULL){
			$sql.=" and pes_cargo like ?";
			$var[] = $pes_cargo;
		}
		$res = $this->db->query($sql,$var);
		$cli=true;
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli= false;
			} 
		}
		return $cli;
	}
	
	function verificaCampoIgual($campo,$valor,$con_id,$pes_id){
		$var = array($valor,$pes_id);
		$sql = "select pes_id from pessoas where {$campo} like ? and pes_id <> ?";
		if($con_id>0){
			$sql.=" and con_id = ?";
			$var[] = $con_id;
		}
		$res = $this->db->query($sql,$var);
		$cli=true;
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli= false;
			} 
		}
		return $cli;
	}
	
	function respondeQuiz($pes_id,$opc,$resp,$usu_id,$pes_rela_rua_ant,$dig_id,$dig_nome,$controle_digs){
		//configura o upload pelo framework
		 $config['upload_path'] = './coletas/';
		 $config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		 $config['max_size'] = '10000000';
		 $config['max_width'] = '5000';
		 $config['max_height'] = '5000';
		 $config['encrypt_name'] = true;
		 $this->load->library('upload', $config);
		if($this->upload->do_upload("pes_rela_rua")){
			 if ($this->upload->do_upload("pes_rela_rua")){
				@unlink($pes_rela_rua_ant);
				$dataf = $this->upload->data();
				$pes_rela_rua = "coletas/".$dataf["file_name"];	
				$sql = "UPDATE pessoas SET pes_rela_rua = ? WHERE pes_id = ?";
				$this->db->query($sql,array($pes_rela_rua,$pes_id));
			 }
		}
		$in = "(0";
		if($opc){
			//trata as opções
			foreach($opc as $loca_id=>$arrayini){
				foreach($arrayini as $per_id=>$array){
					foreach($array as $pero_id=>$array2){
						foreach($array2 as $resp_ordem=>$resp_resp){
							//procura a resposta caso exista altera o valor
							$sql = "select resp_id,resp_resp from respostas where pes_id = ? and loca_id = ? and per_id = ? and pero_id = ? and resp_ordem = ?";
							$res = $this->db->query($sql,array($pes_id,$loca_id,$per_id,$pero_id,$resp_ordem));
							if($res->num_rows()>0){
								foreach($res->result() as $array){
									if($this->utilidades->ajustaAcentos($resp_resp)!=$array->resp_resp){
										$sql = "update respostas SET resp_resp = ?, usu_id = ? where resp_id = ? ";
										$this->db->query($sql,array($this->utilidades->ajustaAcentos($resp_resp),$usu_id,$array->resp_id));
									}
									$in.=",".$array->resp_id;
								}
							}else {
								$sql = "insert into respostas (pes_id, per_id, resp_resp, resp_ordem, pero_id,loca_id,usu_id) values (?,?,?,?,?,?,?)";
								$res = $this->db->query($sql,array($pes_id,$per_id,$this->utilidades->ajustaAcentos($resp_resp),$resp_ordem,$pero_id,$loca_id,$usu_id));
								$resp_id = $this->db->insert_id($res);
								if($resp_id>0){
									$in.=",".$resp_id;
								}
							}
						} 
					}
				}
			}
		}
		if($resp){
			//trata as perguntas 
			foreach($resp as $loca_id=>$arrayini){
				foreach($arrayini as $per_id=>$array){
					foreach($array as $resp_ordem=>$resp_resp){
						if($resp_resp){
							//procura a resposta caso exista altera o valor
							$sql = "select resp_id,resp_resp from respostas where pes_id = ? and loca_id =? and per_id = ? and resp_ordem = ? and pero_id is null";
							$res = $this->db->query($sql,array($pes_id,$loca_id,$per_id,$resp_ordem));
							if($res->num_rows()>0){
								foreach($res->result() as $array){
									if($this->utilidades->ajustaAcentos($resp_resp)!=$array->resp_resp){
										$sql = "update respostas SET resp_resp = ?, usu_id = ? where resp_id = ? ";
										$this->db->query($sql,array($this->utilidades->ajustaAcentos($resp_resp),$usu_id,$array->resp_id));
									}
									$in.=",".$array->resp_id;
								}
							}else {
								$sql = "insert into respostas (pes_id, per_id, resp_resp, resp_ordem, pero_id,loca_id,usu_id) values (?,?,?,?,?,?,?)";
								$res = $this->db->query($sql,array($pes_id,$per_id,$this->utilidades->ajustaAcentos($resp_resp),$resp_ordem,null,$loca_id,$usu_id));
								$resp_id = $this->db->insert_id($res);
								if($resp_id>0){
									$in.=",".$resp_id;
								}
							}
						}
					} 
				}
			}
		}
		$in.=")";
		//deleta o que não estiverem na lista
		$sql = "DELETE FROM respostas WHERE pes_id = ? AND resp_id NOT IN ".$in;
		$this->db->query($sql,array($pes_id));
		//trata as digitalizacoes
		$this->digitalizacoesPessoa($pes_id,$usu_id,$dig_nome,$dig_id,$controle_digs);
	}
	
	function setOcupaPessoa($usu_id,$pes_id){
		$sql = "UPDATE pessoas SET usu_id_ocupa = ? WHERE pes_id = ?";
		$this->db->query($sql,array($usu_id,$pes_id));
		return true;
	}
	
	function checkRel($pes_id,$pes_rela_final){
		$sql = "UPDATE pessoas SET pes_rela_final = ? WHERE pes_id = ?";
		$this->db->query($sql,array($pes_rela_final,$pes_id));
		return true;
	}
	
	function digitalizacoesPessoa($pes_id,$usu_id,$dig_nomes,$dig_ids,$controle_digs){
		//configura o upload pelo framework
		 $config['upload_path'] = './coletas/';
		 $config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		 $config['max_size'] = '10000000';
		 $config['max_width'] = '5000';
		 $config['max_height'] = '5000';
		 $config['encrypt_name'] = true;
		 $this->load->library('upload', $config);		
		$in = "(0";
		for($d=1;$d<=$controle_digs;$d++){
			if(@$dig_ids[$d]==0 || @$dig_ids[$d]>0){
				if(@$dig_ids[$d]==0){
					if(@$_FILES["dig_foto_".$d]["type"]){
						if ($this->upload->do_upload("dig_foto_".$d)){
							$datad = $this->upload->data();
							$imagemCamd = "coletas/".$datad["file_name"];
							$sql = "INSERT INTO digitalizacoes (dig_nome, dig_data_cad, dig_img, usu_id, pes_id) VALUES (?,?, ?, ?, ?) ";
							$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($dig_nomes[$d]),date("Y-m-d H:i:s"),$imagemCamd,$usu_id,$pes_id));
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
					$coleta = $this->getDigitalizacaoPessoa($dig_ids[$d]);
					if($coleta){
						if(@$_FILES["dig_foto_".$d]["type"]){
							if ($this->upload->do_upload("dig_foto_".$d)){
								$datad = $this->upload->data();
								$imagemCamd = "coletas/".$datad["file_name"];
								$sql = "UPDATE digitalizacoes SET dig_nome = ?,usu_id = ?, dig_img = ? WHERE pes_id = ? AND dig_id = ? ";
								$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($dig_nomes[$d]),$usu_id,$imagemCamd,$pes_id,$dig_ids[$d]));
								@unlink($coleta["dig_img"]);
							}
						}else if($coleta["dig_nome"]!=$this->utilidades->ajustaAcentos($dig_nomes[$d])){
							$sql = "UPDATE digitalizacoes SET dig_nome = ?,usu_id = ? WHERE pes_id = ? AND dig_id = ? ";
							$res = $this->db->query($sql,array($this->utilidades->ajustaAcentos($dig_nomes[$d]),$usu_id,$pes_id,$dig_ids[$d]));
						}
						$in.=",".$dig_ids[$d];
					}
				}
			}
		}
		$in.=")";
		//deleta o que não estiverem na lista
		$this->deleteDigitalizacoesExcluidasPessoa($pes_id,$in);
		$sql = "DELETE FROM digitalizacoes WHERE pes_id = ? AND dig_id NOT IN ".$in;
		$this->db->query($sql,array($pes_id));
	}
	
	function checkCtl($pes_id,$pes_completo){
		$sql = "UPDATE pessoas SET pes_completo = ? WHERE pes_id = ?";
		$this->db->query($sql,array($pes_completo,$pes_id));
		return true;
	}
	
	function editaNotificacao($pes_id,$pes_notificacao){
		$sql = "UPDATE pessoas SET pes_notificacao = ? WHERE pes_id = ?";
		$this->db->query($sql,array($pes_notificacao,$pes_id));
		return true;
	}
	
	function setCampo($campo,$valor,$pes_id){
		$sql = "UPDATE pessoas SET {$campo} = ? WHERE pes_id = ?";
		$this->db->query($sql,array($valor,$pes_id));
		return true;
	}
	
	function segurancaCand($usu) {
		  $sql = "SELECT pes.*,con.con_nome FROM pessoas pes 
				  inner join concursos con on pes.con_id = con.con_id
				  WHERE pes_matricula = ? and pes_cpf = ? and con.con_fics_ini <= ? and con_fics_fim >= ?";
		  $res = $this->db->query($sql,array($usu['pes_matricula'],$usu['pes_cpf'],date("Y-m-d H:i:s"),date("Y-m-d H:i:s")));
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$pes_fic = $this->getFic($array->pes_id);
					$cli = array("pes_id"=>$array->pes_id,"pes_nome"=>$array->pes_nome,"pes_cpf"=>$array->pes_cpf,"pes_mae"=>$array->pes_mae,
				"pes_pai"=>$array->pes_pai,"pes_data_cad"=>$array->pes_data_cad,"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,
				"gru_id"=>$array->gru_id,"con_id"=>$array->con_id,"pes_nasc"=>$array->pes_nasc,
				"pes_envelope"=>$array->pes_envelope,"pes_matricula"=>$array->pes_matricula,"usu_id"=>$array->usu_id,"con_nome"=>$array->con_nome,
				"pes_rela"=>$array->pes_rela,"pes_rg"=>$array->pes_rg,"pes_audi_rela"=>$array->pes_audi_rela,"pes_cargo"=>$array->pes_cargo,
				"pes_email"=>$array->pes_email,"pes_fone"=>$array->pes_fone,"pes_foto"=>$array->pes_foto,"pes_fic"=>$pes_fic,"pes_senha_fic"=>$array->pes_senha_fic);
			   } 
		  }
		  return $cli;
	}
	
	function getFic($pes_id){
		  $sql = "SELECT * FROM pessoas_fics WHERE pes_id = ?";
		  $res = $this->db->query($sql,array($pes_id));
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$cli = array("pfic_id"=>$array->pfic_id,"pes_id"=>$array->pes_id,"pfic_pessoais"=>$array->pfic_pessoais,"pfic_familia"=>$array->pfic_familia,
				"pfic_enderecos"=>$array->pfic_enderecos,"pfic_empregos"=>$array->pfic_empregos,"pfic_escolar"=>$array->pfic_escolar,"pfic_antecedentes"=>$array->pfic_antecedentes,
				"pfic_obs"=>$array->pfic_obs,"pfic_ip"=>$array->pfic_ip,"pfic_conc_token"=>$array->pfic_conc_token);
			   }
		  }
		  return $cli;
	}
	
	function getLoginCand($pes_matricula) {
		  $sql = "SELECT pes.*,con.con_nome FROM pessoas pes 
				  inner join concursos con on pes.con_id = con.con_id
				  WHERE pes_matricula = ? and con.con_fics_ini <= ? and con_fics_fim >= ?";
		  $res = $this->db->query($sql,array($pes_matricula,date("Y-m-d H:i:s"),date("Y-m-d H:i:s")));
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$cli = array("pes_id"=>$array->pes_id,"pes_nome"=>$array->pes_nome,"pes_cpf"=>$array->pes_cpf,"pes_mae"=>$array->pes_mae,
				"pes_pai"=>$array->pes_pai,"pes_data_cad"=>$array->pes_data_cad,"est_isn"=>$array->est_isn,"loc_isn"=>$array->loc_isn,
				"gru_id"=>$array->gru_id,"con_id"=>$array->con_id,"pes_nasc"=>$array->pes_nasc,
				"pes_envelope"=>$array->pes_envelope,"pes_matricula"=>$array->pes_matricula,"usu_id"=>$array->usu_id,"con_nome"=>$array->con_nome,
				"pes_rela"=>$array->pes_rela,"pes_rg"=>$array->pes_rg,"pes_audi_rela"=>$array->pes_audi_rela,"pes_cargo"=>$array->pes_cargo,
				"pes_email"=>$array->pes_email,"pes_fone"=>$array->pes_fone,"pes_senha_fic"=>$array->pes_senha_fic);
			   } 
		  }
		  return $cli;
	}
	
	function envioFic($pes_id,$pfic_ip,$pfic_pessoais,$pes_nome,$pes_cpf,$pes_nasc,$pfic_id,$pes_foto_ant){
		//configura o upload pelo framework
		 $config['upload_path'] = './coletas/';
		 $config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		 $config['max_size'] = '10000000';
		 $config['max_width'] = '5000';
		 $config['max_height'] = '5000';
		 $config['encrypt_name'] = true;
		 $this->load->library('upload', $config);
		 $imagemCamf = NULL;
		if ($this->upload->do_upload("pes_foto")){
			$dataf = $this->upload->data();
			$imagemCamf = "coletas/".$dataf["file_name"];
		}
		if($pfic_id>0){
			$sql = "UPDATE pessoas_fics SET pfic_pessoais = ?, pfic_ip = ? WHERE pfic_id = ?";
			$res = $this->db->query($sql,array($pfic_pessoais,$pfic_ip,$pfic_id));
			//altera a pessoa colocando a foto nela e os dados pertinentes
			if($imagemCamf!=NULL){
				@unlink($pes_foto_ant);
				$this->setCampo('pes_foto',$imagemCamf,$pes_id);
			}
			//$this->setCampo('pes_nome',$pes_nome,$pes_id);
			$this->setCampo('pes_cpf',$pes_cpf,$pes_id);
			$this->setCampo('pes_nasc',$pes_nasc,$pes_id);
			return true;
		}else {
			$sql = "INSERT INTO pessoas_fics (pes_id, pfic_pessoais, pfic_familia, pfic_enderecos, pfic_empregos, pfic_escolar, pfic_antecedentes, pfic_obs, pfic_ip) VALUES (?,?,?,?,?,?,?,?,?) ";
			$res = $this->db->query($sql,array($pes_id,$pfic_pessoais, NULL, NULL, NULL, NULL, NULL, NULL,$pfic_ip));
			$pfic_id = $this->db->insert_id($res);
			if($pfic_id>0){
				//altera a pessoa colocando a foto nela e os dados pertinentes
				if($imagemCamf!=NULL){
					@unlink($pes_foto_ant);
					$this->setCampo('pes_foto',$imagemCamf,$pes_id);
				}
				$this->setCampo('pes_nome',$pes_nome,$pes_id);
				$this->setCampo('pes_cpf',$pes_cpf,$pes_id);
				$this->setCampo('pes_nasc',$pes_nasc,$pes_id);
				return $pfic_id;
			}else {
				@unlink($imagemCamf);
				return false;
			}
		}
	}
	
	function setCampoFic($campo,$valor,$pfic_id,$pes_id,$pes_foto_ant,$pfic_ip,$pfic_conc_token){
		//configura o upload pelo framework
		$config['upload_path'] = './coletas/';
		$config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		$config['max_size'] = '10000000';
		$config['max_width'] = '5000';
		$config['max_height'] = '5000';
		$config['encrypt_name'] = true;
		$this->load->library('upload', $config);
		$imagemCamf = NULL;
		$compl = "";
		if($pfic_conc_token){
			$compl.= ",pfic_conc_token = ? ";
			$vals = array($valor,$pfic_ip,$pfic_conc_token,$pfic_id);
		}else {
			$vals = array($valor,$pfic_ip,$pfic_id);
		}			
		$sql = "UPDATE pessoas_fics SET {$campo} = ?, pfic_ip = ? ".$compl." WHERE pfic_id = ?";
		$this->db->query($sql,$vals);
		
		if ($this->upload->do_upload("pes_foto")){
			$dataf = $this->upload->data();
			$imagemCamf = "coletas/".$dataf["file_name"];
			@unlink($pes_foto_ant);
			$this->setCampo('pes_foto',$imagemCamf,$pes_id);
		}
		
		return true;
	}
	
	function getDocumentosFic($con_id,$pes_id) {
		  $sql = "SELECT * FROM concursos_docs_fics WHERE con_id = ? ";
		  $res = $this->db->query($sql,array($con_id));
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					//verifica se o documento já foi enviado
					$docEnv = $this->getDocFic($array->cdf_id,$pes_id);
					$cli[] = array("cdf_id"=>$array->cdf_id,"con_id"=>$array->con_id,"cdf_nome"=>$array->cdf_nome,"cdf_label"=>$array->cdf_label,
					"cdf_obg"=>$array->cdf_obg,"docEnv"=>$docEnv);
			   } 
		  }
		  return $cli;
	}
	
	function getDocFic($cdf_id,$pes_id) {
		  $sql = "SELECT * FROM coletas WHERE cdf_id = ? and pes_id = ?";
		  $res = $this->db->query($sql,array($cdf_id,$pes_id));
		  $cli="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$cli = array("col_id"=>$array->col_id,"col_img"=>$array->col_img,"col_nome"=>$array->col_nome,"col_data_cad"=>$array->col_data_cad,
					"usu_id"=>$array->usu_id,"pes_id"=>$array->pes_id,"cdf_id"=>$array->cdf_id);
			   } 
		  }
		  return $cli;
	}
	
	function enviaCertidoesFic($pes_id,$col_nome,$cdf_id,$col_img_ant,$col_id,$usu_id){
		//configura o upload pelo framework
		 $config['upload_path'] = './coletas/';
		 $config['allowed_types'] = 'jpg|jpeg|JPG|JPEG|png|PNG|pdf|PDF';
		 $config['max_size'] = '6300';
		 $config['max_width'] = '5000';
		 $config['max_height'] = '5000';
		 $config['encrypt_name'] = true;
		 $this->load->library('upload', $config);
		 $imagemCamf = NULL;
		$ret = false;
		if ($this->upload->do_upload($col_nome)){
			$dataf = $this->upload->data();
			$imagemCamf = "coletas/".$dataf["file_name"];
			//caso já exista um envio substitui
			if($col_id){
				$sql = "UPDATE coletas SET col_img = ?, col_nome = ?, col_data_cad = ?, pes_id = ?, cdf_id = ? WHERE col_id = ?";
				$this->db->query($sql,array($imagemCamf,$col_nome,date('Y-m-d H:i:s'),$pes_id,$cdf_id,$col_id));
				@unlink($col_img_ant);
			}else {
				$sql = "INSERT INTO coletas (col_img, col_nome, col_data_cad, usu_id, pes_id, cdf_id) VALUES (?,?,?,?,?,?) ";
				$res = $this->db->query($sql,array($imagemCamf,$col_nome, date('Y-m-d H:i:s'), $usu_id, $pes_id, $cdf_id));
			}
			$ret = true;
		}
		return $ret;
	}
	
}
?>