<?php
class utilidades extends CI_Model
{

	function __construct()
	{
		parent::__construct();
	}

	public function corta($frase, $limite)
	{
		//corta a string colocando .. caso seja maior que o limite
		if ($limite > 0 && !empty($frase)) {
			if (strlen($frase) > $limite) {
				return substr($frase, 0, $limite) . "...";
			} else {
				return $frase;
			}
		} else {
			return false;
		}
	}

	public function quebraLinha($frase, $limite)
	{
		//corta a string colocando .. caso seja maior que o limite
		if ($limite > 0 && !empty($frase)) {
			if (strlen($frase) > $limite) {
				//conta espaços em branco
				$ex = explode(" ", $frase);
				$q = 0;
				if (count($ex) > 1) {
					$frase = "";
					foreach ($ex as $e) {
						if (strpos($frase, '<br />')) {
							$q += strlen(substr(strrchr($frase, "<br />"), 1) . $e . " ");
						} else {
							$q += strlen($frase . $e . " ");
						}
						if ($q > $limite) {
							$q = 0;
							$frase .= "<br />" . $e . " ";
						} else {
							$frase .= $e . " ";
						}
					}
				}
				return $frase;
			} else {
				return $frase;
			}
		} else {
			return false;
		}
	}

	public function dataBr($d, $t = 0)
	{
		//ajusta a data onde d=data c=campo e t =tempo
		$str = substr($d, 8, 2) . "/" . substr($d, 5, 2) . "/" . substr($d, 0, 4);
		if ($t == 1) {
			$str .= " " . substr($d, 10, 9);
		}
		return $str;
	}

	public function dataAm($d, $t = 0)
	{
		//ajusta a data onde d=data c=campo e t =tempo
		$str = substr($d, 6, 4) . "-" . substr($d, 3, 2) . "-" . substr($d, 0, 2);
		if ($t == 1) {
			$str .= " " . substr($d, 10, 8);
		}
		return $str;
	}

	function DataHoraBr($dataHoraAme)
	{
		// A função strtotime() converte a string de data e hora para um timestamp.
		$timestamp = strtotime($dataHoraAme);

		// A função date() formata o timestamp para o formato desejado (Brasileiro).
		$dataHoraBr = date('d/m/Y H:i', $timestamp);

		return $dataHoraBr;
	}

	public function calculaIdade($nasc)
	{
		// Separa em dia, mês e ano
		list($dia, $mes, $ano) = explode('/', $nasc);
		// Descobre que dia é hoje e retorna a unix timestamp
		$hoje = mktime(0, 0, 0, date('m'), date('d'), date('Y'));
		// Descobre a unix timestamp da data de nascimento do fulano
		$nascimento = mktime(0, 0, 0, $mes, $dia, $ano);
		// Depois apenas fazemos o cálculo já citado :)
		$idade = floor((((($hoje - $nascimento) / 60) / 60) / 24) / 365.25);
		return $idade;
	}

	public function calculaDiferenca($inicio, $fim, $tipo)
	{
		$dif = strtotime($fim) - strtotime($inicio);
		if ($tipo == "ano") {
			$dif = (int)floor($dif / (60 * 60 * 24 * 365.25));
		} else {
			//dias
			$dif = (int)floor($dif / (60 * 60 * 24));
		}
		return $dif;
	}

	public function verificaEmail($ender)
	{
		$Syntaxe = '#^[\w.-]+@[\w.-]+\.[a-zA-Z]{2,6}$#';
		if (preg_match($Syntaxe, $ender))
			return true;
		else
			return false;
	}

	public function tratarMeses($mesAt)
	{
		$mes = array('01' => 'JANEIRO', '02' => 'FEVEREIRO', '03' => 'MARÇO', '04' => 'ABRIL', '05' => 'MAIO', '06' => 'JUNHO', '07' => 'JULHO', '08' => 'AGOSTO', '09' => 'SETEMBRO', '10' => 'OUTUBRO', '11' => 'NOVEMBRO', '12' => 'DEZEMBRO');
		return $mes[$mesAt];
	}

	public function alfabeto($pos)
	{
		$alfa = array("a", "b", "c", "d", "e", "f", "g", "h", "i", "j", "k", "l", "m", "n", "o", "p", "q", "r", "s", "t", "u", "v", "w", "x", "y", "z");
		return $alfa[$pos];
	}

