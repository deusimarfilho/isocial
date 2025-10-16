<?php 
class csidao extends CI_Model{

	function __construct() { 
		parent::__construct();
	}
	
	function mudaSenhaCsi($usu_login,$senha){
		//Autenticação
		$auth = base64_encode("suporte:coin@2023#$");
		$posts = [
			"cpf"=>$usu_login,
			"senha"=>$senha
		];
		$curl = curl_init();
		curl_setopt_array($curl, array(
		  CURLOPT_CONNECTTIMEOUT, 60,
		  CURLOPT_RETURNTRANSFER => 1,
		  CURLOPT_SSL_VERIFYPEER => false,
		  CURLOPT_URL => "http://127.0.0.1/csi/index.php/api/setSenhaUsuCsi",
		  //CURLOPT_URL => "http://127.0.0.1/csi/index.php/api/setSenhaUsuCsi",
		  CURLOPT_POSTFIELDS => $posts,
		  CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 6.2; WOW64) AppleWebKit/537.31 (KHTML, like Gecko) Chrome/26.0.1410.64 Safari/537.31'
		));
		curl_setopt($curl, CURLOPT_HTTPHEADER, array(
		 'Authorization: Basic '.$auth
		));
		$resposta = @curl_exec($curl);
		curl_close($curl);
		$ret = "Erro: Erro ao enviar dados do mandado!";
		if($resposta){
			$resp = json_decode($resposta,true);
			$ret = 'Erro: Erro na resposta da API!';
			if($resp){
				$ret = 'Erro: Sem resposta formatada!';
				if(@$resp["msg"]){
					$ret = $resp["msg"];
				}
			}
		}
		return $ret;
	}
	
}
?>