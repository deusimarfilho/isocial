<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Candidatos extends CI_Controller
{

	public $layout = 'candidato';
	public $title = 'FICHA DE INFORMAÇÕES CONFIDENCIAIS - FIC';
	public $css = array();
	public $js = array();
	public $data = array('local' => "", 'sessaoAdm' => 'logIsocialCand', 'logEmpresa' => 'logo.png');

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->data['local'] = site_url();
		$this->data["url"] = $this->data["local"];
		$this->load->model('utilidades');
		$this->load->model('pessoasdao');
		$this->data["sessaoAdm"] = "logCSI" . substr("602518bbdaad90b147d7d1d4aa16a2ad", 0, 9);
		$this->data["donoSessaoIso"] = "donoSessaoIso" . substr("602518bbdaad90b147d7d1d4aa16a2ad", 0, 9);
		$this->data["segceint"] = "segCSI" . substr("602518bbdaad90b147d7d1d4aa16a2ad", 0, 9);
		if (!isset($_SESSION['' . $this->data['sessaoAdm']])) {
			$_SESSION['' . $this->data['sessaoAdm']] = "";
			$_SESSION['pinAdm'] = "";
		}

		//verifica a sessão
		if ($_SESSION['' . $this->data['sessaoAdm']] && !$this->input->post('inc', TRUE)) {
			$this->data['usuario'] = $this->pessoasdao->segurancaCand($_SESSION['' . $this->data['sessaoAdm']]);
			if (!$this->data['usuario']) {
				header("Content-Type:text/html; charset=ISO-8859-1");
				print("<script type='text/javascript'>alert('Sessão encerrada1!');window.location = '" . site_url() . "index.php/Welcome/loginFic';</script>");
				die;
			}
			//verifica se ja concluiu o cadastro completo, para não permitir modificações
			if ($this->data['usuario']['pes_fic']) {
				if ($this->data['usuario']['pes_fic']['pfic_conc_token']) {
					/*$_SESSION[''.$this->data['sessaoAdm']]="";
					$_SESSION['pinAdm'] = "";
					header("Content-Type:text/html; charset=ISO-8859-1");
					print('<script type="text/javascript">alert("Seu cadastro já está concluído! Em caso de dúvidas entre em contato!");window.location = "'.site_url().'index.php/Welcome/loginFic";</script>');
					die;*/
				}
			}
			//caso não tenha o pin direciona
			if (@!$_SESSION['pinAdm'] && !preg_match("/setarSenha/i", $_SERVER['REQUEST_URI']) && !preg_match("/pinFic/i", $_SERVER['REQUEST_URI']) && !preg_match("/pinFicCad/i", $_SERVER['REQUEST_URI']) && !preg_match("/mantemSessao/i", $_SERVER['REQUEST_URI']) && !preg_match("/sair/i", $_SERVER['REQUEST_URI']) && !preg_match("/setarSenhaCad/i", $_SERVER['REQUEST_URI'])) {
				redirect(site_url() . "index.php/Candidatos/pinFic", 'refresh');
			}
		} else if (!$this->input->post('inc', TRUE)) {
			header("Content-Type:text/html; charset=ISO-8859-1");
			print("<script type='text/javascript'>alert('Sessão encerrada!');window.location = '" . site_url() . "index.php/Welcome/loginFic';</script>");
			redirect(site_url(), 'refresh');
			die;
		}
	}

	public function index()
	{
		redirect(site_url() . "index.php/Welcome/loginFic", 'refresh');
	}

	public function logar()
	{
		$this->load->model("auditoriasdao");

		if ($this->input->post('inc', TRUE)) {
			if ($_SESSION['captcha'] == $this->input->post("captcha", TRUE)) {

				$inc = $this->input->post('inc', TRUE);
				$cpf = $this->input->post('cpf', TRUE);

				$this->data['usuario'] = $this->pessoasdao->getLoginCand($inc); // Busca apenas pelo INC inicialmente

				if ($this->data['usuario']) {

					// Verifica se o CPF informado é igual ao CPF do registro
					if (preg_replace("/[^0-9]/","",$this->data['usuario']["pes_cpf"]) == preg_replace("/[^0-9]/","",$cpf)) {

						$_SESSION[$this->data['sessaoAdm']] = $this->data['usuario'];
						$_SESSION['cpf'] = $cpf; // opcional

						// --- AUDITORIA LOGIN SUCESSO ---
						$au_text = "Login realizado com sucesso - inscricao: $inc, CPF: $cpf. Usuario direcionado para criar a senha de acesso.";
						$this->auditoriasdao->salvar(
							date("Y-m-d H:i:s"),
							"FIC",
							1, // ID fixo
							$au_text,
							"CANDIDATOS"
						);

						// Redirecionamento após login
						if (!$this->data['usuario']["pes_senha_fic"]) {
							redirect(site_url() . "index.php/Candidatos/setarSenha", 'refresh');
						} else if ($_SESSION['pinAdm']) {
							redirect(site_url() . "index.php/Candidatos/ficha1", 'refresh');
						} else {
							redirect(site_url() . "index.php/Candidatos/pinFic", 'refresh');
						}
					} else {
						// --- AUDITORIA FALHA CPF ---
						$au_text = "Falha de login: CPF nao confere - inscricao: $inc, CPF informado: $cpf";
						$this->auditoriasdao->salvar(
							date("Y-m-d H:i:s"),
							"FIC",
							1, // ID fixo
							$au_text,
							"CANDIDATOS"
						);

						header("Content-Type:text/html; charset=ISO-8859-1");
						print('<script type="text/javascript">alert("O CPF não corresponde ao número da inscrição informado!");window.location = "' . site_url() . 'index.php/Welcome/loginFic";</script>');
						die;
					}
				} else {
					// --- AUDITORIA FALHA INC ---
					$au_text = "Falha de login: inscricao nao encontrada - inscricao: $inc, CPF informado: $cpf";
					$this->auditoriasdao->salvar(
						date("Y-m-d H:i:s"),
						"FIC",
						1, // ID fixo
						$au_text,
						"CANDIDATOS"
					);

					$_SESSION[$this->data['sessaoAdm']] = "";
					header("Content-Type:text/html; charset=ISO-8859-1");
					print('<script type="text/javascript">alert("Usuário e senha inválidos!");window.location = "' . site_url() . 'index.php/Welcome/loginFic";</script>');
					die;
				}
			} else {
				// --- AUDITORIA CAPTCHA ---
				$au_text = "Falha de login: captcha incorreto - inscricao: " . $this->input->post('inc', TRUE) . ", CPF: " . $this->input->post('cpf', TRUE);
				$this->auditoriasdao->salvar(
					date("Y-m-d H:i:s"),
					"FIC",
					1, // ID fixo
					$au_text,
					"CANDIDATOS"
				);

				print('<script type="text/javascript">alert("O captcha não corresponde a imagem!");window.location = "' . site_url() . 'index.php/Welcome/loginFic";</script>');
				die;
			}
		}
	}

	function setarSenha()
	{
		if (!$this->data['usuario']["pes_senha_fic"]) {
			$this->load->view("pessoas/senhaFic", $this->data);
		} else {
			redirect(site_url() . "index.php/Candidatos/pinFic", 'refresh');
		}
	}

	public function setarSenhaCad()
	{
		if (!$this->data['usuario']["pes_senha_fic"]) {
			if ($this->input->post('pin', TRUE)) {
				$_SESSION['pinAdm'] = $this->input->post('pin', TRUE);
				$this->pessoasdao->setCampo('pes_senha_fic', $this->input->post('pin', TRUE), $this->data['usuario']["pes_id"]);
				header("Content-Type:text/html; charset=ISO-8859-1");
				print('<script type="text/javascript">alert("Senha salva com sucesso!");window.location = "' . site_url() . 'index.php/Candidatos/ficha1";</script>');
				die;
			}
			//caso não tenha senha direciona para informar a senha
			redirect(site_url() . "index.php/Candidatos/ficha1", 'refresh');
		} else {
			redirect(site_url() . "index.php/Candidatos/pinFic", 'refresh');
		}
	}

	function pinFic()
	{
		if (!$this->data['usuario']["pes_senha_fic"]) {
			redirect(site_url() . "index.php/Candidatos/setarSenha", 'refresh');
		} else if ($_SESSION['pinAdm']) {
			redirect(site_url() . "index.php/Candidatos/ficha1", 'refresh');
		} else {
			$this->load->view("pessoas/pinFic", $this->data);
		}
	}

	public function pinFicCad()
	{
		if ($this->data['usuario']["pes_senha_fic"]) {
			if ($this->input->post('pin', TRUE) == $this->data['usuario']["pes_senha_fic"]) {
				$_SESSION['pinAdm'] = $this->input->post('pin', TRUE);
			} else {
				header("Content-Type:text/html; charset=ISO-8859-1");
				print('<script type="text/javascript">alert("Senha inválida!");window.location = "' . site_url() . 'index.php/Candidatos/pinFic";</script>');
				die;
			}
			//caso não tenha senha direciona para informar a senha
			redirect(site_url() . "index.php/Candidatos/ficha1", 'refresh');
		} else {
			redirect(site_url() . "index.php/Candidatos/setarSenha", 'refresh');
		}
	}

	function ficha1()
	{
		$this->data['passo'] = 1;
		//lista os campos que vai utilizar
		$this->data['campos'] = array();
		$this->data['campos'][] = array("nome" => "NOME_COMPLETO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "NOME_ANTERIOR_(se_casado)", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "APELIDO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "DATA_DE_NASCIMENTO", "valor" => "", "tipo" => "text", "mask" => "dtt", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "NACIONALIDADE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "NATURALIDADE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "NATURALIDADE_UF", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 2, "obg" => true);
		$this->data['campos'][] = array("nome" => "ESTADO_CIVIL", "valor" => "", "tipo" => "select", "mask" => "", "tam" => array("SOLTEIRO", "CASADO"), "obg" => false);
		$this->data['campos'][] = array("nome" => "NÚMERO_DE_FILHOS", "valor" => "0", "tipo" => "select", "mask" => "", "tam" => array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11"), "obg" => false);
		$this->data['campos'][] = array("nome" => "IDENTIDADE_Nº", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "DATA_DA_EXPEDIÇÃO", "valor" => "", "tipo" => "text", "mask" => "dtt", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "ÓRGÃO_EXPEDIDOR", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "CPF", "valor" => "", "tipo" => "text", "mask" => "cpf", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "TÍTULO_DE_ELEITOR", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "ZONA", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "SEÇÃO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "TÍTULO_UF", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 2, "obg" => true);
		$this->data['campos'][] = array("nome" => "CARTEIRA_PROFISSIONAL_Nº", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);

		$this->data['campos'][] = array("nome" => "LOCAL", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "CNH_ou_PPD_Nº", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "CNH_ou_PPD_UF", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 2, "obg" => false);
		$this->data['campos'][] = array("nome" => "CNH_VALIDADE", "valor" => "", "tipo" => "text", "mask" => "dtt", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "TELEFONES_PARA_CONTATO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "PROFISSÃO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "E-MAIL_(s)", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "REDES_SOCIAIS,_RELATAR_A_REDE_E_O_LINK_DO_PERFIL", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "SITUAÇÃO_MILITAR,_TIPO_DE_DOCUMENTO", "valor" => "", "tipo" => "select", "mask" => "", "tam" => array("NÃO SE APLICA", "CARTA PATENTE", "RESERVISTA 1ª CATEGORIA", "RESERVISTA 2ª CATEGORIA", "CERTIFICADO DE ALISTAMENTO MILITAR", "CERTIFICADO DE DISPENSA DE INCORPORAÇÃO", "MILITAR ESTADUAL"), "obg" => false);
		$this->data['campos'][] = array("nome" => "CARTEIRA_MILITAR_NÚMERO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "CARTEIRA_MILITAR_DATA", "valor" => "", "tipo" => "text", "mask" => "dtt", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "ÓRGÃO_EXPEDIDOR_MILITAR", "valor" => "", "tipo" => "select", "mask" => "", "tam" => array("NÃO SE APLICA", "MARINHA", "EXÉRCITO", "FORÇA AÉREA", "POLÍCIA MILITAR", "BOMBEIRO MILITAR"), "obg" => false);
		$this->data['campos'][] = array("nome" => "POSSUI_PORTE_DE_ARMA?", "valor" => "", "tipo" => "select", "mask" => "", "tam" => array("NÃO", "SIM"), "obg" => false);
		$this->data['campos'][] = array("nome" => "VALIDADE_PORTE", "valor" => "", "tipo" => "text", "mask" => "dtt", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "Nº_DO_REGISTRO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "POSSUI_ARMA_DE_FOGO?", "valor" => "", "tipo" => "select", "mask" => "", "tam" => array("NÃO", "SIM"), "obg" => false);
		$this->data['campos'][] = array("nome" => "TIPO_DE_ARMA?", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "CALIBRE?", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "VOCÊ_FAZ_USO_DE_BEBIDAS_ALCOÓLICAS?_QUAL_(IS)?", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "VOCÊ_JÁ_FEZ_OU_FAZ_USO_DE_SUBSTÂNCIAS_ENTORPECENTES?_EM_CASO_POSITIVO,_FORNEÇA_DETALHES", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);

		//coloca os valores nos campos caso tenha
		if ($this->data['usuario']["pes_fic"]) {
			if ($this->data['usuario']["pes_fic"]["pfic_pessoais"]) {
				$arrayDados = explode('$', $this->data['usuario']["pes_fic"]["pfic_pessoais"]);
				if ($arrayDados) {
					foreach ($arrayDados as $a) {
						if ($a) {
							$vv = explode('#', $a);
							$posAt = array_search($this->utilidades->mostrarAcentos($vv[0]), array_column($this->data['campos'], 'nome'));
							if ($posAt > -1) {
								$this->data['campos'][$posAt]["valor"] = $vv[1];
							}
						}
					}
				}
			}
		}
		//preenche com o nome do candidato mesmo que o meçsmo informe outro nome
		//if(!$this->data['campos'][0]["valor"]){
		$this->data['campos'][0]["valor"] = $this->data['usuario']["pes_nome"];
		//}
		$this->load->view("pessoas/fic", $this->data);
	}

	function ficha2()
	{
		$this->data['passo'] = 2;
		//lista os campos que vai utilizar
		$this->data['campos'] = array();
		$this->data['campos'][] = array("nome" => "NOME_DO_PAI", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "RG_PAI", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "ÓRGÃO_EXPEDIDOR_RG_PAI", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "UF_RG_PAI", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 2, "obg" => false);
		$this->data['campos'][] = array("nome" => "CPF_PAI", "valor" => "", "tipo" => "text", "mask" => "cpf", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "NOME_DA_MÃE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "RG_MÃE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "ÓRGÃO_EXPEDIDOR_RG_MÃE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "UF_RG_MÃE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 2, "obg" => true);
		$this->data['campos'][] = array("nome" => "CPF_MÃE", "valor" => "", "tipo" => "text", "mask" => "cpf", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "NOME_DO_(A)_CÔNJUGE_OU_UNIÃO_ESTÁVEL", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "RG_CÔNJUGE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "ÓRGÃO_EXPEDIDOR_RG_CÔNJUGE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "UF_RG_CÔNJUGE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 2, "obg" => false);
		$this->data['campos'][] = array("nome" => "CPF_CÔNJUGE", "valor" => "", "tipo" => "text", "mask" => "cpf", "tam" => 120, "obg" => false);
		$this->data['campos'][] = array("nome" => "SEU_CÔNJUGE_ESTÁ_EMPREGADO_ATUALMENTE?_EM_CASO_POSITIVO,_COMPLEMENTE:_EMPRESA_QUE_TRABALHA,_ENDEREÇO_E_FUNÇÃO_QUE_EXERCE", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => false);
		$this->data['campos'][] = array("nome" => "NOME_DO_FILHO_(A)_(S)", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => false);
		$this->data['campos'][] = array("nome" => "DATA_DE_NASCIMENTO_FILHOS", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => false);

		$this->data['campos'][] = array("nome" => "NOME_DO_IRMÃO_(A)_(S)", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => false);
		$this->data['campos'][] = array("nome" => "RG_IRMÃO_(A)_(S)", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => false);
		$this->data['campos'][] = array("nome" => "ÓRGÃO_EXPEDIDOR_RG_IRMÃO_(A)_(S)", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => false);
		$this->data['campos'][] = array("nome" => "UF_RG_IRMÃO_(A)_(S)", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => false);
		$this->data['campos'][] = array("nome" => "CPF_IRMÃO_(A)_(S)", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => false);
		$this->data['campos'][] = array("nome" => "VOCÊ_POSSUI_PARENTES_EM_ALGUM_ÓRGÃO_DA_ESTRUTURA_DA_SEGURANÇA_PÚBLICA?_EM_CASO_POSITIVO,_FORNEÇA_DETALHES,_(NOME_COMPLETO,_POSTO_OU_GRADUAÇÃO,_LOTAÇÃO,_GRAU_DE_PARENTESCO,_PCCE;_CBMCE;_PMCE;_PEFOCE)", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 350, "obg" => false);

		//coloca os valores nos campos caso tenha
		if ($this->data['usuario']["pes_fic"]) {
			if ($this->data['usuario']["pes_fic"]["pfic_familia"]) {
				$arrayDados = explode('$', $this->data['usuario']["pes_fic"]["pfic_familia"]);
				if ($arrayDados) {
					foreach ($arrayDados as $a) {
						if ($a) {
							$vv = explode('#', $a);
							$posAt = array_search($this->utilidades->mostrarAcentos($vv[0]), array_column($this->data['campos'], 'nome'));
							if ($posAt > -1) {
								$this->data['campos'][$posAt]["valor"] = $vv[1];
							}
						}
					}
				}
			}
		}
		$this->load->view("pessoas/fic", $this->data);
	}

	function ficha3()
	{
		$this->data['passo'] = 3;
		//lista os campos que vai utilizar
		$this->data['campos'] = array();
		$this->data['campos'][] = array("nome" => "RUA,_AVENIDA,_TRAVESSA_E_Nº_ATUAL", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "BAIRRO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "CIDADE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "UF", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 2, "obg" => true);
		$this->data['campos'][] = array("nome" => "CEP", "valor" => "", "tipo" => "text", "mask" => "cep", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "TEMPO_DE_RESIDÊNCIA", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "RUA,_AVENIDA,_TRAVESSA_E_Nº_ULTIMOS_5_ANOS", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "BAIRRO_ULTIMOS_5_ANOS", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "CIDADE_E_UF_ULTIMOS_5_ANOS", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "CEP_ULTIMOS_5_ANOS", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "TEMPO_DE_RESIDÊNCIA_ULTIMOS_5_ANOS", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		//coloca os valores nos campos caso tenha
		if ($this->data['usuario']["pes_fic"]) {
			if ($this->data['usuario']["pes_fic"]["pfic_enderecos"]) {
				$arrayDados = explode('$', $this->data['usuario']["pes_fic"]["pfic_enderecos"]);
				if ($arrayDados) {
					foreach ($arrayDados as $a) {
						if ($a) {
							$vv = explode('#', $a);
							$posAt = array_search($this->utilidades->mostrarAcentos($vv[0]), array_column($this->data['campos'], 'nome'));
							if ($posAt > -1) {
								$this->data['campos'][$posAt]["valor"] = $vv[1];
							}
						}
					}
				}
			}
		}
		$this->load->view("pessoas/fic", $this->data);
	}

	function ficha4()
	{
		$this->data['passo'] = 4;
		//lista os campos que vai utilizar
		$this->data['campos'] = array();
		$this->data['campos'][] = array("nome" => "EMPREGO_ATUAL", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "EMPREGADOR", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "CARGO,_FUNÇÃO,_ATIVIDADE", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "ENDEREÇO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "CIDADE_E_UF", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "CEP", "valor" => "", "tipo" => "text", "mask" => "cep", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "TEMPO_DE_SERVIÇO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "TELEFONE", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "MOTIVO_DA_SAÍDA", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "EMPREGOS_ANTERIORES", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "EMPREGADOR_ANTERIOR", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "CARGO,_FUNÇÃO,_ATIVIDADE_ANTERIOR", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "ENDEREÇO_ANTERIOR", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "CIDADE_E_UF_ANTERIOR", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "CEP_ANTERIOR", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "TEMPO_DE_SERVIÇO_ANTERIOR", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "TELEFONE_ANTERIOR", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 250, "obg" => true);
		$this->data['campos'][] = array("nome" => "MOTIVO_DA_SAÍDA_ANTERIOR", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 350, "obg" => true);

		//coloca os valores nos campos caso tenha
		if ($this->data['usuario']["pes_fic"]) {
			if ($this->data['usuario']["pes_fic"]["pfic_empregos"]) {
				$arrayDados = explode('$', $this->data['usuario']["pes_fic"]["pfic_empregos"]);
				if ($arrayDados) {
					foreach ($arrayDados as $a) {
						if ($a) {
							$vv = explode('#', $a);
							$posAt = array_search($this->utilidades->mostrarAcentos($vv[0]), array_column($this->data['campos'], 'nome'));
							if ($posAt > -1) {
								$this->data['campos'][$posAt]["valor"] = $vv[1];
							}
						}
					}
				}
			}
		}
		$this->load->view("pessoas/fic", $this->data);
	}

	function ficha5()
	{
		$this->data['passo'] = 5;
		//lista os campos que vai utilizar
		$this->data['campos'] = array();
		$this->data['campos'][] = array("nome" => "NOME_DO_ESTABELECIMENTO_ENSINO_MÉDIO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 180, "obg" => true);
		$this->data['campos'][] = array("nome" => "ENDEREÇO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 180, "obg" => true);
		$this->data['campos'][] = array("nome" => "CIDADE_E_UF", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "PERÍODO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "NOME_DO_ESTABELECIMENTO_ENSINO_SUPERIOR", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 180, "obg" => true);
		$this->data['campos'][] = array("nome" => "CURSO", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "ENDEREÇO_ENSINO_SUPERIOR", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 180, "obg" => true);
		$this->data['campos'][] = array("nome" => "CIDADE_E_UF_ENSINO_SUPERIOR", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		$this->data['campos'][] = array("nome" => "PERÍODO_ENSINO_SUPERIOR", "valor" => "", "tipo" => "text", "mask" => "", "tam" => 120, "obg" => true);
		//coloca os valores nos campos caso tenha
		if ($this->data['usuario']["pes_fic"]) {
			if ($this->data['usuario']["pes_fic"]["pfic_escolar"]) {
				$arrayDados = explode('$', $this->data['usuario']["pes_fic"]["pfic_escolar"]);
				if ($arrayDados) {
					foreach ($arrayDados as $a) {
						if ($a) {
							$vv = explode('#', $a);
							$posAt = array_search($this->utilidades->mostrarAcentos($vv[0]), array_column($this->data['campos'], 'nome'));
							if ($posAt > -1) {
								$this->data['campos'][$posAt]["valor"] = $vv[1];
							}
						}
					}
				}
			}
		}
		$this->load->view("pessoas/fic", $this->data);
	}

	function ficha6()
	{
		$this->data['passo'] = 6;
		//lista os campos que vai utilizar
		$this->data['campos'][] = array("nome" => "JÁ_FOI_DETIDO_OU_PRESO?_EM_CASO_POSITIVO,_INDIQUE_O_MOTIVO,_DATA_DO_OCORRIDO_E_Nº_DO_PROCEDIMENTO_POLICIAL_E/OU_PROCESSO", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 320, "obg" => true);
		$this->data['campos'][] = array("nome" => "VOCÊ_JÁ_FIGUROU_EM_INQUÉRITO_POLICIAL,_INQUÉRITO_POLICIAL_MILITAR_OU_COMO_AUTOR_DE_FATO_CONSIGNADO_EM_TCO?_EM_CASO_POSITIVO,_FORNEÇA_DETALHES", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 320, "obg" => true);
		$this->data['campos'][] = array("nome" => "FIGUROU_OU_FIGURA_EM_PROCESSO_JUDICIAL?_EM_CASO_POSITIVO,_INDIQUE_O_MOTIVO,_O_LOCAL,_A_DATA_DO_OCORRIDO_O_Nº_DO_PROCESSO", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 320, "obg" => true);
		$this->data['campos'][] = array("nome" => "ALGUÉM_DE_SUA_FAMÍLIA_JÁ_FOI_DETIDO_OU_PRESO?_EM_CASO_DE_POSITIVO,_IDENTIFIQUE_O_NOME,_GRAU_DE_PARENTESCO,_RG,_CPF,_E_ESPECIFIQUE_POR_QUAL_O_MOTIVO", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 320, "obg" => true);
		$this->data['campos'][] = array("nome" => "ALGUÉM_DE_SUA_FAMÍLIA_FIGUROU_OU_FIGURA_EM_PROCESSO_JUDICIAL,_EM_INQUÉRITO_POLICIAL_OU_COMO_AUTOR_DE_FATO_CONSIGNADO_EM_TCO?_EM_CASO_POSITIVO,_INDIQUE_O_MOTIVO,_O_LOCAL,_A_DATA,_O_TIPO_E_O_Nº_DO_PROCEDIMENTO", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 320, "obg" => true);
		$this->data['campos'][] = array("nome" => "NA_HIPÓTESE_DE_VOCÊ_OCUPAR_OU_TER_OCUPADO_CARGO_PÚBLICO_NAS_ESFERAS_MUNICIPAL,_ESTADUAL,_DISTRITAL_OU_FEDERAL,_FIGUROU_OU_FIGURA_EM_ALGUM_PROCEDIMENTO_ADMINISTRATIVO?_EM_CASO_POSITIVO,_INDIQUE_O_MOTIVO,_O_LOCAL,_A_DATA_DO_OCORRIDO_E_O_Nº_DO_PROCEDIMENTO", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 320, "obg" => true);
		$this->data['campos'][] = array("nome" => "RELACIONE_AS_ENTIDADES_DE_CLASSES_ÀS_QUAIS_É/OU_FOI_FILIADO,_INCLUINDO_OS_CONSELHOS_REGIONAIS_(INDIQUE_NOME,_ENDEREÇOS_E_PERÍODO)", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 320, "obg" => true);
		$this->data['campos'][] = array("nome" => "VOCÊ_JÁ_PROCUROU_ANTERIORMENTE_ALGUM_EMPREGO_PÚBLICO?_EM_CASO_POSITIVO,_MENCIONE_O_ANO,_LOCALIDADE,_CARGO_E_RESULTADO", "valor" => "", "tipo" => "textarea", "mask" => "", "tam" => 320, "obg" => true);
		//coloca os valores nos campos caso tenha
		if ($this->data['usuario']["pes_fic"]) {
			if ($this->data['usuario']["pes_fic"]["pfic_antecedentes"]) {
				$arrayDados = explode('$', $this->data['usuario']["pes_fic"]["pfic_antecedentes"]);
				if ($arrayDados) {
					foreach ($arrayDados as $a) {
						if ($a) {
							$vv = explode('#', $a);
							$posAt = array_search($this->utilidades->mostrarAcentos($vv[0]), array_column($this->data['campos'], 'nome'));
							if ($posAt > -1) {
								$this->data['campos'][$posAt]["valor"] = $vv[1];
							}
						}
					}
				}
			}
		}
		$this->load->view("pessoas/fic", $this->data);
	}

	function ficha7()
	{
		$this->data['passo'] = 7;
		$this->data['campos'] = array();
		//primeiro pega os documentos que o candidato tem que mandar
		$documentos = $this->pessoasdao->getDocumentosFic($this->data['usuario']["con_id"], $this->data['usuario']["pes_id"]);
		if ($documentos) {
			foreach ($documentos as $d) {
				$enviadoDoc = '';
				if ($d["docEnv"]) {
					if ($d["docEnv"]["col_img"]) {
						$enviadoDoc = $this->data['local'] . 'index.php/Candidatos/baixarColeta/' . base64_encode($d["docEnv"]["col_id"]);
					}
				}
				$this->data['campos'][] = array("nome" => $d["cdf_label"], "valor" => $d["cdf_nome"], "tipo" => "file", "mask" => $enviadoDoc, "tam" => 120, "obg" => ($d["cdf_obg"] ? true : false));
			}
		}
		$this->load->view("pessoas/fic", $this->data);
	}

	function ficha8()
	{
		$this->data['passo'] = 8;
		$this->data['token'] = md5(time());
		$this->data['dtt'] = 'Fortaleza, ' . date('d') . ' de ' . strtolower($this->utilidades->tratarMeses(str_pad(date('m'), 2, '0', STR_PAD_LEFT))) . ' de ' . date('Y');
		//carrega a obs caso tenha
		$this->data['pfic_obs'] = '';
		if ($this->data['usuario']["pes_fic"]) {
			$this->data['pfic_obs'] = nl2br($this->data['usuario']["pes_fic"]["pfic_obs"]);
		}
		$this->load->view("pessoas/ficfinal", $this->data);
	}

	function fichaCad()
	{
		date_default_timezone_set('UTC');
		$msg = "Erro ao receber dados!\nReenvie os dados para o cadastro!";
		$passocad = $this->input->post("passocad", TRUE);
		$dadosColeta = '';
		if ($passocad) {
			$pfic_ip = 'ip: ' . $this->input->post("ip", TRUE) . ' - porta: ' . $this->input->post("porta", TRUE) . ' - ' . date('d/m/Y H:i:s') . '(UTC)';
			$pes_foto_ant = $this->data['usuario']["pes_foto"];
			if ($passocad == 1) {
				//faz a coleta do enviado e faz uma strng para guardar no banco
				$pes_nome = '';
				$pes_cpf = '';
				$pes_nasc = '';
				foreach ($_POST as $k => $v) {
					$dadosColeta .= $k . "#" . str_replace('$', '', str_replace('#', '', $this->input->post($k, TRUE))) . '$';
					if ($k == 'NOME_COMPLETO' && !$pes_nome) {
						$pes_nome = str_replace('$', '', str_replace('#', '', $this->input->post($k, TRUE)));
					} else if ($k == 'CPF' && !$pes_cpf) {
						$pes_cpf = str_replace('$', '', str_replace('#', '', $this->input->post($k, TRUE)));
					} else if ($k == 'DATA_DE_NASCIMENTO' && !$pes_nasc) {
						$pes_nasc = str_replace('$', '', str_replace('#', '', $this->input->post($k, TRUE)));
						if ($pes_nasc) {
							$pes_nasc = $this->utilidades->dataAm($pes_nasc);
						}
					}
				}
				//grava no banco a fic caso já tenha só altera
				$pfic_id = 0;
				if ($this->data['usuario']["pes_fic"]) {
					$pfic_id = $this->data['usuario']["pes_fic"]["pfic_id"];
				}
				$msg = 'Erro ao criar fic! Reenve os dados!';
				$veri = $this->pessoasdao->envioFic($this->data['usuario']["pes_id"], $pfic_ip, $this->utilidades->ajustaAcentos($dadosColeta), $this->utilidades->ajustaAcentos($pes_nome), $pes_cpf, $pes_nasc, $pfic_id, $pes_foto_ant);
				if ($veri) {
					$msg = 'Dados cadastrados! Continue o registro!';
				}
			} else if ($passocad == 7) {
				//trata o envio das certidoes
				$msg = "";
				$documentos = $this->pessoasdao->getDocumentosFic($this->data['usuario']["con_id"], $this->data['usuario']["pes_id"]);
				if ($documentos) {
					foreach ($documentos as $d) {
						if (@$_FILES[$d["cdf_nome"]]["type"]) {
							//verifica a extensão do arquivo
							if (preg_match("/pdf/i", $_FILES[$d["cdf_nome"]]["type"])) {
								$col_img_ant = '';
								$col_id = 0;
								if ($d["docEnv"]) {
									if ($d["docEnv"]["col_img"]) {
										$col_img_ant = $d["docEnv"]["col_img"];
										$col_id = $d["docEnv"]["col_id"];
									}
								}
								$ret = $this->pessoasdao->enviaCertidoesFic($this->data['usuario']["pes_id"], $d["cdf_nome"], $d["cdf_id"], $col_img_ant, $col_id, 1);
								if (!$ret) {
									$msg .= $d["cdf_nome"] . " não aceito, somente arquivos de ate 6MB!";
								}
							} else {
								$msg .= $d["cdf_nome"] . " não aceito, somente PDF é aceito!";
							}
						}
					}
				}
				if (!$msg) {
					$msg = 'Dados cadastrados! Continue o registro!';
				}
				//fim do envio das certidões
			} else {
				$alvoColeta = 'pfic_familia';
				switch ($passocad) {
					case 2:
						$alvoColeta = 'pfic_familia';
						break;
					case 3:
						$alvoColeta = 'pfic_enderecos';
						break;
					case 4:
						$alvoColeta = 'pfic_empregos';
						break;
					case 5:
						$alvoColeta = 'pfic_escolar';
						break;
					case 6:
						$alvoColeta = 'pfic_antecedentes';
						break;
					case 8:
						$alvoColeta = 'pfic_obs';
						break;
				}
				//faz a coleta do enviado e faz uma strng para guardar no banco
				foreach ($_POST as $k => $v) {
					$dadosColeta .= $k . "#" . str_replace('$', '', str_replace('#', '', $this->input->post($k, TRUE))) . '$';
				}
				//grava no banco a fic caso já tenha só altera
				$msg = 'Erro ao criar fic! Fic não localizada!';
				if ($this->data['usuario']["pes_fic"]) {
					$pfic_id = $this->data['usuario']["pes_fic"]["pfic_id"];
					if ($passocad == 8) {
						$this->pessoasdao->setCampoFic($alvoColeta, $this->utilidades->ajustaAcentos($this->input->post("pfic_obs", TRUE)), $pfic_id, $this->data['usuario']["pes_id"], $pes_foto_ant, $pfic_ip, $this->input->post("token", TRUE));
						$msg = 'Registro realizado com sucesso!';
					} else {
						$this->pessoasdao->setCampoFic($alvoColeta, $this->utilidades->ajustaAcentos($dadosColeta), $pfic_id, $this->data['usuario']["pes_id"], $pes_foto_ant, $pfic_ip, 0);
						$msg = 'Dados cadastrados! Continue o registro!';
					}
				}
			}
		}
		if ($passocad == 8) {
			if ($msg == "Registro realizado com sucesso!") {
				print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Candidatos/encerra';</script>");
				redirect($this->data["local"] . "index.php/Candidatos/encerra", 'refresh');
			} else {
				print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Candidatos/ficha" . $passocad . "';</script>");
				redirect($this->data["local"] . "index.php/Candidatos/ficha" . $passocad, 'refresh');
			}
		} else {
			if ($msg == "Dados cadastrados! Continue o registro!") {
				print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Candidatos/ficha" . ($passocad + 1) . "';</script>");
				redirect($this->data["local"] . "index.php/Candidatos/ficha" . ($passocad + 1), 'refresh');
			} else {
				print("<script type='text/javascript'>alert('" . $msg . "');window.location = '" . $this->data["local"] . "index.php/Candidatos/ficha" . $passocad . "';</script>");
				redirect($this->data["local"] . "index.php/Candidatos/ficha" . $passocad, 'refresh');
			}
		}
		die;
	}

	function encerra()
	{
		$this->load->view("pessoas/encerra", $this->data);
	}

	function baixarColeta($col_id)
	{
		$this->load->model('pessoasdao');
		$coleta = $this->pessoasdao->getColetaPessoa(base64_decode($col_id));
		if (!$coleta) {
			echo "Coleta não localizada!";
			die;
		}
		set_time_limit(0);
		$aquivoNome = $coleta["col_img"];
		$arquivoLocal = $aquivoNome;
		// Verifica se o arquivo não existe
		if (!file_exists($arquivoLocal)) {
			echo "o arquivo foi removido do servidor!";
			exit;
		}
		switch (strtolower(substr(strrchr(basename($arquivoLocal), "."), 1))) { // verifica a extensão do arquivo para pegar o tipo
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
			case "php": // deixar vazio por seurança
			case "htm": // deixar vazio por seurança
			case "html": // deixar vazio por seurança
		}
		header("Content-Type: " . $tipo); // informa o tipo do arquivo ao navegador
		header("Content-Length: " . filesize($arquivoLocal)); // informa o tamanho do arquivo ao navegador
		header("Content-Disposition: attachment; filename=" . basename($arquivoLocal)); // informa ao navegador que é tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
		readfile($arquivoLocal); // lê o arquivo
		exit; // aborta pós-ações

	}

	function mantemSessao()
	{
		$this->layout = 'ajax';
		$msg = "ok";
		header("Content-Type:text/html; charset=ISO-8859-1");
		echo json_encode($msg);
		die;
	}

	function sair()
	{
		$_SESSION['' . $this->data['sessaoAdm']] = "";
		$_SESSION['pinAdm'] = "";
		redirect(site_url() . "index.php/Welcome/loginFic", 'refresh');
	}
}