	public function ajustaAcentos($str, $sta = TRUE)
	{
		return utf8_encode($str);
	}

	public function mostrarAcentos($str)
	{
		return utf8_decode($str);
	}

	public function getNivel($tip)
	{
		$retorno = "Gerente";
		switch ($tip) {
			case 1:
				$retorno = "Administrador";
				break;
			case 2:
				$retorno = "Agente";
				break;
			default:
				$retorno = "Agente de campo";
				break;
		}
		return $retorno;
	}

	public function getNiveis()
	{
		return array("Administrador", "Agente", "Agente de campo");
	}

	public function getRelaFinal($tip)
	{
		$retorno = "PENDENTE";
		switch ($tip) {
			case 1:
				$retorno = "ANALISANDO";
				break;
			case 2:
				$retorno = "NOTIFICADO";
				break;
			case 3:
				$retorno = "INDICADO";
				break;
			case 4:
				$retorno = "CONTRAINDICADO";
				break;
			case 5:
				$retorno = "DESLIGADO";
				break;
		}
		return $retorno;
	}

	public function getRelaFinais()
	{
		return array("PENDENTE", "ANALISANDO", "NOTIFICADO", "INDICADO", "CONTRAINDICADO", "DESLIGADO");
	}

	public function getSituacao($tip)
	{
		$retorno = "Aberta";
		switch ($tip) {
			case 1:
				$retorno = "Realizada";
				break;
			case 2:
				$retorno = "<span style='color:red'>Cancelada</span>";
				break;
		}
		return $retorno;
	}

	public function getSituacoes()
	{
		return array("Aberta", "Realizada", "Cancelada");
	}

	public function formataMoeda($val, $tipo = 1)
	{
		switch ($tipo) {
			case 0:
				$form = number_format($val, 2, '.', '');
				break;
			case 1:
				$form = number_format($val, 2, ',', '.');
				break;
			case 2:
				$form = number_format($val, 3, '.', '');
				break;
			case 3:
				$form = number_format($val, 3, ',', '.');
				break;
		}
		return $form;
	}

	public function adicionaDias($dt, $quant)
	{
		//mesma data todo mÊs
		if ($quant == -1) {
			$numero_dias = array(
				'01' => 31,
				'02' => 28,
				'03' => 31,
				'04' => 30,
				'05' => 31,
				'06' => 30,
				'07' => 31,
				'08' => 31,
				'09' => 30,
				'10' => 31,
				'11' => 30,
				'12' => 31
			);
			//pega os dados
			$dia = substr($dt, 8, 2);
			$mes = substr($dt, 5, 2);
			$ano = substr($dt, 0, 4);
			//adiciona o mes seguinte
			$mes += 1;
			//se maior que dezembro vai para janeiro do ano seguinte
			if ($mes > 12) {
				$mes = 1;
				$ano += 1;
			}
			$ultimodiaMesAtual = $numero_dias[STR_PAD($mes, 2, "0", STR_PAD_LEFT)];
			//verifica se o dia é maior que o dia do mês 
			if ($dia > $ultimodiaMesAtual) {
				$dia = $ultimodiaMesAtual;
			}
			$dt = $ano . "-" . STR_PAD($mes, 2, "0", STR_PAD_LEFT) . "-" . STR_PAD($dia, 2, "0", STR_PAD_LEFT);
		} else {
			$dt = date('Y-m-d', strtotime($dt . ' + ' . $quant . ' days'));
		}
		return $dt;
	}

	function getDiasMes($mes, $ano)
	{
		$numero_dias = array(
			'01' => 31,
			'02' => 28,
			'03' => 31,
			'04' => 30,
			'05' => 31,
			'06' => 30,
			'07' => 31,
			'08' => 31,
			'09' => 30,
			'10' => 31,
			'11' => 30,
			'12' => 31
		);
		if ((($ano % 4) == 0 and ($ano % 100) != 0) or ($ano % 400) == 0) {
			$numero_dias['02'] = 29;	// altera o numero de dias de fevereiro se o ano for bissexto
		}

		return $numero_dias[$mes];
	}

	function getTipoLocal($tipo)
	{
		$ret = "";
		switch ($tipo) {
			case 1:
				$ret = "Residencial";
				break;
			case 2:
				$ret = "Trabalho";
				break;
			case 3:
				$ret = "Estudos";
				break;
		}
		return $ret;
	}

