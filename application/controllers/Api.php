<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {
	public $layout = 'ajax';
	public $title = 'Isocial';
	public $css = array();
	public $js = array();
	public $data = array('local'=>"",'emailSuporte'=>'');
	public $configMail = array('protocol' => 'smtp',
    'smtp_host' => '',
    'smtp_port' => 465,
    'smtp_user' => '',
    'smtp_pass' => '',
    );
	
	function __construct(){
		parent::__construct();
		$this->load->helper('url');	   
	    $this->data['local'] = site_url();
		$this->data["url"] = $this->data["local"];
		$this->load->model('usuariosdao');	
		$this->load->model('utilidades');
		$this->load->model('auditoriasdao');
		$this->data["user"] = "";
		$this->data["retorno"] = '';
		$this->data["token"] = '';
		
		if(!function_exists('apache_request_headers')) {
			$headers = $this->getHeaders();
		}else {
			$headers = apache_request_headers();
		}
		if(@$headers['Authorization']){
			$this->data["token"]  = $headers['Authorization'];
		}
		if($this->data["token"]){	
			//trata o token para verificar o login
			$tokenDecode = base64_decode(str_replace("Basic ","",$this->data["token"]));
			$tokenDecode = explode(":",$tokenDecode);
			if(@count($tokenDecode)>1){
				$login = $tokenDecode[0];
				$senha = md5($tokenDecode[1]);
				$this->data['user'] = $this->usuariosdao->getLogin($login,$senha);
			}
		}
		if($this->data["user"] && $this->data["token"]){
			$this->data["retorno"] = '{"error": false, "msg": "ok", "versao":"1.7", "user":{"nome":"'.$this->data['user']["usu_nome"].'"},"permissao":[]}';
		}else {
			header('Content-Type: application/json; charset=utf-8');
			$this->data["retorno"] = '{"error": true, "msg": "Acesso negado!"}'; 
			echo $this->data["retorno"];
			die;
		}
	}
	
	private function getHeaders()
	{
		$headers = array();
		foreach ($_SERVER as $k => $v)
			{
				if (substr($k, 0, 5) == "HTTP_")
					{
						$k = str_replace('_', ' ', substr($k, 5));
						$k = str_replace(' ', '-', ucwords(strtolower($k)));
						$headers[$k] = $v;
					}
			}
		return $headers;
	}
	
	public function index()
	{
		//header("Content-Type:text/html; charset=UTF-8");
		header('Content-Type: application/json; charset=utf-8');
		$this->data["retorno"] = '{"error": true, "msg": "Acesso negado!"}';
		echo $this->data["retorno"];
		die;		
	}
	
	public function getLoginEmailUsuCsi()
	{		
		$this->data["retorno"] = '{"login": false}';
		if(trim($this->input->post('cpf',TRUE)) && trim($this->input->post('email',TRUE)) && $this->data['user']['usu_login'] == "suporte"){
			$veri = $this->usuariosdao->getLoginCpf(preg_replace("/[^0-9]/","",trim($this->input->post('cpf',TRUE))));
			if($veri){
				if(trim($this->input->post('email',TRUE))==$veri["usu_email"]){
					$this->data["retorno"] = '{"login": "'.$veri["usu_login"].'","nome": "'.$veri["usu_nome"].'","orgao": "'.$veri["ent_orgao"].'","email": "'.$veri["usu_email"].'","senha": "'.$veri["usu_senha"].'"}';
				}
			}
		}
		header('Content-Type: application/json; charset=utf-8');
		echo $this->data["retorno"];
		die;
	}
	
	public function getLoginUsuCsi()
	{		
		$this->data["retorno"] = '{"login": false}';
		if(trim($this->input->post('cpf',TRUE)) && $this->data['user']['usu_login'] == "suporte"){
			$veri = $this->usuariosdao->getLoginCpf(preg_replace("/[^0-9]/","",trim($this->input->post('cpf',TRUE))));
			if($veri){
				$this->data["retorno"] = '{"login": "'.$veri["usu_login"].'","nome": "'.$veri["usu_nome"].'","orgao": "'.$veri["ent_orgao"].'","email": "'.$veri["usu_email"].'","senha": "'.$veri["usu_senha"].'"}';
			}
		}
		header('Content-Type: application/json; charset=utf-8');
		echo $this->data["retorno"];
		die;
	}
	
	public function ajustaUsuarioCsi()
	{		
		$this->data["retorno"] = '{"msg": "Sem dados para ajustar!"}';
		if(trim($this->input->post('cpf',TRUE)) && trim($this->input->post('senha',TRUE)) && trim($this->input->post('nome',TRUE)) && $this->data['user']['usu_login'] == "suporte"){
			$veri = $this->usuariosdao->getLoginCpf(preg_replace("/[^0-9]/","",trim($this->input->post('cpf',TRUE))));
			if($veri){
				$this->usuariosdao->setCampo("usu_senha",trim($this->input->post('senha',TRUE)),$veri["usu_id"]);
				$this->usuariosdao->setCampo("usu_nome",trim($this->input->post('nome',TRUE)),$veri["usu_id"]);
				$this->data["retorno"] = '{"msg": "ok"}';
			}
		}
		header('Content-Type: application/json; charset=utf-8');
		echo $this->data["retorno"];
		die;
	}
	
	public function iniciaSessaoCsi()
	{		
		$this->data["retorno"] = '{"sessao": false}';
		if(trim($this->input->post('cpf',TRUE)) && $this->data['user']['usu_login'] == "suporte"){
			$veri = $this->usuariosdao->getLoginCpf(preg_replace("/[^0-9]/","",trim($this->input->post('cpf',TRUE))));
			if($veri){
				//inicia a sessão no servidor
				$token = md5(uniqid());
				//insere o token e a data do token no banco de dados
				$this->usuariosdao->setCampo("usu_token",$token,$veri["usu_id"]);
				$this->data["retorno"] = '{"sessao": true,"token":"'.$token.'"}';
			}
		}
		header('Content-Type: application/json; charset=utf-8');
		echo $this->data["retorno"];
		die;
	}
}