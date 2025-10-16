<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public $layout = 'default';
	public $title = 'Investigação Social';
	public $css = array();
	public $js = array();
	public $data = array('local'=>"",'sessaoAdm'=>'logChamado');
	
	function __construct()
    {
        parent::__construct();
		$this->load->helper('url');	   
	    $this->data['local'] = site_url();
		$this->data["url"] = $this->data["local"];
		$this->load->model('utilidades');
		$this->data['utilidades'] = new Utilidades();
		//verifica se o ip está bloqueado
		$this->load->model('usuariosdao');
		//$this->data["bloqueiaIp"] = $this->usuariosdao->verificaBloqueioIp($this->get_client_ip());
        //if($this->data["bloqueiaIp"]){
			//echo "<center>ACESSO BLOQUEADO</center>";
			//die;
		//}
    }
	
	public function index()
	{
		$this->load->view('principal/login',$this->data);
	}
	
	public function loginFic()
	{
		$this->load->view('principal/loginFic',$this->data);
	}
	
	function captcha()
	{
		$codigoCaptcha = substr(md5( time()) ,0,4);
		$_SESSION['captcha'] = $codigoCaptcha;
		$imagemCaptcha = imagecreatefrompng("assets/img/fundocaptch.png");
		$fonteCaptcha = imageloadfont("assets/img/anonymous.gdf");
		$corCaptcha = imagecolorallocate($imagemCaptcha,255,0,0);
		imagestring($imagemCaptcha,$fonteCaptcha,15,5,$codigoCaptcha,$corCaptcha);
		header("Content-type: image/png");
		imagepng($imagemCaptcha);
		imagedestroy($imagemCaptcha);
		die;
	}
	
	private function get_client_ip() {
		$ipaddress = '';
		if (isset($_SERVER['HTTP_CLIENT_IP']))
			$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
		else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
		else if(isset($_SERVER['HTTP_X_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
		else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
		else if(isset($_SERVER['HTTP_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_FORWARDED'];
		else if(isset($_SERVER['REMOTE_ADDR']))
			$ipaddress = $_SERVER['REMOTE_ADDR'];
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
	}
}