	public function getLocais()
	{
		return array("Residencial", "Trabalho", "Estudos");
	}

	function limpaStrCpf($str)
	{
		//$ret = array("(",")",".",",","-");
		//$subs = array("","","","","");
		//$str = str_replace($ret,$subs,$str);
		$str = preg_replace("/[^0-9]/", "", $str);
		if (strlen($str) < 11) {
			$preenc = 11 - strlen($str);
			for ($i = 0; $i < $preenc; $i++) {
				$str = "0" . $str;
			}
		}
		//coloca a máscara
		$str = substr($str, 0, 3) . "." . substr($str, 3, 3) . "." . substr($str, 6, 3) . "-" . substr($str, 9, 2);

		return $str;
	}

	public function mostraPagina($posicao, $totalPorPagina)
	{
		$pagina = 0;
		if ($posicao > $totalPorPagina) {
			if (($posicao % $totalPorPagina) == 0) {
				$pagina = floor($posicao / $totalPorPagina) - 1;
			} else {
				$pagina = floor($posicao / $totalPorPagina);
			}
		}
		return $pagina;
	}

	public function getSubNivel($tip)
	{
		$retorno = "CEINT";
		switch ($tip) {
			case 1:
				$retorno = "CECINT";
				break;
			case 2:
				$retorno = "GUARDIAO";
				break;
			case 3:
				$retorno = "CELOP";
				break;
			case 4:
				$retorno = "ASINT";
				break;
			case 5:
				$retorno = "DIP";
				break;
			case 6:
				$retorno = "BOMBEIROS";
				break;
		}
		return $retorno;
	}

	public function getSubNiveis()
	{
		return array("CEINT", "CECINT", "GUARDIAO", "CELOP", "ASINT", "DIP", "BOMBEIROS");
	}

	public function getSubNiveisId()
	{
		return array("0", "1", "2", "3", "4", "5", "6");
	}

	public function removeAcentos($string)
	{
		return preg_replace("/[^a-zA-Z0-9 ]/", " ", preg_replace(array("/(á|à|ã|â|ä)/", "/(Á|À|Ã|Â|Ä)/", "/(é|è|ê|ë)/", "/(É|È|Ê|Ë)/", "/(í|ì|î|ï)/", "/(Í|Ì|Î|Ï)/", "/(ó|ò|õ|ô|ö)/", "/(Ó|Ò|Õ|Ô|Ö)/", "/(ú|ù|û|ü)/", "/(Ú|Ù|Û|Ü)/", "/(ñ)/", "/(Ñ)/", "/(ç)/", "/(Ç)/"), explode(" ", "a A e E i I o O u U n N c C"), $string));
	}

	public function verificaApoio($usu_subnivel)
	{
		$ret = -1;
		switch ($usu_subnivel) {
			case 4:
				$ret = 1;
				break;
			default:
				$ret = -1;
		}
		return $ret;
	}

