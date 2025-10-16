<?php 
class sipdao extends CI_Model{

	function __construct() { 
		parent::__construct();
	}
	
	function getEnderecos($nomes,$mae,$limite){
		//trata o nome
		$vars = array();
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "SELECT PES.PESSOA,PES.NOME,PES.MAE,PES.CPF,PES.DATA_MORTE,ENDE.TIPO_LOGRADOURO,ENDE.LOGRADOURO,ENDE.NUMERO,ENDE.COMPLEMENTO,ENDE.PONTO_REFERENCIA,BAI.NOME AS BAIRRO,
				MUN.NOME AS MUNICIPIO, UF.NOME AS UF, PAI.NOME AS PAIS, ENDE.DATA, PES.DATA_NASCIMENTO
				FROM SIP.VW_IDSEG_PESSOAS_FISICAS PES 
				LEFT JOIN SIP.VW_IDSEG_ENDERECOS ENDE ON PES.PESSOA = ENDE.PESSOA
				LEFT JOIN SIP.VW_IDSEG_BAIRROS BAI ON ENDE.BAIRRO = BAI.CODIGO
				LEFT JOIN SIP.VW_IDSEG_MUNICIPIOS MUN ON ENDE.MUNICIPIO = MUN.CODIGO
				LEFT JOIN SIP.VW_IDSEG_UFS UF ON ENDE.UF = UF.CODIGO
				LEFT JOIN SIP.VW_IDSEG_PAISES PAI ON ENDE.PAIS = PAI.CODIGO
				WHERE (@";
		//inclui a pesquisa pelos nomes
		foreach($nomes as $n){
			$sql.=" OR PES.NOME LIKE '{$n}' ";
			$vars[] = $n;
		}
		$sql.=") AND (@";
		//inclui a pesquisa pelos nomes
		foreach($mae as $m){
			$sql.=" OR PES.MAE LIKE '{$m}' ";
			$vars[] = $m;
		}
		$sql.=") AND ROWNUM <= {$limite}";
		//retira o or a mais
		$sql = str_replace("@ OR ","",$sql);
		//echo $sql.'<br /><br />';
		$cli="";
		$res = $sipConnect->query($sql);
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getProcedimentosPorDia($ini,$fim){
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "SELECT proc.*,delp.nome delegacia from SIP.vw_idseg_procedimentos proc 
				inner join SIP.vw_idseg_delegacias delp on proc.delegacia_procedimento = delp.codigo
				where proc.data_ocorrencia >= ? and proc.data_ocorrencia < ? and ROWNUM <= 5000";
		$res = $sipConnect->query($sql,array($ini,$fim));
		$cli="";
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getPrisoesPorDia($ini,$fim){
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select pri.data_prisao,pri.situacao_preso,tp.nome tipo_prisao
				,proc.tipo_procedimento,proc.chave_delegacia_procedimento,proc.chave_seq_procedimento,proc.chave_ano_procedimento
				,proc.tipo_instauracao,natu.nome natureza_fato,proc.violencia_domestica,proc.numero_procedimento
				,pes.pessoa,pes.nome,pes.mae,pes.pai,pes.cpf,to_char(pes.data_nascimento, 'yyyy-mm-dd') data_nascimento,pes.profissao,pes.sexo 
				,proc.tipo_logradouro,proc.nome_logradouro,proc.numero_logradouro,proc.complemento_logradouro,proc.ponto_referencia
				,loc.nome tipo_local,bai.nome bairro,mun.nome municipio,uf.nome uf
				,proc.lei,proc.artigo,proc.complemento,proc.paragrafo,proc.inciso,proc.alinea,proc.crime,proc.consumado
				,del.nome nome_delegacia,TO_CHAR(pri.data_prisao,'HH24:MI:SS') AS hora_prisao
				,proc.delegacia_procedimento,proc.ano_procedimento		
				from SIP.vw_idseg_prisoes pri
				inner join SIP.vw_idseg_procedimentos proc on pri.chave_delegacia_procedimento = proc.chave_delegacia_procedimento 
				and pri.chave_ano_procedimento = proc.chave_ano_procedimento 
				and pri.chave_seq_procedimento = proc.chave_seq_procedimento
				left join SIP.vw_idseg_naturezas natu on proc.natureza_fato = natu.codigo
				left join SIP.vw_idseg_pessoas_fisicas pes on pri.pessoa = pes.pessoa
				left join SIP.vw_idseg_tipos_prisoes tp on pri.tipo_prisao = tp.codigo
				left join SIP.vw_idseg_tipos_locais loc on proc.tipo_local = loc.codigo
				left join SIP.vw_idseg_bairros bai on proc.bairro = bai.codigo
				left join SIP.vw_idseg_municipios mun on proc.municipio = mun.codigo
				left join SIP.vw_idseg_ufs uf on proc.uf = uf.codigo
				left join SIP.vw_idseg_delegacias del on proc.delegacia_procedimento = del.codigo
				where pri.data_prisao >= ? and pri.data_prisao < ?
				and ROWNUM <= 5000";
		$res = $sipConnect->query($sql,array($ini,$fim));
		$cli=array();
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getCondutoresProc($ch_del,$ch_proc,$ch_ano){
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select pes.pessoa,pes.nome,pes.mae,pes.pai,pes.cpf,to_char(pes.data_nascimento, 'yyyy-mm-dd') data_nascimento,pes.profissao,pes.sexo from SIP.vw_idseg_pessoas_fisicas pes
				inner join SIP.vw_idseg_condutores cond on pes.pessoa = cond.pessoa
				where cond.chave_delegacia_procedimento = ? and cond.chave_seq_procedimento = ?
				and cond.chave_ano_procedimento = ?
				and ROWNUM <= 5000";
		$res = $sipConnect->query($sql,array($ch_del,$ch_proc,$ch_ano));
		$cli="";
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getTestemunhasProc($ch_del,$ch_proc,$ch_ano,$tipo=0){
		$vars = array($ch_del,$ch_proc,$ch_ano);
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select pes.pessoa,pes.nome,pes.mae,pes.pai,pes.cpf,to_char(pes.data_nascimento, 'yyyy-mm-dd') data_nascimento,pes.profissao,pes.sexo 
				,tes.tipo_testemunha
				from SIP.vw_idseg_pessoas_fisicas pes
				inner join SIP.vw_idseg_testemunhas tes on pes.pessoa = tes.pessoa
				where tes.chave_delegacia_procedimento = ? and tes.chave_seq_procedimento = ?
				and tes.chave_ano_procedimento = ?";
		if($tipo>0){
			$sql.=" and tes.tipo_testemunha = ? ";
			$vars[] = $tipo;
		}
		$sql.=" and ROWNUM <= 5000";
		$res = $sipConnect->query($sql,$vars);
		$cli="";
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getMateriaisProc($ch_del,$ch_proc,$ch_ano){
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select map.grupo,map.complemento,map.tipo,map.quantidade,map.valor,mat.nome nome_material 
		,gmat.nome grupo_material
		from SIP.vw_idseg_materiais_apreendidos map
		inner join vw_idseg_materiais mat on map.material = mat.codigo
		inner join vw_idseg_grupos_materiais gmat on map.grupo = gmat.codigo
		where map.chave_delegacia_procedimento = ? and map.chave_seq_procedimento = ?
		and map.chave_ano_procedimento = ?
		and ROWNUM <= 5000";
		$res = $sipConnect->query($sql,array($ch_del,$ch_proc,$ch_ano));
		$cli="";
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getInfratoresPorDiaTCOATO($ini,$fim){
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select infr.pessoa,proc.data_ocorrencia data_prisao,'TCO' as TIPO_PRISAO,proc.tipo_procedimento,proc.chave_delegacia_procedimento,proc.chave_seq_procedimento,proc.chave_ano_procedimento
		,proc.tipo_instauracao,natu.nome natureza_fato,proc.violencia_domestica,proc.numero_procedimento
		,pes.nome,pes.mae,pes.pai,pes.cpf,to_char(pes.data_nascimento, 'yyyy-mm-dd') data_nascimento,pes.profissao,pes.sexo 
		,proc.tipo_logradouro,proc.nome_logradouro,proc.numero_logradouro,proc.complemento_logradouro,proc.ponto_referencia
		,loc.nome tipo_local,bai.nome bairro,mun.nome municipio,uf.nome uf
		,proc.lei,proc.artigo,proc.complemento,proc.paragrafo,proc.inciso,proc.alinea,proc.crime,proc.consumado
		,del.nome nome_delegacia,TO_CHAR(proc.data_ocorrencia,'HH24:MI:SS') AS hora_prisao 
		,proc.delegacia_procedimento,proc.ano_procedimento
		from SIP.vw_idseg_infratores infr
		inner join SIP.vw_idseg_procedimentos proc on infr.chave_delegacia_procedimento = proc.chave_delegacia_procedimento 
		and infr.chave_ano_procedimento = proc.chave_ano_procedimento 
		and infr.chave_seq_procedimento = proc.chave_seq_procedimento
		left join SIP.vw_idseg_naturezas natu on proc.natureza_fato = natu.codigo
		left join SIP.vw_idseg_pessoas_fisicas pes on infr.pessoa = pes.pessoa
		left join SIP.vw_idseg_tipos_locais loc on proc.tipo_local = loc.codigo
		left join SIP.vw_idseg_bairros bai on proc.bairro = bai.codigo
		left join SIP.vw_idseg_municipios mun on proc.municipio = mun.codigo
		left join SIP.vw_idseg_ufs uf on proc.uf = uf.codigo
		left join SIP.vw_idseg_delegacias del on proc.delegacia_procedimento = del.codigo
		where proc.data_ocorrencia >= ? and proc.data_ocorrencia < ? 
		and (proc.tipo_procedimento = 3 or proc.tipo_procedimento = 4)
		and ROWNUM <= 5000";
		$res = $sipConnect->query($sql,array($ini,$fim));
		$cli=array();
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getInfratoresMenoresPorDia($ini,$fim){
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select infr.pessoa,proc.data_ocorrencia data_prisao,'MENOR' as TIPO_PRISAO,proc.tipo_procedimento,proc.chave_delegacia_procedimento,proc.chave_seq_procedimento,proc.chave_ano_procedimento
		,proc.tipo_instauracao,natu.nome natureza_fato,proc.violencia_domestica,proc.numero_procedimento
		,pes.nome,pes.mae,pes.pai,pes.cpf,to_char(pes.data_nascimento, 'yyyy-mm-dd') data_nascimento,pes.profissao,pes.sexo 
		,proc.tipo_logradouro,proc.nome_logradouro,proc.numero_logradouro,proc.complemento_logradouro,proc.ponto_referencia
		,loc.nome tipo_local,bai.nome bairro,mun.nome municipio,uf.nome uf
		,proc.lei,proc.artigo,proc.complemento,proc.paragrafo,proc.inciso,proc.alinea,proc.crime,proc.consumado
		,del.nome nome_delegacia,TO_CHAR(proc.data_ocorrencia,'HH24:MI:SS') AS hora_prisao 
		,proc.delegacia_procedimento,proc.ano_procedimento
		from SIP.vw_idseg_infratores_menores infr
		inner join SIP.vw_idseg_procedimentos proc on infr.chave_delegacia_procedimento = proc.chave_delegacia_procedimento 
		and infr.chave_ano_procedimento = proc.chave_ano_procedimento 
		and infr.chave_seq_procedimento = proc.chave_seq_procedimento
		left join SIP.vw_idseg_naturezas natu on proc.natureza_fato = natu.codigo
		left join SIP.vw_idseg_pessoas_fisicas pes on infr.pessoa = pes.pessoa
		left join SIP.vw_idseg_tipos_locais loc on proc.tipo_local = loc.codigo
		left join SIP.vw_idseg_bairros bai on proc.bairro = bai.codigo
		left join SIP.vw_idseg_municipios mun on proc.municipio = mun.codigo
		left join SIP.vw_idseg_ufs uf on proc.uf = uf.codigo
		left join SIP.vw_idseg_delegacias del on proc.delegacia_procedimento = del.codigo
		where proc.data_ocorrencia >= ? and proc.data_ocorrencia < ? 
		and ROWNUM <= 5000";
		$res = $sipConnect->query($sql,array($ini,$fim));
		$cli=array();
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getVitimasProc($ch_del,$ch_proc,$ch_ano){
		$vars = array($ch_del,$ch_proc,$ch_ano);
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select pes.pessoa,pes.nome,pes.mae,pes.pai,pes.cpf,to_char(pes.data_nascimento, 'yyyy-mm-dd') data_nascimento,pes.profissao,pes.sexo
				from SIP.vw_idseg_pessoas_fisicas pes
				inner join SIP.vw_idseg_vitimas vit on pes.pessoa = vit.pessoa
				where vit.chave_delegacia_procedimento = ? and vit.chave_seq_procedimento = ?
				and vit.chave_ano_procedimento = ? and ROWNUM <= 5000";
		$res = $sipConnect->query($sql,$vars);
		$cli="";
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getAntecedentes($nome,$mae,$data_nasc){
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select infra.pessoa,infra.chave_delegacia_procedimento,proc.chave_seq_procedimento,proc.numero_procedimento,infra.chave_ano_procedimento
			,proc.tipo_procedimento,proc.data_ocorrencia,TO_CHAR(proc.data_ocorrencia,'HH24:MI:SS') AS hora_ocorrencia,del.nome nome_delegacia,pff.nome,pff.mae,pff.data_nascimento 
			,proc.delegacia_destino,del_dest.nome nome_delegacia_destino
			,proc.delegacia_procedimento,proc.ano_procedimento
			,proc.tipo_logradouro,proc.nome_logradouro,proc.numero_logradouro,proc.complemento_logradouro,proc.ponto_referencia
			,loc.nome tipo_local,bai.nome bairro,mun.nome municipio,uf.nome uf
			from SIP.vw_idseg_infratores infra 
			inner join SIP.vw_idseg_procedimentos proc on infra.chave_delegacia_procedimento = proc.chave_delegacia_procedimento 
			and infra.chave_ano_procedimento = proc.chave_ano_procedimento 
			and infra.chave_seq_procedimento = proc.chave_seq_procedimento
			left join SIP.vw_idseg_delegacias del on proc.delegacia_procedimento = del.codigo
			left join SIP.vw_idseg_delegacias del_dest on proc.delegacia_destino = del_dest.codigo
			inner join SIP.vw_idseg_pessoas_fisicas pff on infra.pessoa = pff.pessoa
			left join SIP.vw_idseg_tipos_locais loc on proc.tipo_local = loc.codigo
			left join SIP.vw_idseg_bairros bai on proc.bairro = bai.codigo
			left join SIP.vw_idseg_municipios mun on proc.municipio = mun.codigo
			left join SIP.vw_idseg_ufs uf on proc.uf = uf.codigo
			where proc.tipo_procedimento in (2,3,4) and infra.pessoa in (
			select pes.pessoa from SIP.vw_idseg_pessoas_fisicas pes
			where (@";
		//inclui a pesquisa pelos nomes
		foreach($nome as $n){
			$sql.=" or TRIM(REGEXP_REPLACE(pes.nome,' {2,}',' ')) LIKE '{$n}' ";
			$vars[] = $n;
		}
		$sql.=") and (@";
		//inclui a pesquisa pelos nomes
		foreach($mae as $m){
			$sql.=" or TRIM(REGEXP_REPLACE(pes.mae,' {2,}',' ')) LIKE '{$m}' ";
			$vars[] = $m;
		}
		$sql.=")";
		if($data_nasc){
			$data_nasc = date_format(date_create($data_nasc),"d/M/y");
			if($data_nasc){
				$sql.=" and pes.data_nascimento = '{$data_nasc}' ";
			}
		}			
		$sql.=") and ROWNUM <= 5000";
		//retira o or a mais
		$sql = str_replace("@ or ","",$sql);
		//echo $sql;
		$res = $sipConnect->query($sql);
		$cli=array();
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getAntecedentesMenores($nome,$mae,$data_nasc){
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select infra.pessoa,infra.chave_delegacia_procedimento,proc.chave_seq_procedimento,proc.numero_procedimento,infra.chave_ano_procedimento
			,proc.tipo_procedimento,proc.data_ocorrencia,TO_CHAR(proc.data_ocorrencia,'HH24:MI:SS') AS hora_ocorrencia,del.nome nome_delegacia,pff.nome,pff.mae,pff.data_nascimento 
			,proc.delegacia_destino,del_dest.nome nome_delegacia_destino
			,proc.delegacia_procedimento,proc.ano_procedimento
			,proc.tipo_logradouro,proc.nome_logradouro,proc.numero_logradouro,proc.complemento_logradouro,proc.ponto_referencia
			,loc.nome tipo_local,bai.nome bairro,mun.nome municipio,uf.nome uf
			from SIP.vw_idseg_infratores_menores infra 
			inner join SIP.vw_idseg_procedimentos proc on infra.chave_delegacia_procedimento = proc.chave_delegacia_procedimento 
			and infra.chave_ano_procedimento = proc.chave_ano_procedimento 
			and infra.chave_seq_procedimento = proc.chave_seq_procedimento
			left join SIP.vw_idseg_delegacias del on proc.delegacia_procedimento = del.codigo
			left join SIP.vw_idseg_delegacias del_dest on proc.delegacia_destino = del_dest.codigo
			inner join SIP.vw_idseg_pessoas_fisicas pff on infra.pessoa = pff.pessoa
			left join SIP.vw_idseg_tipos_locais loc on proc.tipo_local = loc.codigo
			left join SIP.vw_idseg_bairros bai on proc.bairro = bai.codigo
			left join SIP.vw_idseg_municipios mun on proc.municipio = mun.codigo
			left join SIP.vw_idseg_ufs uf on proc.uf = uf.codigo
			where proc.tipo_procedimento in (2,3,4) and infra.pessoa in (
			select pes.pessoa from SIP.vw_idseg_pessoas_fisicas pes
			where (@";
		//inclui a pesquisa pelos nomes
		foreach($nome as $n){
			$sql.=" or TRIM(REGEXP_REPLACE(pes.nome,' {2,}',' ')) LIKE '{$n}' ";
			$vars[] = $n;
		}
		$sql.=") and (@";
		//inclui a pesquisa pelos nomes
		foreach($mae as $m){
			$sql.=" or TRIM(REGEXP_REPLACE(pes.mae,' {2,}',' ')) LIKE '{$m}' ";
			$vars[] = $m;
		}
		$sql.=")";
		if($data_nasc){
			$data_nasc = date_format(date_create($data_nasc),"d/M/y");
			if($data_nasc){
				$sql.=" and pes.data_nascimento = '{$data_nasc}' ";
			}
		}			
		$sql.=") and ROWNUM <= 5000";
		//retira o or a mais
		$sql = str_replace("@ or ","",$sql);
		//echo $sql;
		$res = $sipConnect->query($sql);
		$cli=array();
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
	
	function getArtigosProc($ch_del,$ch_proc,$ch_ano,$ch_pessoa){
		$vars = array($ch_del,$ch_proc,$ch_ano,$ch_pessoa);
		$sipConnect = $this->load->database('sip', TRUE);
		$sql = "select cp.lei,cp.artigo,cp.paragrafo,cp.inciso,cp.alinea,cp.complemento,to_char(cp.data_inclusao, 'yyyy-mm-dd') data_inclusao
				from SIP.vw_idseg_capitulacoes_penais cp
				where cp.chave_delegacia_procedimento = ? and cp.chave_seq_procedimento = ?
				and cp.chave_ano_procedimento = ? and cp.pessoa = ?";
		$res = $sipConnect->query($sql,$vars);
		$cli="";
		if($res->num_rows()>0){
		    foreach($res->result() as $array){
				$cli[] = $array;
		    } 
		}
		$sipConnect->close();
		$this->load->database('default', TRUE);
		return $cli;
	}
}