<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

	public $layout = 'default2';
	public $title = 'InvestigaÁ„o Social';
	public $css = array();
	public $js = array();
	public $data = array('local' => "", 'sessaoAdm' => 'logIsocial', 'logEmpresa' => 'logo.png');

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->data['local'] = site_url();
		$this->data["url"] = $this->data["local"];
		$this->data["sessaoAdm"] = "logCSI" . substr("602518bbdaad90b147d7d1d4aa16a2ad", 0, 9);
		$this->data["donoSessaoIso"] = "donoSessaoIso" . substr("602518bbdaad90b147d7d1d4aa16a2ad", 0, 9);
		$this->data["segceint"] = "segCSI" . substr("602518bbdaad90b147d7d1d4aa16a2ad", 0, 9);
		/*if($_SERVER["SERVER_NAME"] == "189.90.161.88" || $_SERVER["SERVER_NAME"] == "172.24.24.5"){
			echo "ACESSO NEGADO!";
			die;
		}*/

		if (!isset($_SESSION['' . $this->data['sessaoAdm']])) {
			$_SESSION['' . $this->data['sessaoAdm']] = "";
			$_SESSION['' . $this->data["donoSessaoIso"]] = "";
			//nome de sess„o diferente para cada usu·rio
			session_name(md5($this->data["segceint"] . $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']));
		}
		$this->load->model('usuariosdao');
		$this->load->model('utilidades');
		$this->load->model('auditoriasdao');

		//verifica a sess„o
		if ($_SESSION['' . $this->data['sessaoAdm']] && !$this->input->post('senha', TRUE)) {
			$this->data['usuario'] = $this->usuariosdao->seguranca($_SESSION['' . $this->data['sessaoAdm']]);
			if (!$this->data['usuario']) {
				header("Content-Type:text/html; charset=ISO-8859-1");
				print("<script type='text/javascript'>alert('Sess„o encerrada1!');window.location = '" . site_url() . "';</script>");
				die;
			}
			//seguranÁa da sess„o
			$tokenUser = md5($this->data["segceint"] . $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
			if ($_SESSION['' . $this->data["donoSessaoIso"]]  != $tokenUser) {
				redirect(site_url(), 'refresh');
				die;
			}
			if (!(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest')) {
				//libera as pessoas utilizadas pelo usu·rio
				$this->usuariosdao->setLiberaTodasPessoas($this->data['usuario']["usu_id"]);
			}
		} else if (!$this->input->post('senha', TRUE)) {
			header("Content-Type:text/html; charset=ISO-8859-1");
			print("<script type='text/javascript'>alert('Sess„o encerrada2!');window.location = '" . site_url() . "';</script>");
			redirect(site_url(), 'refresh');
			die;
		}
		$this->data['msnucli'] = "men_001";
		$this->data['utilidades'] = new Utilidades();
	}

	public function index()
	{
		$this->load->helper('url');
		redirect(site_url(), 'refresh');
	}

	public function inicio()
	{
		if ($this->input->post('senha', TRUE)) {
			if ($_SESSION['captcha'] == $this->input->post("captcha", TRUE)) {
				$this->data["bloqueiaIp"] = $this->usuariosdao->verificaBloqueioIp($this->get_client_ip());
				if ($this->data["bloqueiaIp"]) {
					echo "<center>ACESSO BLOQUEADO</center>";
					die;
				}
				$this->data['usuario'] = $this->usuariosdao->getLogin($this->input->post('login', TRUE), md5($this->input->post('senha', TRUE)));
				if ($this->data['usuario']) {
					$_SESSION['' . $this->data['sessaoAdm']] = $this->data['usuario'];
					//seguranÁa da sess„o
					$_SESSION['' . $this->data["donoSessaoIso"]] =  md5($this->data["segceint"] . $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
					//libera as pessoas utilizadas pelo usu·rio
					$this->usuariosdao->setLiberaTodasPessoas($this->data['usuario']["usu_id"]);
				} else {
					//grava a tentiva mal sucedida para ips externos
					if ($_SERVER["SERVER_NAME"] == "189.90.161.88" || $_SERVER["SERVER_NAME"] == "172.24.24.5") {
						$this->usuariosdao->erroLoginIp($this->get_client_ip(), $this->input->post('login', TRUE));
					}
					$_SESSION['' . $this->data['sessaoAdm']] = "";
					$_SESSION['' . $this->data["donoSessaoIso"]] = "";
					header("Content-Type:text/html; charset=ISO-8859-1");
					print('<script type="text/javascript">alert("Usu·rio e senha inv·lidos!");window.location = "' . site_url() . '";</script>');
					die;
				}
			} else {
				print('<script type="text/javascript">alert("O captcha n„o corresponde a imagem!");window.location = "' . site_url() . '";</script>');
			}
		}
		$this->data['ano'] = date("Y") - 1;
		if ($this->input->post('ano', TRUE)) {
			$this->data['ano'] = $this->input->post('ano', TRUE);
		}
		$this->load->model('concursosdao');
		$this->data['graf1'] =  $this->concursosdao->getGraficoTotalConcursos($this->data['ano']);
		$this->data['graf3'] =  $this->concursosdao->getGraficoTotalSituacaoConcursos($this->data['ano']);
		$this->load->view('principal/sistema', $this->data);
	}

	public function loginCsi()
	{
		$this->load->helper('url');
		if ($this->input->post('senha', TRUE) && $this->input->post('login', TRUE) && $this->input->post('token', TRUE)) {
			$this->data['usuario'] = $this->usuariosdao->getLogin($this->input->post('login', TRUE), $this->input->post('senha', TRUE));
			$bloqueia = true;
			$msg = "Usu·rio e senha inv·lidos!";
			if ($this->data['usuario']) {
				$msg = "Token de cesso inv·lido!";
				if ($this->input->post('token', TRUE) == $this->data['usuario']["usu_token"]) {
					$_SESSION['' . $this->data['sessaoAdm']] = $this->data['usuario'];
					//seguranÁa da sess„o
					$_SESSION['' . $this->data["donoSessaoIso"]] =  md5($this->data["segceint"] . $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
					//libera as pessoas utilizadas pelo usu·rio
					$this->usuariosdao->setLiberaTodasPessoas($this->data['usuario']["usu_id"]);
					$bloqueia = false;
					$this->usuariosdao->setCampo("usu_token", NULL, $this->data['usuario']["usu_id"]);
				}
			}
			if ($bloqueia) {
				$this->data['alertHtml'] = str_replace('%title%', 'AtenÁ„o!', $this->data['alertHtml']);
				$this->data['alertHtml'] = str_replace('%msg%', $msg, $this->data['alertHtml']);
				$this->data['alertHtml'] = str_replace('%tipo%', 'warning', $this->data['alertHtml']);
				$this->data['alertHtml'] = str_replace('%direction%', 'window.close();', $this->data['alertHtml']);
				header("Content-Type:text/html; charset=ISO-8859-1");
				print($this->data['alertHtml']);
				echo $msg;
				die;
			}
		}
		redirect(site_url() . "index.php/Admin/inicio", 'refresh');
	}

	function usuarios()
	{
		$this->load->model("usuariosdao");
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->data["usuarios"] = $this->usuariosdao->getUsuarios($this->data["usuario"]["usu_subnivel"]);
			$this->data['msnucli'] = "men_005";
			$this->load->view("usuarios/lista", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function usuarioForm()
	{
		$this->load->model("usuariosdao");
		$this->data["usuarioAt"] = "";
		$bloqueio = true;
		if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
			$this->data["usuarioAt"] = $this->usuariosdao->getUsu($this->uri->segment("3"), $this->data["usuario"]["usu_subnivel"]);
			if ($this->data["usuarioAt"]) {
				if ($this->data["usuario"]["usu_id"] == $this->data["usuarioAt"]["usu_id"]) {
					$bloqueio = false;
				}
			}
		}
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$bloqueio = false;
		}
		$this->data['msnucli'] = "men_005";
		if ($bloqueio) {
			$this->load->view("principal/acesso_negado", $this->data);
		} else {
			$this->load->view("usuarios/formulario", $this->data);
		}
	}

	function usuarioCad()
	{
		$this->load->model("usuariosdao");
		$senha = $this->input->post('usu_senha', TRUE);
		$msg = "Erro ao cadastrar dados!";
		$this->data["usuario"]["usu_nivel"] == 1 ? $dest = "usuarios" : $dest = "inicio";

		if ($this->input->post("usu_id", TRUE) > 0) {
			$usuariosAt = $this->usuariosdao->getUsu($this->input->post("usu_id", TRUE), $this->data["usuario"]["usu_subnivel"]);
			if ($usuariosAt) {
				if ($usuariosAt["usu_id"] == $this->data["usuario"]["usu_id"] || $this->data["usuario"]["usu_nivel"] == 1) {
					$veriLogin = $this->usuariosdao->verificaLogin($this->input->post('usu_login', TRUE), $this->input->post("usu_id", TRUE));
					$msg = "Login j· existente, escolha outro login!";
					if ($veriLogin) {
						$compl = "";
						if ($usuariosAt["usu_senha"] != $senha) {
							$senha = md5(($senha));
							//adicionado para mudar a senha do CSI
							$this->load->model("csidao");
							$compl = $this->csidao->mudaSenhaCsi($this->utilidades->ajustaAcentos($this->input->post("usu_login", TRUE)), $senha);
						}
						$tipo = $this->input->post("usu_nivel", TRUE);
						$usu_subnivel = $this->input->post("usu_subnivel", TRUE);
						if ($this->data["usuario"]["usu_nivel"] != 1) {
							$tipo = $usuariosAt["usu_nivel"];
						}
						if ($this->data["usuario"]["usu_subnivel"] > 3) {
							$usu_subnivel = $this->data["usuario"]["usu_subnivel"];
						}
						$au_text = "alterou o usuario " . $usuariosAt["usu_nome"] . " com os dados: nome " . $this->input->post('usu_nome', TRUE) . " login " . $this->input->post('usu_login', TRUE) . " nivel " . $this->utilidades->getNivel($tipo);
						$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "USUARIOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
						$this->usuariosdao->editar($this->input->post("usu_id", TRUE), $this->utilidades->ajustaAcentos($this->input->post("usu_nome", TRUE)), $senha, $this->utilidades->ajustaAcentos($this->input->post("usu_login", TRUE)), $tipo, $usu_subnivel);
						$msg = "Dados alterados com sucesso!" . $compl;
						if ($this->data['usuario']["usu_id"] == $this->input->post('usu_id', TRUE)) {
							$this->data['usuario']["usu_senha"] = $senha;
							$_SESSION['' . $this->data['sessaoAdm']] = $this->data['usuario'];
						}
					}
				}
			} else {
				$msg = "Usuario n„o localizado!";
			}
		} else if ($this->data["usuario"]["usu_nivel"] == 1) {
			$veriLogin = $this->usuariosdao->verificaLogin($this->input->post('usu_login', TRUE), $this->input->post("usu_id", TRUE));
			$msg = "Login j· existente, escolha outro login!";
			if ($veriLogin) {
				$tipo = $this->input->post("usu_nivel", TRUE);
				$usu_subnivel = $this->input->post("usu_subnivel", TRUE);
				if ($this->data["usuario"]["usu_nivel"] != 1) {
					if ($tipo == 1) {
						$tipo = 0;
					}
				}
				if ($this->data["usuario"]["usu_subnivel"] > 3) {
					$usu_subnivel = $this->data["usuario"]["usu_subnivel"];
				}
				//inseri na auditoria
				$au_text = "Cadastrou o usuario " . $this->input->post('usu_nome', TRUE) . " com o login " . $this->input->post('usu_login', TRUE) . " com a senha " . $senha . " com o nivel " . $this->utilidades->getNivel($tipo);
				$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "USUARIOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
				$ret = $this->usuariosdao->salvar($this->utilidades->ajustaAcentos($this->input->post("usu_nome", TRUE)), md5($senha), $this->utilidades->ajustaAcentos($this->input->post("usu_login", TRUE)), $tipo, $usu_subnivel);
				if ($ret) {
					$msg = "Dados cadastrados com sucesso!";
				}
			}
		}
		print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/" . $dest . "';</script>");
		redirect($this->data["local"] . "index.php/Admin/" . $dest, 'refresh');
		die;
	}

	function deleteUsuario($id)
	{
		$this->load->model("usuariosdao");
		$usuariosAt = $this->usuariosdao->getUsu($id, $this->data["usuario"]["usu_subnivel"]);
		if ($this->data["usuario"]["usu_nivel"] == 1 && $usuariosAt) {
			$this->usuariosdao->delete($id);
			$au_text = "Deletou o usuario " . $usuariosAt["usu_nome"];
			$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "USUARIOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
			print("<script type='text/javascript'>alert('Registro deletado com sucesso!');window.location = '" . $this->data["local"] . "index.php/Admin/usuarios';</script>");
			redirect($this->data["local"] . "index.php/Admin/usuarios", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function auditorias()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("auditoriasdao");
			$this->data['ini'] = "0";
			$this->data['fim'] = "0";
			$this->data['au_local'] = "0";
			$this->data['usu_id'] = "0";
			if ($this->uri->segment("3")) {
				$this->data['ini'] = $this->utilidades->dataAm($this->uri->segment("3", TRUE));
			}
			if ($this->uri->segment("4")) {
				$this->data['fim'] = $this->utilidades->dataAm($this->uri->segment("4", TRUE));
			}
			if ($this->uri->segment("5")) {
				$this->data['au_local'] = $this->uri->segment("5", TRUE);
			}
			if ($this->uri->segment("6")) {
				$this->data['usu_id'] = $this->uri->segment("6", TRUE);
			}
			$this->data["auditorias"] = "";
			if ($this->data['ini'] || $this->data['fim'] || $this->data['au_local'] || $this->data['usu_id']) {
				$this->data["auditorias"] = $this->auditoriasdao->getAuditoriasBusc($this->data['ini'], $this->data['fim'], $this->data['au_local'], $this->data['usu_id'], $this->data["usuario"]["usu_subnivel"]);
			}
			$this->load->model("usuariosdao");
			$this->data["usuarios"] = $this->usuariosdao->getUsuarios($this->data["usuario"]["usu_subnivel"]);
			$this->data["msnucli"] = "men_009";
			if ($this->data['ini']) {
				$this->data['ini'] = $this->utilidades->dataBr($this->data['ini']);
			}
			if ($this->data['fim']) {
				$this->data['fim'] = $this->utilidades->dataBr($this->data['fim']);
			}
			$this->load->view("auditorias/lista", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_est()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->load->model("tab_estdao");
			$this->data["tab_est"] = $this->tab_estdao->getTab_est();
			$this->data["msnucli"] = "men_006";
			$this->load->view("tab_est/lista", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_estForm()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->load->model("tab_estdao");
			$this->data["tab_estAt"] = "";
			if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
				$this->data["tab_estAt"] = $this->tab_estdao->getTab($this->uri->segment("3"));
			}
			$this->data["msnucli"] = "men_006";
			$this->load->view("tab_est/formulario", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_estCad()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->load->model("tab_estdao");
			if ($this->input->post("EST_ISN", TRUE) > 0) {
				$tab_estAt = $this->tab_estdao->getTab($this->input->post("EST_ISN", TRUE));
				if ($tab_estAt) {
					$this->tab_estdao->editar($this->input->post("EST_ISN", TRUE), $this->input->post("EST_SIG", TRUE), $this->utilidades->ajustaAcentos($this->input->post("EST_NOM", TRUE), TRUE));
					$msg = "Dados alterados com sucesso!";
				}
			} else {
				$ret = $this->tab_estdao->salvar($this->input->post("EST_SIG", TRUE), $this->utilidades->ajustaAcentos($this->input->post("EST_NOM", TRUE), TRUE));
				if ($ret) {
					$msg = "Dados cadastrados com sucesso!";
				} else {
					$msg = "Erro ao cadastrar dados!";
				}
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/tab_est';</script>");
			redirect($this->data["local"] . "index.php/Admin/tab_est", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function deleteTab_est($id)
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("tab_estdao");
			$this->tab_estdao->delete($id);
			print("<script type='text/javascript'>alert('Registro deletado com sucesso!');window.location = '" . $this->data["local"] . "index.php/Admin/tab_est';</script>");
			redirect($this->data["local"] . "index.php/Admin/tab_est", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_loc()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->data['EST_ISN'] = 0;
			if ($this->uri->segment("3")) {
				$this->data['EST_ISN'] = $this->uri->segment("3", TRUE);
			}
			$this->load->model("tab_locdao");
			$this->data["tab_loc"] = $this->tab_locdao->getTab_loc($this->data['EST_ISN']);
			$this->load->model("tab_estdao");
			$this->data["tab_est"] = $this->tab_estdao->getTab_est();
			$this->data["msnucli"] = "men_007";
			$this->load->view("tab_loc/lista", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_locForm()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->load->model("tab_locdao");
			$this->data["tab_locAt"] = "";
			if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
				$this->data["tab_locAt"] = $this->tab_locdao->getTab($this->uri->segment("3"));
			}
			$this->load->model("tab_estdao");
			$this->data["tab_est"] = $this->tab_estdao->getTab_est();
			$this->data["msnucli"] = "men_007";
			$this->load->view("tab_loc/formulario", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_locCad()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->load->model("tab_locdao");
			if ($this->input->post("LOC_ISN", TRUE) > 0) {
				$tab_locAt = $this->tab_locdao->getTab($this->input->post("LOC_ISN", TRUE));
				if ($tab_locAt) {
					$this->tab_locdao->editar($this->input->post("LOC_ISN", TRUE), $this->input->post("EST_ISN", TRUE), $this->utilidades->ajustaAcentos($this->input->post("LOC_NOM", TRUE), TRUE), $this->input->post("LOC_NUM_CEP", TRUE), $this->input->post("LOC_TIP_CEP", TRUE));
					$msg = "Dados alterados com sucesso!";
				}
			} else {
				$ret = $this->tab_locdao->salvar($this->input->post("EST_ISN", TRUE), $this->utilidades->ajustaAcentos($this->input->post("LOC_NOM", TRUE), TRUE), $this->input->post("LOC_NUM_CEP", TRUE), $this->input->post("LOC_TIP_CEP", TRUE));
				if ($ret) {
					$msg = "Dados cadastrados com sucesso!";
				} else {
					$msg = "Erro ao cadastrar dados!";
				}
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/tab_loc';</script>");
			redirect($this->data["local"] . "index.php/Admin/tab_loc", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function deleteTab_loc($id)
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("tab_locdao");
			$this->tab_locdao->delete($id);
			print("<script type='text/javascript'>alert('Registro deletado com sucesso!');window.location = '" . $this->data["local"] . "index.php/Admin/tab_loc';</script>");
			redirect($this->data["local"] . "index.php/Admin/tab_loc", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_bai()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->load->model("tab_locdao");
			$this->data['EST_ISN'] = 0;
			$this->data['LOC_ISN'] = 0;
			$this->data["tab_loc"] = "";
			if ($this->uri->segment("3")) {
				$this->data['EST_ISN'] = $this->uri->segment("3", TRUE);
			}
			if ($this->uri->segment("4")) {
				$this->data['LOC_ISN'] = $this->uri->segment("4", TRUE);
				$this->data["tab_loc"] = $this->tab_locdao->getTab_loc($this->data['EST_ISN']);
			}
			$this->load->model("tab_baidao");
			$this->data["tab_bai"] = $this->tab_baidao->getTab_bai($this->data['LOC_ISN']);
			$this->load->model("tab_estdao");
			$this->data["tab_est"] = $this->tab_estdao->getTab_est();
			$this->data["msnucli"] = "men_008";
			$this->load->view("tab_bai/lista", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_baiForm()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->load->model("tab_baidao");
			$this->data["tab_baiAt"] = "";
			$this->load->model("tab_locdao");
			$this->data["tab_loc"] = "";
			$this->load->model("tab_estdao");
			$this->data["tab_est"] = $this->tab_estdao->getTab_est();
			if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
				$this->data["tab_baiAt"] = $this->tab_baidao->getTab($this->uri->segment("3"));
				if ($this->data["tab_baiAt"]) {
					$this->data["tab_loc"] = $this->tab_locdao->getTab_loc($this->data["tab_baiAt"]["EST_ISN"]);
				}
			}
			$this->data["msnucli"] = "men_008";
			$this->load->view("tab_bai/formulario", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function tab_baiCad()
	{
		if ($this->data["usuario"]["usu_nivel"] < 3) {
			$this->load->model("tab_baidao");
			if ($this->input->post("BAI_ISN", TRUE) > 0) {
				$tab_baiAt = $this->tab_baidao->getTab($this->input->post("BAI_ISN", TRUE));
				if ($tab_baiAt) {
					$this->tab_baidao->editar($this->input->post("BAI_ISN", TRUE), $this->input->post("LOC_ISN", TRUE), $this->utilidades->ajustaAcentos($this->input->post("BAI_NOM_ABR", TRUE), TRUE), $this->utilidades->ajustaAcentos($this->input->post("BAI_NOM_EXT", TRUE), TRUE));
					$msg = "Dados alterados com sucesso!";
				}
			} else {
				$ret = $this->tab_baidao->salvar($this->input->post("LOC_ISN", TRUE), $this->utilidades->ajustaAcentos($this->input->post("BAI_NOM_ABR", TRUE), TRUE), $this->utilidades->ajustaAcentos($this->input->post("BAI_NOM_EXT", TRUE), TRUE));
				if ($ret) {
					$msg = "Dados cadastrados com sucesso!";
				} else {
					$msg = "Erro ao cadastrar dados!";
				}
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/tab_bai';</script>");
			redirect($this->data["local"] . "index.php/Admin/tab_bai", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function deleteTab_bai($id)
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("tab_baidao");
			$this->tab_baidao->delete($id);
			print("<script type='text/javascript'>alert('Registro deletado com sucesso!');window.location = '" . $this->data["local"] . "index.php/Admin/tab_bai';</script>");
			redirect($this->data["local"] . "index.php/Admin/tab_bai", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function desenhaCidBai($est)
	{
		$this->load->model('tab_locdao');
		$msg = '<select name="LOC_ISN" id="LOC_ISN" style="width:170px" data-rel="chosen"><option value="0">CIDADE</option>';
		$cidades = $this->tab_locdao->getAllEst($est);
		if ($cidades) {
			foreach ($cidades as $cid) {
				$msg .= '<option value="' . $cid['LOC_ISN'] . '">' . $cid['LOC_NOM'] . '</option>';
			}
		}
		$msg .= '</select><script type="text/javascript">$(function() { $(\'[data-rel="chosen"],[rel="chosen"]\').chosen(); });</script>';
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function desenhaCidCamp($val, $camp, $select, $campv, $campt)
	{
		$this->load->model('tab_locdao');
		$msg = '<select name="' . $select . '" id="' . $select . '" style="width:170px" data-rel="chosen"><option value="0">CIDADE</option>';
		$cidades = $this->tab_locdao->getTab_locCamp($val, $camp);
		if ($cidades) {
			foreach ($cidades as $cid) {
				$msg .= '<option value="' . $cid[$campv] . '">' . $cid[$campt] . '</option>';
			}
		}
		$msg .= '</select><script type="text/javascript">$(function() { $(\'[data-rel="chosen"],[rel="chosen"]\').chosen(); });</script>';
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function pessoas()
	{
		$this->data['con_id'] = $this->input->post('con_id', TRUE) ? $this->data['con_id'] = $this->input->post('con_id', TRUE) : $this->data['con_id'] = "0";
		$this->data['pes_nome'] = $this->input->post('pes_nome', TRUE) ? $this->data['pes_nome'] = $this->input->post('pes_nome', TRUE) : $this->data['pes_nome'] = "0";
		$this->data['pes_mae'] = $this->input->post('pes_mae', TRUE) ? $this->data['pes_mae'] = $this->input->post('pes_mae', TRUE) : $this->data['pes_mae'] = "0";
		$this->data['pes_pai'] = $this->input->post('pes_pai', TRUE) ? $this->data['pes_pai'] = $this->input->post('pes_pai', TRUE) : $this->data['pes_pai'] = "0";
		$this->data['pes_rela_final'] = $this->input->post('pes_rela_final', TRUE) > -1 ? $this->data['pes_rela_final'] = $this->input->post('pes_rela_final', TRUE) : $this->data['pes_rela_final'] = "-1";
		$this->data['pes_fic'] = $this->input->post('pes_fic', TRUE) > -1 ? $this->data['pes_fic'] = $this->input->post('pes_fic', TRUE) : $this->data['pes_fic'] = "-1";
		$this->data['pes_antecedentes'] = $this->input->post('pes_antecedentes', TRUE) > -1 ? $this->data['pes_antecedentes'] = $this->input->post('pes_antecedentes', TRUE) : $this->data['pes_antecedentes'] = "-1";

		if (!$this->data['pes_nome']) {
			if ($this->uri->segment("3")) {
				$this->data['pes_nome'] = urldecode($this->uri->segment("3"));
			}
		}
		if (!$this->data['pes_mae']) {
			if ($this->uri->segment("4")) {
				$this->data['pes_mae'] = urldecode($this->uri->segment("4"));
			}
		}
		if (!$this->data['pes_pai']) {
			if ($this->uri->segment("5")) {
				$this->data['pes_pai'] = urldecode($this->uri->segment("5"));
			}
		}
		if (!$this->data['con_id']) {
			if (is_numeric($this->uri->segment("6"))) {
				$this->data['con_id'] = $this->uri->segment("6");
			}
		}
		if ($this->data['pes_rela_final'] == -1) {
			if ($this->uri->segment("7") > -1) {
				$this->data['pes_rela_final'] = $this->uri->segment("7");
			}
		}
		if ($this->data['pes_fic'] == -1) {
			if ($this->uri->segment("8") > -1) {
				$this->data['pes_fic'] = $this->uri->segment("8");
			}
		}
		//p·gina do registro retornado na ediÁ„o
		$this->data['pagina'] = "0";
		if ($this->uri->segment("9")) {
			$this->data['pagina'] = urldecode($this->uri->segment("9"));
		}
		//string da busca
		$this->data['buscaStr'] = "0";
		if ($this->uri->segment("11")) {
			$this->data['buscaStr'] = urldecode($this->uri->segment("11"));
		}
		if ($this->data['pes_antecedentes'] == -1) {
			if ($this->uri->segment("10") > -1) {
				$this->data['pes_antecedentes'] = $this->uri->segment("10");
			}
		}

		$this->load->model("pessoasdao");
		$this->load->model("concursosdao");
		$this->data["pessoas"] = "";
		$this->data["titulo"] = "";
		$this->data["pessoas"] = "";
		if ($this->data['con_id'] || $this->data['pes_nome'] || $this->data['pes_mae'] || $this->data['pes_pai'] || $this->data['pes_rela_final'] > -1) {
			$this->data["pessoas"] = $this->pessoasdao->getPessoasFiltro($this->data['con_id'], $this->utilidades->removeAcentos($this->data['pes_nome']), $this->utilidades->removeAcentos($this->data['pes_mae']), $this->utilidades->removeAcentos($this->data['pes_pai']), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"], $this->data['pes_rela_final'], $this->data["usuario"]["usu_subnivel"], $this->data['pes_fic'],$this->data['pes_antecedentes']);
		}
		$this->data["concursosAt"] = $this->concursosdao->getCon($this->data['con_id'], $this->data["usuario"]["usu_subnivel"]);
		if ($this->data["concursosAt"]) {
			$this->data["titulo"] = "Concurso " . $this->utilidades->mostrarAcentos($this->data["concursosAt"]["con_nome"]);
		}
		$this->data["concursos"] = $this->concursosdao->getConcursos($this->data["usuario"]["usu_subnivel"]);
		$this->data["msnucli"] = "men_003";
		$this->load->view("pessoas/lista", $this->data);
	}

	function pessoasPDF()
	{
		$this->data['con_id'] = $this->input->post('con_id', TRUE) ? $this->data['con_id'] = $this->input->post('con_id', TRUE) : $this->data['con_id'] = "0";
		$this->data['pes_nome'] = $this->input->post('pes_nome', TRUE) ? $this->data['pes_nome'] = $this->input->post('pes_nome', TRUE) : $this->data['pes_nome'] = "0";
		$this->data['pes_mae'] = $this->input->post('pes_mae', TRUE) ? $this->data['pes_mae'] = $this->input->post('pes_mae', TRUE) : $this->data['pes_mae'] = "0";
		$this->data['pes_pai'] = $this->input->post('pes_pai', TRUE) ? $this->data['pes_pai'] = $this->input->post('pes_pai', TRUE) : $this->data['pes_pai'] = "0";
		$this->data['pes_rela_final'] = $this->input->post('pes_rela_final', TRUE) > -1 ? $this->data['pes_rela_final'] = $this->input->post('pes_rela_final', TRUE) : $this->data['pes_rela_final'] = "-1";
		$this->data['pes_fic'] = $this->input->post('pes_fic', TRUE) > -1 ? $this->data['pes_fic'] = $this->input->post('pes_fic', TRUE) : $this->data['pes_fic'] = "-1";
		$this->data['pes_antecedentes'] = $this->input->post('pes_antecedentes', TRUE) > -1 ? $this->data['pes_antecedentes'] = $this->input->post('pes_antecedentes', TRUE) : $this->data['pes_antecedentes'] = "-1";

		$this->load->model("pessoasdao");
		$this->load->model("concursosdao");
		$this->data["pessoas"] = "";
		$this->data["titulo"] = "";
		$this->data["pessoas"] = "";
		if ($this->data['con_id'] || $this->data['pes_nome'] || $this->data['pes_mae'] || $this->data['pes_pai'] || $this->data['pes_rela_final'] > -1) {
			$this->data["pessoas"] = $this->pessoasdao->getPessoasFiltro($this->data['con_id'], $this->utilidades->removeAcentos($this->data['pes_nome']), $this->utilidades->removeAcentos($this->data['pes_mae']), $this->utilidades->removeAcentos($this->data['pes_pai']), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"], $this->data['pes_rela_final'], $this->data["usuario"]["usu_subnivel"], $this->data['pes_fic'],$this->data['pes_antecedentes']);
		}
		$this->data["concursosAt"] = $this->concursosdao->getCon($this->data['con_id'], $this->data["usuario"]["usu_subnivel"]);
		if ($this->data["concursosAt"]) {
			$this->data["titulo"] = "Concurso " . $this->utilidades->mostrarAcentos($this->data["concursosAt"]["con_nome"]) . "<br />";
		}
		$html = '<table border="0" width="100%">
				<thead>
					<tr>
						<th align="left"><img src="' . $this->data["local"] . '/assets/img/coin.png" width="120"  /></th>
						<th align="center" style="font-size:20px;font-weight:bold;" width="90%">' . $this->data["titulo"] . ' RELAT”RIO DE CANDIDATOS </td>
					</tr>
				<thead>
				</table><br /><br />';
		$html .= '<table class="table table-striped table-bordered bootstrap-datatable" border="1"><tr>';
		if ($this->data['usuario']["usu_nivel"] == 1) {
			$html .= '<th>Relatorio</th>';
		}
		$html .= '<th>IncriÁ„o</th>
								<th>Nome</th>
								<th>CPF</th>
								<th>M„e</th>
								<th>Pai</th>
								<th>Nasc.</th>
								';
		if ($this->data['usuario']["usu_nivel"] == 1) {
			//$html.= '<th>Detalhes</th>';
		}
		$html .= '</tr>';
		if ($this->data["pessoas"]) {
			$posicao = 1;
			foreach ($this->data["pessoas"] as $at) {
				$html .= '<tr style="font-size:11px;border-bottom:1px solid black';
				if ($this->data['usuario']["usu_nivel"] == 1) {
					switch ($at["pes_rela_final"]) {
						case 1:
							$cor = "blue";
							break;
						case 2:
							$cor = "red";
							break;
						case 3:
							$cor = "green";
							break;
						case 4:
							$cor = "red";
							break;
						case 5:
							$cor = "brown";
							break;
						default:
							$cor = "black";
					}
					$html .= ';color:' . $cor;
				}
				$html .= '">';
				if ($this->data['usuario']["usu_nivel"] == 1) {
					$html .= '<td class="center" >' . $this->utilidades->getRelaFinal($at["pes_rela_final"]) . '</td>';
				}
				//$html.= '<td class="center" >'.$at["pes_envelope"].'</td>';
				$html .= '<td class="center" >' . $this->utilidades->mostrarAcentos($at["pes_matricula"]) . '</td>';
				$html .= '<td class="center" >' . $this->utilidades->mostrarAcentos($at["pes_nome"]) . '</td>';
				$html .= '<td class="center" >' . $at["pes_cpf"] . '</td>';
				$html .= '<td class="center" >' . $this->utilidades->mostrarAcentos($at["pes_mae"]) . '</td>';
				$html .= '<td class="center" >' . $this->utilidades->mostrarAcentos($at["pes_pai"]) . '</td>';
				$html .= '<td class="center" >' . $this->utilidades->dataBr($at["pes_nasc"]) . '</td>';
				//$html.= '<td class="center" >'.$this->utilidades->mostrarAcentos($at["loc_nom"]."/".$at["est_nom"]).'</td>';
				//$html.= '<td class="center" >'.$this->utilidades->mostrarAcentos($at["gru_nome"]).'</td>';
				if ($this->data['usuario']["usu_nivel"] == 1) {
					//$html.= '<td class="center" '.(!$at["pes_rela"]?'style="border:1px solid black"':'').'>';
					//$html.= 'Cadastrou: '.$this->utilidades->mostrarAcentos($at["usu_nome"]).'<br />';
					//$html.= 'Coletou: '.$this->utilidades->mostrarAcentos($at["coletores"]).'<br />';
					//$html.= 'Relatou: '.$this->utilidades->mostrarAcentos($at["pes_audi_rela"]).'</td>';
				}
				$html .= '</tr>';
				$posicao += 1;
			}
		}
		$html .= '</tbody></table>';
		//aumenta o limite da memoria do php 
		ini_set('memory_limit', '10000M');
		define('MPDF_PATH', './application/helpers/mpdf7/');
		include(MPDF_PATH . 'mpdf.php');
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->allow_charset_conversion = true; //Ativa a convers?o de caracteres;
		$mpdf->charset_in = 'windows-1252'; //Codifica??o do arquivo '$filename';		
		$mpdf->SetHTMLHeader("<table class='onze' width='100%' cellspacing='0' align='center' border='0'><tr><th>RESERVADO</th></tr></table>", 'O', true);
		$mpdf->SetHTMLFooter("<table class='onze' width='100%' cellspacing='0' align='center' border='0'><tr><th style='font-size:10px'>O destinat&aacute;rio &eacute; respons&aacute;vel pela manuten&ccedil;&atilde;o do sigilo do documento (Art. 63 e 65, Decreto N. 4.553, de 27/12/2002)</th></tr><tr><th>RESERVADO</th></tr></table>");
		$mpdf->WriteHTML($html);
		$mpdf->Output();
		//$mpdf->Output('Quiz'.$this->data["pessoasAt"]["pes_id"].'.pdf', 'D');
		exit();
		die;
	}

	function pessoasForm()
	{
		$this->load->model("pessoasdao");
		$this->load->model("tab_estdao");
		$this->load->model("tab_locdao");
		$this->load->model("concursosdao");
		$this->load->model("gruposdao");
		$this->data["pessoasAt"] = "";
		$this->data["cidades"] = "";
		$this->data["grupos"] = "";
		$this->uri->segment("4") ? $this->data['pes_nome'] = urldecode($this->uri->segment("4")) : $this->data['pes_nome'] = 0;
		$this->uri->segment("5") ? $this->data['pes_mae'] = urldecode($this->uri->segment("5")) : $this->data['pes_mae'] = 0;
		$this->uri->segment("6") ? $this->data['pes_pai'] = urldecode($this->uri->segment("6")) : $this->data['pes_pai'] = 0;
		is_numeric($this->uri->segment("7")) ? $this->data['con_id'] = $this->uri->segment("7") : $this->data['con_id'] = 0;
		$this->uri->segment("8") > -1 ? $this->data['pes_rela_final'] = $this->uri->segment("8") : $this->data['pes_rela_final'] = -1;
		$this->uri->segment("9") > -1 ? $this->data['pes_fic'] = $this->uri->segment("9") : $this->data['pes_fic'] = -1;
		$this->uri->segment("10") ? $this->data['pagina'] = urldecode($this->uri->segment("10")) : $this->data['pagina'] = 0;
		$this->uri->segment("12") ? $this->data['buscaStr'] = urldecode($this->uri->segment("12")) : $this->data['buscaStr'] = 0;
		$this->uri->segment("11") ? $this->data['pes_antecedentes'] = $this->uri->segment("11") : $this->data['pes_antecedentes'] = 0;
		if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
			$this->data["pessoasAt"] = $this->pessoasdao->getPes($this->uri->segment("3"), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"], $this->data["usuario"]["usu_subnivel"]);
			if ($this->data["pessoasAt"]) {
				$this->data["cidades"] = $this->tab_locdao->getTab_loc($this->data["pessoasAt"]['est_isn']);
				$this->data["grupos"] = $this->gruposdao->getGruposConcurso($this->data["pessoasAt"]['con_id']);
				//verifica a acupaÁ„o da ediÁ„o da pessoa
				if (!$this->data["pessoasAt"]["usu_id_ocupa"]) {
					$this->pessoasdao->setOcupaPessoa($this->data["usuario"]["usu_id"], $this->data["pessoasAt"]["pes_id"]);
					$this->data["pessoasAt"] = $this->pessoasdao->getPes($this->uri->segment("3"), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"]);
				}
			}
		}
		$this->data["concursos"] = $this->concursosdao->getConcursos($this->data["usuario"]["usu_subnivel"]);
		$this->data["estados"] = $this->tab_estdao->getTab_est();
		$this->data["msnucli"] = "men_003";
		$this->load->view("pessoas/formulario", $this->data);
	}

	function pessoasCad()
	{
		$this->load->model("pessoasdao");
		$this->uri->segment("3") ? $this->data['pes_nome'] = $this->uri->segment("3") : $this->data['pes_nome'] = 0;
		$this->uri->segment("4") ? $this->data['pes_mae'] = $this->uri->segment("4") : $this->data['pes_mae'] = 0;
		$this->uri->segment("5") ? $this->data['pes_pai'] = $this->uri->segment("5") : $this->data['pes_pai'] = 0;
		is_numeric($this->uri->segment("6")) ? $this->data['con_id'] = $this->uri->segment("6") : $this->data['con_id'] = 0;
		$this->uri->segment("7") > -1 ? $this->data['pes_rela_final'] = $this->uri->segment("7") : $this->data['pes_rela_final'] = -1;
		$this->uri->segment("8") > -1 ? $this->data['pes_fic'] = $this->uri->segment("8") : $this->data['pes_fic'] = -1;
		$this->uri->segment("9") ? $this->data['pagina'] = $this->uri->segment("9") : $this->data['pagina'] = 0;
		$this->uri->segment("11") ? $this->data['buscaStr'] = $this->uri->segment("11") : $this->data['buscaStr'] = 0;
		$this->uri->segment("10") > -1 ? $this->data['pes_antecedentes'] = $this->uri->segment("10") : $this->data['pes_antecedentes'] = -1;
		$this->load->model("concursosdao");
		$this->load->model("gruposdao");
		$this->load->model("tab_estdao");
		$this->load->model("tab_locdao");
		$this->load->model("tab_baidao");
		$concursosAt = $this->concursosdao->getCon($this->input->post("con_id", TRUE));
		$gruposAt = $this->gruposdao->getGru($this->input->post("gru_id", TRUE));
		$gruposAt ? $gruposAt = $gruposAt["gru_nome"] : $gruposAt = "SEM";
		$tab_estAt = $this->tab_estdao->getTab($this->input->post("est_isn", TRUE));
		$tab_estAt ? $tab_estAt = $tab_estAt["EST_NOM"] : $tab_estAt = "SEM";
		$tab_locAt = $this->tab_locdao->getTab($this->input->post("loc_isn", TRUE));
		$tab_locAt ? $tab_locAt = $tab_locAt["LOC_NOM"] : $tab_locAt = "SEM";
		$locaisStr = "";
		$auditoriaRelatorio = "";
		$retornoCad = 0;
		if ($this->input->post("addlocapes", TRUE)) {
			$locaisStr .= "<br />com locais:<br />";
			foreach ($this->input->post("addlocapes", TRUE) as $l) {
				$l = explode("|$", $l);
				if (@$l[0] > 0) {
					$tab_estAt2 = $this->tab_estdao->getTab($l[0]);
					$tab_estAt2 ? $tab_estAt2 = $tab_estAt2["EST_NOM"] : $tab_estAt2 = "SEM";
					$tab_locAt2 = $this->tab_locdao->getTab($l[1]);
					$tab_locAt2 ? $tab_locAt2 = $tab_locAt2["LOC_NOM"] : $tab_locAt2 = "SEM";
					$tab_baiAt = $this->tab_baidao->getTab($l[2]);
					$tab_baiAt ? $tab_baiAt = $tab_baiAt["BAI_NOM_EXT"] : $tab_baiAt = "SEM";
					//trata as datas caso vazio
					$iniRes = "";
					$iniFim = "";
					$tt = "";
					if (@$l[5]) {
						$iniRes = $l[5];
					}
					if (@$l[6]) {
						$iniFim = $l[6];
					}
					if (@$l[7]) {
						$tt = $this->utilidades->getTipoLocal($l[7]);
					}
					$locaisStr .= "<br /><br />EndereÁo: " . $l[4] . " Estado: " . $tab_estAt2 . " Cidade: " . $tab_locAt2 . " Bairro: " . $tab_baiAt . " Inicio Moradia: " . $iniRes . " Fim moradia" . $iniFim . " Periodo " . $l[9] . " Nome do local: " . $this->utilidades->ajustaAcentos($l[3]) . " Tipo: " . $tt;
				}
			}
		}
		$coletaStr = "<br /><br />Coletas:<br /><br />";
		$colletas = $this->input->post("coleta_id", TRUE);
		$coletas_nomes = $this->input->post("coleta_nome", TRUE);
		$controle_coletas = $this->input->post("controle_coletas", TRUE);
		for ($d = 1; $d <= $controle_coletas; $d++) {
			if (@$colletas[$d] == 0 || @$colletas[$d] > 0) {
				if (@$colletas[$d] == 0) {
					if (@$_FILES["coleta_foto_" . $d]["type"]) {
						$coletaStr .= "<br />Coletou " . $this->utilidades->ajustaAcentos($coletas_nomes[$d]) . " arquivo " . $_FILES["coleta_foto_" . $d]["name"];
					}
				}
			}
		}
		//tata nota
		$pes_nota = 0;
		if($this->input->post("pes_nota", TRUE)){
			$pes_nota = str_replace(",",".",$this->input->post("pes_nota", TRUE));
			$pes_nota = $this->utilidades->formataMoeda($pes_nota,2);
		}
		if ($this->input->post("pes_id", TRUE) > 0) {
			$pessoasAt = $this->pessoasdao->getPes($this->input->post("pes_id", TRUE), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"], $this->data["usuario"]["usu_subnivel"]);
			if ($pessoasAt) {
				$msg = "Campo CPF inv·lido!";
				if (@strlen($this->input->post("pes_cpf", TRUE)) > 11) {
					$msg = "O candidato est· sendo editado por outro agente!";
					if (!$pessoasAt["usu_id_ocupa"]) {
						//verifica se n„o È duplicado para barrar
						$veriP = $this->pessoasdao->verificaCPF($this->input->post("pes_cpf", TRUE), $this->input->post("pes_id", TRUE), $this->input->post("con_id", TRUE));
						$msg = "O candidato j· est· cadastrado no concurso!";
						if ($veriP) {
							$auditoriaRelatorio = $pessoasAt["pes_audi_rela"];
							$alteraRelatorio = false;
							//verifica se o relatorio foi alterado
							if ($pessoasAt["pes_rela"] != $this->utilidades->ajustaAcentos($this->input->post("pes_rela", FALSE))) {
								$auditoriaRelatorio .= "<br />" . $this->data['usuario']['usu_nome'];
								$alteraRelatorio = true;
								$au_text = "O sistema alterou status do candidato " . $pessoasAt["pes_nome"] . " para o status " . $this->utilidades->getRelaFinal(0);
								$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
							}
							$au_text = "alterou o candidato " . $pessoasAt["pes_nome"] . " do concurso " . $concursosAt["con_nome"] . " estado " . $tab_estAt . " Cidade " . $tab_locAt . " grupo " . $gruposAt . " com os dados: nome " . $this->utilidades->ajustaAcentos($this->input->post("pes_nome", TRUE)) . "<br />CPF: " . $this->input->post("pes_cpf", TRUE) . "<br />M„e: " . $this->utilidades->ajustaAcentos($this->input->post("pes_mae", TRUE)) . "<br />Pai: " . $this->utilidades->ajustaAcentos($this->input->post("pes_pai", TRUE)) . "<br />Envelope: " . $this->utilidades->ajustaAcentos($this->input->post("pes_envelope", TRUE)) . "<br />Matricula: " . $this->utilidades->ajustaAcentos($this->input->post("pes_matricula", TRUE)) . "<br />Nasc: " . $this->utilidades->dataAm($this->input->post("pes_nasc", TRUE)) . "<br /> RG:" . $this->input->post("pes_rg", TRUE) . "<br />Relatorio: " . $this->utilidades->ajustaAcentos($this->input->post("pes_rela", FALSE)) . "<br />Cargo: " . $this->utilidades->ajustaAcentos($this->input->post("pes_cargo", TRUE)) . "<br />Email: " . $this->input->post("pes_email", TRUE) . "<br />Fone: " . $this->input->post("pes_fone", TRUE) . $locaisStr . $coletaStr;
							$au_text.="<br />Nota: ".$pes_nota;
							$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
							$this->pessoasdao->editar($this->input->post("pes_id", TRUE), $this->utilidades->ajustaAcentos($this->input->post("pes_nome", TRUE)), $this->input->post("pes_cpf", TRUE), $this->utilidades->ajustaAcentos($this->input->post("pes_mae", TRUE)), $this->utilidades->ajustaAcentos($this->input->post("pes_pai", TRUE)), $this->input->post("est_isn", TRUE), $this->input->post("loc_isn", TRUE), $this->input->post("con_id", TRUE), $this->input->post("gru_id", TRUE), $this->utilidades->ajustaAcentos($this->input->post("pes_envelope", TRUE)), $this->utilidades->ajustaAcentos($this->input->post("pes_matricula", TRUE)), $this->utilidades->dataAm($this->input->post("pes_nasc", TRUE)), $this->utilidades->ajustaAcentos($this->input->post("pes_rela", FALSE)), $this->input->post("addlocapes", TRUE), $this->input->post("coleta_nome", TRUE), $this->input->post("coleta_id", TRUE), $this->data["usuario"]["usu_id"], $this->input->post("controle_coletas", TRUE), $pessoasAt["pes_foto"], $this->input->post("pes_rg", TRUE), $auditoriaRelatorio, $alteraRelatorio, $this->utilidades->ajustaAcentos($this->input->post("pes_cargo", TRUE)), $this->input->post("pes_email", TRUE), $this->input->post("pes_fone", TRUE), $this->input->post("pes_senha_fic", TRUE),$pes_nota);
							$msg = "Dados alterados com sucesso!";
						}
					}
				}
			} else {
				$msg = "Pessoa n„o localizada!";
			}
		} else {
			$msg = "Campo CPF inv·lido!";
			if (@strlen($this->input->post("pes_cpf", TRUE)) > 11) {
				//verifica se n„o È duplicado para barrar
				$veriP = $this->pessoasdao->verificaCPF($this->input->post("pes_cpf", TRUE), 0, $this->input->post("con_id", TRUE));
				$msg = "O candidato j· est· cadastrado no concurso!";
				if ($veriP) {
					$auditoriaRelatorio .= "<br />" . $this->data['usuario']['usu_nome'];
					$au_text = "Cadastrou o candidato " . $this->utilidades->ajustaAcentos($this->input->post("pes_nome", TRUE)) . " do concurso " . $concursosAt["con_nome"] . " estado " . $tab_estAt . " Cidade " . $tab_locAt . " grupo " . $gruposAt . " com os dados: nome " . $this->utilidades->ajustaAcentos($this->input->post("pes_nome", TRUE)) . "<br />CPF: " . $this->input->post("pes_cpf", TRUE) . "<br />M„e: " . $this->utilidades->ajustaAcentos($this->input->post("pes_mae", TRUE)) . "<br />Pai: " . $this->utilidades->ajustaAcentos($this->input->post("pes_pai", TRUE)) . "<br />Envelope: " . $this->utilidades->ajustaAcentos($this->input->post("pes_envelope", TRUE)) . "<br />Matricula: " . $this->utilidades->ajustaAcentos($this->input->post("pes_matricula", TRUE)) . "<br />Nasc: " . $this->utilidades->dataAm($this->input->post("pes_nasc", TRUE)) . "<br /> RG:" . $this->input->post("pes_rg", TRUE) . "<br />Relatorio: " . $this->utilidades->ajustaAcentos($this->input->post("pes_rela", FALSE)) . "<br />Cargo: " . $this->utilidades->ajustaAcentos($this->input->post("pes_cargo", TRUE)) . "<br />Email: " . $this->input->post("pes_email", TRUE) . "<br />Fone: " . $this->input->post("pes_fone", TRUE) . $locaisStr . $coletaStr;
					$au_text.="<br />Nota: ".$pes_nota;
					$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
					$ret = $this->pessoasdao->salvar($this->utilidades->ajustaAcentos($this->input->post("pes_nome", TRUE)), $this->input->post("pes_cpf", TRUE), $this->utilidades->ajustaAcentos($this->input->post("pes_mae", TRUE)), $this->utilidades->ajustaAcentos($this->input->post("pes_pai", TRUE)), $this->input->post("est_isn", TRUE), $this->input->post("loc_isn", TRUE), $this->input->post("con_id", TRUE), $this->input->post("gru_id", TRUE), $this->utilidades->ajustaAcentos($this->input->post("pes_envelope", TRUE)), $this->utilidades->ajustaAcentos($this->input->post("pes_matricula", TRUE)), $this->utilidades->dataAm($this->input->post("pes_nasc", TRUE)), $this->utilidades->ajustaAcentos($this->input->post("pes_rela", FALSE)), $this->input->post("addlocapes", TRUE), $this->input->post("coleta_nome", TRUE), $this->input->post("coleta_id", TRUE), $this->data["usuario"]["usu_id"], $this->input->post("controle_coletas", TRUE), $this->input->post("pes_rg", TRUE), $auditoriaRelatorio, $this->utilidades->ajustaAcentos($this->input->post("pes_cargo", TRUE)), $this->input->post("pes_email", TRUE), $this->input->post("pes_fone", TRUE), $this->input->post("pes_senha_fic", TRUE),$pes_nota);
					if ($ret) {
						$msg = "Dados cadastrados com sucesso!";
						$retornoCad = $ret;
					} else {
						$msg = "Erro ao cadastrar dados!";
					}
				}
			}
		}
		if ($retornoCad && $this->data["usuario"]["usu_nivel"] > 1) {
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/pessoasForm/" . $retornoCad . "/" . $this->data['pes_nome'] . "/" . $this->data['pes_mae'] . "/" . $this->data['pes_pai'] . "/" . $this->data['con_id'] . "/" . $this->data['pes_rela_final'] . "/" . $this->data['pes_fic'] . "/" . $this->data['pagina']. "/" . $this->data['pes_antecedentes'] . "/" . $this->data['buscaStr'] . "/#candidato" . $this->input->post("pes_id", TRUE) . "';</script>");
			redirect($this->data["local"] . "index.php/Admin/pessoasForm/" . $retornoCad . "/" . $this->data['pes_nome'] . "/" . $this->data['pes_mae'] . "/" . $this->data['pes_pai'] . "/" . $this->data['con_id'] . "/" . $this->data['pes_rela_final'] . "/" . $this->data['pagina']. "/" . $this->data['pes_antecedentes'] . "/" . $this->data['buscaStr'] . "/#candidato" . $this->input->post("pes_id", TRUE), 'refresh');
		} else {
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/pessoas/" . $this->data['pes_nome'] . "/" . $this->data['pes_mae'] . "/" . $this->data['pes_pai'] . "/" . $this->data['con_id'] . "/" . $this->data['pes_rela_final'] . "/" . $this->data['pes_fic'] . "/" . $this->data['pagina']. "/" . $this->data['pes_antecedentes'] . "/" . $this->data['buscaStr'] . "/#candidato" . $this->input->post("pes_id", TRUE) . "';</script>");
			redirect($this->data["local"] . "index.php/Admin/pessoas/" . $this->data['pes_nome'] . "/" . $this->data['pes_mae'] . "/" . $this->data['pes_pai'] . "/" . $this->data['con_id'] . "/" . $this->data['pes_rela_final'] . "/" . $this->data['pagina']. "/" . $this->data['pes_antecedentes'] . "/" . $this->data['buscaStr'] . "/#candidato" . $this->input->post("pes_id", TRUE), 'refresh');
		}
		die;
	}

	function deletePessoas($id)
	{
		$this->load->model("pessoasdao");
		$pessoasAt = $this->pessoasdao->getPes($id, $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"], $this->data["usuario"]["usu_subnivel"]);
		$msg = "Pessoa n„o localizada!";
		if ($pessoasAt) {
			if (!$pessoasAt["usu_id_ocupa"] && $this->data["usuario"]["usu_nivel"] == 1) {
				$this->pessoasdao->delete($id);
				$msg = "Registro deletado com sucesso!";
			}
		}
		print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/pessoas';</script>");
		redirect($this->data["local"] . "index.php/Admin/pessoas", 'refresh');
		die;
	}

	function importarPessoas()
	{
		$this->load->model("concursosdao");
		$this->data["concursos"] = $this->concursosdao->getConcursos($this->data["usuario"]["usu_subnivel"]);
		$this->data["msnucli"] = "men_003";
		$this->data["formDest"] = 'pessoasImportCad';
		if ($this->uri->segment("3") == "desbloq") {
			$this->data["formDest"] = 'pessoasImportCad2';
		}
		$this->load->view("pessoas/formularioImport", $this->data);
	}

	function pessoasImportCad()
	{
		set_time_limit(360);
		ini_set('memory_limit', '5028M');
		$this->load->model("concursosdao");
		$this->load->model('pessoasdao');
		$erro = "";
		$this->data["concursosAt"] = $this->concursosdao->getCon($this->input->post("con_id", TRUE));
		$this->data["total"] = 0;
		$this->data["cadastrados"] = 0;
		if ($this->data["concursosAt"]) {
			$arquivo = @$_FILES["arquivo"];
			if (!$arquivo) {
				$erro = "ARQUIVO N√O ENVIADO!";
			}
			if ($arquivo) {
				if (!preg_match("/xls/i", $arquivo["name"]) && !preg_match("/xlsx/i", $arquivo["name"])) {
					$erro = "ARQUIVO INV¡LIDO!";
				}
			}
			if (!$erro) {
				//configura o upload pelo framework
				$config['upload_path'] = './import/';
				$config['allowed_types'] = 'xls|xlsx';
				$config['max_size'] = '1000000';
				$config['encrypt_name'] = false;
				$this->load->library('upload', $config);
				if ($this->upload->do_upload("arquivo")) {
					$arquivo = $this->upload->data();
					$arquivo = "./import/" . $arquivo["file_name"];
				} else {
					$erro = $this->upload->display_errors();
				}
				if (!$erro) {
					define('EXCEL_PATH', './application/helpers/');
					include(EXCEL_PATH . 'PHPExcel.php');
					$objReader = new PHPExcel_Reader_Excel5();
					$objReader->setReadDataOnly(true);
					$objPHPExcel = $objReader->load($arquivo);
					$objPHPExcel->setActiveSheetIndex(0);
					$quebra = true;

					foreach ($objPHPExcel->setActiveSheetIndex(0)->getRowIterator() as $row) {
						$linha = "";
						if (!is_null($row)) {
							$cellIterator = $row->getCellIterator();
							$cellIterator->setIterateOnlyExistingCells(false);
							foreach ($cellIterator as $cell) {
								if (!is_null($cell)) {
									$value = $cell->getCalculatedValue();
									$linha[] = $value;
								}
							}
							//identifica o cabeÁalho
							if ($this->data["total"] == 0) {
								if (strtolower(trim($linha[0])) == "envelope" && strtolower(trim($linha[1])) == "inscricao" && strtolower(trim($linha[2])) == "candidato" && strtolower(trim($linha[3])) == "rg" && strtolower(trim($linha[4])) == "cpf" && strtolower(trim($linha[5])) == "genitora" && strtolower(trim($linha[6])) == "genitor") {
									$quebra = false;
								}
							}
							if ($quebra) {
								$erro = "Layout do arquivo csv incorreto!!";
								break;
							}
							//faz o cadastro no banco de dados
							if ($this->data["total"] > 0 && !$erro) {
								$linha[4] = $this->utilidades->limpaStrCpf(trim($linha[4]));
								$veri = $this->pessoasdao->verificaCPF($linha[4], 0, $this->data["concursosAt"]["con_id"]);
								if ($veri) {
									$ret = $this->pessoasdao->salvar(trim($linha[2]), trim($linha[4]), trim($linha[5]), trim($linha[6]), null, null, $this->data["concursosAt"]["con_id"], null, trim($linha[0]), trim($linha[1]), null, null, "", "", "", $this->data["usuario"]["usu_id"], 0, trim($linha[3]), null);
									if ($ret > 0) {
										$this->data["cadastrados"] += 1;
									}
								}
							}
							$this->data["total"] += 1;
						}
					}
				}
			}
		}

		if ($arquivo) {
			@unlink($arquivo);
		}
		if ($this->data["total"] > 0) {
			$this->data["total"] -= 1;
		}
		$this->data["msnucli"] = "men_003";
		$this->load->view("pessoas/formularioImportadas", $this->data);
	}

	function pessoasImportCad2()
	{
		set_time_limit(360);
		ini_set('memory_limit', '5028M');
		$this->load->model("concursosdao");
		$this->load->model('pessoasdao');
		$erro = "";
		$this->data["concursosAt"] = $this->concursosdao->getCon($this->input->post("con_id", TRUE));
		$this->data["total"] = 0;
		$this->data["cadastrados"] = 0;
		if ($this->data["concursosAt"]) {
			$arquivo = @$_FILES["arquivo"];
			if (!$arquivo) {
				$erro = "ARQUIVO N√O ENVIADO!";
			}
			if ($arquivo) {
				if (!preg_match("/xls/i", $arquivo["name"]) && !preg_match("/xlsx/i", $arquivo["name"])) {
					$erro = "ARQUIVO INV¡LIDO!";
				}
			}
			if (!$erro) {
				//configura o upload pelo framework
				$config['upload_path'] = './import/';
				$config['allowed_types'] = 'xls|xlsx';
				$config['max_size'] = '1000000';
				$config['encrypt_name'] = false;
				$this->load->library('upload', $config);
				if ($this->upload->do_upload("arquivo")) {
					$arquivo = $this->upload->data();
					$arquivo = "./import/" . $arquivo["file_name"];
				} else {
					$erro = $this->upload->display_errors();
				}
				if (!$erro) {
					define('EXCEL_PATH', './application/helpers/');
					include(EXCEL_PATH . 'PHPExcel.php');
					$objReader = new PHPExcel_Reader_Excel5();
					$objReader->setReadDataOnly(true);
					$objPHPExcel = $objReader->load($arquivo);
					$objPHPExcel->setActiveSheetIndex(0);
					$quebra = true;

					foreach ($objPHPExcel->setActiveSheetIndex(0)->getRowIterator() as $row) {
						$linha = "";
						if (!is_null($row)) {
							$cellIterator = $row->getCellIterator();
							$cellIterator->setIterateOnlyExistingCells(false);
							foreach ($cellIterator as $cell) {
								if (!is_null($cell)) {
									$value = $cell->getCalculatedValue();
									$linha[] = $value;
								}
							}
							//identifica o cabeÁalho
							if ($this->data["total"] == 0) {
								if (strtolower(trim($linha[0])) == "inscricao" && strtolower(trim($linha[1])) == "candidato" && strtolower(trim($linha[2])) == "grupo") {
									$quebra = false;
								}
							}
							if ($quebra) {
								$erro = "Layout do arquivo csv incorreto!!";
								break;
							}
							//faz o cadastro no banco de dados
							if ($this->data["total"] > 0 && !$erro && trim($linha[0])) {
								$gru_id = NULL;
								if (trim($linha[2]) > 0) {
									$gru_id = trim($linha[2]);
								}
								$veri = $this->pessoasdao->verificaCampoIgual('pes_matricula', trim($linha[0]), $this->data["concursosAt"]["con_id"], 0);
								if ($veri) {
									$ret = $this->pessoasdao->salvar(trim($linha[1]), '000.000.000-00', 'preencher', NULL, NULL, NULL, $this->input->post("con_id", TRUE), $gru_id, NULL, trim($linha[0]), NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
									if ($ret > 0) {
										$this->data["cadastrados"] += 1;
									}
								}
							}
							$this->data["total"] += 1;
						}
					}
				}
			}
		}

		if ($arquivo) {
			@unlink($arquivo);
		}
		if ($this->data["total"] > 0) {
			$this->data["total"] -= 1;
		}
		$this->data["msnucli"] = "men_003";
		$this->load->view("pessoas/formularioImportadas", $this->data);
	}

	function desenhaCidade($est)
	{
		$this->load->model('tab_locdao');
		$msg = '<select name="loc_isn" id="loc_isn" style="width:170px" data-rel="chosen" ><option value="0">CIDADE</option>';
		$cidades = $this->tab_locdao->getAllEst($est);
		if ($cidades) {
			foreach ($cidades as $cid) {
				$msg .= '<option value="' . $cid['LOC_ISN'] . '">' . $cid['LOC_NOM'] . '</option>';
			}
		}
		$msg .= '</select><script type="text/javascript">$(function() { $(\'[data-rel="chosen"],[rel="chosen"]\').chosen(); });</script>';
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function desenhaCidadeLocal($est)
	{
		$this->load->model('tab_locdao');
		$msg = '<select name="loc_isn_loc" id="loc_isn_loc" style="width:170px" data-rel="chosen" onchange="desenhaBaiLocal(this.value)"><option value="0">Selecione</option>';
		$cidades = $this->tab_locdao->getAllEst($est);
		if ($cidades) {
			foreach ($cidades as $cid) {
				$msg .= '<option value="' . $cid['LOC_ISN'] . '">' . $cid['LOC_NOM'] . '</option>';
			}
		}
		$msg .= '</select><script type="text/javascript">$(function() { $(\'[data-rel="chosen"],[rel="chosen"]\').chosen(); });</script>';
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function desenhaBairroLocal($cid)
	{
		$this->load->model('tab_baidao');
		$msg = '<select name="bai_isn_loc" id="bai_isn_loc" style="width:170px" data-rel="chosen" ><option value="0">Selecione</option>';
		$cidades = $this->tab_baidao->getAllCid($cid);
		if ($cidades) {
			foreach ($cidades as $cid) {
				$msg .= '<option value="' . $cid['BAI_ISN'] . '">' . $cid['BAI_NOM_EXT'] . '</option>';
			}
		}
		$msg .= '</select><script type="text/javascript">$(function() { $(\'[data-rel="chosen"],[rel="chosen"]\').chosen(); });</script>';
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function concursos()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("concursosdao");
			$this->data["concursos"] = $this->concursosdao->getConcursos($this->data["usuario"]["usu_subnivel"]);
			$this->data["msnucli"] = "men_001";
			$this->load->view("concursos/lista", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function concursosForm()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("concursosdao");
			$this->load->model("pessoasdao");
			$this->load->model("tab_estdao");
			$this->load->model("tab_locdao");
			$this->data["concursosAt"] = "";
			$this->data["cidades"] = "";
			if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
				$this->data["concursosAt"] = $this->concursosdao->getCon($this->uri->segment("3"), $this->data["usuario"]["usu_subnivel"]);
				if ($this->data["concursosAt"]) {
					$this->data["cidades"] = $this->tab_locdao->getTab_loc($this->data["concursosAt"]['est_isn']);
				}
			}
			$this->data["estados"] = $this->tab_estdao->getTab_est();
			$this->data["usuarios"] = $this->usuariosdao->getUsuarios();
			$this->data["msnucli"] = "men_001";
			$this->load->view("concursos/formulario", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function concursosCad()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("concursosdao");
			$this->load->model("tab_estdao");
			$this->load->model("tab_locdao");

			$con_externo = $this->input->post("con_externo", TRUE) ? 1 : 0;

			// Recebe o input que j· contÈm data e hora
			$con_fics_ini = $this->input->post("con_fics_ini", TRUE);
			$con_fics_fim = $this->input->post("con_fics_fim", TRUE);

			// Verifica se os campos de data e hora foram preenchidos
			if (!$con_fics_ini || !$con_fics_fim) {
				$con_fics_ini = NULL;
				$con_fics_fim = NULL;
			} else {
				// Se os inputs contÍm a data e a hora, n„o È necess·rio normalizar
				// Use o valor completo do input, pois ele j· vem no formato 'Y-m-d H:i:s'
				// ou pode ser convertido facilmente
				$con_fics_ini = date('Y-m-d H:i:s', strtotime($con_fics_ini));
				$con_fics_fim = date('Y-m-d H:i:s', strtotime($con_fics_fim));
			}
			//trata os subniveis
			$con_subniveis = NULL;
			$con_subniveisAud = "SEM SUBAGENCIAS EXCLUSIVAS PARA APOIO";
			if ($con_externo && $this->input->post("con_subniveis", TRUE)) {
				$con_subniveis = implode(',', $this->input->post("con_subniveis", TRUE));
				$con_subniveisAud = "ESCOLHEU SUBAGENCIAS PARA APOIO: <br />";
				foreach ($this->input->post("con_subniveis", TRUE) as $s) {
					$con_subniveisAud .= $this->utilidades->getSubNivel($s) . "<br />";
				}
			}
			if ($this->input->post("con_id", TRUE) > 0) {
				$concursosAt = $this->concursosdao->getCon($this->input->post("con_id", TRUE), $this->data["usuario"]["usu_subnivel"]);
				if ($concursosAt) {
					$this->concursosdao->editar($this->input->post("con_id", TRUE), $this->utilidades->ajustaAcentos($this->input->post("con_nome", TRUE)), $this->input->post("con_ano", TRUE), $this->input->post("est_isn", TRUE), $this->input->post("loc_isn", TRUE), $this->input->post("addPesCon"), $this->data['usuario']['usu_id'], $this->input->post("dig_id", TRUE), $this->input->post("dig_nome", TRUE), $this->input->post("controle_digs", TRUE), $con_externo, $con_fics_ini, $con_fics_fim, $this->input->post("cert_nome", TRUE), $this->input->post("cert_txt", TRUE), $this->input->post("controle_certs", TRUE), $this->input->post("cert_id", TRUE), $this->input->post("cert_obg", TRUE), $con_subniveis);
					$msg = "Dados alterados com sucesso!";

					$tab_estAt = $this->tab_estdao->getTab($this->input->post("est_isn", TRUE));
					$tab_estAt ? $tab_estAt = $tab_estAt["EST_NOM"] : $tab_estAt = "SEM";
					$tab_locAt = $this->tab_locdao->getTab($this->input->post("loc_isn", TRUE));
					$tab_locAt ? $tab_locAt = $tab_locAt["LOC_NOM"] : $tab_locAt = "SEM";
					$txtAud = "Nome: " . $this->utilidades->ajustaAcentos($this->input->post("con_nome", TRUE)) . "<br />Ano: " . $this->input->post("con_ano", TRUE) . "<br />Estado: " . $tab_estAt . "<br />Cidade: " . $tab_locAt;
					$txtAud .= "<br />Apoio externo: " . ($con_externo ? "SIM" : "NAO");
					$txtAud .= "<br />" . $con_subniveisAud;
					$txtAud .= "<br />fic online ini: " . $con_fics_ini . "<br />fic online fim: " . $con_fics_fim;
					$coletaStr = "<br /><br />Oficios:<br /><br />";
					$colletas = $this->input->post("dig_id", TRUE);
					$coletas_nomes = $this->input->post("dig_nome", TRUE);
					$controle_coletas = $this->input->post("controle_digs", TRUE);
					for ($d = 1; $d <= $controle_coletas; $d++) {
						if (@$colletas[$d] == 0) {
							if (@$_FILES["dig_foto_" . $d]["type"]) {
								$coletaStr .= "<br />Cadastrou " . $this->utilidades->ajustaAcentos($coletas_nomes[$d]) . " arquivo " . $_FILES["dig_foto_" . $d]["name"];
							}
						} else {
							if (@$_FILES["dig_foto_" . $d]["type"]) {
								$coletaStr .= "<br />Alterou " . $this->utilidades->ajustaAcentos($coletas_nomes[$d]) . " arquivo " . $_FILES["dig_foto_" . $d]["name"];
							}
						}
					}
					$coletaStr .= "<br /><br />Agentes:<br /><br />";
					if ($this->input->post("addPesCon")) {
						foreach ($this->input->post("addPesCon") as $u) {
							$usuAt = $this->usuariosdao->getUsu($u);
							if ($usuAt) {
								$coletaStr .= "<br />" . $usuAt["usu_nome"];
							}
						}
					}
					//fics concurso
					$certs_nomes = $this->input->post("cert_nome", TRUE);
					$certs_txts = $this->input->post("cert_txt", TRUE);
					$certs_obg = $this->input->post("cert_obg", TRUE);
					$coletaStr .= "<br /><br />Certidoes FIC:<br /><br />";
					for ($d = 1; $d <= $this->input->post("controle_certs", TRUE); $d++) {
						if (@$certs_nomes[$d] && @$certs_txts[$d]) {
							$coletaStr .= "<br />Nome: " . $this->utilidades->ajustaAcentos($certs_nomes[$d]) . " texto: " . $this->utilidades->ajustaAcentos($certs_txts[$d]) . " obg: " . ($certs_obg[$d] ? "SIM" : "NAO");
						}
					}
					$au_text = "Alterou o concurso " . $concursosAt["con_nome"] . " com os dados: <br /><br /><br />" . $txtAud . $coletaStr;
					$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CONCURSOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
				} else {
					$msg = "Concurso n„o localizado!";
				}
			} else {
				$ret = $this->concursosdao->salvar($this->utilidades->ajustaAcentos($this->input->post("con_nome", TRUE)), $this->input->post("con_ano", TRUE), date("Y-m-d H:i:s"), $this->input->post("est_isn", TRUE), $this->input->post("loc_isn", TRUE), $this->input->post("addPesCon"), $this->data['usuario']['usu_id'], $this->input->post("dig_id", TRUE), $this->input->post("dig_nome", TRUE), $this->input->post("controle_digs", TRUE), $con_externo, $con_fics_ini, $con_fics_fim, $this->input->post("cert_nome", TRUE), $this->input->post("cert_txt", TRUE), $this->input->post("controle_certs", TRUE), $this->input->post("cert_id", TRUE), $this->input->post("cert_obg", TRUE), $con_subniveis);
				if ($ret) {
					$concursosAt = $this->concursosdao->getCon($ret);
					$tab_estAt = $this->tab_estdao->getTab($this->input->post("est_isn", TRUE));
					$tab_estAt ? $tab_estAt = $tab_estAt["EST_NOM"] : $tab_estAt = "SEM";
					$tab_locAt = $this->tab_locdao->getTab($this->input->post("loc_isn", TRUE));
					$tab_locAt ? $tab_locAt = $tab_locAt["LOC_NOM"] : $tab_locAt = "SEM";
					$txtAud = "Nome: " . $this->utilidades->ajustaAcentos($this->input->post("con_nome", TRUE)) . "<br />Ano: " . $this->input->post("con_ano", TRUE) . "<br />Estado: " . $tab_estAt . "<br />Cidade: " . $tab_locAt;
					$txtAud .= "<br />Apoio externo: " . ($con_externo ? "SIM" : "NAO");
					$txtAud .= "<br />" . $con_subniveisAud;
					$txtAud .= "<br />fic online ini: " . $con_fics_ini . "<br />fic online fim: " . $con_fics_fim;
					$coletaStr = "<br /><br />Oficios:<br /><br />";
					$colletas = $this->input->post("dig_id", TRUE);
					$coletas_nomes = $this->input->post("dig_nome", TRUE);
					$controle_coletas = $this->input->post("controle_digs", TRUE);
					for ($d = 1; $d <= $controle_coletas; $d++) {
						if (@$colletas[$d] == 0) {
							if (@$_FILES["dig_foto_" . $d]["type"]) {
								$coletaStr .= "<br />Cadastrou " . $this->utilidades->ajustaAcentos($coletas_nomes[$d]) . " arquivo " . $_FILES["dig_foto_" . $d]["name"];
							}
						} else {
							if (@$_FILES["dig_foto_" . $d]["type"]) {
								$coletaStr .= "<br />Alterou " . $this->utilidades->ajustaAcentos($coletas_nomes[$d]) . " arquivo " . $_FILES["dig_foto_" . $d]["name"];
							}
						}
					}
					$coletaStr .= "<br /><br />Agentes:<br />";
					if ($this->input->post("addPesCon")) {
						foreach ($this->input->post("addPesCon") as $u) {
							$usuAt = $this->usuariosdao->getUsu($u);
							if ($usuAt) {
								$coletaStr .= "<br />" . $usuAt["usu_nome"];
							}
						}
					}
					//fics concurso
					$certs_nomes = $this->input->post("cert_nome", TRUE);
					$certs_txts = $this->input->post("cert_txt", TRUE);
					$certs_obg = $this->input->post("cert_obg", TRUE);
					$coletaStr .= "<br /><br />Certidoes FIC:<br /><br />";
					for ($d = 1; $d <= $this->input->post("controle_certs", TRUE); $d++) {
						if (@$certs_nomes[$d] && @$certs_txts[$d]) {
							$coletaStr .= "<br />Nome: " . $this->utilidades->ajustaAcentos($certs_nomes[$d]) . " texto: " . $this->utilidades->ajustaAcentos($certs_txts[$d]) . " obg: " . ($certs_obg[$d] ? "SIM" : "NAO");
						}
					}
					$au_text = "Alterou o concurso " . $concursosAt["con_nome"] . " com os dados: <br />" . $txtAud . $coletaStr;
					$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CONCURSOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
					$msg = "Dados cadastrados com sucesso!";
				} else {
					$msg = "Erro ao cadastrar dados!";
				}
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/concursos';</script>");
			redirect($this->data["local"] . "index.php/Admin/concursos", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function deleteConcursos($id)
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("concursosdao");
			$msg = "Registro deletado com sucesso!";
			$concursosAt = $this->concursosdao->getCon($id, $this->data["usuario"]["usu_subnivel"]);
			if ($concursosAt) {
				$msg = "Registro deletado com sucesso!";
				$this->concursosdao->delete($id);
				$au_text = "Deletou o concurso " . $concursosAt["con_nome"];
				$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CONCURSOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/concursos';</script>");
			redirect($this->data["local"] . "index.php/Admin/concursos", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function grupos()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("gruposdao");
			$this->data["grupos"] = $this->gruposdao->getGrupos($this->data["usuario"]["usu_subnivel"]);
			$this->data["msnucli"] = "men_001";
			$this->load->view("grupos/lista", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function gruposForm()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("gruposdao");
			$this->data["gruposAt"] = "";
			if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
				$this->data["gruposAt"] = $this->gruposdao->getGru($this->uri->segment("3"), $this->data["usuario"]["usu_subnivel"]);
			}
			$this->load->model("concursosdao");
			$this->load->model("pessoasdao");
			$this->data["pessoas"] = $this->pessoasdao->getPessoas();
			$this->data["concursos"] = $this->concursosdao->getConcursos($this->data["usuario"]["usu_subnivel"]);
			$this->data["msnucli"] = "men_001";
			$this->load->view("grupos/formulario", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function gruposCad()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("gruposdao");
			if ($this->input->post("gru_id", TRUE) > 0) {
				$gruposAt = $this->gruposdao->getGru($this->input->post("gru_id", TRUE), $this->data["usuario"]["usu_subnivel"]);
				if ($gruposAt) {
					$this->gruposdao->editar($this->input->post("gru_id", TRUE), $this->input->post("con_id", TRUE), $this->utilidades->ajustaAcentos($this->input->post("gru_nome", TRUE)), $this->input->post("candidatosadd", TRUE));
					$msg = "Dados alterados com sucesso!";
				} else {
					$msg = "Grupo n„o localizado";
				}
			} else {
				$ret = $this->gruposdao->salvar($this->input->post("con_id", TRUE), $this->utilidades->ajustaAcentos($this->input->post("gru_nome", TRUE)), $this->input->post("candidatosadd", TRUE));
				if ($ret) {
					$msg = "Dados cadastrados com sucesso!";
				} else {
					$msg = "Erro ao cadastrar dados!";
				}
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/grupos';</script>");
			redirect($this->data["local"] . "index.php/Admin/grupos", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function deleteGrupos($id)
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("gruposdao");
			$gruposAt = $this->gruposdao->getGru($id, $this->data["usuario"]["usu_subnivel"]);
			$msg = "Grupo n„o localizado!";
			if ($gruposAt) {
				$this->gruposdao->delete($id);
				$msg = "Registro deletado com sucesso!";
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/grupos';</script>");
			redirect($this->data["local"] . "index.php/Admin/grupos", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function perguntas()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("perguntasdao");
			$this->data["perguntas"] = $this->perguntasdao->getPerguntas($this->data["usuario"]["usu_subnivel"]);
			$this->load->model("concursosdao");
			$this->data["concursos"] = $this->concursosdao->getConcursos($this->data["usuario"]["usu_subnivel"]);
			$this->data["msnucli"] = "men_002";
			$this->load->view("perguntas/lista", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function perguntasForm()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("perguntasdao");
			$this->data["perguntasAt"] = "";
			if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
				$this->data["perguntasAt"] = $this->perguntasdao->getPer($this->uri->segment("3"), $this->data["usuario"]["usu_subnivel"]);
			}
			$this->load->model("concursosdao");
			$this->data["concursos"] = $this->concursosdao->getConcursos($this->data["usuario"]["usu_subnivel"]);
			$this->data["msnucli"] = "men_002";
			$this->load->view("perguntas/formulario", $this->data);
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function perguntasCad()
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("perguntasdao");
			$per_opcoes = 0;
			if ($this->input->post("opsadd", TRUE)) {
				$per_opcoes = 1;
			}
			if ($this->input->post("per_id", TRUE) > 0) {
				$perguntasAt = $this->perguntasdao->getPer($this->input->post("per_id", TRUE), $this->data["usuario"]["usu_subnivel"]);
				if ($perguntasAt) {
					$this->perguntasdao->editar($this->input->post("per_id", TRUE), $this->utilidades->ajustaAcentos($this->input->post("per_pergunta", TRUE)), $per_opcoes, $this->input->post("per_quant_resp", TRUE), $this->input->post("con_id", TRUE), $this->input->post("loca_tipo", TRUE), $this->input->post("opsadd", TRUE));
					$msg = "Dados alterados com sucesso!";
				} else {
					$msg = "Pergunta n„o localizada!";
				}
			} else {
				$ret = $this->perguntasdao->salvar($this->utilidades->ajustaAcentos($this->input->post("per_pergunta", TRUE)), $per_opcoes, $this->input->post("per_quant_resp", TRUE), $this->input->post("con_id", TRUE), $this->input->post("loca_tipo", TRUE), $this->input->post("opsadd", TRUE));
				if ($ret) {
					$msg = "Dados cadastrados com sucesso!";
				} else {
					$msg = "Erro ao cadastrar dados!";
				}
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/perguntas';</script>");
			redirect($this->data["local"] . "index.php/Admin/perguntas", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function deletePerguntas($id)
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model("perguntasdao");
			$perguntasAt = $this->perguntasdao->getPer($id, $this->data["usuario"]["usu_subnivel"]);
			$msg = "Pergunta n„o localizada!";
			if ($perguntasAt) {
				$this->perguntasdao->delete($id);
				$msg = "Registro deletado com sucesso!";
			}
			print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/perguntas';</script>");
			redirect($this->data["local"] . "index.php/Admin/perguntas", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function desenhaGrupo($con_id)
	{
		$this->load->model('gruposdao');
		$msg = '<select name="gru_id" id="gru_id" data-rel="chosen" ><option value="0">Selecione</option>';
		$grupos = $this->gruposdao->getGruposConcurso($con_id);
		if ($grupos) {
			foreach ($grupos as $g) {
				$msg .= '<option value="' . $g['gru_id'] . '">' . $this->utilidades->mostrarAcentos($g['gru_nome']) . '</option>';
			}
		}
		$msg .= '</select><script type="text/javascript">$(function() { $(\'[data-rel="chosen"],[rel="chosen"]\').chosen(); });</script>';
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function quiz($pes_id)
	{
		$this->load->model("pessoasdao");
		$this->load->model("perguntasdao");
		$this->data["pessoasAt"] = $this->pessoasdao->getPes($pes_id, 1, 1);
		if (!$this->data["pessoasAt"]) {
			echo "<center>Candidato n„o localizado!</center>";
		}
		$this->data["pergResidencia"] = $this->perguntasdao->getPerguntasTipos($this->data["pessoasAt"]["con_id"], 1);
		$this->data["pergTrabalho"] = $this->perguntasdao->getPerguntasTipos($this->data["pessoasAt"]["con_id"], 2);
		$this->data["pergEstudo"] = $this->perguntasdao->getPerguntasTipos($this->data["pessoasAt"]["con_id"], 3);
		$html = '<!DOCTYPE html>
			<html lang="en">
			<head>
			<meta charset="iso-8859-1">
			<title>Quiz ' . $this->data["pessoasAt"]["pes_id"] . '</title>
			<link id="bs-css" href="%local%/application/css/bootstrap-spacelab.css" rel="stylesheet">
			<style type="text/css">
				  body {
					padding-bottom: 40px;
				  }
				  .sidebar-nav {
					padding: 9px 0;
				  }
				</style> 
			</head>
			<body>';
		$cabecalhoFolha = '
			<table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th><img  src="' . $this->data["local"] . '/assets/images/logo_quiz.jpg" alt="Governo" width="200" align="center"/><th>
			<tr>
			<tr>
				<th>N&uacute;cleo de Opera&ccedil;&otilde;es<th>
			<tr>
			</table>
			<table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th>&nbsp;<th>
			<tr>';
		if ($this->data["pessoasAt"]["pes_foto"]) {
			$cabecalhoFolha .= '<tr>
				<th><img  src="' . $this->data["local"] . $this->data["pessoasAt"]["pes_foto"] . '" alt="Governo" width="150" align="center"/><th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>';
		}
		$cabecalhoFolha .= '<tr>
				<th style="background:#696969">
					QUESTION&Aacute;RIO DE INVESTIGA&Ccedil;&Atilde;O SOCIAL <br />
					GRUPO ' . $this->data["pessoasAt"]["gru_nome"] . ' - N&ordm; ' . $this->data["pessoasAt"]["pes_matricula"] . ' - ENVELOPE: ' . $this->data["pessoasAt"]["pes_envelope"] . '
				<th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>
			<tr>
				<th style="font-size:20px">
					' . $this->data["pessoasAt"]["con_nome"] . '
				<th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>
			<tr>
				<th style="font-size:12px">(Para preenchimento das equipes de campo)<th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>
			<tr>
				<th align="left">CANDIDATO: ' . $this->data["pessoasAt"]["pes_nome"] . '<th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>
			<tr>
				<th align="left">FILIA&Ccedil;&Atilde;O: ' . $this->data["pessoasAt"]["pes_mae"] . ' e ' . $this->data["pessoasAt"]["pes_pai"] . '<th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>
			</table>';



		//tratamento dos locais
		$residencias = '';
		if ($this->data["pessoasAt"]["locaisAgrupados"]) {
			$quantLocais = 1;
			foreach ($this->data["pessoasAt"]["locaisAgrupados"] as $estRes) {
				foreach ($estRes["cidades"] as $cidRes) {
					foreach ($cidRes["locais"] as $locc) {
						//verifica se for do subtipo asint e for local de estudos bloqueia
						$mostraLocal = true;
						if ($locc["loca_tipo"] == 3 && $this->data['usuario']["usu_subnivel"] == 4) {
							$mostraLocal = false;
						}
						if ($mostraLocal) {
							if ($residencias) {
								$html .= '<pagebreak>';
							}
							//desenha o cabeÁalho colocando a cidade e a quantidade de locais nessa cidade
							$html .= '<table class="onze" width="95%" cellspacing="0" align="center" border="0"><tr><th align="left">' . $cidRes["LOC_NOM"] . " " . $quantLocais . "/" . count($this->data["pessoasAt"]["locais"]) . "</th></tr></table>" . $cabecalhoFolha;
							//desenha os locais
							switch ($locc["loca_tipo"]) {
								case 2:
									$residencias = '<table class="onze" width="95%" cellspacing="0" align="center" border="0"><tr><th align="left">LOCAIS DE TRABALHO</th></tr>';
									$residencias .= '<tr><th align="left">' . $locc["loca_nome"] . '</th></tr>';
									$perguntasAt = $this->data["pergTrabalho"];
									break;
								case 3:
									$residencias = '<table class="onze" width="95%" cellspacing="0" align="center" border="0"><tr><th align="left">LOCAIS DE ESTUDO</th></tr>';
									$residencias .= '<tr><th align="left">' . $locc["loca_nome"] . '</th></tr>';
									$perguntasAt = $this->data["pergEstudo"];
									break;
								default:
									$residencias = '<table class="onze" width="95%" cellspacing="0" align="center" border="0"><tr><th align="left">&Aacute;REA RESIDENCIAL</th></tr>';
									$perguntasAt = $this->data["pergResidencia"];
									break;
							}
							$residencias .= '<tr><th align="left">' . $locc["loca_end"] . ', BAIRRO: ' . $locc["BAI_NOM_EXT"] . ', ' . $locc["LOC_NOM"] . '-' . $locc["EST_NOM"] . '</th></tr>';
							$residencias .= '<tr><th align="left">PERIODO: ' . ($locc["loca_ini"] && $locc["loca_ini"] ? $locc["loca_ini"] . ' A ' . $locc["loca_fim"] : '') . ' ' . $locc["loca_tempo"] . '</th></tr>';
							$residencias .= '<tr><th>&nbsp;</th></tr>';
							//perguntas
							//FAZ AS PERGUNTAS

							if ($perguntasAt) {
								$pos = 0;
								foreach ($perguntasAt as $pr) {
									$residencias .= '<tr><th align="left">' . $this->utilidades->alfabeto($pos) . '. ' . $pr["per_pergunta"] . '</th></tr>';
									if ($pr["opcoes"]) {
										$residencias .= '<tr><th align="left"><table class="onze" width="800" cellspacing="0" align="left" border="0"><tr>';
										$opcpos = 1;
										foreach ($pr["opcoes"] as $op) {
											$value = "";
											if ($this->data["pessoasAt"]["respostas"]) {
												foreach ($this->data["pessoasAt"]["respostas"] as $respp) {
													if ($locc["loca_id"] == $respp["loca_id"] && $pr["per_id"] == $respp["per_id"] && $opcpos == $respp["resp_ordem"] && $op["pero_id"] == $respp["pero_id"]) {
														$value = ';background:black;';
													}
												}
											}
											$residencias .= '<th style="border:1px solid black' . $value . '">&nbsp;</th><th align="left">' . $op["pero_op"] . '</th>';
											$opcpos += 1;
										}
										$residencias .= '</tr></table></th></tr>';
										$residencias .= '<tr><th align="left">Explique:</th></tr>';
									}
									$residencias .= '<tr><th>&nbsp;</th></tr>';
									for ($i = 1; $i <= $pr["per_quant_resp"]; $i++) {
										$value = "";
										if ($this->data["pessoasAt"]["respostas"]) {
											foreach ($this->data["pessoasAt"]["respostas"] as $respp) {
												if ($locc["loca_id"] == $respp["loca_id"] && $pr["per_id"] == $respp["per_id"] && $i == $respp["resp_ordem"] && !$respp["pero_id"]) {
													$value = $respp["resp_resp"];
												}
											}
										}
										if ($value) {
											$residencias .= '<tr><th align="left">' . $i . '. ' . $value . '</th></tr>';
											$residencias .= '<tr><th align="left"></th></tr>';
										} else {
											$residencias .= '<tr><th align="left">' . $i . '.____________________________________________________________________________________________________________________
											</th></tr>';
											$residencias .= '<tr><th align="left">______________________________________________________________________________________________________________________
											</th></tr>';
										}
									}
									$residencias .= '<tr><th>&nbsp;</th></tr>';
									$pos += 1;
								}
							}
							$residencias .= '</table>';
							//desenha o local para a assinatura do entrevistador
							$residencias .= '<br /><br /><table class="onze" width="95%" cellspacing="0" align="center" border="0">';
							$inves = "";
							$mats = "";
							if ($locc["agentesReponderam"]) {
								foreach ($locc["agentesReponderam"] as $agresp) {
									$inves .= "<br />" . $agresp["usu_nome"];
									$mats .= "<br />" . $agresp["usu_mat"];
								}
							}
							$residencias .= '<tr><th align="left" style="border:1px solid black">Agente entrevistador: ' . $inves . '<br /><br />Matricula: ' . $mats . '<br /><br />Ass:<br /><br /></th></tr>';
							$residencias .= '</table>';
							//fim perguntas
							$html .= $residencias;
							$quantLocais += 1;
						} //fim bloqueio locais
					}
				}
			}
		}

		$html .= '</body></html>';
		//echo $html;
		//die;
		//inseri na auditoria
		$au_text = "Baixou a quiz do candidato " . $this->data["pessoasAt"]["pes_nome"];
		$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);

		define('MPDF_PATH', './application/helpers/mpdf7/');
		include(MPDF_PATH . 'mpdf.php');
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->allow_charset_conversion = true; //Ativa a convers?o de caracteres;
		$mpdf->charset_in = 'windows-1252'; //Codifica??o do arquivo '$filename';		
		$mpdf->SetHTMLHeader("<table class='onze' width='100%' cellspacing='0' align='center' border='0'><tr><th>RESERVADO</th></tr></table>", 'O', true);
		$mpdf->SetHTMLFooter("<table class='onze' width='100%' cellspacing='0' align='center' border='0'><tr><th style='font-size:10px'>O destinat&aacute;rio &eacute; respons&aacute;vel pela manuten&ccedil;&atilde;o do sigilo do documento (Art. 63 e 65, Decreto N. 4.553, de 27/12/2002)</th></tr><tr><th>RESERVADO</th></tr></table>");
		$mpdf->WriteHTML($html);
		$mpdf->Output();
		//$mpdf->Output('Quiz'.$this->data["pessoasAt"]["pes_id"].'.pdf', 'D');
		exit();
		die;
	}

	function baixarColeta($col_id)
	{
		$this->load->model('pessoasdao');
		$coleta = $this->pessoasdao->getColetaPessoa($col_id);
		if (!$coleta) {
			echo "Coleta n„o localizada!";
			die;
		}
		set_time_limit(0);
		$aquivoNome = $coleta["col_img"];
		$arquivoLocal = $aquivoNome;
		// Verifica se o arquivo n„o existe
		if (!file_exists($arquivoLocal)) {
			echo "o arquivo foi removido do servidor!";
			exit;
		}
		switch (strtolower(substr(strrchr(basename($arquivoLocal), "."), 1))) { // verifica a extens„o do arquivo para pegar o tipo
			case "pdf":
				$tipo = "application/pdf";
				break;
			case "exe":
				$tipo = "application/octet-stream";
				break;
			case "zip":
				$tipo = "application/zip";
				break;
			case "doc":
				$tipo = "application/msword";
				break;
			case "xls":
				$tipo = "application/vnd.ms-excel";
				break;
			case "ppt":
				$tipo = "application/vnd.ms-powerpoint";
				break;
			case "gif":
				$tipo = "image/gif";
				break;
			case "png":
				$tipo = "image/png";
				break;
			case "jpg":
				$tipo = "image/jpg";
				break;
			case "jpeg":
				$tipo = "image/jpg";
				break;
			case "mp3":
				$tipo = "audio/mpeg";
				break;
			case "php": // deixar vazio por seuranÁa
			case "htm": // deixar vazio por seuranÁa
			case "html": // deixar vazio por seuranÁa
		}
		//inseri na auditoria
		$pessoa = $this->pessoasdao->getPes($coleta["pes_id"], 1, 1);
		$au_text = "Baixou a coleta " . $coleta["col_nome"] . " id " . $coleta["col_id"] . " do candidato " . $pessoa["pes_nome"];
		$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);

		header("Content-Type: " . $tipo); // informa o tipo do arquivo ao navegador
		header("Content-Length: " . filesize($arquivoLocal)); // informa o tamanho do arquivo ao navegador
		header("Content-Disposition: attachment; filename=" . basename($arquivoLocal)); // informa ao navegador que È tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
		readfile($arquivoLocal); // lÍ o arquivo
		exit; // aborta pÛs-aÁıes

	}

	function baixarDigs($dig_id)
	{
		$this->load->model('pessoasdao');
		$coleta = $this->pessoasdao->getDigitalizacaoPessoa($dig_id);
		if (!$coleta) {
			echo "DigitalizaÁ„o n„o localizada!";
			die;
		}
		set_time_limit(0);
		$aquivoNome = $coleta["dig_img"];
		$arquivoLocal = $aquivoNome;
		// Verifica se o arquivo n„o existe
		if (!file_exists($arquivoLocal)) {
			echo "o arquivo foi removido do servidor!";
			exit;
		}
		switch (strtolower(substr(strrchr(basename($arquivoLocal), "."), 1))) { // verifica a extens„o do arquivo para pegar o tipo
			case "pdf":
				$tipo = "application/pdf";
				break;
			case "exe":
				$tipo = "application/octet-stream";
				break;
			case "zip":
				$tipo = "application/zip";
				break;
			case "doc":
				$tipo = "application/msword";
				break;
			case "xls":
				$tipo = "application/vnd.ms-excel";
				break;
			case "ppt":
				$tipo = "application/vnd.ms-powerpoint";
				break;
			case "gif":
				$tipo = "image/gif";
				break;
			case "png":
				$tipo = "image/png";
				break;
			case "jpg":
				$tipo = "image/jpg";
				break;
			case "mp3":
				$tipo = "audio/mpeg";
				break;
			case "php": // deixar vazio por seuranÁa
			case "htm": // deixar vazio por seuranÁa
			case "html": // deixar vazio por seuranÁa
		}
		//inseri na auditoria
		$pessoa = $this->pessoasdao->getPes($coleta["pes_id"], 1, 1);
		$au_text = "Baixou a digitalizaÁ„o " . $coleta["dig_nome"] . " id " . $coleta["dig_id"] . " do candidato " . $pessoa["pes_nome"];
		$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);

		header("Content-Type: " . $tipo); // informa o tipo do arquivo ao navegador
		header("Content-Length: " . filesize($arquivoLocal)); // informa o tamanho do arquivo ao navegador
		header("Content-Disposition: attachment; filename=" . basename($arquivoLocal)); // informa ao navegador que È tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
		readfile($arquivoLocal); // lÍ o arquivo
		exit; // aborta pÛs-aÁıes

	}

	function baixarOfs($of_id)
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->load->model('concursosdao');
			$coleta = $this->concursosdao->getOficio($of_id);
			if (!$coleta) {
				echo "Oficio n„o localizado!";
				die;
			}
			set_time_limit(0);
			$aquivoNome = $coleta["of_img"];
			$arquivoLocal = $aquivoNome;
			// Verifica se o arquivo n„o existe
			if (!file_exists($arquivoLocal)) {
				echo "o arquivo foi removido do servidor!";
				exit;
			}
			switch (strtolower(substr(strrchr(basename($arquivoLocal), "."), 1))) { // verifica a extens„o do arquivo para pegar o tipo
				case "pdf":
					$tipo = "application/pdf";
					break;
				case "exe":
					$tipo = "application/octet-stream";
					break;
				case "zip":
					$tipo = "application/zip";
					break;
				case "doc":
					$tipo = "application/msword";
					break;
				case "xls":
					$tipo = "application/vnd.ms-excel";
					break;
				case "ppt":
					$tipo = "application/vnd.ms-powerpoint";
					break;
				case "gif":
					$tipo = "image/gif";
					break;
				case "png":
					$tipo = "image/png";
					break;
				case "jpg":
					$tipo = "image/jpg";
					break;
				case "mp3":
					$tipo = "audio/mpeg";
					break;
				case "php": // deixar vazio por seuranÁa
				case "htm": // deixar vazio por seuranÁa
				case "html": // deixar vazio por seuranÁa
			}
			//inseri na auditoria
			$concurso = $this->concursosdao->getCon($coleta["con_id"]);
			$au_text = "Baixou o Oficio " . $coleta["of_nome"] . " id " . $coleta["of_id"] . " do concurso " . $pessoa["pes_nome"];
			$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CONCURSOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);

			header("Content-Type: " . $tipo); // informa o tipo do arquivo ao navegador
			header("Content-Length: " . filesize($arquivoLocal)); // informa o tamanho do arquivo ao navegador
			header("Content-Disposition: attachment; filename=" . basename($arquivoLocal)); // informa ao navegador que È tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
			readfile($arquivoLocal); // lÍ o arquivo
			exit; // aborta pÛs-aÁıes
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function baixarDigitalizados($pes_id, $campo)
	{
		$this->load->model('pessoasdao');
		$pessoa = $this->pessoasdao->getPes($pes_id, $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"]);
		if (!$pessoa) {
			echo "Pessoa n„o localizada!";
			die;
		}
		set_time_limit(0);
		$aquivoNome = $pessoa[$campo];
		$arquivoLocal = $aquivoNome;
		// Verifica se o arquivo n„o existe
		if (!file_exists($arquivoLocal)) {
			echo "o arquivo foi removido do servidor!";
			exit;
		}
		switch (strtolower(substr(strrchr(basename($arquivoLocal), "."), 1))) { // verifica a extens„o do arquivo para pegar o tipo
			case "pdf":
				$tipo = "application/pdf";
				break;
			case "exe":
				$tipo = "application/octet-stream";
				break;
			case "zip":
				$tipo = "application/zip";
				break;
			case "doc":
				$tipo = "application/msword";
				break;
			case "xls":
				$tipo = "application/vnd.ms-excel";
				break;
			case "ppt":
				$tipo = "application/vnd.ms-powerpoint";
				break;
			case "gif":
				$tipo = "image/gif";
				break;
			case "png":
				$tipo = "image/png";
				break;
			case "jpg":
				$tipo = "image/jpg";
				break;
			case "mp3":
				$tipo = "audio/mpeg";
				break;
			case "php": // deixar vazio por seuranÁa
			case "htm": // deixar vazio por seuranÁa
			case "html": // deixar vazio por seuranÁa
		}
		//inseri na auditoria
		$au_text = "Baixou a quiz digitalizada do candidato " . $pessoa["pes_nome"];
		$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
		header("Content-Type: " . $tipo); // informa o tipo do arquivo ao navegador
		header("Content-Length: " . filesize($arquivoLocal)); // informa o tamanho do arquivo ao navegador
		header("Content-Disposition: attachment; filename=" . basename($arquivoLocal)); // informa ao navegador que È tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
		readfile($arquivoLocal); // lÍ o arquivo
		exit; // aborta pÛs-aÁıes

	}

	function baixarTodasColetas($pes_id)
	{
		$this->load->model('pessoasdao');
		$pessoasAt = $this->pessoasdao->getPes($pes_id, 1, 1);
		if (!$pessoasAt) {
			echo "Coletas n„o localizadas!";
			die;
		}
		set_time_limit(0);
		//deleta todos arquivos zip da pasta
		$dir = dir("./coletas/");
		while ($arq = $dir->read()) {
			if (($arq != '.') && ($arq != '..')) {
				$ext = substr($arq, (strlen($arq) - 3), 3);
				if (strtolower($ext) == "zip") {
					@unlink("./coletas/" . $arq);
				}
			}
		}
		$dir->close();
		$zip = new ZipArchive();
		$zip->open("./coletas/" . $pessoasAt["pes_id"] . ".zip", ZipArchive::CREATE | ZipArchive::OVERWRITE);
		foreach ($pessoasAt["coletas"] as $coleta) {
			$aquivoNome = $coleta["col_img"];
			$arquivoLocal = $aquivoNome;
			// Verifica se o arquivo n„o existe
			if (!file_exists($arquivoLocal)) {
				continue;
			}
			// Adiciona-o ao objeto para compress„o
			$zip->addFile($arquivoLocal);
		}
		// Fecha o objeto. Necess·rio para gerar o arquivo zip final.
		$zip->close();
		//inseri na auditoria
		$au_text = "Baixou todas coletas do candidato " . $pessoasAt["pes_nome"];
		$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);

		header("Content-Type: application/zip"); // informa o tipo do arquivo ao navegador
		header("Content-Length: " . filesize("./coletas/" . $pessoasAt["pes_id"] . ".zip")); // informa o tamanho do arquivo ao navegador
		header("Content-Disposition: attachment; filename=" . $pessoasAt["pes_id"] . ".zip"); // informa ao navegador que È tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
		readfile("./coletas/" . $pessoasAt["pes_id"] . ".zip"); // lÍ o arquivo
		exit;
	}

	function verificaCpf($pes_cpf, $pes_id, $con_id)
	{
		$this->load->model('pessoasdao');
		$pes_cargo = $this->input->post("pes_cargo", TRUE) ? $this->input->post("pes_cargo", TRUE) : 0;
		$veri = $this->pessoasdao->verificaCPF($pes_cpf, $pes_id, $con_id, $pes_cargo);
		$veri ? $msg = "1|Ok" : $msg = "0|A pessoa j· se encontra cadastrada neste concurso!";
		if ($veri) {
			$veri = $this->pessoasdao->verificaCPF($pes_cpf, $pes_id, 0);
			$veri ? $msg = "1|Ok" : $msg = "1|A pessoa j· se encontra cadastrada no sistema, verifique se n„o È possÌvel aproveitar as coletas realizadas!";
		}
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function responderQuiz($pes_id)
	{
		$this->load->model("pessoasdao");
		$this->load->model("perguntasdao");
		$this->data["pessoasAt"] = "";
		$this->data["cidades"] = "";
		$this->data["grupos"] = "";
		$this->uri->segment("4") ? $this->data['pes_nome'] = urldecode($this->uri->segment("4")) : $this->data['pes_nome'] = 0;
		$this->uri->segment("5") ? $this->data['pes_mae'] = urldecode($this->uri->segment("5")) : $this->data['pes_mae'] = 0;
		$this->uri->segment("6") ? $this->data['pes_pai'] = urldecode($this->uri->segment("6")) : $this->data['pes_pai'] = 0;
		is_numeric($this->uri->segment("7")) ? $this->data['con_id'] = $this->uri->segment("7") : $this->data['con_id'] = 0;
		$this->uri->segment("8") > -1 ? $this->data['pes_rela_final'] = $this->uri->segment("8") : $this->data['pes_rela_final'] = -1;
		$this->uri->segment("9") > -1 ? $this->data['pes_fic'] = $this->uri->segment("9") : $this->data['pes_fic'] = -1;
		$this->uri->segment("10") ? $this->data['pagina'] = urldecode($this->uri->segment("10")) : $this->data['pagina'] = 0;
		$this->uri->segment("11") ? $this->data['buscaStr'] = urldecode($this->uri->segment("11")) : $this->data['buscaStr'] = 0;
		$this->data["pessoasAt"] = $this->pessoasdao->getPes($pes_id, $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"]);
		$this->data["msnucli"] = "men_003";
		if (!$this->data["pessoasAt"]) {
			echo "Pessoa n„o localizada!";
			die;
		}
		$this->data["pergResidencia"] = $this->perguntasdao->getPerguntasTipos($this->data["pessoasAt"]["con_id"], 1);
		$this->data["pergTrabalho"] = $this->perguntasdao->getPerguntasTipos($this->data["pessoasAt"]["con_id"], 2);
		$this->data["pergEstudo"] = $this->perguntasdao->getPerguntasTipos($this->data["pessoasAt"]["con_id"], 3);
		//retira o aviso da quiz caso seja da inteligÍncia
		if ($this->data['usuario']['usu_nivel'] == 1 && ($this->data['usuario']['usu_subnivel'] == 1 || $this->data['usuario']['usu_subnivel'] == 4)) {
			$this->pessoasdao->setCampo("pes_aviso", NULL, $pes_id);
		}
		$this->load->view("pessoas/formularioQuiz", $this->data);
	}

	function quizCad()
	{
		$this->load->model("pessoasdao");
		$this->load->model("perguntasdao");

		$this->uri->segment("3") ? $this->data['pes_nome'] = $this->uri->segment("3") : $this->data['pes_nome'] = 0;
		$this->uri->segment("4") ? $this->data['pes_mae'] = $this->uri->segment("4") : $this->data['pes_mae'] = 0;
		$this->uri->segment("5") ? $this->data['pes_pai'] = $this->uri->segment("5") : $this->data['pes_pai'] = 0;
		is_numeric($this->uri->segment("6")) ? $this->data['con_id'] = $this->uri->segment("6") : $this->data['con_id'] = 0;
		$this->uri->segment("7") > -1 ? $this->data['pes_rela_final'] = $this->uri->segment("7") : $this->data['pes_rela_final'] = -1;
		$this->uri->segment("8") > -1 ? $this->data['pes_fic'] = $this->uri->segment("8") : $this->data['pes_fic'] = -1;
		$this->uri->segment("9") ? $this->data['pagina'] = $this->uri->segment("9") : $this->data['pagina'] = 0;
		$this->uri->segment("10") ? $this->data['buscaStr'] = $this->uri->segment("10") : $this->data['buscaStr'] = 0;
		$alterouQuiz = "";
		$pessoasAt = $this->pessoasdao->getPes($this->input->post("pes_id", TRUE), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"]);
		$msg = "Erro ao cadastrar dados!";
		if ($pessoasAt) {
			$this->pessoasdao->respondeQuiz($this->input->post("pes_id", TRUE), $this->input->post("opc", FALSE), $this->input->post("resp", FALSE), $this->data["usuario"]["usu_id"], $pessoasAt["pes_rela_rua"], $this->input->post("dig_id", TRUE), $this->input->post("dig_nome", TRUE), $this->input->post("controle_digs", TRUE));
			//preenche a auditoria
			$pergResidencia = $this->perguntasdao->getPerguntasTipos($pessoasAt["con_id"], 1);
			$pergTrabalho = $this->perguntasdao->getPerguntasTipos($pessoasAt["con_id"], 2);
			$pergEstudo = $this->perguntasdao->getPerguntasTipos($pessoasAt["con_id"], 3);
			$strQuiz = "";
			//verifica se foi enviado algum arquivo digitalizado
			if (@$_FILES["pes_rela_rua"]["name"]) {
				$strQuiz .= "Enviou o arquivo " . $_FILES["pes_rela_rua"]["name"] . " como digitalizado principal como resposta a quiz.<br /><br />";
				$alterouQuiz = "Quiz alterada por " . $this->data['usuario']['usu_nome'];
			}
			if ($pessoasAt["locaisAgrupados"]) {
				foreach ($pessoasAt["locaisAgrupados"] as $estRes) {
					foreach ($estRes["cidades"] as $cidRes) {
						foreach ($cidRes["locais"] as $locc) {
							//desenha os locais
							switch ($locc["loca_tipo"]) {
								case 2:
									$strQuiz .= "Empresa: " . $locc["loca_nome"];
									$perguntasAt = $pergTrabalho;
									break;
								case 3:
									$strQuiz .= "Local: " . $locc["loca_nome"];
									$perguntasAt = $pergEstudo;
									break;
								default:
									$strQuiz .= "Residencia: ";
									$perguntasAt = $pergResidencia;
									break;
							}
							$strQuiz .= $this->utilidades->mostrarAcentos("<br />EndereÁo: " . $locc["loca_end"] . ", BAIRRO: " . $locc["BAI_NOM_EXT"] . ", " . $locc["LOC_NOM"] . "-" . $locc["EST_NOM"]);
							$strQuiz .= "<br />PerÌodo: " . $this->utilidades->mostrarAcentos("PERIODO: " . $locc["loca_ini"] . " A " . $locc["loca_fim"]);
							if ($perguntasAt) {
								$pos = 0;
								foreach ($perguntasAt as $pr) {
									$strQuiz .= "<br />Pergunta: " . $this->utilidades->alfabeto($pos) . ". " . $this->utilidades->mostrarAcentos($pr["per_pergunta"]);
									if ($pr["opcoes"]) {
										$opcpos = 1;
										foreach ($pr["opcoes"] as $op) {
											$value = "";
											if ($pessoasAt["respostas"]) {
												foreach ($pessoasAt["respostas"] as $respp) {
													if ($locc["loca_id"] == $respp["loca_id"] && $pr["per_id"] == $respp["per_id"] && $opcpos == $respp["resp_ordem"] && $op["pero_id"] == $respp["pero_id"]) {
														$value = 'checked="checked"';
													}
												}
											}
											if ($value) {
												$strQuiz .= "<br />OpÁ„o: " . $op["pero_op"];
											}
											$opcpos += 1;
										}
									}
									for ($i = 1; $i <= $pr["per_quant_resp"]; $i++) {
										$value = "";
										if ($pessoasAt["respostas"]) {
											foreach ($pessoasAt["respostas"] as $respp) {
												if ($locc["loca_id"] == $respp["loca_id"] && $pr["per_id"] == $respp["per_id"] && $i == $respp["resp_ordem"] && !$respp["pero_id"]) {
													$value = $this->utilidades->mostrarAcentos($respp["resp_resp"]);
												}
											}
										}
										if ($value) {
											$strQuiz .= "<br /><br />Resposta: " . $value;
										}
									}
									$pos += 1;
								}
							}
						}
					}
				}
			}
			$coletaStr = "<br /><br />Digitalizacoes:<br /><br />";
			$colletas = $this->input->post("dig_id", TRUE);
			$coletas_nomes = $this->input->post("dig_nome", TRUE);
			$controle_coletas = $this->input->post("controle_digs", TRUE);
			for ($d = 1; $d <= $controle_coletas; $d++) {
				if (@$colletas[$d] == 0) {
					if (@$_FILES["dig_foto_" . $d]["type"]) {
						$coletaStr .= "<br />Cadastrou " . $this->utilidades->ajustaAcentos($coletas_nomes[$d]) . " arquivo " . $_FILES["dig_foto_" . $d]["name"];
						$alterouQuiz = "Quiz alterada por " . $this->data['usuario']['usu_nome'];
					}
				} else {
					if (@$_FILES["dig_foto_" . $d]["type"]) {
						$coletaStr .= "<br />Alterou " . $this->utilidades->ajustaAcentos($coletas_nomes[$d]) . " arquivo " . $_FILES["dig_foto_" . $d]["name"];
						$alterouQuiz = "Quiz alterada por " . $this->data['usuario']['usu_nome'];
					}
				}
			}
			$au_text = "Alterou a resposta da quiz do candidato " . $pessoasAt["pes_nome"] . " com os dados: <br /><br /><br />" . $strQuiz . $coletaStr;
			$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
			//caso tenha alterado a quiz avisa para o setor de inteigÍncia verificar
			if ($alterouQuiz) {
				$this->pessoasdao->setCampo("pes_aviso", $alterouQuiz, $this->input->post("pes_id", TRUE));
				$this->pessoasdao->setCampo("pes_rela_final", 0, $this->input->post("pes_id", TRUE));
			}
			$msg = "Dados alterados com sucesso!";
		}
		print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/pessoas/" . $this->data['pes_nome'] . "/" . $this->data['pes_mae'] . "/" . $this->data['pes_pai'] . "/" . $this->data['con_id'] . "/" . $this->data['pes_rela_final'] . "/" . $this->data['pes_fic'] . "/" . $this->data['pagina'] . "/" . $this->data['buscaStr'] . "/#candidato" . $this->input->post("pes_id", TRUE) . ";</script>");
		redirect($this->data["local"] . "index.php/Admin/pessoas/" . $this->data['pes_nome'] . "/" . $this->data['pes_mae'] . "/" . $this->data['pes_pai'] . "/" . $this->data['con_id'] . "/" . $this->data['pes_rela_final'] . "/" . $this->data['pes_fic'] . "/" . $this->data['pagina'] . "/" . $this->data['buscaStr'] . "/#candidato" . $this->input->post("pes_id", TRUE), 'refresh');
		die;
	}

	function expulsarUsu($usu_id)
	{
		if ($this->data["usuario"]["usu_nivel"] == 1) {
			$this->usuariosdao->setLiberaTodasPessoas($usu_id);
			print("<script type='text/javascript'>alert('Registros liberado com sucesso!');window.location = '" . $this->data["local"] . "index.php/Admin/usuarios';</script>");
			redirect($this->data["local"] . "index.php/Admin/usuarios", 'refresh');
			die;
		} else {
			$this->load->view("principal/acesso_negado", $this->data);
		}
	}

	function checkRel()
	{
		$this->load->model('pessoasdao');
		$msg = 'ok';
		$pessoasAt = $this->pessoasdao->getPes($this->input->post("pes_id"), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"]);
		if ($pessoasAt) {
			$fones = $this->pessoasdao->checkRel($this->input->post("pes_id"), $this->input->post("posicao"));
			$au_text = "alterou status do candidato " . $pessoasAt["pes_nome"] . " para o status " . $this->utilidades->getRelaFinal($this->input->post("posicao"));
			$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
		}
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function atualizaArquivoSitema($token, $banco)
	{
		if ($token == "f3lf3lf3l") {
			//pega arquivo com a ultima vers„o do banco
			$this->load->model('geradordao');
			$dados = $this->geradordao->getTabelas($banco);
			$txt = '';
			$arq = @fopen("atualiza_campos.txt", 'w+', 0);
			foreach ($dados as $d) {
				foreach ($d["colunas"] as $c) {
					if ($c["padrao"]) {
						$padrao = $c["padrao"];
					} else if ($c["padrao"] > -1) {
						$padrao = $c["padrao"];
					} else {
						$padrao = "NULL";
					}
					@fwrite($arq, $d["tabela"] . ";" . $c["campo"] . ";" . $c["tipo"] . ";" . $padrao . "\r\n");
				}
			}
			@fclose($arq);
		}
		die;
	}

	function atualizaCamposSitema($token, $banco)
	{
		if ($token == "f3lf3lf3l") {
			//pega arquivo com a ultima vers„o do banco
			$this->load->model('geradordao');
			$ponteiro = fopen("atualiza_campos.txt", "r");
			$sql = "";
			$dados = $this->geradordao->getTabelas($banco);
			$novastabelas = array();
			if ($dados) {
				while (!feof($ponteiro)) {
					$linha = fgets($ponteiro);
					$linha = explode(";", str_replace("\"", "", $linha));
					//percorre o banco local
					if (@$linha[0]) {
						//percorre as tabelas do banco
						$naotemtabela = true;
						foreach ($dados as $d) {
							if ($linha[0] == $d["tabela"]) {
								$naotemtabela = false;
								$naotemcoluna = true;
								//percorre as colunas das tabelas para ver se tem a coluna
								foreach ($d["colunas"] as $c) {
									if ($linha[1] == $c["campo"]) {
										$naotemcoluna = false;
									}
								}
								//verifica se n„o encontrou a coluna na tabela
								if ($naotemcoluna) {
									$sql .= "ALTER TABLE " . $d["tabela"] . " ADD " . $linha[1] . " " . $linha[2] . " DEFAULT " . $linha[3] . ";  ";
									$this->geradordao->executaSql("ALTER TABLE " . $d["tabela"] . " ADD " . $linha[1] . " " . $linha[2] . " DEFAULT " . $linha[3] . ";  ");
								}
							}
						}
						//verifica se n„o encontrou a tabela
						if ($naotemtabela) {
							if (!in_array($linha[0], $novastabelas)) {
								$novastabelas[] = $linha[0];
							}
						}
					}
				}
				fclose($ponteiro);
				if ($novastabelas) {
					$arquivoSql = file("atualiza_tabelas.sql");
					$prepara = "";
					foreach ($arquivoSql as $v) {
						$prepara .= $v;
					}
					$ssql = explode(";", $prepara);
					foreach ($novastabelas as $tab) {
						foreach ($ssql as $v) {
							//atualiza somente as tabelas n„o encontradas
							if (preg_match('/' . $tab . '/', $v)) {
								$this->geradordao->executaSql($v . ";");
								echo $tab . "<br />";
							}
						}
					}
				}
				echo $sql;
			}
		}
		echo "<br /><br />ATUALIZACAO DO BANCO CONCLUIDA!!!";
		die;
	}

	function popupRelatorio($pes_id)
	{
		$this->layout = 'popup2';
		$this->js = '';
		$this->css = '';
		$this->load->model("pessoasdao");
		$this->data["pessoasAt"] = "";
		$this->data["pessoasAt"] = $this->pessoasdao->getPes($this->uri->segment("3"), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"]);
		$this->load->view("pessoas/relatorio", $this->data);
	}

	function checkCtl()
	{
		$this->load->model('pessoasdao');
		$msg = 'ok';
		$pessoasAt = $this->pessoasdao->getPes($this->input->post("pes_id"), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"]);
		if ($pessoasAt) {
			$fones = $this->pessoasdao->checkCtl($this->input->post("pes_id"), $this->input->post("posicao"));
			$au_text = "informa que o cadastro do candidato " . $pessoasAt["pes_nome"] . " est· " . ($this->input->post("posicao") ? "COMPLETO" : "INCOMPLETO");
			$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
		}
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function editaNotificacao()
	{
		$this->load->model('pessoasdao');
		$msg = 'Erro, acesso negado!';
		$pessoasAt = $this->pessoasdao->getPes($this->input->post("pes_id"), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"]);
		if ($pessoasAt) {
			$msg = 'ok';
			$this->pessoasdao->editaNotificacao($this->input->post("pes_id"), $this->utilidades->ajustaAcentos(urldecode($this->input->post("notificacao", TRUE))));
			$au_text = "alterou notificacao do candidato " . $pessoasAt["pes_nome"] . " para o valor " . $this->utilidades->ajustaAcentos($this->input->post("notificacao", TRUE));
			$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
		}
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo $msg;
		die;
	}

	function geraCodigos($tabela, $banco, $num)
	{
		$this->load->model('geradordao');
		$campos = $this->geradordao->getCampos($tabela);
		//cria o controler
		$control = $this->geradordao->criaController($campos, $tabela, $num, $banco);
		echo "<center>Controllers</center><br /><textarea cols='180' rows='30'>" . str_replace("&nbsp;", "\t", str_replace("<br />", "\n", $control)) . "</textarea><br /><br />";
		//cria o model
		$model = $this->geradordao->criaModel($campos, $tabela, $num, $banco);
		//cria o arquivo do controler
		@mkdir("./gerador/" . $tabela . "/", 0777);
		$arq = @fopen("./gerador/" . $tabela . "/" . $tabela . "dao.php", 'w+');
		@fwrite($arq, str_replace("&nbsp;", "\t", str_replace("<br />", "\n", '<?php <br />' . $model . '<br />?>')));
		@fclose($arq);
		//fecha o arquivo
		echo "<center>Models</center><br /><textarea cols='180' rows='30'>" . str_replace("&nbsp;", "\t", str_replace("<br />", "\n", $model)) . "</textarea><br /><br />";
		//cria os views
		$viewlista = $this->geradordao->criaViewLista($campos, $tabela, $num, $banco);
		//cria o arquivo do controler
		$arq = @fopen("./gerador/" . $tabela . "/lista.php", 'w+');
		@fwrite($arq, str_replace("&nbsp;", "\t", str_replace("<br />", "\n", $viewlista)));
		@fclose($arq);
		//fecha o arquivo
		echo "<center>View Lista</center><br /><textarea cols='180' rows='30'>" . str_replace("&nbsp;", "\t", str_replace("<br />", "\n", $viewlista)) . "</textarea><br /><br />";
		$viewform = $this->geradordao->criaViewFormulario($campos, $tabela, $num, $banco);
		//cria o arquivo do controler
		$arq = @fopen("./gerador/" . $tabela . "/formulario.php", 'w+');
		@fwrite($arq, str_replace("&nbsp;", "\t", str_replace("<br />", "\n", $viewform)));
		@fclose($arq);
		//fecha o arquivo
		echo "<center>View Formulario</center><br /><textarea cols='180' rows='30'>" . str_replace("&nbsp;", "\t", str_replace("<br />", "\n", $viewform)) . "</textarea><br /><br />";
		//cria o js
		$js = $this->geradordao->criaJs($campos, $tabela, $num, $banco);
		echo "<center>Js</center><br /><textarea cols='180' rows='30'>" . str_replace("&nbsp;", "\t", str_replace("<br />", "\n", $js)) . "</textarea><br /><br />";
		die;
	}

	private function get_client_ip()
	{
		$ipaddress = '';
		if (isset($_SERVER['HTTP_CLIENT_IP']))
			$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
		else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
		else if (isset($_SERVER['HTTP_X_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
		else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
		else if (isset($_SERVER['HTTP_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_FORWARDED'];
		else if (isset($_SERVER['REMOTE_ADDR']))
			$ipaddress = $_SERVER['REMOTE_ADDR'];
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
	}

	function pessoasExcel()
	{
		$this->data['con_id'] = $this->input->post('con_id', TRUE) ? $this->data['con_id'] = $this->input->post('con_id', TRUE) : $this->data['con_id'] = "0";
		$this->data['pes_nome'] = $this->input->post('pes_nome', TRUE) ? $this->data['pes_nome'] = $this->input->post('pes_nome', TRUE) : $this->data['pes_nome'] = "0";
		$this->data['pes_mae'] = $this->input->post('pes_mae', TRUE) ? $this->data['pes_mae'] = $this->input->post('pes_mae', TRUE) : $this->data['pes_mae'] = "0";
		$this->data['pes_pai'] = $this->input->post('pes_pai', TRUE) ? $this->data['pes_pai'] = $this->input->post('pes_pai', TRUE) : $this->data['pes_pai'] = "0";
		$this->data['pes_rela_final'] = $this->input->post('pes_rela_final', TRUE) > -1 ? $this->data['pes_rela_final'] = $this->input->post('pes_rela_final', TRUE) : $this->data['pes_rela_final'] = "-1";
		$this->data['pes_fic'] = $this->input->post('pes_fic', TRUE) > -1 ? $this->data['pes_fic'] = $this->input->post('pes_fic', TRUE) : $this->data['pes_fic'] = "-1";

		$this->load->model("pessoasdao");
		$this->load->model("concursosdao");
		$this->data["pessoas"] = "";
		$this->data["titulo"] = "";
		$this->data["pessoas"] = "";
		if ($this->data['con_id'] || $this->data['pes_nome'] || $this->data['pes_mae'] || $this->data['pes_pai'] || $this->data['pes_rela_final'] > -1) {
			$this->data["pessoas"] = $this->pessoasdao->getPessoasFiltro($this->data['con_id'], $this->utilidades->removeAcentos($this->data['pes_nome']), $this->utilidades->removeAcentos($this->data['pes_mae']), $this->utilidades->removeAcentos($this->data['pes_pai']), $this->data["usuario"]["str_con_id"], $this->data["usuario"]["usu_nivel"], $this->data['pes_rela_final'], $this->data["usuario"]["usu_subnivel"], $this->data['pes_fic']);
		}
		$this->data["concursosAt"] = $this->concursosdao->getCon($this->data['con_id'], $this->data["usuario"]["usu_subnivel"]);
		if ($this->data["concursosAt"]) {
			$this->data["titulo"] = "Concurso " . $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($this->data["concursosAt"]["con_nome"]));
		}
		set_time_limit(360);
		ini_set('memory_limit', '5028M');
		define('EXCEL_PATH', './application/helpers/');
		include(EXCEL_PATH . 'PHPExcel.php');
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Isocial System")
			->setLastModifiedBy("Isocial")
			->setTitle("Candidatos")
			->setSubject("Office 2007 XLSX Document")
			->setDescription("Exportacao de candidatos")
			->setKeywords("Exportacao de candidatos")
			->setCategory("Candidatos");
		$objPHPExcel->createSheet();
		$sheet = $objPHPExcel->setActiveSheetIndex(0);
		$sheet->setTitle("Candidatos");
		$objPHPExcel->setActiveSheetIndex(0);
		$linha = 1;
		$objPHPExcel->getActiveSheet()->setCellValue('A' . $linha, $this->data["titulo"]);
		$styleArrayRed = array(
			'font'  => array(
				'bold'  => true,
				'color' => array('rgb' => 'FF0000'),
				'size'  => 12,
				'name'  => 'Verdana'
			)
		);
		$styleArrayBlue = array(
			'font'  => array(
				'bold'  => true,
				'color' => array('rgb' => '00BFFF'),
				'size'  => 8,
				'name'  => 'Verdana'
			)
		);
		$objPHPExcel->getActiveSheet()->mergeCells('A' . $linha . ':K' . $linha);
		$objPHPExcel->getActiveSheet()->getStyle('A' . $linha . ':K' . $linha)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('A' . $linha . ':K' . $linha)->applyFromArray($styleArrayRed);
		$linha += 1;
		//desenha o cabecalho
		$objPHPExcel->getActiveSheet()
			->setCellValue('A' . $linha, "Relatorio")
			->setCellValue('B' . $linha, $this->utilidades->ajustaAcentos("NotificaÁ„o"))
			->setCellValue('C' . $linha, "Envelope")
			->setCellValue('D' . $linha, $this->utilidades->ajustaAcentos("IncriÁ„o"))
			->setCellValue('E' . $linha, "Nome")
			->setCellValue('F' . $linha, "CPF")
			->setCellValue('G' . $linha, $this->utilidades->ajustaAcentos("M„e"))
			->setCellValue('H' . $linha, "Pai")
			->setCellValue('I' . $linha, "Nasc")
			->setCellValue('J' . $linha, "Estado")
			->setCellValue('K' . $linha, "Grupo");
		$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		$linha += 1;
		//dsesenha linhas
		if ($this->data["pessoas"]) {
			foreach ($this->data["pessoas"] as $at) {
				$objPHPExcel->getActiveSheet()
					->setCellValue('A' . $linha, $this->utilidades->getRelaFinal($at["pes_rela_final"]))
					->setCellValue('B' . $linha, $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($at["pes_notificacao"])))
					->setCellValue('C' . $linha, $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($at["pes_envelope"])))
					->setCellValue('D' . $linha, $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($at["pes_matricula"])))
					->setCellValue('E' . $linha, $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($at["pes_nome"])))
					->setCellValue('F' . $linha, $this->utilidades->mostrarAcentos($at["pes_cpf"]))
					->setCellValue('G' . $linha, $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($at["pes_mae"])))
					->setCellValue('H' . $linha, $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($at["pes_pai"])))
					->setCellValue('I' . $linha, $this->utilidades->dataBr($at["pes_nasc"]))
					->setCellValue('J' . $linha, $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($at["loc_nom"] . "/" . $at["est_nom"])))
					->setCellValue('K' . $linha, $this->utilidades->mostrarAcentos($this->utilidades->ajustaAcentos($at["gru_nome"])));
				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
				$linha += 1;
			}
		}
		//fim desenho linhas
		$objPHPExcel->setActiveSheetIndex(0);
		// Redirect output to a client?s web browser (Excel2007)
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $this->data["titulo"] . ' exportado.xlsx"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');
		// If you're serving to IE over SSL, then the following may be needed
		header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
		header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header('Pragma: public'); // HTTP/1.0
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
	}

	function ficonline($pes_id)
	{
		$this->load->model("pessoasdao");
		$this->data["pessoasAt"] = $this->pessoasdao->getPes($pes_id, 1, 1);
		if (!$this->data["pessoasAt"]) {
			echo "<center>Candidato n„o localizado!</center>";
			die;
		}
		if (!$this->data["pessoasAt"]["pes_fic"]) {
			echo "<center>FIC Candidato n„o localizada!</center>";
			die;
		}
		$html = '<!DOCTYPE html>
			<html lang="en">
			<head>
			<meta charset="iso-8859-1">
			<title>FIC ' . $this->data["pessoasAt"]["pes_fic"]["pfic_id"] . '</title>
			<link id="bs-css" href="%local%/application/css/bootstrap-spacelab.css" rel="stylesheet">
			<style type="text/css">
				  body {
					padding-bottom: 40px;
				  }
				  .sidebar-nav {
					padding: 9px 0;
				  }
				</style> 
			</head>
			<body>';
		$html = '
			<table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th><img  src="' . $this->data["local"] . '/assets/images/logo_quiz.jpg" alt="Governo" width="200" align="center"/><th>
			<tr>
			<tr>
				<th>
					FICHA DE INFORMA«’ES CONFIDENCIAIS - FIC<br />(INVESTIGA«√O SOCIAL)
				<th>
			<tr>
			</table>
			<table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th>&nbsp;<th>
			<tr>';
		if ($this->data["pessoasAt"]["pes_foto"]) {
			$html .= '<tr>
				<th><img  src="' . $this->data["local"] . $this->data["pessoasAt"]["pes_foto"] . '" alt="Governo" width="150" align="center"/><th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>';
		}
		$html .= '<tr>
				<th>
					<center>N∫ DE INSCRI«√O</center>
					<table border="1" width="30%" align="center" height="50">
						<tr>';
		if ($this->data["pessoasAt"]["pes_matricula"]) {
			for ($i = 0; $i < strlen($this->data["pessoasAt"]["pes_matricula"]); $i++) {
				$html .= '<th style="font-size:18px">' . $this->data["pessoasAt"]["pes_matricula"][$i] . '</th>';
			}
		}
		$html .= '</tr>
					</table>
				<th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>
			<tr>
				<th style="font-size:20px">
					' . $this->utilidades->mostrarAcentos($this->data["pessoasAt"]["con_nome"]) . '
				<th>
			<tr>
			<tr>
				<th>&nbsp;<th>
			<tr>
			</table>';

		$html .= '<table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th colspan="2">I - INFORMA«’ES PESSOAIS</th>
			</tr><tr><td height="1">&nbsp;</td></tr>';
		if ($this->data['pessoasAt']["pes_fic"]["pfic_pessoais"]) {
			$arrayDados = explode('$', $this->data['pessoasAt']["pes_fic"]["pfic_pessoais"]);
			if ($arrayDados) {
				foreach ($arrayDados as $a) {
					if ($a) {
						$vv = explode('#', $a);
						if ($vv[0] != 'ip' && $vv[0] != 'porta' && $vv[0] != 'passocad' && $vv[0] != '0') {
							if (strlen($vv[0]) > 50) {
								$html .= '<tr>
								<td colspan="2" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>
							<tr>
								<td colspan="2" style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>';
							} else {
								$html .= '<tr>
									<td width="30%" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
									<td style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
								</tr>
								<tr><td height="1">&nbsp;</td></tr>';
							}
						}
					}
				}
			}
		}
		$html .= '</table>';

		$html .= '<pagebreak><table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th colspan="2">II ñ INFORMA«’ES DE FAMILIARES</th>
			</tr><tr><td height="1">&nbsp;</td></tr>';
		if ($this->data['pessoasAt']["pes_fic"]["pfic_familia"]) {
			$arrayDados = explode('$', $this->data['pessoasAt']["pes_fic"]["pfic_familia"]);
			if ($arrayDados) {
				foreach ($arrayDados as $a) {
					if ($a) {
						$vv = explode('#', $a);
						if ($vv[0] != 'ip' && $vv[0] != 'porta' && $vv[0] != 'passocad' && $vv[0] != '0') {
							if (strlen($vv[0]) > 50) {
								$html .= '<tr>
								<td colspan="2" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>
							<tr>
								<td colspan="2" style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>';
							} else {
								$html .= '<tr>
									<td width="30%" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
									<td style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
								</tr>
								<tr><td height="1">&nbsp;</td></tr>';
							}
						}
					}
				}
			}
		}
		$html .= '</table>';

		$html .= '<pagebreak><table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th colspan="2">III ñ ENDERE«OS</th>
			</tr><tr><td height="1">&nbsp;</td></tr>';
		if ($this->data['pessoasAt']["pes_fic"]["pfic_enderecos"]) {
			$arrayDados = explode('$', $this->data['pessoasAt']["pes_fic"]["pfic_enderecos"]);
			if ($arrayDados) {
				foreach ($arrayDados as $a) {
					if ($a) {
						$vv = explode('#', $a);
						if ($vv[0] != 'ip' && $vv[0] != 'porta' && $vv[0] != 'passocad' && $vv[0] != '0') {
							if (strlen($vv[0]) > 50) {
								$html .= '<tr>
								<td colspan="2" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>
							<tr>
								<td colspan="2" style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>';
							} else {
								$html .= '<tr>
									<td width="30%" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
									<td style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
								</tr>
								<tr><td height="1">&nbsp;</td></tr>';
							}
						}
					}
				}
			}
		}
		$html .= '</table>';

		$html .= '<pagebreak><table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th colspan="2">IV ñ EMPREGOS</th>
			</tr><tr><td height="1">&nbsp;</td></tr>';
		if ($this->data['pessoasAt']["pes_fic"]["pfic_empregos"]) {
			$arrayDados = explode('$', $this->data['pessoasAt']["pes_fic"]["pfic_empregos"]);
			if ($arrayDados) {
				foreach ($arrayDados as $a) {
					if ($a) {
						$vv = explode('#', $a);
						if ($vv[0] != 'ip' && $vv[0] != 'porta' && $vv[0] != 'passocad' && $vv[0] != '0') {
							if (strlen($vv[0]) > 50) {
								$html .= '<tr>
								<td colspan="2" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>
							<tr>
								<td colspan="2" style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>';
							} else {
								$html .= '<tr>
									<td width="30%" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
									<td style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
								</tr>
								<tr><td height="1">&nbsp;</td></tr>';
							}
						}
					}
				}
			}
		}
		$html .= '</table>';

		$html .= '<pagebreak><table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th colspan="2">V ñ DADOS ESCOLARES</th>
			</tr><tr><td height="1">&nbsp;</td></tr>';
		if ($this->data['pessoasAt']["pes_fic"]["pfic_escolar"]) {
			$arrayDados = explode('$', $this->data['pessoasAt']["pes_fic"]["pfic_escolar"]);
			if ($arrayDados) {
				foreach ($arrayDados as $a) {
					if ($a) {
						$vv = explode('#', $a);
						if ($vv[0] != 'ip' && $vv[0] != 'porta' && $vv[0] != 'passocad' && $vv[0] != '0') {
							if (strlen($vv[0]) > 50) {
								$html .= '<tr>
								<td colspan="2" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>
							<tr>
								<td colspan="2" style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>';
							} else {
								$html .= '<tr>
									<td width="30%" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
									<td style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
								</tr>
								<tr><td height="1">&nbsp;</td></tr>';
							}
						}
					}
				}
			}
		}
		$html .= '</table>';

		$html .= '<pagebreak><table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th colspan="2">VI ñ ANTECEDENTES</th>
			</tr><tr><td height="1">&nbsp;</td></tr>';
		if ($this->data['pessoasAt']["pes_fic"]["pfic_antecedentes"]) {
			$arrayDados = explode('$', $this->data['pessoasAt']["pes_fic"]["pfic_antecedentes"]);
			if ($arrayDados) {
				foreach ($arrayDados as $a) {
					if ($a) {
						$vv = explode('#', $a);
						if ($vv[0] != 'ip' && $vv[0] != 'porta' && $vv[0] != 'passocad' && $vv[0] != '0') {
							$html .= '<tr>
								<td colspan="2" style="font-siz:18px">' . $this->utilidades->mostrarAcentos(str_replace('_', ' ', $vv[0])) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>
							<tr>
								<td colspan="2" style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($vv[1]) . '</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>';
						}
					}
				}
			}
		}
		$html .= '</table>';

		$html .= '<pagebreak><table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th colspan="2">VII ñ OBSERVA«’ES</th>
			</tr><tr><td height="1">&nbsp;</td></tr><tr>
								<td colspan="2" style="font-siz:18px">ESPA«O PARA ESCLARECER LACUNAS NO PREENCHIMENTO DESTA FIC, BEM COMO
PARA PRESTAR OUTRAS INFORMA«’ES JULGADAS RELEVANTES PARA A
INVESTIGA«√O SOCIAL E FUNCIONAL:</td>
							</tr>
							<tr><td height="1">&nbsp;</td></tr>
							<tr>
								<td colspan="2" style="border-bottom:1px solid black">' . $this->utilidades->mostrarAcentos($this->data['pessoasAt']["pes_fic"]["pfic_obs"]) . '</td>
							</tr>';
		$html .= '</table>';

		//olha a assinatura
		$assinatura = 'N√O CONCLUIU O CADASTRO AT… O FINAL';
		if ($this->data['pessoasAt']["pes_fic"]["pfic_conc_token"]) {
			$assinatura = 'Aceitou os termos pelos dados ' . $this->data['pessoasAt']["pes_fic"]["pfic_ip"] . ' gerando o token ' . $this->data['pessoasAt']["pes_fic"]["pfic_conc_token"];
		}
		$html .= '<pagebreak><table class="onze" width="95%" cellspacing="0" align="center" border="0">
			<tr>
				<th colspan="2">VIII ñ DECLARA«√O E AUTORIZA«√O</th>
			</tr><tr><td height="1">&nbsp;</td></tr><tr>
								<td colspan="2" style="font-size:16px;text-align:justify;">
								<p>&nbsp;&nbsp;&nbsp;&nbsp;DECLARO que li e respondi pessoalmente todas as perguntas contidas no
								presente formul·rio, sob as penas da lei, em conformidade com o Art. 299, do CÛdigo Penal
								Brasileiro, que todas as informaÁıes aqui prestadas s„o verdadeiras; n„o omiti fato algum
								que impossibilite meu ingresso ao cargo pretendido; n„o estou cumprindo sanÁ„o por
								inidoneidade aplicada por Ûrg„o e/ou entidade dos poderes de quaisquer dos entes federados.</p>
								<p>&nbsp;&nbsp;&nbsp;&nbsp;Autorizo a Coordenadoria de InteligÍncia (Coin), da Secretaria da SeguranÁa
								P˙blica e Defesa Social (SSPDS), do Estado do Cear·, a realizar levantamento social e
								funcional sobre minha vida pessoal, para obter e/ou confirmar as informaÁıes prestadas,
								verificar se possuo idoneidade moral e conduta ilibada, imprescindÌveis para o exercÌcio das
								atribuiÁıes inerentes ao cargo pretendido, isentando de qualquer responsabilidade as pessoas,
								empresas e estabelecimentos de ensino que possam vir a prestar informaÁıes sobre minha
								pessoa.</p>
							</td>
							<tr><td height="1">&nbsp;</td></tr>
							<tr>
								<td colspan="2" style="border-bottom:1px solid black">' . $assinatura . '</td>
							</tr>';
		$html .= '</table>';

		$html .= '</body></html>';
		//echo $html;
		//die;
		//inseri na auditoria
		$au_text = "Baixou a quiz do candidato " . $this->data["pessoasAt"]["pes_nome"];
		$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "CANDIDATOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);

		define('MPDF_PATH', './application/helpers/mpdf7/');
		include(MPDF_PATH . 'mpdf.php');
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->allow_charset_conversion = true; //Ativa a convers?o de caracteres;
		$mpdf->charset_in = 'windows-1252'; //Codifica??o do arquivo '$filename';		
		$mpdf->SetHTMLHeader("<table class='onze' width='100%' cellspacing='0' align='center' border='0'><tr><th>RESERVADO</th></tr></table>", 'O', true);
		//$mpdf->SetHTMLFooter("<table class='onze' width='100%' cellspacing='0' align='center' border='0'><tr><th style='font-size:10px'>O destinat&aacute;rio &eacute; respons&aacute;vel pela manuten&ccedil;&atilde;o do sigilo do documento (Art. 63 e 65, Decreto N. 4.553, de 27/12/2002)</th></tr><tr><th>RESERVADO</th></tr></table>");
		$mpdf->WriteHTML($html);
		$mpdf->Output();
		//$mpdf->Output('Quiz'.$this->data["pessoasAt"]["pes_id"].'.pdf', 'D');
		exit();
		die;
	}

	function mantemSessao()
	{
		$this->layout = 'ajax';
		$msg = "ok";
		//seguranÁa da sess„o
		$_SESSION['' . $this->data["donoSessaoIso"]] =  md5($this->data["segceint"] . $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo json_encode($msg);
		die;
	}

	function dashboard()
	{
		$this->load->model("cecintdao"); // Carregar o modelo

		$ocorrencias = $this->cecintdao->getCecint();

		$graf1Data = [];
		$graf2Data = [];
		$graf3Data = [];
		$graf6Data = [];
		$graf7Data = [];

		foreach ($ocorrencias as $ocorrencia) {
			$dataIni = $ocorrencia['data_ini'] ?? null;
			if (
				!$dataIni ||
				$dataIni === '0000-00-00' ||
				strtotime($dataIni) === false
			) {
				continue; // ignora valores inv·lidos
			}

			$year = date('Y', strtotime($dataIni));
			$dataOcorrido = strtotime($ocorrencia['data_ini']);
			$year = date('Y', $dataOcorrido);
			$month = date('Y-m', $dataOcorrido);
			$tipo = $ocorrencia['assunto'];
			$ais = $ocorrencia['origem'];
			$municipio = $ocorrencia['destino'];  // Captura o municÌpio
			$bairro = $ocorrencia['pol_tipo']; // Captura o bairro

			// Normalizar o tipo
			$tipo = $this->utilidades->mostrarAcentos($tipo);
			$municipio = $this->utilidades->mostrarAcentos($municipio);
			$bairro = $this->utilidades->mostrarAcentos($bairro);

			// Processar dados para graf1 (Quantidades por mÍs) para o ano de 2025
			if ($year == 2025) {
				if (!isset($graf1Data[$month])) {
					$graf1Data[$month] = 0;
				}
				$graf1Data[$month]++;
			}

			// Processar dados para graf2 (Totais den˙ncias por ano) para todos os anos
			if (!isset($graf2Data[$year])) {
				$graf2Data[$year] = 0;
			}
			$graf2Data[$year]++;

			// Processar dados para graf3 (Den˙ncias por tipo) para todos os anos
			if (!isset($graf3Data[$tipo])) {
				$graf3Data[$tipo] = 0;
			}
			$graf3Data[$tipo]++;


			// **Processar dados para graf6 (Registros por municÌpio) somente para o ano de 2025**
			if (!isset($graf6Data[$municipio])) {
				$graf6Data[$municipio] = 0;
			}
			$graf6Data[$municipio]++;

			if (!isset($graf7Data[$bairro])) {
				$graf7Data[$bairro] = 0;
			}
			$graf7Data[$bairro]++;



			// Atribuir dados ‡ visualizaÁ„o
			$this->data['graf1Data'] = $graf1Data;
			$this->data['graf2Data'] = $graf2Data;
			$this->data['graf3Data'] = $graf3Data;
			$this->data['graf6Data'] = $graf6Data;
			$this->data['graf7Data'] = $graf7Data;

			$this->data['ini'] = $this->input->post('ini', TRUE) ? $this->utilidades->dataAm($this->input->post('ini', TRUE)) : $this->utilidades->adicionaDias(date("Y-m-d"), 30, "-");
			$this->data['fim'] = $this->input->post('fim', TRUE) ? $this->utilidades->dataAm($this->input->post('fim', TRUE)) : date("Y-m-d");
			$this->data['ano_inicio'] = (date('Y') - 4);
			$this->data['ano'] = date('Y');
			$this->data['msnucli'] = "men_001";
		}
		$this->load->view('cecint/dashboard', $this->data);
	}


	function cecint()
	{
		$this->load->model("cecintdao");
		$this->data["cecint"] = $this->cecintdao->getCecint();
		$this->data["msnucli"] = "men_010";
		$this->load->view("cecint/lista", $this->data);
	}

	function cecintForm()
	{
		$this->load->model("cecintdao");
		$this->data["cecintAt"] = "";
		if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
			$this->data["cecintAt"] = $this->cecintdao->getCec($this->uri->segment("3"));
		}
		$this->data["msnucli"] = "men_010";
		$this->load->view("cecint/formulario", $this->data);
	}

	function cecintCad()
	{
		$this->load->model("cecintdao");
		$this->load->model("auditoriasdao");

		if ($this->input->post("is_id", TRUE) > 0) {
			$cecintAt = $this->cecintdao->getCec($this->input->post("is_id", TRUE));
			if ($cecintAt) {
				// Formatar texto para auditoria antes da ediÁ„o
				$au_text = "Editado o registro ID: " . $this->input->post("is_id", TRUE) . " com os seguintes dados: "
					. "Assunto: " . $this->utilidades->ajustaAcentos($this->input->post("assunto", TRUE)) . ", "
					. "Data Inicial: " . $this->utilidades->dataAm($this->input->post("data_ini", TRUE)) . ", "
					. "Origem: " . $this->utilidades->ajustaAcentos($this->input->post("origem", TRUE)) . ", "
					. "Destino: " . $this->utilidades->ajustaAcentos($this->input->post("destino", TRUE)) . ", "
					. "Nome: " . $this->utilidades->ajustaAcentos($this->input->post("nome", TRUE)) . ", "
					. "Indicacao: " . $this->utilidades->ajustaAcentos($this->input->post("indicacao", TRUE)) . ", "
					. "Posto: " . $this->utilidades->ajustaAcentos($this->input->post("posto", TRUE)) . ", "
					. "Guerra: " . $this->utilidades->ajustaAcentos($this->input->post("guerra", TRUE)) . ", "
					. "N˙mero: " . $this->utilidades->ajustaAcentos($this->input->post("numero", TRUE)) . ", "
					. "MatrÌcula: " . $this->utilidades->ajustaAcentos($this->input->post("matricula", TRUE)) . ", "
					. "Data de Admiss„o: " . $this->utilidades->dataAm($this->input->post("data_admissao", TRUE)) . ", "
					. "Tempo de ServiÁo: " . $this->utilidades->ajustaAcentos($this->input->post("tempo_serv", TRUE)) . ", "
					. "Comportamento: " . $this->utilidades->ajustaAcentos($this->input->post("comportamento", TRUE)) . ", "
					. "LotaÁ„o: " . $this->utilidades->ajustaAcentos($this->input->post("lotacao", TRUE)) . ", "
					. "Data de Nascimento: " . $this->utilidades->dataAm($this->input->post("data_nascimento", TRUE)) . ", "
					. "Grau: " . $this->utilidades->ajustaAcentos($this->input->post("grau", TRUE)) . ", "
					. "Nacionalidade: " . $this->utilidades->ajustaAcentos($this->input->post("nacionalidade", TRUE)) . ", "
					. "M„e: " . $this->utilidades->ajustaAcentos($this->input->post("mae", TRUE)) . ", "
					. "Pai: " . $this->utilidades->ajustaAcentos($this->input->post("pai", TRUE)) . ", "
					. "Estado Civil: " . $this->utilidades->ajustaAcentos($this->input->post("estado_civil", TRUE)) . ", "
					. "RG: " . $this->utilidades->ajustaAcentos($this->input->post("rg", TRUE)) . ", "
					. "”rg„o Exp: " . $this->utilidades->ajustaAcentos($this->input->post("orgao_exp", TRUE)) . ", "
					. "Telefone: " . $this->utilidades->ajustaAcentos($this->input->post("telefone", TRUE)) . ", "
					. "Rua: " . $this->utilidades->ajustaAcentos($this->input->post("rua", TRUE)) . ", "
					. "N˙mero da Casa: " . $this->utilidades->ajustaAcentos($this->input->post("numero_casa", TRUE)) . ", "
					. "Bairro: " . $this->utilidades->ajustaAcentos($this->input->post("bairro", TRUE)) . ", "
					. "Cidade: " . $this->utilidades->ajustaAcentos($this->input->post("cidade", TRUE)) . ", "
					. "CEP: " . $this->utilidades->ajustaAcentos($this->input->post("cep", TRUE)) . ", "
					. "Complemento: " . $this->utilidades->ajustaAcentos($this->input->post("complemento", TRUE)) . ", "
					. "CNH: " . $this->utilidades->ajustaAcentos($this->input->post("cnh", TRUE)) . ", "
					. "RENACH: " . $this->utilidades->ajustaAcentos($this->input->post("renach", TRUE)) . ", "
					. "Categoria: " . $this->utilidades->ajustaAcentos($this->input->post("categoria", TRUE)) . ", "
					. "Validade: " . $this->utilidades->dataAm($this->input->post("validade", TRUE)) . ", "
					. "VeÌculos: " . $this->utilidades->ajustaAcentos($this->input->post("veiculos", TRUE)) . ", "
					. "Parentes: " . $this->utilidades->ajustaAcentos($this->input->post("parentes", TRUE)) . ", "
					. "InformaÁıes Importantes: " . $this->utilidades->ajustaAcentos($this->input->post("info_importantes", TRUE)) . ", "
					. "Redes Sociais: " . $this->utilidades->ajustaAcentos($this->input->post("redes_sociais", TRUE)) . ", "
					. "Foto Pessoal: " . $this->utilidades->ajustaAcentos($this->input->post("pes_foto", TRUE)) . ", "
					. "Foto Integrada: " . $this->utilidades->ajustaAcentos($this->input->post("integrada_foto", TRUE)) . ", "
					. "Foto SAPM: " . $this->utilidades->ajustaAcentos($this->input->post("sapm_foto", TRUE)) . ", "
					. "Foto Tribunais: " . $this->utilidades->ajustaAcentos($this->input->post("tribunais_foto", TRUE)) . ", "
					. "Foto COIN: " . $this->utilidades->ajustaAcentos($this->input->post("coin_foto", TRUE)) . ", "
					. "Foto CGD: " . $this->utilidades->ajustaAcentos($this->input->post("cgd_foto", TRUE)) . ", "
					. "Foto Infoseg: " . $this->utilidades->ajustaAcentos($this->input->post("infoseg_foto", TRUE)) . ", "
					. "Foto Cerebrum: " . $this->utilidades->ajustaAcentos($this->input->post("cerebrum_foto", TRUE)) . ", "
					. "Foto ESAJ: " . $this->utilidades->ajustaAcentos($this->input->post("esaj_foto", TRUE)) . ", "
					. "Foto Contra: " . $this->utilidades->ajustaAcentos($this->input->post("contra_foto", TRUE)) . ", "
					. "Foto Curriculo : " . $this->utilidades->ajustaAcentos($this->input->post("curriculo_foto", TRUE)) . ", "
					. "Foto Outras: " . $this->utilidades->ajustaAcentos($this->input->post("outros_foto", TRUE)) . ", "
					. "Foto RedaÁ„o: " . $this->utilidades->ajustaAcentos($this->input->post("redacao_foto", TRUE)) . ", "
					. "Foto Info: " . $this->utilidades->ajustaAcentos($this->input->post("info_foto", TRUE)) . ", "


					. "CPF: " . $this->utilidades->ajustaAcentos($this->input->post("cpf", TRUE)) . ", "
					. "AlteraÁıes: " . $this->utilidades->ajustaAcentos($this->input->post("alteracoes", TRUE)) . ", "
					. "Tipo de Pol: " . $this->utilidades->ajustaAcentos($this->input->post("pol_tipo", TRUE))
					. "Status Coletas: " . $this->utilidades->ajustaAcentos($this->input->post("status_is", TRUE)) . ", "
					. "Status Entrevista: " . $this->utilidades->ajustaAcentos($this->input->post("status_entre", TRUE)) . ", "
					. "Naturalidade " . $this->utilidades->ajustaAcentos($this->input->post("naturalidade", TRUE)) . ", "
					. "Agente Respons·vel: " . $this->utilidades->ajustaAcentos($this->input->post("agente", TRUE));

				// Chamada para editar os dados
				$this->cecintdao->editar(
					$this->input->post("is_id", TRUE),
					$this->utilidades->ajustaAcentos($this->input->post("assunto", TRUE)),
					$this->utilidades->dataAm($this->input->post("data_ini", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("origem", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("destino", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("indicacao", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("posto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("nome", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("guerra", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("numero", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("matricula", TRUE)),
					$this->utilidades->dataAm($this->input->post("data_admissao", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("tempo_serv", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("comportamento", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("lotacao", TRUE)),
					$this->utilidades->dataAm($this->input->post("data_nascimento", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("grau", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("nacionalidade", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("mae", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("pai", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("estado_civil", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("rg", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("orgao_exp", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("telefone", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("rua", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("numero_casa", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("bairro", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cidade", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cep", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("complemento", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cnh", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("renach", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("categoria", TRUE)),
					$this->utilidades->dataAm($this->input->post("validade", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("veiculos", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("parentes", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("info_importantes", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("redes_sociais", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("pes_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("integrada_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("sapm_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("tribunais_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("coin_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cgd_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("infoseg_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("infoseg_foto_2", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cerebrum_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("esaj_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("contra_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("curriculo_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("outros_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("redacao_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("info_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cm_foto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cpf", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("alteracoes", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("pol_tipo", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("status_is", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("status_entre", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("naturalidade", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("agente", TRUE))




				);

				// Registrar auditoria
				$this->auditoriasdao->salvar(
					date("Y-m-d H:i:s"),
					"CECINT",
					$this->data['usuario']['usu_id'],
					$au_text,
					$this->data['usuario']['usu_nome']
				);

				$msg = "Dados alterados com sucesso!";
			}
		} else {
			// Formatar texto para auditoria antes de salvar
			$au_text = "Cadastrado novo registro com os seguintes dados: "
				. "Assunto: " . $this->utilidades->ajustaAcentos($this->input->post("assunto", TRUE)) . ", "
				. "Data Inicial: " . $this->utilidades->dataAm($this->input->post("data_ini", TRUE)) . ", "
				. "Origem: " . $this->utilidades->ajustaAcentos($this->input->post("origem", TRUE)) . ", "
				. "Destino: " . $this->utilidades->ajustaAcentos($this->input->post("destino", TRUE)) . ", "
				. "Nome: " . $this->utilidades->ajustaAcentos($this->input->post("nome", TRUE)) . ", "
				. "Indicacao: " . $this->utilidades->ajustaAcentos($this->input->post("indicacao", TRUE)) . ", "
				. "Posto: " . $this->utilidades->ajustaAcentos($this->input->post("posto", TRUE)) . ", "
				. "Guerra: " . $this->utilidades->ajustaAcentos($this->input->post("guerra", TRUE)) . ", "
				. "N˙mero: " . $this->utilidades->ajustaAcentos($this->input->post("numero", TRUE)) . ", "
				. "MatrÌcula: " . $this->utilidades->ajustaAcentos($this->input->post("matricula", TRUE)) . ", "
				. "Data de Admiss„o: " . $this->utilidades->dataAm($this->input->post("data_admissao", TRUE)) . ", "
				. "Tempo de ServiÁo: " . $this->utilidades->ajustaAcentos($this->input->post("tempo_serv", TRUE)) . ", "
				. "Comportamento: " . $this->utilidades->ajustaAcentos($this->input->post("comportamento", TRUE)) . ", "
				. "LotaÁ„o: " . $this->utilidades->ajustaAcentos($this->input->post("lotacao", TRUE)) . ", "
				. "Data de Nascimento: " . $this->utilidades->dataAm($this->input->post("data_nascimento", TRUE)) . ", "
				. "Grau: " . $this->utilidades->ajustaAcentos($this->input->post("grau", TRUE)) . ", "
				. "Nacionalidade: " . $this->utilidades->ajustaAcentos($this->input->post("nacionalidade", TRUE)) . ", "
				. "M„e: " . $this->utilidades->ajustaAcentos($this->input->post("mae", TRUE)) . ", "
				. "Pai: " . $this->utilidades->ajustaAcentos($this->input->post("pai", TRUE)) . ", "
				. "Estado Civil: " . $this->utilidades->ajustaAcentos($this->input->post("estado_civil", TRUE)) . ", "
				. "RG: " . $this->utilidades->ajustaAcentos($this->input->post("rg", TRUE)) . ", "
				. "”rg„o Exp: " . $this->utilidades->ajustaAcentos($this->input->post("orgao_exp", TRUE)) . ", "
				. "Telefone: " . $this->utilidades->ajustaAcentos($this->input->post("telefone", TRUE)) . ", "
				. "Rua: " . $this->utilidades->ajustaAcentos($this->input->post("rua", TRUE)) . ", "
				. "N˙mero da Casa: " . $this->utilidades->ajustaAcentos($this->input->post("numero_casa", TRUE)) . ", "
				. "Bairro: " . $this->utilidades->ajustaAcentos($this->input->post("bairro", TRUE)) . ", "
				. "Cidade: " . $this->utilidades->ajustaAcentos($this->input->post("cidade", TRUE)) . ", "
				. "CEP: " . $this->utilidades->ajustaAcentos($this->input->post("cep", TRUE)) . ", "
				. "Complemento: " . $this->utilidades->ajustaAcentos($this->input->post("complemento", TRUE)) . ", "
				. "CNH: " . $this->utilidades->ajustaAcentos($this->input->post("cnh", TRUE)) . ", "
				. "RENACH: " . $this->utilidades->ajustaAcentos($this->input->post("renach", TRUE)) . ", "
				. "Categoria: " . $this->utilidades->ajustaAcentos($this->input->post("categoria", TRUE)) . ", "
				. "Validade: " . $this->utilidades->dataAm($this->input->post("validade", TRUE)) . ", "
				. "VeÌculos: " . $this->utilidades->ajustaAcentos($this->input->post("veiculos", TRUE)) . ", "
				. "Parentes: " . $this->utilidades->ajustaAcentos($this->input->post("parentes", TRUE)) . ", "
				. "InformaÁıes Importantes: " . $this->utilidades->ajustaAcentos($this->input->post("info_importantes", TRUE)) . ", "
				. "Redes Sociais: " . $this->utilidades->ajustaAcentos($this->input->post("redes_sociais", TRUE)) . ", "
				. "Foto Pessoal: " . $this->utilidades->ajustaAcentos($this->input->post("pes_foto", TRUE)) . ", "
				. "Foto Integrada: " . $this->utilidades->ajustaAcentos($this->input->post("integrada_foto", TRUE)) . ", "
				. "Foto SAPM: " . $this->utilidades->ajustaAcentos($this->input->post("sapm_foto", TRUE)) . ", "
				. "Foto Tribunais: " . $this->utilidades->ajustaAcentos($this->input->post("tribunais_foto", TRUE)) . ", "
				. "Foto COIN: " . $this->utilidades->ajustaAcentos($this->input->post("coin_foto", TRUE)) . ", "
				. "Foto CGD: " . $this->utilidades->ajustaAcentos($this->input->post("cgd_foto", TRUE)) . ", "
				. "Foto Infoseg: " . $this->utilidades->ajustaAcentos($this->input->post("infoseg_foto", TRUE)) . ", "
				. "Foto Cerebrum: " . $this->utilidades->ajustaAcentos($this->input->post("cerebrum_foto", TRUE)) . ", "
				. "Foto ESAJ: " . $this->utilidades->ajustaAcentos($this->input->post("esaj_foto", TRUE)) . ", "
				. "Foto Contra: " . $this->utilidades->ajustaAcentos($this->input->post("contra_foto", TRUE)) . ", "
				. "Curriculo Contra: " . $this->utilidades->ajustaAcentos($this->input->post("curriculo_foto", TRUE)) . ", "
				. "Outras imagens: " . $this->utilidades->ajustaAcentos($this->input->post("outros_foto", TRUE)) . ", "
				. "CPF: " . $this->utilidades->ajustaAcentos($this->input->post("cpf", TRUE)) . ", "
				. "AlteraÁıes: " . $this->utilidades->ajustaAcentos($this->input->post("alteracoes", TRUE)) . ", "
				. "Tipo de Pol: " . $this->utilidades->ajustaAcentos($this->input->post("pol_tipo", TRUE)) . ", "
				. "Status Coletas: " . $this->utilidades->ajustaAcentos($this->input->post("status_is", TRUE)) . ", "
				. "Status Entrevista: " . $this->utilidades->ajustaAcentos($this->input->post("status_entre", TRUE)) . ", "
				. "Naturalidade " . $this->utilidades->ajustaAcentos($this->input->post("naturalidade", TRUE)) . ", "
				. "Agente Respons·vel: " . $this->utilidades->ajustaAcentos($this->input->post("agente", TRUE));




			$ret = $this->cecintdao->salvar(
				$this->utilidades->ajustaAcentos($this->input->post("assunto", TRUE)),
				$this->utilidades->dataAm($this->input->post("data_ini", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("origem", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("destino", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("indicacao", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("posto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("nome", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("guerra", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("numero", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("matricula", TRUE)),
				$this->utilidades->dataAm($this->input->post("data_admissao", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("tempo_serv", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("comportamento", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("lotacao", TRUE)),
				$this->utilidades->dataAm($this->input->post("data_nascimento", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("grau", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("nacionalidade", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("mae", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("pai", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("estado_civil", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("rg", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("orgao_exp", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("telefone", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("rua", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("numero_casa", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("bairro", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cidade", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cep", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("complemento", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cnh", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("renach", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("categoria", TRUE)),
				$this->utilidades->dataAm($this->input->post("validade", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("veiculos", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("parentes", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("info_importantes", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("redes_sociais", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("pes_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("integrada_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("sapm_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("tribunais_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("coin_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cgd_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("infoseg_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("infoseg_foto_2", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cerebrum_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("esaj_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("contra_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("curriculo_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("outros_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("redacao_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("info_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cm_foto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cpf", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("alteracoes", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("pol_tipo", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("status_is", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("status_entre", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("naturalidade", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("agente", TRUE))




			);

			// Registrar auditoria
			$this->auditoriasdao->salvar(
				date("Y-m-d H:i:s"),
				"CECINT",
				$this->data['usuario']['usu_id'],
				$au_text,
				$this->data['usuario']['usu_nome']
			);

			$msg = $ret ? "Dados cadastrados com sucesso!" : "Erro ao cadastrar dados!";
		}

		print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/cecint';</script>");
		redirect($this->data["local"] . "index.php/Admin/cecint", 'refresh');
		die;
	}




	function deleteCecint($id)
	{
		$this->load->model("cecintdao");
		$this->cecintdao->delete($id);
		$au_text = "Deletou a IS - GERAL de ID: " . $id;
		$this->auditoriasdao->salvar(date("Y-m-d H:i:s"), "USUARIOS", $this->data['usuario']['usu_id'], $au_text, $this->data['usuario']['usu_nome']);
		print("<script type='text/javascript'>alert('Registro deletado com sucesso!');window.location = '" . $this->data["local"] . "index.php/Admin/cecint';</script>");
		redirect($this->data["local"] . "index.php/Admin/cecint", 'refresh');
		die;
	}


	public function excluir()
	{
		$this->load->model("cecintdao");

		// Verifica se a requisiÁ„o È do tipo POST
		if ($this->input->server('REQUEST_METHOD') === 'POST') {
			$campo = $this->input->post('campo');
			$is_id = $this->input->post('is_id'); // Certifique-se de que o is_id est· sendo enviado

			// Chama a funÁ„o deleteFoto do model
			$resultado = $this->cecintdao->deleteFoto($campo, $is_id);

			// Retorna a resposta em formato JSON
			if ($resultado) {
				echo json_encode($resultado);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Erro ao excluir a foto.']);
			}
		} else {
			// Se n„o for uma requisiÁ„o POST, retorna um erro
			echo json_encode(['status' => 'error', 'message' => 'MÈtodo n„o permitido.']);
		}
	}






	function isPDF($is_id)
	{
		// Carregar o modelo
		$this->load->model("cecintdao");

		// Obter os dados do banco
		$cli = $this->cecintdao->getCec($is_id);

		if (empty($cli)) {
			show_error('Nenhum dado encontrado para o ID fornecido.', 404);
			return;
		}

		// Incluindo o mPDF
		define('MPDF_PATH', './application/helpers/mpdf7/');
		include(MPDF_PATH . 'mpdf.php');

		// Inicializando o mPDF
		$mpdf = new \Mpdf\Mpdf([
			'setAutoTopMargin' => 'pad',
			'orientation' => 'P', // Formato retrato
			'margin_top' => 5,
			'margin_bottom' => 25,
		]);

		// Campos com fotos
		$camposFotos = [
			'pes_foto' => 'FOTO PERFIL',
			'integrada_foto' => 'CONSULTA INTEGRADA',
			'sapm_foto' => 'SAPM',
			'tribunais_foto' => 'TRIBUNAIS',
			'coin_foto' => 'COIN',
			'cgd_foto' => 'CGD',
			'infoseg_foto' => 'INFOSEG',
			'infoseg_foto_2' => 'INFOSEG',
			'cerebrum_foto' => 'CEREBRUM',
			'esaj_foto' => 'ESAJ',
			'contra_foto' => 'ESAJ 2',
			'curriculo_foto' => 'CURRICULO',
			'outros_foto' => 'OUTRAS COLETAS',
			'redacao_foto' => 'REDACAO',
			'info_foto' => 'INFORMACOES IMPORTANTES',
			'cm_foto' => 'CASA MILITAR'


		];

		// Criando o conte˙do HTML
		$html = '
		<table width="100%" border="1" cellspacing="0" cellpadding="5">
			<tr>
				<th width="25%"></th>
				<th></th>
			</tr>
			<tr>
				<td><b>ASSUNTO</b></td>
				<td>' . $cli['assunto'] . '</td>
			</tr>
			<tr>
				<td><b>DATA</b></td>
				<td>' . $this->utilidades->databr($cli['data_ini']) . '</td>
			</tr>
			<tr>
				<td><b>ORIGEM</b></td>
				<td>' . $cli['origem'] . '</td>
			</tr>
			<tr>
				<td><b>DESTINO</b></td>
				<td>' . $cli['destino'] . '</td>
			</tr>
			<tr>
				<td><b>INDICA&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['indicacao'] . '</td>
			</tr>
		</table>
		';

		$html .= '
		<h2 style="text-align: center; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
FICHA DE IDENTIFICA&Ccedil;&Atilde;O
		</h2>';

		$html .= '
		<table width="100%" border="1" cellspacing="0" cellpadding="5">
			<tr>
				<th width="50%"></th>
				<th></th>
			</tr>';

		// Verificar se a foto existe e inserir na tabela
		if (!empty($cli['pes_foto']) && file_exists($cli['pes_foto'])) {
			$fotoPath = $cli['pes_foto']; // Caminho completo da foto
			$html .= '
				<tr>
					<td><b>FOTO PERFIL</b></td>
					<td>
						<div style="text-align: center;">
							<img src="' . $fotoPath . '" width="150" alt="Foto Perfil" />
						</div>
					</td>
				</tr>';
		}

		$html .= '
		<tr>
			<td><b>CARGO</b></td>
			<td>' . $cli['posto'] . '</td>
		</tr>	
			<tr>
				<td><b>NOME</b></td>
				<td>' . $cli['nome'] . '</td>
			</tr>
			<tr>
				<td><b>INSTITUI&Ccedil;&Atilde;O DE ORIGEM</b></td>
				<td>' . $cli['pol_tipo'] . '</td>
			</tr>
			<tr>
				<td><b>NOME DE GUERRA</b></td>
				<td>' . $cli['guerra'] . '</td>
			</tr>
			<tr>
				<td><b>MATRICULA</b></td>
				<td>' . $cli['matricula'] . '</td>
			</tr>
			<tr>
				<td><b>N&Uacute;MERO NA POL&Iacute;CIA</b></td>
				<td>' . $cli['numero'] . '</td>
			</tr>
			<tr>
				<td><b>DATA DE ADMISS&Atilde;O</b></td>
				<td>' . $this->utilidades->databr($cli['data_admissao']) . '</td>
			</tr>
			<tr>
				<td><b>TEMPO DE SERVI&Ccedil;O</b></td>
				<td>' . $cli['tempo_serv'] . '</td>
			</tr>
			<tr>
				<td><b>COMPORTAMENTO</b></td>
				<td>' . $cli['comportamento'] . '</td>
			</tr>
			<tr>
				<td><b>LOTA&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['lotacao'] . '</td>
			</tr>
			<tr>
				<td><b>DATA DE NASCIMENTO</b></td>
				<td>' . $this->utilidades->databr($cli['data_nascimento']) . '</td>
			</tr>
			<tr>
				<td><b>GRAU DE INSTRU&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['grau'] . '</td>
			</tr>
			<tr>
				<td><b>NACIONALIDADE</b></td>
				<td>' . $cli['nacionalidade'] . '</td>
			</tr>
			<tr>
				<td><b>NATURALIDADE</b></td>
				<td>' . $cli['naturalidade'] . '</td>
			</tr>
			<tr>
				<td><b>M&Atilde;E</b></td>
				<td>' . $cli['mae'] . '</td>
			</tr>
			<tr>
				<td><b>PAI</b></td>
				<td>' . $cli['pai'] . '</td>
			</tr>
			<tr>
				<td><b>ESTADO CIVIL</b></td>
				<td>' . $cli['estado_civil'] . '</td>
			</tr>
			<tr>
				<td><b>CPF</b></td>
				<td>' . $cli['cpf'] . '</td>
			</tr>
			<tr>
				<td><b>RG</b></td>
				<td>' . $cli['rg'] . '</td>
			</tr>
			<tr>
				<td><b>ORGAO EXPEDITOR</b></td>
				<td>' . $cli['orgao_exp'] . '</td>
			</tr>
			<tr>
				<td><b>TELEFONE</b></td>
				<td>' . $cli['telefone'] . '</td>
			</tr>
			<tr>
				<td><b>ENDERE&Ccedil;O</b></td>
				<td>' . $cli['rua'] . '</td>
			</tr>
			<tr>
				<td><b>NUMERO DA CASA</b></td>
				<td>' . $cli['numero_casa'] . '</td>
			</tr>
			<tr>
				<td><b>COMPLEMENTO</b></td>
				<td>' . $cli['complemento'] . '</td>
			</tr>
			<tr>
				<td><b>BAIRRO</b></td>
				<td>' . $cli['bairro'] . '</td>
			</tr>
			<tr>
				<td><b>CIDADE</b></td>
				<td>' . $cli['cidade'] . '</td>
			</tr>
			<tr>
				<td><b>CEP</b></td>
				<td>' . $cli['cep'] . '</td>
			</tr>
			
			<tr>
				<td><b>CNH</b></td>
				<td>' . $cli['cnh'] . '</td>
			</tr>
			<tr>
				<td><b>RENACH</b></td>
				<td>' . $cli['renach'] . '</td>
			</tr>
			<tr>
				<td><b>CATEGORIA</b></td>
				<td>' . $cli['categoria'] . '</td>
			</tr>
			<tr>
				<td><b>VALIDADE</b></td>
				<td>' . $this->utilidades->databr($cli['validade']) . '</td>
			</tr>
			<tr>
				<td><b>VEICULOS</b></td>
				<td>' . $cli['veiculos'] . '</td>
			</tr>
			<tr>
				<td><b>PARENTES POLICIAIS</b></td>
				<td>' . $cli['parentes'] . '</td>
			</tr>
			
			<tr>
				<td><b>REDES SOCIAIS</b></td>
				<td>' . $cli['redes_sociais'] . '</td>
			</tr>
			<tr>
				<td><b>INFORMA&Ccedil;&Otilde;ES IMPORTANTES</b></td>
				<td>' . $cli['info_importantes'] . '</td>
			</tr>
		</table>';



		$html .= ' <h2 style="text-align: center;">COLETAS</h2>';

		// Loop para adicionar as fotos e rÛtulos
		foreach ($camposFotos as $campo => $label) {
			if (!empty($cli[$campo])) {
				// Caminho completo da imagem
				$fotoPath = isset($cli[$campo]) && !empty($cli[$campo]) ? $cli[$campo] : null;

				// Verifica se o arquivo existe e È uma imagem v·lida
				if (file_exists($fotoPath)) {
					$html .= '
						<div style="text-align: center; margin-bottom: 20px; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
							<img src="' . $fotoPath . '" width="400" alt="' . htmlspecialchars($label) . '" />
							<p><b>' . htmlspecialchars($label) . '</b></p>
						</div>';
				}
			}
		}


		$mpdf->SetHeader('<table  width="100%" cellspacing="0" align="center" border="0">
							
		<tr>
			<th colspan="2" align="center" style="font-size:12px;">
			RESERVADO<br>
		
			
			<img  src="' . $this->data["local"] . 'assets/images/brasao_gov.jpg" alt="GOVERNO DO ESTADO DO CEARA" width="50"/><br>
			
			GOVERNO DO ESTADO DO CEAR√Å<br>
			SECRETARIA DA SEGURAN√áA P√öBLICA E DEFESA SOCIAL<br>
			COORDENADORIA DE INTELIG√äNCIA<br>
			C&Eacute;LULA DE CONTRAINTELIG&Ecirc;NCIA
			<td colspan="2" style="text-align:right">{PAGENO}/{nbpg}</td>
		</tr>	
		
	</table>');
		$mpdf->SetFooter('<table width="100%" cellspacing="0" align="center" border="1">
                        <tr>
                            <td colspan="2" align="justify" style="font-size:11px;color:red">"O sigilo deste documento √© protegido e controlado pela Lei n¬∞ 12.527/2011. A divulga√ß√£o, a revela√ß√£o, o fornecimento, a utiliza√ß√£o ou a reprodu√ß√£o desautorizada de seu conte√∫do, a qualquer tempo, meio e modo, inclusive mediante acesso ou facilita√ß√£o de acessos indevidos, constituem condutas il√≠citas que ensejam responsabilidades penais, civis e administrativas."
                            </td>
                        </tr>
                    </table>
                    <table width="75%" cellspacing="0" align="center" border="0">
                        <tr>
                            <th align="center" style="font-size:12px;color:red">RESERVADO</th>
                        </tr>
                    </table>');

		// Adicionando conte˙do ao PDF
		$mpdf->WriteHTML($html);
		$mpdf->shrink_tables_to_fit = 1;
		$mpdf->allow_charset_conversion = false;
		$this->jSWord = 0.4;
		$this->jSmaxChar = 2;
		$wm = "" . $this->data['usuario']["usu_matr"];
		$mpdf->SetWatermarkText($wm, 0.1);
		$mpdf->showWatermarkText = true;








		// SaÌda do PDF no navegador
		$nomepdf = 'Ficha_ID_' . $cli['is_id'] . '.pdf';
		$mpdf->Output($nomepdf, 'I');
	}


	function isPDFCivil($is_id)
	{
		// Carregar o modelo
		$this->load->model("cecintdao");

		// Obter os dados do banco
		$cli = $this->cecintdao->getCec($is_id);

		if (empty($cli)) {
			show_error('Nenhum dado encontrado para o ID fornecido.', 404);
			return;
		}

		// Incluindo o mPDF
		define('MPDF_PATH', './application/helpers/mpdf7/');
		include(MPDF_PATH . 'mpdf.php');

		// Inicializando o mPDF
		$mpdf = new \Mpdf\Mpdf([
			'setAutoTopMargin' => 'pad',
			'orientation' => 'P', // Formato retrato
			'margin_top' => 5,
			'margin_bottom' => 25,
		]);

		// Campos com fotos
		$camposFotos = [
			'pes_foto' => 'FOTO PERFIL',
			'integrada_foto' => 'CONSULTA INTEGRADA',
			'sapm_foto' => 'SAPM',
			'tribunais_foto' => 'TRIBUNAIS',
			'coin_foto' => 'COIN',
			'cgd_foto' => 'CGD',
			'infoseg_foto' => 'INFOSEG',
			'infoseg_foto_2' => 'INFOSEG',
			'cerebrum_foto' => 'CEREBRUM',
			'esaj_foto' => 'ESAJ',
			'contra_foto' => 'ESAJ 2',
			'curriculo_foto' => 'CURRICULO',
			'outros_foto' => 'OUTRAS COLETAS',
			'redacao_foto' => 'REDACAO',
			'info_foto' => 'INFORMACOES IMPORTANTES',
			'cm_foto' => 'CASA MILITAR'


		];

		// Criando o conte˙do HTML
		$html = '
		<table width="100%" border="1" cellspacing="0" cellpadding="5">
			<tr>
				<th width="25%"></th>
				<th></th>
			</tr>
			<tr>
				<td><b>ASSUNTO</b></td>
				<td>' . $cli['assunto'] . '</td>
			</tr>
			<tr>
				<td><b>DATA</b></td>
				<td>' . $this->utilidades->databr($cli['data_ini']) . '</td>
			</tr>
			<tr>
				<td><b>ORIGEM</b></td>
				<td>' . $cli['origem'] . '</td>
			</tr>
			<tr>
				<td><b>DESTINO</b></td>
				<td>' . $cli['destino'] . '</td>
			</tr>
			<tr>
				<td><b>INDICA&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['indicacao'] . '</td>
			</tr>
		</table>
		';

		$html .= '
		<h2 style="text-align: center; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
FICHA DE IDENTIFICA&Ccedil;&Atilde;O
		</h2>';

		$html .= '
		<table width="100%" border="1" cellspacing="0" cellpadding="5">
			<tr>
				<th width="50%"></th>
				<th></th>
			</tr>';

		// Verificar se a foto existe e inserir na tabela
		if (!empty($cli['pes_foto']) && file_exists($cli['pes_foto'])) {
			$fotoPath = $cli['pes_foto']; // Caminho completo da foto
			$html .= '
				<tr>
					<td><b>FOTO PERFIL</b></td>
					<td>
						<div style="text-align: center;">
							<img src="' . $fotoPath . '" width="150" alt="Foto Perfil" />
						</div>
					</td>
				</tr>';
		}

		$html .= '
			
			<tr>
				<td><b>NOME</b></td>
				<td>' . $cli['nome'] . '</td>
			</tr>
			<tr>
				<td><b>INSTITUI&Ccedil;&Atilde;O DE ORIGEM</b></td>
				<td>' . $cli['pol_tipo'] . '</td>
			</tr>
			
			<tr>
				<td><b>MATRICULA</b></td>
				<td>' . $cli['matricula'] . '</td>
			</tr>
			
			<tr>
				<td><b>DATA DE ADMISS&Atilde;O</b></td>
				<td>' . $this->utilidades->databr($cli['data_admissao']) . '</td>
			</tr>
			<tr>
				<td><b>TEMPO DE SERVI&Ccedil;O</b></td>
				<td>' . $cli['tempo_serv'] . '</td>
			</tr>
			
			<tr>
				<td><b>LOTA&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['lotacao'] . '</td>
			</tr>
			<tr>
				<td><b>DATA DE NASCIMENTO</b></td>
				<td>' . $this->utilidades->databr($cli['data_nascimento']) . '</td>
			</tr>
			<tr>
				<td><b>GRAU DE INSTRU&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['grau'] . '</td>
			</tr>
			<tr>
				<td><b>NACIONALIDADE</b></td>
				<td>' . $cli['nacionalidade'] . '</td>
			</tr>
			<tr>
				<td><b>NATURALIDADE</b></td>
				<td>' . $cli['naturalidade'] . '</td>
			</tr>
			<tr>
				<td><b>M&Atilde;E</b></td>
				<td>' . $cli['mae'] . '</td>
			</tr>
			<tr>
				<td><b>PAI</b></td>
				<td>' . $cli['pai'] . '</td>
			</tr>
			<tr>
				<td><b>ESTADO CIVIL</b></td>
				<td>' . $cli['estado_civil'] . '</td>
			</tr>
			<tr>
				<td><b>CPF</b></td>
				<td>' . $cli['cpf'] . '</td>
			</tr>
			<tr>
				<td><b>RG</b></td>
				<td>' . $cli['rg'] . '</td>
			</tr>
			<tr>
				<td><b>ORGAO EXPEDITOR</b></td>
				<td>' . $cli['orgao_exp'] . '</td>
			</tr>
			<tr>
				<td><b>TELEFONE</b></td>
				<td>' . $cli['telefone'] . '</td>
			</tr>
			<tr>
				<td><b>ENDERE&Ccedil;O</b></td>
				<td>' . $cli['rua'] . '</td>
			</tr>
			<tr>
				<td><b>N&Uacute;MERO DA CASA</b></td>
				<td>' . $cli['numero_casa'] . '</td>
			</tr>
			<tr>
				<td><b>COMPLEMENTO</b></td>
				<td>' . $cli['complemento'] . '</td>
			</tr>
			<tr>
				<td><b>BAIRRO</b></td>
				<td>' . $cli['bairro'] . '</td>
			</tr>
			<tr>
				<td><b>CIDADE</b></td>
				<td>' . $cli['cidade'] . '</td>
			</tr>
			<tr>
				<td><b>CEP</b></td>
				<td>' . $cli['cep'] . '</td>
			</tr>
			
			<tr>
				<td><b>CNH</b></td>
				<td>' . $cli['cnh'] . '</td>
			</tr>
			<tr>
				<td><b>RENACH</b></td>
				<td>' . $cli['renach'] . '</td>
			</tr>
			<tr>
				<td><b>CATEGORIA</b></td>
				<td>' . $cli['categoria'] . '</td>
			</tr>
			<tr>
				<td><b>VALIDADE</b></td>
				<td>' . $this->utilidades->databr($cli['validade']) . '</td>
			</tr>
			<tr>
				<td><b>VEICULOS</b></td>
				<td>' . $cli['veiculos'] . '</td>
			</tr>
			<tr>
				<td><b>PARENTES POLICIAIS</b></td>
				<td>' . $cli['parentes'] . '</td>
			</tr>
			
			<tr>
				<td><b>REDES SOCIAIS</b></td>
				<td>' . $cli['redes_sociais'] . '</td>
			</tr>
			<tr>
				<td><b>INFORMA&Ccedil;&Otilde;ES IMPORTANTES</b></td>
				<td>' . $cli['info_importantes'] . '</td>
			</tr>
		</table>';



		$html .= ' <h2 style="text-align: center;">COLETAS</h2>';

		// Loop para adicionar as fotos e rÛtulos
		foreach ($camposFotos as $campo => $label) {
			if (!empty($cli[$campo])) {
				// Caminho completo da imagem
				$fotoPath = isset($cli[$campo]) && !empty($cli[$campo]) ? $cli[$campo] : null;

				// Verifica se o arquivo existe e È uma imagem v·lida
				if (file_exists($fotoPath)) {
					$html .= '
						<div style="text-align: center; margin-bottom: 20px; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
							<img src="' . $fotoPath . '" width="400" alt="' . htmlspecialchars($label) . '" />
							<p><b>' . htmlspecialchars($label) . '</b></p>
						</div>';
				}
			}
		}


		$mpdf->SetHeader('<table  width="100%" cellspacing="0" align="center" border="0">
							
		<tr>
			<th colspan="2" align="center" style="font-size:12px;">
			RESERVADO<br>
		
			
			<img  src="' . $this->data["local"] . 'assets/images/brasao_gov.jpg" alt="GOVERNO DO ESTADO DO CEARA" width="50"/><br>
			
			GOVERNO DO ESTADO DO CEAR√Å<br>
			SECRETARIA DA SEGURAN√áA P√öBLICA E DEFESA SOCIAL<br>
			COORDENADORIA DE INTELIG√äNCIA<br>
			C&Eacute;LULA DE CONTRAINTELIG&Ecirc;NCIA
			<td colspan="2" style="text-align:right">{PAGENO}/{nbpg}</td>
		</tr>	
		
	</table>');
		$mpdf->SetFooter('<table width="100%" cellspacing="0" align="center" border="1">
                        <tr>
                            <td colspan="2" align="justify" style="font-size:11px;color:red">"O sigilo deste documento √© protegido e controlado pela Lei n¬∞ 12.527/2011. A divulga√ß√£o, a revela√ß√£o, o fornecimento, a utiliza√ß√£o ou a reprodu√ß√£o desautorizada de seu conte√∫do, a qualquer tempo, meio e modo, inclusive mediante acesso ou facilita√ß√£o de acessos indevidos, constituem condutas il√≠citas que ensejam responsabilidades penais, civis e administrativas."
                            </td>
                        </tr>
                    </table>
                    <table width="75%" cellspacing="0" align="center" border="0">
                        <tr>
                            <th align="center" style="font-size:12px;color:red">RESERVADO</th>
                        </tr>
                    </table>');

		// Adicionando conte˙do ao PDF
		$mpdf->WriteHTML($html);
		$mpdf->shrink_tables_to_fit = 1;
		$mpdf->allow_charset_conversion = false;
		$this->jSWord = 0.6;
		$this->jSmaxChar = 2;
		$wm = "" . $this->data['usuario']["usu_matr"];
		$mpdf->SetWatermarkText($wm, 0.1);
		$mpdf->showWatermarkText = true;








		// SaÌda do PDF no navegador
		$nomepdf = 'Ficha_ID_' . $cli['is_id'] . '.pdf';
		$mpdf->Output($nomepdf, 'I');
	}



	function sair()
	{
		$_SESSION['' . $this->data['sessaoAdm']] = "";
		$_SESSION['' . $this->data["donoSessaoIso"]] = "";
		redirect(site_url(), 'refresh');
	}

	function cecintNew()
	{
		$this->load->model("cecintdao");
		$this->data["cecint"] = $this->cecintdao->getCecintNew();
		$this->data["msnucli"] = "men_010";
		$this->load->view("cecint/listaNew", $this->data);
	}

	function cecintFormNew()
	{
		$this->load->model("cecintdao");
		$this->data["cecintAt"] = "";
		if ($this->uri->segment("3") && is_numeric($this->uri->segment("3"))) {
			$this->data["cecintAt"] = $this->cecintdao->getCecNew($this->uri->segment("3"));
		}
		$this->data["msnucli"] = "men_010";
		$this->load->view("cecint/formularioNew", $this->data);
	}

	function deleteColetas()
	{
		$is_id = $this->input->post('id');

		if (!$is_id) {
			echo json_encode(['success' => false, 'message' => 'ID n„o fornecido']);
			return;
		}

		// 1. Primeiro deleta os arquivos fÌsicos
		$sql = "SELECT col_img FROM cecint_coletas WHERE col_id = ?"; // Note que mudei para col_id
		$res = $this->db->query($sql, array($is_id));

		if ($res->num_rows() > 0) {
			foreach ($res->result() as $array) {
				if (file_exists($array->col_img)) {
					unlink($array->col_img);
				}
			}
		}

		// 2. Depois deleta os registros do banco
		$sql_delete = "DELETE FROM cecint_coletas WHERE col_id = ?"; // Note que mudei para col_id
		$this->db->query($sql_delete, array($is_id));

		if ($this->db->affected_rows() > 0) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false, 'message' => 'Nenhum registro foi excluÌdo']);
		}
	}

	function cecintCadNew()
	{
		$this->load->model("cecintdao");
		$this->load->model("auditoriasdao");


		// ConfiguraÁ„o do upload para coletas
		$config['upload_path'] = './imagens';
		$config['allowed_types'] = 'jpg|jpeg|png|pdf';
		$config['max_size'] = '10000000'; // ~10MB
		$config['max_width'] = '5000';
		$config['max_height'] = '5000';
		$config['encrypt_name'] = true;
		$this->load->library('upload', $config);

		// Processar as coletas
		$coleta_nomes = $this->input->post('coleta_nome'); // coleta_nome[3], coleta_nome[4]...
		$coleta_ids = $this->input->post('coleta_id');
		$coletas_remover = $this->input->post('coletas_remover'); // IDs das coletas a serem removidas

		// Remover coletas marcadas para exclus„o
		if (!empty($coletas_remover)) {
			foreach ($coletas_remover as $id_remover) {
				// Buscar a imagem associada para remover do servidor
				$old_img = $this->db->select('col_img')->where('col_id', $id_remover)->get('cecint_coletas')->row()->col_img;
				if ($old_img && file_exists($old_img)) {
					unlink($old_img);
				}

				// Remover a coleta do banco de dados
				$this->db->where('col_id', $id_remover)->delete('cecint_coletas');
			}
		}

		// Processar coletas existentes e novas
		if ($coleta_nomes) {
			foreach ($coleta_nomes as $key => $nome) {
				$nome = trim($nome);
				if (empty($nome)) continue; // Ignorar se o nome estiver vazio

				$campo_file = 'coleta_foto_' . $key;
				$arquivo = null;
				$coleta_id = isset($coleta_ids[$key]) ? $coleta_ids[$key] : null;

				// Processar upload da imagem se houver
				if (isset($_FILES[$campo_file]) && !empty($_FILES[$campo_file]['name'])) {
					$_FILES['file_temp'] = $_FILES[$campo_file];
					$this->upload->initialize($config);

					if ($this->upload->do_upload('file_temp')) {
						$data = $this->upload->data();
						$arquivo = "imagens/" . $data['file_name'];

						// Se for um update, deletar a imagem antiga se existir
						if ($coleta_id) {
							$old_img = $this->db->select('col_img')->where('col_id', $coleta_id)->get('cecint_coletas')->row()->col_img;
							if ($old_img && file_exists($old_img)) {
								unlink($old_img);
							}
						}
					} else {
						// Tratar erro de upload se necess·rio
						$error = $this->upload->display_errors();
						// VocÍ pode logar o erro ou adicionar uma mensagem flash
					}
				} elseif ($coleta_id) {
					// Manter a imagem existente se n„o for enviada nova
					$arquivo = $this->db->select('col_img')->where('col_id', $coleta_id)->get('cecint_coletas')->row()->col_img;
				}

				$data_coleta = [
					'col_nome' => $nome,
					'is_id' => $this->input->post("is_id", TRUE)
				];

				if ($arquivo) {
					$data_coleta['col_img'] = $arquivo;
				}

				if ($coleta_id) {
					// Atualizar coleta existente
					$this->db->where('col_id', $coleta_id)->update('cecint_coletas', $data_coleta);
				} else {
					// Inserir nova coleta
					$this->db->insert('cecint_coletas', $data_coleta);
				}
			}
		}


		if ($this->input->post("is_id", TRUE) > 0) {
			$cecintAt = $this->cecintdao->getCecNew($this->input->post("is_id", TRUE));
			if ($cecintAt) {
				// Formatar texto para auditoria antes da ediÁ„o
				$au_text = "Editado o registro ID: " . $this->input->post("is_id", TRUE) . " com os seguintes dados: "
					. "Assunto: " . $this->utilidades->ajustaAcentos($this->input->post("assunto", TRUE)) . ", "
					. "Data Inicial: " . $this->utilidades->dataAm($this->input->post("data_ini", TRUE)) . ", "
					. "Origem: " . $this->utilidades->ajustaAcentos($this->input->post("origem", TRUE)) . ", "
					. "Destino: " . $this->utilidades->ajustaAcentos($this->input->post("destino", TRUE)) . ", "
					. "Nome: " . $this->utilidades->ajustaAcentos($this->input->post("nome", TRUE)) . ", "
					. "Indicacao: " . $this->utilidades->ajustaAcentos($this->input->post("indicacao", TRUE)) . ", "
					. "Posto: " . $this->utilidades->ajustaAcentos($this->input->post("posto", TRUE)) . ", "
					. "Guerra: " . $this->utilidades->ajustaAcentos($this->input->post("guerra", TRUE)) . ", "
					. "N˙mero: " . $this->utilidades->ajustaAcentos($this->input->post("numero", TRUE)) . ", "
					. "MatrÌcula: " . $this->utilidades->ajustaAcentos($this->input->post("matricula", TRUE)) . ", "
					. "Data de Admiss„o: " . $this->utilidades->dataAm($this->input->post("data_admissao", TRUE)) . ", "
					. "Tempo de ServiÁo: " . $this->utilidades->ajustaAcentos($this->input->post("tempo_serv", TRUE)) . ", "
					. "Comportamento: " . $this->utilidades->ajustaAcentos($this->input->post("comportamento", TRUE)) . ", "
					. "LotaÁ„o: " . $this->utilidades->ajustaAcentos($this->input->post("lotacao", TRUE)) . ", "
					. "Data de Nascimento: " . $this->utilidades->dataAm($this->input->post("data_nascimento", TRUE)) . ", "
					. "Grau: " . $this->utilidades->ajustaAcentos($this->input->post("grau", TRUE)) . ", "
					. "Nacionalidade: " . $this->utilidades->ajustaAcentos($this->input->post("nacionalidade", TRUE)) . ", "
					. "M„e: " . $this->utilidades->ajustaAcentos($this->input->post("mae", TRUE)) . ", "
					. "Pai: " . $this->utilidades->ajustaAcentos($this->input->post("pai", TRUE)) . ", "
					. "Estado Civil: " . $this->utilidades->ajustaAcentos($this->input->post("estado_civil", TRUE)) . ", "
					. "RG: " . $this->utilidades->ajustaAcentos($this->input->post("rg", TRUE)) . ", "
					. "”rg„o Exp: " . $this->utilidades->ajustaAcentos($this->input->post("orgao_exp", TRUE)) . ", "
					. "Telefone: " . $this->utilidades->ajustaAcentos($this->input->post("telefone", TRUE)) . ", "
					. "Rua: " . $this->utilidades->ajustaAcentos($this->input->post("rua", TRUE)) . ", "
					. "N˙mero da Casa: " . $this->utilidades->ajustaAcentos($this->input->post("numero_casa", TRUE)) . ", "
					. "Bairro: " . $this->utilidades->ajustaAcentos($this->input->post("bairro", TRUE)) . ", "
					. "Cidade: " . $this->utilidades->ajustaAcentos($this->input->post("cidade", TRUE)) . ", "
					. "CEP: " . $this->utilidades->ajustaAcentos($this->input->post("cep", TRUE)) . ", "
					. "Complemento: " . $this->utilidades->ajustaAcentos($this->input->post("complemento", TRUE)) . ", "
					. "CNH: " . $this->utilidades->ajustaAcentos($this->input->post("cnh", TRUE)) . ", "
					. "RENACH: " . $this->utilidades->ajustaAcentos($this->input->post("renach", TRUE)) . ", "
					. "Categoria: " . $this->utilidades->ajustaAcentos($this->input->post("categoria", TRUE)) . ", "
					. "Validade: " . $this->utilidades->dataAm($this->input->post("validade", TRUE)) . ", "
					. "VeÌculos: " . $this->utilidades->ajustaAcentos($this->input->post("veiculos", TRUE)) . ", "
					. "Parentes: " . $this->utilidades->ajustaAcentos($this->input->post("parentes", TRUE)) . ", "
					. "InformaÁıes Importantes: " . $this->utilidades->ajustaAcentos($this->input->post("info_importantes", TRUE)) . ", "
					. "Redes Sociais: " . $this->utilidades->ajustaAcentos($this->input->post("redes_sociais", TRUE)) . ", "
					. "CPF: " . $this->utilidades->ajustaAcentos($this->input->post("cpf", TRUE)) . ", "
					. "AlteraÁıes: " . $this->utilidades->ajustaAcentos($this->input->post("alteracoes", TRUE)) . ", "
					. "Tipo de Pol: " . $this->utilidades->ajustaAcentos($this->input->post("pol_tipo", TRUE))
					. "Status Coletas: " . $this->utilidades->ajustaAcentos($this->input->post("status_is", TRUE)) . ", "
					. "Status Entrevista: " . $this->utilidades->ajustaAcentos($this->input->post("status_entre", TRUE)) . ", "
					. "Naturalidade " . $this->utilidades->ajustaAcentos($this->input->post("naturalidade", TRUE)) . ", "
					. "Agente Respons·vel: " . $this->utilidades->ajustaAcentos($this->input->post("agente", TRUE));

				// Chamada para editar os dados
				$this->cecintdao->editarNew(
					$this->input->post("is_id", TRUE),
					$this->utilidades->ajustaAcentos($this->input->post("assunto", TRUE)),
					$this->utilidades->dataAm($this->input->post("data_ini", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("origem", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("destino", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("indicacao", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("posto", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("nome", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("guerra", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("numero", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("matricula", TRUE)),
					$this->utilidades->dataAm($this->input->post("data_admissao", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("tempo_serv", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("comportamento", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("lotacao", TRUE)),
					$this->utilidades->dataAm($this->input->post("data_nascimento", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("grau", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("nacionalidade", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("mae", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("pai", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("estado_civil", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("rg", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("orgao_exp", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("telefone", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("rua", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("numero_casa", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("bairro", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cidade", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cep", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("complemento", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cnh", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("renach", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("categoria", TRUE)),
					$this->utilidades->dataAm($this->input->post("validade", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("veiculos", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("parentes", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("info_importantes", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("redes_sociais", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("cpf", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("alteracoes", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("pol_tipo", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("status_is", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("status_entre", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("naturalidade", TRUE)),
					$this->utilidades->ajustaAcentos($this->input->post("agente", TRUE))


				);


				// Registrar auditoria
				$this->auditoriasdao->salvar(
					date("Y-m-d H:i:s"),
					"CECINT",
					$this->data['usuario']['usu_id'],
					$au_text,
					$this->data['usuario']['usu_nome']
				);

				$msg = "Dados alterados com sucesso!";
			}
		} else {
			// Formatar texto para auditoria antes de salvar
			$au_text = "Cadastrado novo registro com os seguintes dados: "
				. "Assunto: " . $this->utilidades->ajustaAcentos($this->input->post("assunto", TRUE)) . ", "
				. "Data Inicial: " . $this->utilidades->dataAm($this->input->post("data_ini", TRUE)) . ", "
				. "Origem: " . $this->utilidades->ajustaAcentos($this->input->post("origem", TRUE)) . ", "
				. "Destino: " . $this->utilidades->ajustaAcentos($this->input->post("destino", TRUE)) . ", "
				. "Nome: " . $this->utilidades->ajustaAcentos($this->input->post("nome", TRUE)) . ", "
				. "Indicacao: " . $this->utilidades->ajustaAcentos($this->input->post("indicacao", TRUE)) . ", "
				. "Posto: " . $this->utilidades->ajustaAcentos($this->input->post("posto", TRUE)) . ", "
				. "Guerra: " . $this->utilidades->ajustaAcentos($this->input->post("guerra", TRUE)) . ", "
				. "N˙mero: " . $this->utilidades->ajustaAcentos($this->input->post("numero", TRUE)) . ", "
				. "MatrÌcula: " . $this->utilidades->ajustaAcentos($this->input->post("matricula", TRUE)) . ", "
				. "Data de Admiss„o: " . $this->utilidades->dataAm($this->input->post("data_admissao", TRUE)) . ", "
				. "Tempo de ServiÁo: " . $this->utilidades->ajustaAcentos($this->input->post("tempo_serv", TRUE)) . ", "
				. "Comportamento: " . $this->utilidades->ajustaAcentos($this->input->post("comportamento", TRUE)) . ", "
				. "LotaÁ„o: " . $this->utilidades->ajustaAcentos($this->input->post("lotacao", TRUE)) . ", "
				. "Data de Nascimento: " . $this->utilidades->dataAm($this->input->post("data_nascimento", TRUE)) . ", "
				. "Grau: " . $this->utilidades->ajustaAcentos($this->input->post("grau", TRUE)) . ", "
				. "Nacionalidade: " . $this->utilidades->ajustaAcentos($this->input->post("nacionalidade", TRUE)) . ", "
				. "M„e: " . $this->utilidades->ajustaAcentos($this->input->post("mae", TRUE)) . ", "
				. "Pai: " . $this->utilidades->ajustaAcentos($this->input->post("pai", TRUE)) . ", "
				. "Estado Civil: " . $this->utilidades->ajustaAcentos($this->input->post("estado_civil", TRUE)) . ", "
				. "RG: " . $this->utilidades->ajustaAcentos($this->input->post("rg", TRUE)) . ", "
				. "”rg„o Exp: " . $this->utilidades->ajustaAcentos($this->input->post("orgao_exp", TRUE)) . ", "
				. "Telefone: " . $this->utilidades->ajustaAcentos($this->input->post("telefone", TRUE)) . ", "
				. "Rua: " . $this->utilidades->ajustaAcentos($this->input->post("rua", TRUE)) . ", "
				. "N˙mero da Casa: " . $this->utilidades->ajustaAcentos($this->input->post("numero_casa", TRUE)) . ", "
				. "Bairro: " . $this->utilidades->ajustaAcentos($this->input->post("bairro", TRUE)) . ", "
				. "Cidade: " . $this->utilidades->ajustaAcentos($this->input->post("cidade", TRUE)) . ", "
				. "CEP: " . $this->utilidades->ajustaAcentos($this->input->post("cep", TRUE)) . ", "
				. "Complemento: " . $this->utilidades->ajustaAcentos($this->input->post("complemento", TRUE)) . ", "
				. "CNH: " . $this->utilidades->ajustaAcentos($this->input->post("cnh", TRUE)) . ", "
				. "RENACH: " . $this->utilidades->ajustaAcentos($this->input->post("renach", TRUE)) . ", "
				. "Categoria: " . $this->utilidades->ajustaAcentos($this->input->post("categoria", TRUE)) . ", "
				. "Validade: " . $this->utilidades->dataAm($this->input->post("validade", TRUE)) . ", "
				. "VeÌculos: " . $this->utilidades->ajustaAcentos($this->input->post("veiculos", TRUE)) . ", "
				. "Parentes: " . $this->utilidades->ajustaAcentos($this->input->post("parentes", TRUE)) . ", "
				. "InformaÁıes Importantes: " . $this->utilidades->ajustaAcentos($this->input->post("info_importantes", TRUE)) . ", "
				. "Redes Sociais: " . $this->utilidades->ajustaAcentos($this->input->post("redes_sociais", TRUE)) . ", "
				. "CPF: " . $this->utilidades->ajustaAcentos($this->input->post("cpf", TRUE)) . ", "
				. "AlteraÁıes: " . $this->utilidades->ajustaAcentos($this->input->post("alteracoes", TRUE)) . ", "
				. "Tipo de Pol: " . $this->utilidades->ajustaAcentos($this->input->post("pol_tipo", TRUE)) . ", "
				. "Status Coletas: " . $this->utilidades->ajustaAcentos($this->input->post("status_is", TRUE)) . ", "
				. "Status Entrevista: " . $this->utilidades->ajustaAcentos($this->input->post("status_entre", TRUE)) . ", "
				. "Naturalidade " . $this->utilidades->ajustaAcentos($this->input->post("naturalidade", TRUE)) . ", "
				. "Agente Respons·vel: " . $this->utilidades->ajustaAcentos($this->input->post("agente", TRUE));

			$ret = $this->cecintdao->salvarNew(
				$this->utilidades->ajustaAcentos($this->input->post("assunto", TRUE)),
				$this->utilidades->dataAm($this->input->post("data_ini", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("origem", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("destino", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("indicacao", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("posto", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("nome", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("guerra", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("numero", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("matricula", TRUE)),
				$this->utilidades->dataAm($this->input->post("data_admissao", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("tempo_serv", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("comportamento", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("lotacao", TRUE)),
				$this->utilidades->dataAm($this->input->post("data_nascimento", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("grau", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("nacionalidade", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("mae", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("pai", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("estado_civil", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("rg", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("orgao_exp", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("telefone", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("rua", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("numero_casa", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("bairro", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cidade", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cep", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("complemento", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cnh", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("renach", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("categoria", TRUE)),
				$this->utilidades->dataAm($this->input->post("validade", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("veiculos", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("parentes", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("info_importantes", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("redes_sociais", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("cpf", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("alteracoes", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("pol_tipo", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("status_is", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("status_entre", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("naturalidade", TRUE)),
				$this->utilidades->ajustaAcentos($this->input->post("agente", TRUE))


			);

			// Registrar auditoria
			$this->auditoriasdao->salvar(
				date("Y-m-d H:i:s"),
				"CECINT",
				$this->data['usuario']['usu_id'],
				$au_text,
				$this->data['usuario']['usu_nome']
			);

			$msg = $ret ? "Dados cadastrados com sucesso!" : "Erro ao cadastrar dados!";
		}

		print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Admin/cecintNew';</script>");
		redirect($this->data["local"] . "index.php/Admin/cecintNew", 'refresh');
		die;
	}

	function isPDFNew($is_id)
	{
		// Carregar o modelo
		$this->load->model("cecintdao");

		// Obter os dados do banco
		$cli = $this->cecintdao->getCecNew($is_id);

		if (empty($cli)) {
			show_error('Nenhum dado encontrado para o ID fornecido.', 404);
			return;
		}

		// Incluindo o mPDF
		define('MPDF_PATH', './application/helpers/mpdf7/');
		include(MPDF_PATH . 'mpdf.php');

		// Inicializando o mPDF
		$mpdf = new \Mpdf\Mpdf([
			'setAutoTopMargin' => 'pad',
			'orientation' => 'P', // Formato retrato
			'margin_top' => 5,
			'margin_bottom' => 25,
		]);

		// Campos com fotos
		$camposFotos = [
			'pes_foto' => 'FOTO PERFIL',
			'integrada_foto' => 'CONSULTA INTEGRADA',
			'sapm_foto' => 'SAPM',
			'tribunais_foto' => 'TRIBUNAIS',
			'coin_foto' => 'COIN',
			'cgd_foto' => 'CGD',
			'infoseg_foto' => 'INFOSEG',
			'infoseg_foto_2' => 'INFOSEG',
			'cerebrum_foto' => 'CEREBRUM',
			'esaj_foto' => 'ESAJ',
			'contra_foto' => 'ESAJ 2',
			'curriculo_foto' => 'CURRICULO',
			'outros_foto' => 'OUTRAS COLETAS',
			'redacao_foto' => 'REDACAO',
			'info_foto' => 'INFORMACOES IMPORTANTES',
			'cm_foto' => 'CASA MILITAR'


		];

		// Criando o conte˙do HTML
		$html = '
		<table width="100%" border="1" cellspacing="0" cellpadding="5">
			<tr>
				<th width="25%"></th>
				<th></th>
			</tr>
			<tr>
				<td><b>ASSUNTO</b></td>
				<td>' . $cli['assunto'] . '</td>
			</tr>
			<tr>
				<td><b>DATA</b></td>
				<td>' . $this->utilidades->databr($cli['data_ini']) . '</td>
			</tr>
			<tr>
				<td><b>ORIGEM</b></td>
				<td>' . $cli['origem'] . '</td>
			</tr>
			<tr>
				<td><b>DESTINO</b></td>
				<td>' . $cli['destino'] . '</td>
			</tr>
			<tr>
				<td><b>INDICA&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['indicacao'] . '</td>
			</tr>
		</table>
		';

		$html .= '
		<h2 style="text-align: center; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
FICHA DE IDENTIFICA&Ccedil;&Atilde;O
		</h2>';

		$html .= '
		<table width="100%" border="1" cellspacing="0" cellpadding="5">
			<tr>
				<th width="50%"></th>
				<th></th>
			</tr>';

		// Verificar se a foto existe e inserir na tabela
		if (!empty($cli['pes_foto']) && file_exists($cli['pes_foto'])) {
			$fotoPath = $cli['pes_foto']; // Caminho completo da foto
			$html .= '
				<tr>
					<td><b>FOTO PERFIL</b></td>
					<td>
						<div style="text-align: center;">
							<img src="' . $fotoPath . '" width="150" alt="Foto Perfil" />
						</div>
					</td>
				</tr>';
		}

		$html .= '
		<tr>
			<td><b>CARGO</b></td>
			<td>' . $cli['posto'] . '</td>
		</tr>	
			<tr>
				<td><b>NOME</b></td>
				<td>' . $cli['nome'] . '</td>
			</tr>
			<tr>
				<td><b>INSTITUI&Ccedil;&Atilde;O DE ORIGEM</b></td>
				<td>' . $cli['pol_tipo'] . '</td>
			</tr>
			<tr>
				<td><b>NOME DE GUERRA</b></td>
				<td>' . $cli['guerra'] . '</td>
			</tr>
			<tr>
				<td><b>MATRICULA</b></td>
				<td>' . $cli['matricula'] . '</td>
			</tr>
			<tr>
				<td><b>N&Uacute;MERO NA POL&Iacute;CIA</b></td>
				<td>' . $cli['numero'] . '</td>
			</tr>
			<tr>
				<td><b>DATA DE ADMISS&Atilde;O</b></td>
				<td>' . $this->utilidades->databr($cli['data_admissao']) . '</td>
			</tr>
			<tr>
				<td><b>TEMPO DE SERVI&Ccedil;O</b></td>
				<td>' . $cli['tempo_serv'] . '</td>
			</tr>
			<tr>
				<td><b>COMPORTAMENTO</b></td>
				<td>' . $cli['comportamento'] . '</td>
			</tr>
			<tr>
				<td><b>LOTA&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['lotacao'] . '</td>
			</tr>
			<tr>
				<td><b>DATA DE NASCIMENTO</b></td>
				<td>' . $this->utilidades->databr($cli['data_nascimento']) . '</td>
			</tr>
			<tr>
				<td><b>GRAU DE INSTRU&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['grau'] . '</td>
			</tr>
			<tr>
				<td><b>NACIONALIDADE</b></td>
				<td>' . $cli['nacionalidade'] . '</td>
			</tr>
			<tr>
				<td><b>NATURALIDADE</b></td>
				<td>' . $cli['naturalidade'] . '</td>
			</tr>
			<tr>
				<td><b>M&Atilde;E</b></td>
				<td>' . $cli['mae'] . '</td>
			</tr>
			<tr>
				<td><b>PAI</b></td>
				<td>' . $cli['pai'] . '</td>
			</tr>
			<tr>
				<td><b>ESTADO CIVIL</b></td>
				<td>' . $cli['estado_civil'] . '</td>
			</tr>
			<tr>
				<td><b>CPF</b></td>
				<td>' . $cli['cpf'] . '</td>
			</tr>
			<tr>
				<td><b>RG</b></td>
				<td>' . $cli['rg'] . '</td>
			</tr>
			<tr>
				<td><b>ORGAO EXPEDITOR</b></td>
				<td>' . $cli['orgao_exp'] . '</td>
			</tr>
			<tr>
				<td><b>TELEFONE</b></td>
				<td>' . $cli['telefone'] . '</td>
			</tr>
			<tr>
				<td><b>ENDERE&Ccedil;O</b></td>
				<td>' . $cli['rua'] . '</td>
			</tr>
			<tr>
				<td><b>NUMERO DA CASA</b></td>
				<td>' . $cli['numero_casa'] . '</td>
			</tr>
			<tr>
				<td><b>COMPLEMENTO</b></td>
				<td>' . $cli['complemento'] . '</td>
			</tr>
			<tr>
				<td><b>BAIRRO</b></td>
				<td>' . $cli['bairro'] . '</td>
			</tr>
			<tr>
				<td><b>CIDADE</b></td>
				<td>' . $cli['cidade'] . '</td>
			</tr>
			<tr>
				<td><b>CEP</b></td>
				<td>' . $cli['cep'] . '</td>
			</tr>
			
			<tr>
				<td><b>CNH</b></td>
				<td>' . $cli['cnh'] . '</td>
			</tr>
			<tr>
				<td><b>RENACH</b></td>
				<td>' . $cli['renach'] . '</td>
			</tr>
			<tr>
				<td><b>CATEGORIA</b></td>
				<td>' . $cli['categoria'] . '</td>
			</tr>
			<tr>
				<td><b>VALIDADE</b></td>
				<td>' . $this->utilidades->databr($cli['validade']) . '</td>
			</tr>
			<tr>
				<td><b>VEICULOS</b></td>
				<td>' . $cli['veiculos'] . '</td>
			</tr>
			<tr>
				<td><b>PARENTES POLICIAIS</b></td>
				<td>' . $cli['parentes'] . '</td>
			</tr>
			
			<tr>
				<td><b>REDES SOCIAIS</b></td>
				<td>' . $cli['redes_sociais'] . '</td>
			</tr>
			<tr>
				<td><b>INFORMA&Ccedil;&Otilde;ES IMPORTANTES</b></td>
				<td>' . $cli['info_importantes'] . '</td>
			</tr>
		</table>';



		$html .= ' <h2 style="text-align: center;">COLETAS</h2>';

		// Loop para adicionar as coletas com imagem e nome
		if (!empty($cli['coletas'])) {
			foreach ($cli['coletas'] as $coleta) {
				$label = htmlspecialchars($coleta['col_nome']);
				$fotoPath = $coleta['col_img'];

				// Verifica se a imagem È um caminho v·lido e o arquivo existe
				if (!empty($fotoPath) && file_exists($fotoPath)) {
					$html .= '
				<div style="text-align: center; margin-bottom: 20px; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
					<img src="' . $fotoPath . '" width="400" alt="' . $label . '" />
					<p><b>' . $label . '</b></p>
				</div>';
				}
			}
		}

		// Loop para adicionar as fotos e rÛtulos
		foreach ($camposFotos as $campo => $label) {
			if (!empty($cli[$campo])) {
				// Caminho completo da imagem
				$fotoPath = isset($cli[$campo]) && !empty($cli[$campo]) ? $cli[$campo] : null;

				// Verifica se o arquivo existe e È uma imagem v·lida
				if (file_exists($fotoPath)) {
					$html .= '
						<div style="text-align: center; margin-bottom: 20px; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
							<img src="' . $fotoPath . '" width="400" alt="' . htmlspecialchars($label) . '" />
							<p><b>' . htmlspecialchars($label) . '</b></p>
						</div>';
				}
			}
		}



		$mpdf->SetHeader('<table  width="100%" cellspacing="0" align="center" border="0">
							
		<tr>
			<th colspan="2" align="center" style="font-size:12px;">
			RESERVADO<br>
		
			
			<img  src="' . $this->data["local"] . 'assets/images/brasao_gov.jpg" alt="GOVERNO DO ESTADO DO CEARA" width="50"/><br>
			
			GOVERNO DO ESTADO DO CEAR√Å<br>
			SECRETARIA DA SEGURAN√áA P√öBLICA E DEFESA SOCIAL<br>
			COORDENADORIA DE INTELIG√äNCIA<br>
			C&Eacute;LULA DE CONTRAINTELIG&Ecirc;NCIA
			<td colspan="2" style="text-align:right">{PAGENO}/{nbpg}</td>
		</tr>	
		
	</table>');
		$mpdf->SetFooter('<table width="100%" cellspacing="0" align="center" border="1">
                        <tr>
                            <td colspan="2" align="justify" style="font-size:11px;color:red">"O sigilo deste documento √© protegido e controlado pela Lei n¬∞ 12.527/2011. A divulga√ß√£o, a revela√ß√£o, o fornecimento, a utiliza√ß√£o ou a reprodu√ß√£o desautorizada de seu conte√∫do, a qualquer tempo, meio e modo, inclusive mediante acesso ou facilita√ß√£o de acessos indevidos, constituem condutas il√≠citas que ensejam responsabilidades penais, civis e administrativas."
                            </td>
                        </tr>
                    </table>
                    <table width="75%" cellspacing="0" align="center" border="0">
                        <tr>
                            <th align="center" style="font-size:12px;color:red">RESERVADO</th>
                        </tr>
                    </table>');

		// Adicionando conte˙do ao PDF
		$mpdf->WriteHTML($html);
		$mpdf->shrink_tables_to_fit = 1;
		$mpdf->allow_charset_conversion = false;
		$this->jSWord = 0.4;
		$this->jSmaxChar = 2;
		$wm = "" . $this->data['usuario']["usu_matr"];
		$mpdf->SetWatermarkText($wm, 0.1);
		$mpdf->showWatermarkText = true;








		// SaÌda do PDF no navegador
		$nomepdf = 'Ficha_ID_' . $cli['is_id'] . '.pdf';
		$mpdf->Output($nomepdf, 'I');
	}


	function isPDFCivilNew($is_id)
	{
		// Carregar o modelo
		$this->load->model("cecintdao");

		// Obter os dados do banco
		$cli = $this->cecintdao->getCecNew($is_id);

		if (empty($cli)) {
			show_error('Nenhum dado encontrado para o ID fornecido.', 404);
			return;
		}

		// Incluindo o mPDF
		define('MPDF_PATH', './application/helpers/mpdf7/');
		include(MPDF_PATH . 'mpdf.php');

		// Inicializando o mPDF
		$mpdf = new \Mpdf\Mpdf([
			'setAutoTopMargin' => 'pad',
			'orientation' => 'P', // Formato retrato
			'margin_top' => 5,
			'margin_bottom' => 25,
		]);

		// Campos com fotos
		$camposFotos = [
			'pes_foto' => 'FOTO PERFIL',
			'integrada_foto' => 'CONSULTA INTEGRADA',
			'sapm_foto' => 'SAPM',
			'tribunais_foto' => 'TRIBUNAIS',
			'coin_foto' => 'COIN',
			'cgd_foto' => 'CGD',
			'infoseg_foto' => 'INFOSEG',
			'infoseg_foto_2' => 'INFOSEG',
			'cerebrum_foto' => 'CEREBRUM',
			'esaj_foto' => 'ESAJ',
			'contra_foto' => 'ESAJ 2',
			'curriculo_foto' => 'CURRICULO',
			'outros_foto' => 'OUTRAS COLETAS',
			'redacao_foto' => 'REDACAO',
			'info_foto' => 'INFORMACOES IMPORTANTES',
			'cm_foto' => 'CASA MILITAR'


		];

		// Criando o conte˙do HTML
		$html = '
		<table width="100%" border="1" cellspacing="0" cellpadding="5">
			<tr>
				<th width="25%"></th>
				<th></th>
			</tr>
			<tr>
				<td><b>ASSUNTO</b></td>
				<td>' . $cli['assunto'] . '</td>
			</tr>
			<tr>
				<td><b>DATA</b></td>
				<td>' . $this->utilidades->databr($cli['data_ini']) . '</td>
			</tr>
			<tr>
				<td><b>ORIGEM</b></td>
				<td>' . $cli['origem'] . '</td>
			</tr>
			<tr>
				<td><b>DESTINO</b></td>
				<td>' . $cli['destino'] . '</td>
			</tr>
			<tr>
				<td><b>INDICA&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['indicacao'] . '</td>
			</tr>
		</table>
		';

		$html .= '
		<h2 style="text-align: center; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
FICHA DE IDENTIFICA&Ccedil;&Atilde;O
		</h2>';

		$html .= '
		<table width="100%" border="1" cellspacing="0" cellpadding="5">
			<tr>
				<th width="50%"></th>
				<th></th>
			</tr>';

		// Verificar se a foto existe e inserir na tabela
		if (!empty($cli['pes_foto']) && file_exists($cli['pes_foto'])) {
			$fotoPath = $cli['pes_foto']; // Caminho completo da foto
			$html .= '
				<tr>
					<td><b>FOTO PERFIL</b></td>
					<td>
						<div style="text-align: center;">
							<img src="' . $fotoPath . '" width="150" alt="Foto Perfil" />
						</div>
					</td>
				</tr>';
		}

		// Loop para adicionar as fotos e rÛtulos
		foreach ($camposFotos as $campo => $label) {
			if (!empty($cli[$campo])) {
				// Caminho completo da imagem
				$fotoPath = isset($cli[$campo]) && !empty($cli[$campo]) ? $cli[$campo] : null;

				// Verifica se o arquivo existe e È uma imagem v·lida
				if (file_exists($fotoPath)) {
					$html .= '
						<div style="text-align: center; margin-bottom: 20px; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
							<img src="' . $fotoPath . '" width="400" alt="' . htmlspecialchars($label) . '" />
							<p><b>' . htmlspecialchars($label) . '</b></p>
						</div>';
				}
			}
		}

		$html .= '
			
			<tr>
				<td><b>NOME</b></td>
				<td>' . $cli['nome'] . '</td>
			</tr>
			<tr>
				<td><b>INSTITUI&Ccedil;&Atilde;O DE ORIGEM</b></td>
				<td>' . $cli['pol_tipo'] . '</td>
			</tr>
			
			<tr>
				<td><b>MATRICULA</b></td>
				<td>' . $cli['matricula'] . '</td>
			</tr>
			
			<tr>
				<td><b>DATA DE ADMISS&Atilde;O</b></td>
				<td>' . $this->utilidades->databr($cli['data_admissao']) . '</td>
			</tr>
			<tr>
				<td><b>TEMPO DE SERVI&Ccedil;O</b></td>
				<td>' . $cli['tempo_serv'] . '</td>
			</tr>
			
			<tr>
				<td><b>LOTA&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['lotacao'] . '</td>
			</tr>
			<tr>
				<td><b>DATA DE NASCIMENTO</b></td>
				<td>' . $this->utilidades->databr($cli['data_nascimento']) . '</td>
			</tr>
			<tr>
				<td><b>GRAU DE INSTRU&Ccedil;&Atilde;O</b></td>
				<td>' . $cli['grau'] . '</td>
			</tr>
			<tr>
				<td><b>NACIONALIDADE</b></td>
				<td>' . $cli['nacionalidade'] . '</td>
			</tr>
			<tr>
				<td><b>NATURALIDADE</b></td>
				<td>' . $cli['naturalidade'] . '</td>
			</tr>
			<tr>
				<td><b>M&Atilde;E</b></td>
				<td>' . $cli['mae'] . '</td>
			</tr>
			<tr>
				<td><b>PAI</b></td>
				<td>' . $cli['pai'] . '</td>
			</tr>
			<tr>
				<td><b>ESTADO CIVIL</b></td>
				<td>' . $cli['estado_civil'] . '</td>
			</tr>
			<tr>
				<td><b>CPF</b></td>
				<td>' . $cli['cpf'] . '</td>
			</tr>
			<tr>
				<td><b>RG</b></td>
				<td>' . $cli['rg'] . '</td>
			</tr>
			<tr>
				<td><b>ORGAO EXPEDITOR</b></td>
				<td>' . $cli['orgao_exp'] . '</td>
			</tr>
			<tr>
				<td><b>TELEFONE</b></td>
				<td>' . $cli['telefone'] . '</td>
			</tr>
			<tr>
				<td><b>ENDERE&Ccedil;O</b></td>
				<td>' . $cli['rua'] . '</td>
			</tr>
			<tr>
				<td><b>N&Uacute;MERO DA CASA</b></td>
				<td>' . $cli['numero_casa'] . '</td>
			</tr>
			<tr>
				<td><b>COMPLEMENTO</b></td>
				<td>' . $cli['complemento'] . '</td>
			</tr>
			<tr>
				<td><b>BAIRRO</b></td>
				<td>' . $cli['bairro'] . '</td>
			</tr>
			<tr>
				<td><b>CIDADE</b></td>
				<td>' . $cli['cidade'] . '</td>
			</tr>
			<tr>
				<td><b>CEP</b></td>
				<td>' . $cli['cep'] . '</td>
			</tr>
			
			<tr>
				<td><b>CNH</b></td>
				<td>' . $cli['cnh'] . '</td>
			</tr>
			<tr>
				<td><b>RENACH</b></td>
				<td>' . $cli['renach'] . '</td>
			</tr>
			<tr>
				<td><b>CATEGORIA</b></td>
				<td>' . $cli['categoria'] . '</td>
			</tr>
			<tr>
				<td><b>VALIDADE</b></td>
				<td>' . $this->utilidades->databr($cli['validade']) . '</td>
			</tr>
			<tr>
				<td><b>VEICULOS</b></td>
				<td>' . $cli['veiculos'] . '</td>
			</tr>
			<tr>
				<td><b>PARENTES POLICIAIS</b></td>
				<td>' . $cli['parentes'] . '</td>
			</tr>
			
			<tr>
				<td><b>REDES SOCIAIS</b></td>
				<td>' . $cli['redes_sociais'] . '</td>
			</tr>
			<tr>
				<td><b>INFORMA&Ccedil;&Otilde;ES IMPORTANTES</b></td>
				<td>' . $cli['info_importantes'] . '</td>
			</tr>
		</table>';



		$html .= ' <h2 style="text-align: center;">COLETAS</h2>';

		// Loop para adicionar as coletas com imagem e nome
		if (!empty($cli['coletas'])) {
			foreach ($cli['coletas'] as $coleta) {
				$label = htmlspecialchars($coleta['col_nome']);
				$fotoPath = $coleta['col_img'];

				// Verifica se a imagem È um caminho v·lido e o arquivo existe
				if (!empty($fotoPath) && file_exists($fotoPath)) {
					$html .= '
				<div style="text-align: center; margin-bottom: 20px; border-top: 2px solid black; border-bottom: 2px solid black; padding: 10px;">
					<img src="' . $fotoPath . '" width="400" alt="' . $label . '" />
					<p><b>' . $label . '</b></p>
				</div>';
				}
			}
		}


		$mpdf->SetHeader('<table  width="100%" cellspacing="0" align="center" border="0">
							
		<tr>
			<th colspan="2" align="center" style="font-size:12px;">
			RESERVADO<br>
		
			
			<img  src="' . $this->data["local"] . 'assets/images/brasao_gov.jpg" alt="GOVERNO DO ESTADO DO CEARA" width="50"/><br>
			
			GOVERNO DO ESTADO DO CEAR√Å<br>
			SECRETARIA DA SEGURAN√áA P√öBLICA E DEFESA SOCIAL<br>
			COORDENADORIA DE INTELIG√äNCIA<br>
			C&Eacute;LULA DE CONTRAINTELIG&Ecirc;NCIA
			<td colspan="2" style="text-align:right">{PAGENO}/{nbpg}</td>
		</tr>	
		
	</table>');
		$mpdf->SetFooter('<table width="100%" cellspacing="0" align="center" border="1">
                        <tr>
                            <td colspan="2" align="justify" style="font-size:11px;color:red">"O sigilo deste documento √© protegido e controlado pela Lei n¬∞ 12.527/2011. A divulga√ß√£o, a revela√ß√£o, o fornecimento, a utiliza√ß√£o ou a reprodu√ß√£o desautorizada de seu conte√∫do, a qualquer tempo, meio e modo, inclusive mediante acesso ou facilita√ß√£o de acessos indevidos, constituem condutas il√≠citas que ensejam responsabilidades penais, civis e administrativas."
                            </td>
                        </tr>
                    </table>
                    <table width="75%" cellspacing="0" align="center" border="0">
                        <tr>
                            <th align="center" style="font-size:12px;color:red">RESERVADO</th>
                        </tr>
                    </table>');

		// Adicionando conte˙do ao PDF
		$mpdf->WriteHTML($html);
		$mpdf->shrink_tables_to_fit = 1;
		$mpdf->allow_charset_conversion = false;
		$this->jSWord = 0.6;
		$this->jSmaxChar = 2;
		$wm = "" . $this->data['usuario']["usu_matr"];
		$mpdf->SetWatermarkText($wm, 0.1);
		$mpdf->showWatermarkText = true;
		// SaÌda do PDF no navegador
		$nomepdf = 'Ficha_ID_' . $cli['is_id'] . '.pdf';
		$mpdf->Output($nomepdf, 'I');
	}

	function baixarColetaCecint($col_id)
	{
		$this->load->model('cecintdao');
		$coleta = $this->cecintdao->getColetaCecint($col_id);
		if (!$coleta) {
			echo "Coleta n„o localizada!";
			die;
		}
		set_time_limit(0);
		$aquivoNome = $coleta["col_img"];
		$arquivoLocal = $aquivoNome;
		// Verifica se o arquivo n„o existe
		if (!file_exists($arquivoLocal)) {
			echo "o arquivo foi removido do servidor!";
			exit;
		}
		switch (strtolower(substr(strrchr(basename($arquivoLocal), "."), 1))) { // verifica a extens„o do arquivo para pegar o tipo
			case "pdf":
				$tipo = "application/pdf";
				break;
			case "exe":
				$tipo = "application/octet-stream";
				break;
			case "zip":
				$tipo = "application/zip";
				break;
			case "doc":
				$tipo = "application/msword";
				break;
			case "xls":
				$tipo = "application/vnd.ms-excel";
				break;
			case "ppt":
				$tipo = "application/vnd.ms-powerpoint";
				break;
			case "gif":
				$tipo = "image/gif";
				break;
			case "png":
				$tipo = "image/png";
				break;
			case "jpg":
				$tipo = "image/jpg";
				break;
			case "jpeg":
				$tipo = "image/jpg";
				break;
			case "mp3":
				$tipo = "audio/mpeg";
				break;
			case "php": // deixar vazio por seuranÁa
			case "htm": // deixar vazio por seuranÁa
			case "html": // deixar vazio por seuranÁa
		}
		//inseri na auditoria

		header("Content-Type: " . $tipo); // informa o tipo do arquivo ao navegador
		header("Content-Length: " . filesize($arquivoLocal)); // informa o tamanho do arquivo ao navegador
		header("Content-Disposition: attachment; filename=" . basename($arquivoLocal)); // informa ao navegador que È tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
		readfile($arquivoLocal); // lÍ o arquivo
		exit; // aborta pÛs-aÁıes

	}
	
	function getAntecedentes($pes_id,$fluxo_interno){
		set_time_limit(20);
		ini_set('memory_limit', '5028M');
		$this->load->model("pessoasdao");
		$this->load->model("sipdao");
		$pessoaAt = $this->pessoasdao->getPes($pes_id);
		$msg = 'Pessoa n„o localizada!';
		if($pessoaAt){
			//seta a data da atualizaÁ„o do antecedente
			$this->pessoasdao->setCampo("pes_data_ant",date("Y-m-d H:i:s"),$pes_id);
			//pega os antecedentes da pessoa
			$nome = $this->utilidades->trataParaBuscaSip(trim($pessoaAt["pes_nome"]));
			$mae = $this->utilidades->trataParaBuscaSip(trim($pessoaAt["pes_mae"]));
			$antecedentes = $this->sipdao->getAntecedentes($nome,$mae,$pessoaAt["pes_nasc"],$pessoaAt["pes_cpf"]);
			$antecedentes_menor = $this->sipdao->getAntecedentesMenores($nome,$mae,$pessoaAt["pes_nasc"],$pessoaAt["pes_cpf"]);
			$antecedentes = array_merge($antecedentes,$antecedentes_menor);
			$msg = 'Sem antecedentes localizados!';
			$str_antecedentes = 'SEM ANTECEDENTES ENCONTRADOS ';
			if(@count($antecedentes)>0){
				$addOco = 0;
				$str_antecedentes = '';
				foreach($antecedentes as $ant){
					$pan_data = '';
					if(trim($ant->{"DATA_OCORRENCIA"})){
						$pan_data = date_format(date_create(trim($ant->{"DATA_OCORRENCIA"})),"Y-m-d");
					}
					$pan_nome_del = trim($ant->{"NOME_DELEGACIA"});
					$pan_del_num = trim($ant->{"CHAVE_DELEGACIA_PROCEDIMENTO"});
					if(trim($ant->{"NOME_DELEGACIA_DESTINO"})){
						$pan_nome_del = trim($ant->{"NOME_DELEGACIA_DESTINO"});
						$pan_del_num = trim($ant->{"DELEGACIA_DESTINO"});
					}
					#pega os artigos da ocorrencia
					$str_artigos = '';
					$artigos = $this->sipdao->getArtigosProc(trim($ant->{"CHAVE_DELEGACIA_PROCEDIMENTO"}),trim($ant->{"CHAVE_SEQ_PROCEDIMENTO"}),trim($ant->{"CHAVE_ANO_PROCEDIMENTO"}),trim($ant->{"PESSOA"}));					
					if($artigos){
						foreach($artigos as $art){
							$artigo = '';
							if($art->{"ARTIGO"}){
								$artigo = 'ART.'.trim($art->{"ARTIGO"}).' ';
							}
							$paragrafo = '';
							if($art->{"PARAGRAFO"}){
								$paragrafo = ', ß '.trim($art->{"PARAGRAFO"}).' ';
							}
							$inciso = '';
							if($art->{"INCISO"}){
								$inciso = ', '.trim($art->{"INCISO"}).' ';
							}
							$alinea = '';
							if($art->{"ALINEA"}){
								$alinea = ', '.trim($art->{"ALINEA"}).' ';
							}
							$complemento = '';
							if($art->{"COMPLEMENTO"}){
								$complemento = ', '.trim($art->{"COMPLEMENTO"}).' ';
							}
							#monta o artigo
							$str_artigos.=$artigo.$paragrafo.$inciso.$alinea.', '.trim($art->{"LEI"}).$complemento;
							$str_artigos.=' - ('.$this->utilidades->traduzLeiAntecedente(trim($art->{"LEI"}),trim($art->{"ARTIGO"}),trim($art->{"PARAGRAFO"}),trim($art->{"INCISO"}),trim($art->{"ALINEA"}),trim($art->{"COMPLEMENTO"})).')';
							$str_artigos.='<br />';
						}
					}
					$addOco+=1;
					#desenha as linhas
					$str_antecedentes.='Procedimento: '.$this->utilidades->getTipoProcSip($ant->{"TIPO_PROCEDIMENTO"}).' '.$pan_del_num.'-'.trim($ant->{"NUMERO_PROCEDIMENTO"}).'/'.trim($ant->{"ANO_PROCEDIMENTO"}).'@';
					$str_antecedentes.='Data: '.$pan_data.' '.trim($ant->{"HORA_OCORRENCIA"}).'@';
					$str_antecedentes.='Lei: '.$str_artigos.'@';
					if(!$pessoaAt["pes_nasc"]){
						$str_antecedentes.='(busca sem data nascimento)';
					}
					$str_antecedentes.='$$';			
				}
				$msg = 'Foram encontradas '.$addOco.' ocorrencias!';
			}
			$this->pessoasdao->setCampo("pes_antecedentes",$str_antecedentes,$pes_id);
		}
		if($fluxo_interno){
			return $msg;
		}else {
			header("Content-Type:text/html; charset=ISO-8859-1");
			echo $msg;
			die;
		}
	}
}