	public function criaCamposForm($nome, $valor, $tipo, $mask, $tam, $obg)
	{
		$camp_id = preg_replace("/[^0-9A-z]*/i", "", $nome);
		$ret = '<div class="control-group" id="camp' . $camp_id . '"><label class="control-label" for="' . $nome . '" style="width:200px;margin-right:5px">' . str_replace("_", " ", $nome) . ($obg ? '<span style="color:red">(*)</span>' : '') . '</label>';
		$req = '';
		$class = '';
		if ($obg) {
			$req .= 'required';
			$class .= 'obgc';
		}
		switch ($tipo) {
			case 'select':
				$ret .= '<div class="controls" >';
				$ret .= '<select id="' . $camp_id . '" class="' . $class . '" data-rel="chosen" name="' . $nome . '" ' . $req . '>';
				if ($tam) {
					foreach ($tam as $v) {
						$selected = '';
						if ($valor == $v) {
							$selected = 'selected="selected"';
						}
						$ret .= '<option value="' . $v . '" ' . $selected . '>' . $v . '</option>';
					}
				}
				$ret .= '</select>';
				$ret .= '</div>';
				break;
			case 'number':
				$ret .= '<div class="controls">';
				$ret .= '<input class="input-xlarge focused ' . $mask . ' ' . $class . '" style="text-align: center;" id="' . $camp_id . '" type="number" value="' . $valor . '" name="' . $nome . '" min="0" max="' . $tam . '" ' . $req . ' autocomplete="off"/>';
				$ret .= '<span class="help-inline" id="msg' . $camp_id . '"></span>';
				$ret .= '</div>';
				break;
			case 'textarea':
				$ret .= '<div class="controls">';
				$ret .= '<textarea id="' . $camp_id . '" rows="3" name="' . $nome . '" class="' . $class . '" style="width:350px;height:120px" maxlength="' . $tam . '" ' . $req . '>' . $valor . '</textarea>';
				$ret .= '<span class="help-inline" id="msg' . $camp_id . '"></span>';
				$ret .= '</div>';
				break;
			case 'file':
				$camp_id = preg_replace("/[^0-9A-z]*/i", "", $valor);
				//se ja tiver mandado desconsidera a obrigatoriedade
				if ($mask) {
					$class = "";
					$obg = false;
				}
				$ret = '<div class="control-group" id="camp' . $camp_id . '"><label class="control-label" for="' . $nome . '" style="width:300px;margin-right:5px">' . $this->mostrarAcentos(str_replace("_", " ", $nome)) . ($obg ? '<span style="color:red">(*)</span>' : '') . '</label>';
				$ret .= '<div class="controls">';
				$ret .= '<input class="input-file uniform_on ' . $class . '" id="' . $valor . '" name="' . $valor . '" type="file" />';
				if ($mask) {
					$ret .= ' <a style="color:blue;font-size:12px;cursor:pointer" href="' . $mask . '">BAIXAR ARQUIVO ENVIADO</a>';
				}
				$ret .= '<span class="help-inline" id="msg' . $camp_id . '"></span> <span style="color:red;font-size:12px">*Somente PDF serão permitidos</span>';
				$ret .= '</div>';
				break;
			default:
				$ret .= '<div class="controls">';
				$ret .= '<input class="input-xlarge focused ' . $mask . ' ' . $class . '" id="' . $camp_id . '" type="text" value="' . $valor . '" name="' . $nome . '" maxlength="' . $tam . '" ' . $req . ' autocomplete="off"/>';
				$ret .= '<span class="help-inline" id="msg' . $camp_id . '"></span>';
				$ret .= '</div>';
		}
		$ret .= '</div>';
		return $ret;
	}
	
	public function trataParaBuscaSip($busca) {				
 		$ret = array(utf8_encode(mb_strtoupper($this->mostrarAcentos($busca))));
		$busca = $this->removeAcentosParaBusca(mb_strtoupper($this->mostrarAcentos($busca)));
		$ret[] = $busca;
		//colocando acentos
		$ret = $this->colocaAcentosBusca($busca,$ret);
		return $ret;
	}
	
	public function trataParaBuscaSip2($busca) {				
 		$ret = array(utf8_encode(mb_strtoupper($this->mostrarAcentos($busca))));
		$busca = str_replace("'","",$busca);
		$busca = $this->removeAcentosParaBusca(mb_strtoupper($this->mostrarAcentos($busca)));
		$ret[] = $busca;
		//colocando acentos
		$ret = $this->colocaAcentosBusca2($busca,$ret);
		return $ret;
	}
	
	public function removeAcentosParaBusca($string) {				
 		return preg_replace(array("/(á|à|ã|â|ä)/","/(Á|À|Ã|Â|Ä)/","/(é|è|ê|ë)/","/(É|È|Ê|Ë)/","/(í|ì|î|ï)/","/(Í|Ì|Î|Ï)/","/(ó|ò|õ|ô|ö)/","/(Ó|Ò|Õ|Ô|Ö)/","/(ú|ù|û|ü)/","/(Ú|Ù|Û|Ü)/","/(ñ)/","/(Ñ)/","/(ç)/","/(Ç)/","/º/","/°/","/ª/"),explode(" ","a A e E i I o O u U n N c C .  "),$string);
 	}
	
