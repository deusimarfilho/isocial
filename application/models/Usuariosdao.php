<?php 
class Usuariosdao extends CI_Model{

	function __construct() { 
		parent::__construct();
	}
	
	public function getLogin($login,$senha){
		  $sql = "SELECT * FROM usuarios WHERE usu_login = ? AND usu_senha = ? AND usu_sta = 1 ";
		  $res = $this->db->query($sql,array($login,$senha));
		  $usu="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$str_con_id = $this->getStr_con_id($array->usu_id);
					$usu = array('usu_id'=>$array->usu_id,'usu_nome'=>$array->usu_nome,'usu_senha'=>$array->usu_senha,'usu_login'=>$array->usu_login,
					'usu_nivel'=>$array->usu_nivel,'usu_subnivel'=>$array->usu_subnivel,'str_con_id'=>$str_con_id,'usu_token'=>$array->usu_token);
			   } 
		  }
		  return $usu;
	}
	
	public function verificaLogin($login,$usu_id){
		  $sql = "SELECT usu_id FROM usuarios WHERE usu_login = ? AND usu_sta = 1 AND usu_id <> ? ";
		  $res = $this->db->query($sql,array($login,$usu_id));
		  $usu=true;
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$usu = false;
			   } 
		  }
		  return $usu;
	}
	
	public function getSeguro($usu_id,$usu_senha){
		$sql = "SELECT * FROM usuarios WHERE usu_id = ? AND usu_senha = ? AND usu_sta = 1 ";
		  $res = $this->db->query($sql,array($usu_id,$usu_senha));
		  $usu="";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$str_con_id = $this->getStr_con_id($array->usu_id);
					$usu = array('usu_id'=>$array->usu_id,'usu_nome'=>$array->usu_nome,'usu_senha'=>$array->usu_senha,'usu_login'=>$array->usu_login,
					'usu_nivel'=>$array->usu_nivel,'usu_subnivel'=>$array->usu_subnivel,'str_con_id'=>$str_con_id,'usu_token'=>$array->usu_token);
			   } 
		  }
		  return $usu;
	}
	
	function seguranca($usu) {
		  $sql = "SELECT * FROM usuarios WHERE usu_login = ? AND usu_senha = ? AND usu_sta = 1 ";
		  $res = $this->db->query($sql,array($usu['usu_login'],$usu['usu_senha']));
		  $usu="";
		  $menu = "";
		  if($res->num_rows()>0){
			   foreach($res->result() as $array){
					$str_con_id = $this->getStr_con_id($array->usu_id);
					$usu = array('usu_id'=>$array->usu_id,'usu_nome'=>$array->usu_nome,'usu_senha'=>$array->usu_senha,'usu_login'=>$array->usu_login,
					'usu_nivel'=>$array->usu_nivel,'usu_subnivel'=>$array->usu_subnivel,'str_con_id'=>$str_con_id,'usu_token'=>$array->usu_token);
			   } 
		  }
		  return $usu;
	}

	function getUsuarios($usu_subnivel=-1){
		$sql = "SELECT * FROM usuarios where  usu_sta = 1";
		if($usu_subnivel>3){
			$sql.=" and usu_subnivel = {$usu_subnivel} ";
		}
		$res = $this->db->query($sql);
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli[] = array("usu_id"=>$array->usu_id,"usu_nome"=>$array->usu_nome,"usu_senha"=>$array->usu_senha,"usu_login"=>$array->usu_login
				,'usu_nivel'=>$array->usu_nivel,'usu_subnivel'=>$array->usu_subnivel);
			} 
		}
		return $cli;
	}

	function getUsu($usu_id,$usu_subnivel=-1){
		$sql = "SELECT * FROM usuarios WHERE usu_id = ? AND usu_sta = 1";
		if($usu_subnivel>3){
			$sql.=" and usu_subnivel = {$usu_subnivel} ";
		}
		$res = $this->db->query($sql,array($usu_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("usu_id"=>$array->usu_id,"usu_nome"=>$array->usu_nome,"usu_senha"=>$array->usu_senha,"usu_login"=>$array->usu_login
				,'usu_nivel'=>$array->usu_nivel,'usu_subnivel'=>$array->usu_subnivel,'usu_token'=>$array->usu_token);
			} 
		}
		return $cli;
	}
	
	function getPrimeiroUsu($usu_nivel){
		$sql = "SELECT * FROM usuarios WHERE usu_nivel = ? AND usu_sta = 1 LIMIT 0,1";
		$res = $this->db->query($sql,array($usu_nivel));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$conf = $this->getConfig();
				$cli = array("usu_id"=>$array->usu_id,"usu_nome"=>$array->usu_nome,"usu_senha"=>$array->usu_senha,"usu_login"=>$array->usu_login
				,'usu_nivel'=>$array->usu_nivel,'usu_subnivel'=>$array->usu_subnivel);
			} 
		}
		return $cli;
	}

	function editar($usu_id,$usu_nome,$usu_senha,$usu_login,$usu_nivel,$usu_subnivel){
		$sql = "UPDATE usuarios SET usu_nome = ?,usu_senha = ?,usu_login = ?, usu_nivel = ?,usu_subnivel = ? WHERE usu_id = ?";
		$this->db->query($sql,array($usu_nome,$usu_senha,$usu_login,$usu_nivel,$usu_subnivel,$usu_id));
		return true;
	}

	function salvar($usu_nome,$usu_senha,$usu_login,$usu_nivel,$usu_subnivel){
		$sql = "INSERT INTO usuarios (usu_nome,usu_senha,usu_login,usu_nivel,usu_subnivel) VALUES (?,?,?,?,?) ";
		$this->db->query($sql,array($usu_nome,$usu_senha,$usu_login,$usu_nivel,$usu_subnivel));
		if($this->db->affected_rows()>0){
			return true;
		}else {
			return false;
		}
	}

	function delete($usu_id){
		if($this->permiteDelete($usu_id)){
			$sql = "DELETE FROM usuarios WHERE usu_id = ? ";
			$this->db->query($sql,array($usu_id));
		}else {
			$sql = "UPDATE usuarios SET usu_sta = 0 WHERE usu_id = ? ";
			$this->db->query($sql,array($usu_id));
		}
		return true;
	}
	
	function permiteDelete($usu){
		//verifcia se o usuário tem registros para impedir a deleção
		$deleta = true;
		$sql = "SELECT usu_id FROM coletas WHERE usu_id = ?";
		$res = $this->db->query($sql,array($usu));
		if($res->num_rows()>0){
			$deleta = false;
		}
		//daqui para baixo verifica se é para deletar
		if($deleta){
			$sql = "SELECT usu_id FROM locais WHERE usu_id = ?";
			$res = $this->db->query($sql,array($usu));
			if($res->num_rows()>0){
				$deleta = false;
			}
		}
		if($deleta){
			$sql = "SELECT usu_id FROM pessoas WHERE usu_id = ?";
			$res = $this->db->query($sql,array($usu));
			if($res->num_rows()>0){
				$deleta = false;
			}
		}
		if($deleta){
			$sql = "SELECT usu_id FROM respostas WHERE usu_id = ?";
			$res = $this->db->query($sql,array($usu));
			if($res->num_rows()>0){
				$deleta = false;
			}
		}	
		return $deleta;
	}
	
	function getStr_con_id($usu_id){
		$sql = "SELECT con_id FROM concurso_usuario where usu_id = ? ";
		$res = $this->db->query($sql,array($usu_id));
		$cli="0";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli.= ",".$array->con_id;
			} 
		}
		return $cli;
	}
	
	function setLiberaTodasPessoas($usu_id){
		$sql = "UPDATE pessoas SET usu_id_ocupa = NULL WHERE usu_id_ocupa = ?";
		$this->db->query($sql,array($usu_id));
		return true;
	}
	
	function erroLoginIp($ip,$usu_login){
		//verifica se já tem o ip registrado no banco de tentativas
		$sql = "SELECT * FROM bloqueios WHERE blo_ip like ? and blo_login like ? and DATE(blo_data) = ?";
		$res = $this->db->query($sql,array($ip,$usu_login,date("Y-m-d")));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("blo_id"=>$array->blo_id,"blo_ip"=>$array->blo_ip,"blo_tentativa"=>$array->blo_tentativa,"blo_data"=>$array->blo_data
				,'blo_login'=>$array->blo_login);
			} 
		}
		if($cli){
			$sql = "UPDATE bloqueios SET blo_tentativa = (blo_tentativa+1) WHERE blo_ip = ?";
			$this->db->query($sql,array($cli["blo_ip"]));
		}else {
			$sql = "INSERT INTO bloqueios (blo_ip, blo_tentativa, blo_data, blo_login) VALUES (?,?,?,?) ";
			$this->db->query($sql,array($ip,1,date("Y-m-d H:i:s"),$usu_login));
		}
	}
	
	function verificaBloqueioIp($ip){
		$sql = "SELECT * FROM bloqueios WHERE blo_ip like ? and blo_tentativa > 25";
		$res = $this->db->query($sql,array($ip));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("blo_id"=>$array->blo_id,"blo_ip"=>$array->blo_ip,"blo_tentativa"=>$array->blo_tentativa,"blo_data"=>$array->blo_data
				,'blo_login'=>$array->blo_login);
			} 
		}
		return $cli;
	}
	
	function setCampo($campo,$valor,$usu_id){
		$sql = "UPDATE usuarios SET {$campo} = ? WHERE usu_id = ?";
		$this->db->query($sql,array($valor,$usu_id));
		return true;
	}
	
	function getLoginCpf($cpf){
		$sql = "SELECT * FROM usuarios where usu_login = ? and usu_sta = 1";
		$res = $this->db->query($sql,array($cpf));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){
				$cli = array('usu_id'=>$array->usu_id,'usu_nome'=>$array->usu_nome,'usu_login'=>$array->usu_login,'usu_email'=>"SEM",'ent_orgao'=>"SEM",
				'usu_senha'=>$array->usu_senha);
			}
		}
		return $cli;
	}
	
}
?>