	public function colocaAcentosBusca($str,$orig) {				
 		//identifica as vogais e que permitem acentos
		$permiteAcentos = array('A','E','I','O','U','C');
		$palavras = explode(" ",$str);		
		for($x=0;$x<count($palavras);$x++){
			$nwP = $palavras;
			//nao faz nas preposicoes
			if(strlen($nwP[$x])>3){
				for($i=0;$i<strlen($nwP[$x]);$i++){
					if($nwP[$x][$i]=='A'){
						$nwP[$x][$i] = 'Á';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'A';
						
						$nwP[$x][$i] = 'Ã';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'A';
					}else if($nwP[$x][$i]=='E'){
						$nwP[$x][$i] = 'É';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'E';
						
						$nwP[$x][$i] = 'Ê';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'E';
					}else if($nwP[$x][$i]=='I'){
						$nwP[$x][$i] = 'Í';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'I';
					}else if($nwP[$x][$i]=='O'){
						$nwP[$x][$i] = 'Ó';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'O';
						
						$nwP[$x][$i] = 'Õ';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'O';
						
						$nwP[$x][$i] = 'Ô';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'O';
					}else if($nwP[$x][$i]=='U'){
						$nwP[$x][$i] = 'Ú';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'U';
					}else if($nwP[$x][$i]=='C'){
						$nwP[$x][$i] = 'Ç';
						$orig[] = utf8_encode(implode(" ",$nwP));
						//volta ao original
						$nwP[$x][$i] = 'C';
					}
				}
			}
		}
		return $orig;
 	}
	
	public function colocaAcentosBusca2($str,$orig) {				
 		//identifica as vogais e que permitem acentos
		$permiteAcentos = array('A','E','I','O','U','C');
		for($i=0;$i<strlen($str);$i++){
			$nwP = $str;
			if($str[$i]=='A'){
				$nwP[$i] = 'Á';
				$orig[] = utf8_encode($nwP);
				$nwP[$i] = 'Ã';
				$orig[] = utf8_encode($nwP);
			}else if($str[$i]=='E'){
				$nwP[$i] = 'É';
				$orig[] = utf8_encode($nwP);
				$nwP[$i] = 'Ê';
				$orig[] = utf8_encode($nwP);
			}else if($str[$i]=='I'){
				$nwP[$i] = 'Í';
				$orig[] = utf8_encode($nwP);
			}else if($str[$i]=='O'){
				$nwP[$i] = 'Ó';
				$orig[] = utf8_encode($nwP);
				$nwP[$i] = 'Õ';
				$orig[] = utf8_encode($nwP);
				$nwP[$i] = 'Ô';
				$orig[] = utf8_encode($nwP);
			}else if($str[$i]=='U'){
				$nwP[$i] = 'Ú';
				$orig[] = utf8_encode($nwP);
			}else if($str[$i]=='C'){
				$nwP[$i] = 'Ç';
				$orig[] = utf8_encode($nwP);
			}
		}
		return $orig;
 	}
	
	public function traduzLeiAntecedente($lei,$art,$paragrafo,$inciso,$pac_alinea,$complemento){
		$ret = '';
		$lei = trim($lei);
		$art = trim($art);
		$paragrafo = trim($paragrafo);
		$inciso = trim($inciso);
		$pac_alinea = trim($pac_alinea);
		$complemento = trim($complemento);
		//echo '->'.$lei.'-'.$art.'-'.$paragrafo.'-'.$inciso.'-'.$complemento.'<-';
		$codigos = [
			// Codigo Penal (Decreto-Lei n? 2.848/1940)
			'2848' => [
				'14' => 'Crime Consumado',
				'33' => 'Superveniencia de Doenca Mental',
				'71' => 'Crime continuado',
				'121' => 'Homicidio',
				'129' => 'Lesao Corporal',
				'129_3' => 'Lesao Corporal seguida de morte',
				'138' => 'Calunia',
				'139' => 'Difamacao',
				'140' => 'Injuria',
				'146' => 'Constrangimento Ilegal',
				'147' => 'Ameaca',
				'150' => 'Invasao de Domicilio',
				'155' => 'Furto',
				'157' => 'Roubo',
				'157_3' => 'Latrocinio', // Roubo com resultado morte
				'158' => 'Extorsao',
				'159' => 'Extorsao Mediante Sequestro',
				'163' => 'Crime de Dano',
				'168' => 'Apropriacao Indebita',
				'171' => 'Estelionato',
				'180' => 'Receptacao',
				'202' => 'Invasao de Estabelecimento',
				'213' => 'Estupro',
				'215' => 'Violacao sexual mediante fraude',
				'217-A' => 'Estupro de Vulneravel',
				'217_A' => 'Estupro de Vulneravel',
				'218-B' => 'Favorecimento da Prostituicao',
				'218_B' => 'Favorecimento da Prostituicao',
				'218' => 'Corrupcao de menores',
				'227' => 'Mediacao para servir a lascivia de outrem',
				'228' => 'Favorecimento da prostituicao ou de outra forma de exploracao sexual de vulneravel',
				'229' => 'Casa de prostituicao',
				'250' => 'Causar Incendio',
				'287' => 'Apologia ao Crime',
				'293' => 'Falsificacao de Documento Publico',
				'297' => 'Falsificacao de Documento Particular',
				'298' => 'Falsificacao Ideologica',
				'288' => 'Associacao Criminosa',
				'304' => 'Uso Documento Falso',
				'306' => ' Falsificacao de Marcas e Sinais Usados Pelo Poder Publico',
				'307' => 'Falsa Identidade',
				'311' => 'Adulterar Sinal Identificador de Veiculo',
				'312' => 'Peculato',
				'317' => 'Corrupcao Passiva',
				'327' => 'Corrupcao Ativa',
				'329' => 'Resistencia',
				'330' => 'Desobediencia',
				'331' => 'Desacato',
				'333' => 'Resistencia',
				'344' => 'Coacao curso de processo',
				'349' => 'Favorecimento Real',
				'349_A' => 'Ingresso de Aparelho em Presidio',
				'354' => 'Motim de Preso',
			],
			// Outras leis
			'11343' => [
				'28' => 'Porte de Drogas para Consumo',
				'33' => 'Trafico de Drogas',
				'35' => 'Associacao para o Trafico'
			], // Lei de Drogas
			'6368' => ['12' => 'Trafico de Drogas'], // Antiga Lei de Drogas
			'11340' => 'Lei Maria da Penha',
			'13104' => 'Feminicidio', // Na verdade, e uma alteracao do art. 121
			'12850' => 'Organizacao Criminosa',
			'8137' => 'Crimes contra a Ordem Tributaria',
			'13718' => 'Crimes contra a Dignidade Sexual',
			'14245' => 'Crimes sexuais',
			'15035' => 'Crimes sexuais',
			'10741' => 'Crime contra Idoso',
			'528' => 'Acao Civil', // Presumo que seja uma referencia a algo civel
			'12015' => 'Estupro de Vulneravel',
			'10826' => 'Posse e Porte Ilegal de Arma', // Estatuto do Desarmamento
			'8069' => [
				'244_B' => 'Corrupcao de Menor',
			],
			'9503'  => 'Codigo de Transito',
			'2252' => 'Corrupcao de Menores',
			'3688' => 'Contravencao Penal',
			'3688' => [
				'19' => 'Porte de Arma Branca',
				'42' => 'perturbar o trabalho ou o sossego alheio',
			],
			'9437' => [
				'10' => 'Porte Ilegal de Arma',
			],
		];		
		// Constroi a chave para o array. Por exemplo: '157_3'
		$chaveArtigo = $art;
		if (!empty($paragrafo)) {
			$chaveArtigo .= '_' . $paragrafo;
		}
		if (!empty($inciso)) {
			$chaveArtigo .= '_' . $inciso;
		}
		if (!empty($pac_alinea)) {
			$chaveArtigo .= '_' . $pac_alinea;
		}
		if (!empty($complemento)) {
			$chaveArtigo .= '_' . $complemento;
		}		
		//echo "->".$chaveArtigo."<-";
		// Busca a traducao no array
		if(isset($codigos[$lei])) {
			if(is_array($codigos[$lei])) {
				// Se a lei tem artigos especificos (ex: 2848)
				if(isset($codigos[$lei][$chaveArtigo])) {
					$ret = $codigos[$lei][$chaveArtigo];
				}else if(isset($codigos[$lei][$art])) {
					$ret = $codigos[$lei][$art];
				}
			}else {
				// Se a lei tem uma traducao generica (ex: 11340)
				$ret = $codigos[$lei];
			}
		}
		return $ret;
	}
	
	public function getTipoProcSip($tip){
		$retorno = "SEM";
		switch($tip){			
			case 1:
				$retorno = "BO";
				break;
			case 2:
				$retorno = "IP";
				break;
			case 3:
				$retorno = "TCO";
				break;
			case 4:
				$retorno = "ATO";
				break;
			case 5:
				$retorno = "COMUNIC. DESAP./ENCONT";
				break;
			case 6:
				$retorno = "REL. DE CRIME";
				break;
		}
		return $retorno;
	}
}
