<?php
class cecintdao extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }

    function getCecint()
    {
        $sql = "SELECT * FROM cecint order by is_id desc";
        $res = $this->db->query($sql);
        $cli = "";
        if ($res->num_rows() > 0) {
            foreach ($res->result() as $array) {
                $cli[] = array(
                    "is_id" => $array->is_id,
                    "assunto" => $array->assunto,
                    "data_ini" => $array->data_ini,
                    "origem" => $array->origem,
                    "destino" => $array->destino,
                    "indicacao" => $array->indicacao,
                    "posto" => $array->posto,
                    "nome" => $array->nome,
                    "guerra" => $array->guerra,
                    "numero" => $array->numero,
                    "matricula" => $array->matricula,
                    "data_admissao" => $array->data_admissao,
                    "tempo_serv" => $array->tempo_serv,
                    "comportamento" => $array->comportamento,
                    "lotacao" => $array->lotacao,
                    "data_nascimento" => $array->data_nascimento,
                    "grau" => $array->grau,
                    "nacionalidade" => $array->nacionalidade,
                    "mae" => $array->mae,
                    "pai" => $array->pai,
                    "estado_civil" => $array->estado_civil,
                    "rg" => $array->rg,
                    "orgao_exp" => $array->orgao_exp,
                    "telefone" => $array->telefone,
                    "rua" => $array->rua,
                    "numero_casa" => $array->numero_casa,
                    "bairro" => $array->bairro,
                    "cidade" => $array->cidade,
                    "cep" => $array->cep,
                    "complemento" => $array->complemento,
                    "cnh" => $array->cnh,
                    "renach" => $array->renach,
                    "categoria" => $array->categoria,
                    "validade" => $array->validade,
                    "veiculos" => $array->veiculos,
                    "parentes" => $array->parentes,
                    "info_importantes" => $array->info_importantes,
                    "redes_sociais" => $array->redes_sociais,
                    "pes_foto" => $array->pes_foto,
                    "integrada_foto" => $array->integrada_foto,
                    "sapm_foto" => $array->sapm_foto,
                    "tribunais_foto" => $array->tribunais_foto,
                    "coin_foto" => $array->coin_foto,
                    "cgd_foto" => $array->cgd_foto,
                    "infoseg_foto" => $array->infoseg_foto,
                    "infoseg_foto_2" => $array->infoseg_foto_2,  // Added pol_tipo column
                    "cerebrum_foto" => $array->cerebrum_foto,
                    "esaj_foto" => $array->esaj_foto,
                    "contra_foto" => $array->contra_foto,
                    "cpf" => $array->cpf,  // Added cpf column
                    "alteracoes" => $array->alteracoes,  // Added alteracoes column
                    "pol_tipo" => $array->pol_tipo,  // Added pol_tipo column
                    "status_is" => $array->status_is,  // Added pol_tipo column
                    "status_entre" => $array->status_entre,  // Added pol_tipo column
                    "naturalidade" => $array->naturalidade,
                    "agente" => $array->agente,  // Added pol_tipo column
                    "curriculo_foto" => $array->curriculo_foto,  // Added pol_tipo column
                    "outros_foto" => $array->outros_foto,  // Added pol_tipo column
                    "redacao_foto" => $array->redacao_foto,  // Added pol_tipo column
                    "info_foto" => $array->info_foto,  // Added pol_tipo column
                    "cm_foto" => $array->cm_foto  // Added pol_tipo column



                );
            }
        }
        return $cli;
    }


    function getCec($is_id)
    {
        $sql = "SELECT * FROM cecint WHERE is_id = ?";
        $res = $this->db->query($sql, array($is_id));
        $cli = "";
        if ($res->num_rows() > 0) {
            foreach ($res->result() as $array) {
                $cli = array(
                    "is_id" => $array->is_id,
                    "assunto" => $array->assunto,
                    "data_ini" => $array->data_ini,
                    "origem" => $array->origem,
                    "destino" => $array->destino,
                    "indicacao" => $array->indicacao,
                    "posto" => $array->posto,
                    "nome" => $array->nome,
                    "guerra" => $array->guerra,
                    "numero" => $array->numero,
                    "matricula" => $array->matricula,
                    "data_admissao" => $array->data_admissao,
                    "tempo_serv" => $array->tempo_serv,
                    "comportamento" => $array->comportamento,
                    "lotacao" => $array->lotacao,
                    "data_nascimento" => $array->data_nascimento,
                    "grau" => $array->grau,
                    "nacionalidade" => $array->nacionalidade,
                    "mae" => $array->mae,
                    "pai" => $array->pai,
                    "estado_civil" => $array->estado_civil,
                    "rg" => $array->rg,
                    "orgao_exp" => $array->orgao_exp,
                    "telefone" => $array->telefone,
                    "rua" => $array->rua,
                    "numero_casa" => $array->numero_casa,
                    "bairro" => $array->bairro,
                    "cidade" => $array->cidade,
                    "cep" => $array->cep,
                    "complemento" => $array->complemento,
                    "cnh" => $array->cnh,
                    "renach" => $array->renach,
                    "categoria" => $array->categoria,
                    "validade" => $array->validade,
                    "veiculos" => $array->veiculos,
                    "parentes" => $array->parentes,
                    "info_importantes" => $array->info_importantes,
                    "redes_sociais" => $array->redes_sociais,
                    "pes_foto" => $array->pes_foto,
                    "integrada_foto" => $array->integrada_foto,
                    "sapm_foto" => $array->sapm_foto,
                    "tribunais_foto" => $array->tribunais_foto,
                    "coin_foto" => $array->coin_foto,
                    "cgd_foto" => $array->cgd_foto,
                    "infoseg_foto" => $array->infoseg_foto,
                    "infoseg_foto_2" => $array->infoseg_foto_2,  // Added pol_tipo column
                    "cerebrum_foto" => $array->cerebrum_foto,
                    "esaj_foto" => $array->esaj_foto,
                    "contra_foto" => $array->contra_foto,
                    "cpf" => $array->cpf,  // Added cpf column
                    "alteracoes" => $array->alteracoes,  // Added alteracoes column
                    "pol_tipo" => $array->pol_tipo,
                    "status_is" => $array->status_is,
                    "status_entre" => $array->status_entre,  // Added pol_tipo column
                    "naturalidade" => $array->naturalidade,
                    "agente" => $array->agente,  // Added pol_tipo column
                    "curriculo_foto" => $array->curriculo_foto,  
                    "outros_foto" => $array->outros_foto,
                    "redacao_foto" => $array->redacao_foto,
                    "info_foto" => $array->info_foto,
                    "cm_foto" => $array->cm_foto  // Added pol_tipo column

                );
            }
        }
        return $cli;
    }


    // Modelo Acesso_model.php
    public function deleteFoto($campo, $is_id)
    {
        // Validar se o campo existe
        $campos_foto = [
            'pes_foto',
            'integrada_foto',
            'sapm_foto',
            'tribunais_foto',
            'coin_foto',
            'cgd_foto',
            'infoseg_foto',
            'infoseg_foto_2',
            'cerebrum_foto',
            'esaj_foto',
            'contra_foto',
            'curriculo_foto',
            'outros_foto',
            'redacao_foto',
            'info_foto',
            'cm_foto'



        ];

        if (!in_array($campo, $campos_foto)) {
            log_message('error', 'Campo de foto inválido: ' . $campo);
            return false;
        }

        // Buscar o caminho da foto no banco de dados
        $this->db->select($campo);
        $this->db->where('is_id', $is_id);
        $query = $this->db->get('cecint');

        if ($query->num_rows() > 0) {
            $result = $query->row_array();
            $caminho_foto = $result[$campo];

            // Remover o arquivo, se existir
            if (!empty($caminho_foto) && file_exists($caminho_foto)) {
                $deletado = @unlink($caminho_foto);
                if (!$deletado) {
                    log_message('error', 'Erro ao excluir o arquivo: ' . $caminho_foto);
                }
            }

            // Atualizar o banco de dados para NULL
            $this->db->set($campo, null);
            $this->db->where('is_id', $is_id);
            $this->db->update('cecint');

            return ['status' => 'success', 'message' => 'Foto excluída com sucesso.'];
        } else {
            log_message('error', 'Registro não encontrado para o is_id: ' . $is_id);
            return false;
        }
    }





    function editar($is_id, $assunto, $data_ini, $origem, $destino, $indicacao, $posto, $nome, $guerra, $numero, $matricula, $data_admissao, $tempo_serv, $comportamento, $lotacao, $data_nascimento, $grau, $nacionalidade, $mae, $pai, $estado_civil, $rg, $orgao_exp, $telefone, $rua, $numero_casa, $bairro, $cidade, $cep, $complemento, $cnh, $renach, $categoria, $validade, $veiculos, $parentes, $info_importantes, $redes_sociais, $pes_foto, $integrada_foto, $sapm_foto, $tribunais_foto, $coin_foto, $cgd_foto, $infoseg_foto, $infoseg_foto_2, $cerebrum_foto, $esaj_foto, $contra_foto, $curriculo_foto, $outros_foto, $redacao_foto, $info_foto, $cm_foto, $cpf, $alteracoes, $pol_tipo, $status_is, $status_entre, $naturalidade, $agente)
    {
        // Configuração do upload
        $config['upload_path'] = './imagens/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size'] = '10000000';
        $config['max_width'] = '5000';
        $config['max_height'] = '5000';
        $config['encrypt_name'] = true;
        $this->load->library('upload', $config);

        // Lista de campos de foto
        $campos_foto = [
            'pes_foto',
            'integrada_foto',
            'sapm_foto',
            'tribunais_foto',
            'coin_foto',
            'cgd_foto',
            'infoseg_foto',
            'infoseg_foto_2',
            'cerebrum_foto',
            'esaj_foto',
            'contra_foto',
            'curriculo_foto',
            'outros_foto',
            'redacao_foto',
            'info_foto',
            'cm_foto'

        ];

        // Upload e atualização de fotos
        $fotos_upload = [];
        foreach ($campos_foto as $campo) {
            if ($this->upload->do_upload($campo)) {
                $data = $this->upload->data();
                $fotos_upload[$campo] = "imagens/" . $data['file_name'];
            } else {
                // Se nenhum arquivo for enviado, mantém o valor atual no banco de dados
                $this->db->select($campo);
                $this->db->where('is_id', $is_id);
                $query = $this->db->get('cecint');
                $result = $query->row_array();
                $fotos_upload[$campo] = $result[$campo] ?? null;
            }
        }

        // Atualização no banco de dados
        $sql = "UPDATE cecint SET 
            assunto = ?, data_ini = ?, origem = ?, destino = ?, indicacao = ?, posto = ?, 
            nome = ?, guerra = ?, numero = ?, matricula = ?, data_admissao = ?, tempo_serv = ?, 
            comportamento = ?, lotacao = ?, data_nascimento = ?, grau = ?, nacionalidade = ?, mae = ?, 
            pai = ?, estado_civil = ?, rg = ?, orgao_exp = ?, telefone = ?, rua = ?, numero_casa = ?, 
            bairro = ?, cidade = ?, cep = ?, complemento = ?, cnh = ?, renach = ?, categoria = ?, 
            validade = ?, veiculos = ?, parentes = ?, info_importantes = ?, redes_sociais = ?, 
            pes_foto = ?, integrada_foto = ?, sapm_foto = ?, tribunais_foto = ?, coin_foto = ?, 
            cgd_foto = ?, infoseg_foto = ?,  infoseg_foto_2 = ?, cerebrum_foto = ?, esaj_foto = ?, contra_foto = ?, 
            curriculo_foto = ?, outros_foto = ?, redacao_foto = ?, info_foto = ?, cm_foto = ?, cpf = ?, alteracoes = ?, pol_tipo = ?, status_is = ?, status_entre = ?, naturalidade = ?, agente = ? WHERE is_id = ?";

        $this->db->query($sql, array(
            $assunto,
            $data_ini,
            $origem,
            $destino,
            $indicacao,
            $posto,
            $nome,
            $guerra,
            $numero,
            $matricula,
            $data_admissao,
            $tempo_serv,
            $comportamento,
            $lotacao,
            $data_nascimento,
            $grau,
            $nacionalidade,
            $mae,
            $pai,
            $estado_civil,
            $rg,
            $orgao_exp,
            $telefone,
            $rua,
            $numero_casa,
            $bairro,
            $cidade,
            $cep,
            $complemento,
            $cnh,
            $renach,
            $categoria,
            $validade,
            $veiculos,
            $parentes,
            $info_importantes,
            $redes_sociais,
            $fotos_upload['pes_foto'],
            $fotos_upload['integrada_foto'],
            $fotos_upload['sapm_foto'],
            $fotos_upload['tribunais_foto'],
            $fotos_upload['coin_foto'],
            $fotos_upload['cgd_foto'],
            $fotos_upload['infoseg_foto'],
            $fotos_upload['infoseg_foto_2'],
            $fotos_upload['cerebrum_foto'],
            $fotos_upload['esaj_foto'],
            $fotos_upload['contra_foto'],
            $fotos_upload['curriculo_foto'],
            $fotos_upload['outros_foto'],
            $fotos_upload['redacao_foto'],
            $fotos_upload['info_foto'],
            $fotos_upload['cm_foto'],



            $cpf,
            $alteracoes,
            $pol_tipo,
            $status_is,
            $status_entre,
            $naturalidade,
            $agente,
            $is_id
        ));

        return $this->db->affected_rows() > 0;
    }


    function salvar($assunto, $data_ini, $origem, $destino, $indicacao, $posto, $nome, $guerra, $numero, $matricula, $data_admissao, $tempo_serv, $comportamento, $lotacao, $data_nascimento, $grau, $nacionalidade, $mae, $pai, $estado_civil, $rg, $orgao_exp, $telefone, $rua, $numero_casa, $bairro, $cidade, $cep, $complemento, $cnh, $renach, $categoria, $validade, $veiculos, $parentes, $info_importantes, $redes_sociais, $pes_foto, $integrada_foto, $sapm_foto, $tribunais_foto, $coin_foto, $cgd_foto, $infoseg_foto, $infoseg_foto_2, $cerebrum_foto, $esaj_foto, $contra_foto, $curriculo_foto, $outros_foto, $redacao_foto, $info_foto, $cm_foto, $cpf, $alteracoes, $pol_tipo, $status_is, $status_entre, $naturalidade, $agente )
    {
        // Configuração do upload
        $config['upload_path'] = './imagens/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size'] = '10000000';
        $config['max_width'] = '5000';
        $config['max_height'] = '5000';
        $config['encrypt_name'] = true;
        $this->load->library('upload', $config);

        // Lista de campos de foto
        $campos_foto = [
            'pes_foto',
            'integrada_foto',
            'sapm_foto',
            'tribunais_foto',
            'coin_foto',
            'cgd_foto',
            'infoseg_foto',
            'infoseg_foto_2',
            'cerebrum_foto',
            'esaj_foto',
            'contra_foto',
            'curriculo_foto',
            'outros_foto',
            'redacao_foto',
            'info_foto',
            'cm_foto'
            

        ];

        // Inicialização das fotos
        $fotos_upload = [];
        foreach ($campos_foto as $campo) {
            if ($this->upload->do_upload($campo)) {
                $data = $this->upload->data();
                $fotos_upload[$campo] = "imagens/" . $data['file_name'];
            } else {
                $fotos_upload[$campo] = null; // Mantém nulo se o upload falhar
            }
        }

        // Inserção no banco de dados
        $sql = "INSERT INTO cecint (assunto, data_ini, origem, destino, indicacao, posto, nome, guerra, numero, matricula, data_admissao, tempo_serv, comportamento, lotacao, data_nascimento, grau, nacionalidade, mae, pai, estado_civil, rg, orgao_exp, telefone, rua, numero_casa, bairro, cidade, cep, complemento, cnh, renach, categoria, validade, veiculos, parentes, info_importantes, redes_sociais, pes_foto, integrada_foto, sapm_foto, tribunais_foto, coin_foto, cgd_foto, infoseg_foto, infoseg_foto_2, cerebrum_foto, esaj_foto, contra_foto, curriculo_foto, outros_foto, redacao_foto, info_foto, cm_foto, cpf, alteracoes, pol_tipo, status_is, status_entre, naturalidade, agente) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->db->query($sql, array(
            $assunto,
            $data_ini,
            $origem,
            $destino,
            $indicacao,
            $posto,
            $nome,
            $guerra,
            $numero,
            $matricula,
            $data_admissao,
            $tempo_serv,
            $comportamento,
            $lotacao,
            $data_nascimento,
            $grau,
            $nacionalidade,
            $mae,
            $pai,
            $estado_civil,
            $rg,
            $orgao_exp,
            $telefone,
            $rua,
            $numero_casa,
            $bairro,
            $cidade,
            $cep,
            $complemento,
            $cnh,
            $renach,
            $categoria,
            $validade,
            $veiculos,
            $parentes,
            $info_importantes,
            $redes_sociais,
            $fotos_upload['pes_foto'],
            $fotos_upload['integrada_foto'],
            $fotos_upload['sapm_foto'],
            $fotos_upload['tribunais_foto'],
            $fotos_upload['coin_foto'],
            $fotos_upload['cgd_foto'],
            $fotos_upload['infoseg_foto'],
            $fotos_upload['infoseg_foto_2'],
            $fotos_upload['cerebrum_foto'],
            $fotos_upload['esaj_foto'],
            $fotos_upload['contra_foto'],
            $fotos_upload['curriculo_foto'],
            $fotos_upload['outros_foto'],
            $fotos_upload['redacao_foto'],
            $fotos_upload['info_foto'],
            $fotos_upload['cm_foto'],


            $cpf,
            $alteracoes,
            $pol_tipo,
            $status_is,
            $status_entre,
            $naturalidade,
            $agente
        ));

        // Retorno
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            // Remove arquivos salvos em caso de falha
            foreach ($fotos_upload as $foto) {
                if ($foto) @unlink($foto);
            }
            return false;
        }
    }


    function delete($is_id)
    {
        $sql = "DELETE FROM cecint WHERE is_id = ? ";
        $this->db->query($sql, array($is_id));
        return true;
    }

    function getCecintNew()
    {
        $sql = "SELECT * FROM cecint order by is_id desc";
        $res = $this->db->query($sql);
        $cli = "";
        if ($res->num_rows() > 0) {
            foreach ($res->result() as $array) {
                $cli[] = array(
                    "is_id" => $array->is_id,
                    "assunto" => $array->assunto,
                    "data_ini" => $array->data_ini,
                    "origem" => $array->origem,
                    "destino" => $array->destino,
                    "indicacao" => $array->indicacao,
                    "posto" => $array->posto,
                    "nome" => $array->nome,
                    "guerra" => $array->guerra,
                    "numero" => $array->numero,
                    "matricula" => $array->matricula,
                    "data_admissao" => $array->data_admissao,
                    "tempo_serv" => $array->tempo_serv,
                    "comportamento" => $array->comportamento,
                    "lotacao" => $array->lotacao,
                    "data_nascimento" => $array->data_nascimento,
                    "grau" => $array->grau,
                    "nacionalidade" => $array->nacionalidade,
                    "mae" => $array->mae,
                    "pai" => $array->pai,
                    "estado_civil" => $array->estado_civil,
                    "rg" => $array->rg,
                    "orgao_exp" => $array->orgao_exp,
                    "telefone" => $array->telefone,
                    "rua" => $array->rua,
                    "numero_casa" => $array->numero_casa,
                    "bairro" => $array->bairro,
                    "cidade" => $array->cidade,
                    "cep" => $array->cep,
                    "complemento" => $array->complemento,
                    "cnh" => $array->cnh,
                    "renach" => $array->renach,
                    "categoria" => $array->categoria,
                    "validade" => $array->validade,
                    "veiculos" => $array->veiculos,
                    "parentes" => $array->parentes,
                    "info_importantes" => $array->info_importantes,
                    "redes_sociais" => $array->redes_sociais,
                    "cpf" => $array->cpf,  // Added cpf column
                    "alteracoes" => $array->alteracoes,  // Added alteracoes column
                    "pol_tipo" => $array->pol_tipo,  // Added pol_tipo column
                    "status_is" => $array->status_is,  // Added pol_tipo column
                    "status_entre" => $array->status_entre,  // Added pol_tipo column
                    "naturalidade" => $array->naturalidade,
                    "agente" => $array->agente,  // Added pol_tipo column
                


                );
            }
        }
        return $cli;
    }

    function getColetaCecint($col_id){
		$sql = "SELECT * FROM cecint_coletas WHERE col_id = ?";
		$res = $this->db->query($sql,array($col_id));
		$cli="";
		if($res->num_rows()>0){
			foreach($res->result() as $array){ 
				$cli = array("col_id"=>$array->col_id,"col_img"=>$array->col_img,"col_nome"=>$array->col_nome,"col_data_cad"=>$array->col_data_cad);
			} 
		}
		return $cli;
	}

    function getCecNew($is_id)
    {
        $sql = "SELECT * FROM cecint WHERE is_id = ?";
        $res = $this->db->query($sql, array($is_id));
        $cli = "";
        if ($res->num_rows() > 0) {
            foreach ($res->result() as $array) {
                $cli = array(
                    "is_id" => $array->is_id,
                    "assunto" => $array->assunto,
                    "data_ini" => $array->data_ini,
                    "origem" => $array->origem,
                    "destino" => $array->destino,
                    "indicacao" => $array->indicacao,
                    "posto" => $array->posto,
                    "nome" => $array->nome,
                    "guerra" => $array->guerra,
                    "numero" => $array->numero,
                    "matricula" => $array->matricula,
                    "data_admissao" => $array->data_admissao,
                    "tempo_serv" => $array->tempo_serv,
                    "comportamento" => $array->comportamento,
                    "lotacao" => $array->lotacao,
                    "data_nascimento" => $array->data_nascimento,
                    "grau" => $array->grau,
                    "nacionalidade" => $array->nacionalidade,
                    "mae" => $array->mae,
                    "pai" => $array->pai,
                    "estado_civil" => $array->estado_civil,
                    "rg" => $array->rg,
                    "orgao_exp" => $array->orgao_exp,
                    "telefone" => $array->telefone,
                    "rua" => $array->rua,
                    "numero_casa" => $array->numero_casa,
                    "bairro" => $array->bairro,
                    "cidade" => $array->cidade,
                    "cep" => $array->cep,
                    "complemento" => $array->complemento,
                    "cnh" => $array->cnh,
                    "renach" => $array->renach,
                    "categoria" => $array->categoria,
                    "validade" => $array->validade,
                    "veiculos" => $array->veiculos,
                    "parentes" => $array->parentes,
                    "info_importantes" => $array->info_importantes,
                    "redes_sociais" => $array->redes_sociais,
                    "cpf" => $array->cpf,
                    "alteracoes" => $array->alteracoes,
                    "pol_tipo" => $array->pol_tipo,
                    "status_is" => $array->status_is,
                    "status_entre" => $array->status_entre,
                    "naturalidade" => $array->naturalidade,
                    "agente" => $array->agente,
                    "curriculo_foto" => $array->curriculo_foto,  // Added pol_tipo column
                    "outros_foto" => $array->outros_foto,  // Added pol_tipo column
                    "redacao_foto" => $array->redacao_foto,  // Added pol_tipo column
                    "info_foto" => $array->info_foto,  // Added pol_tipo column
                    "cm_foto" => $array->cm_foto,  // Added pol_tipo column
                    "pes_foto" => $array->pes_foto,
                    "integrada_foto" => $array->integrada_foto,
                    "sapm_foto" => $array->sapm_foto,
                    "tribunais_foto" => $array->tribunais_foto,
                    "coin_foto" => $array->coin_foto,
                    "cgd_foto" => $array->cgd_foto,
                    "infoseg_foto" => $array->infoseg_foto,
                    "infoseg_foto_2" => $array->infoseg_foto_2,  // Added pol_tipo column
                    "cerebrum_foto" => $array->cerebrum_foto,
                    "esaj_foto" => $array->esaj_foto,
                    "contra_foto" => $array->contra_foto,
               
                );

                // Adicionando coletas
                $sqlCol = "SELECT col_id, col_nome, col_img FROM cecint_coletas WHERE is_id = ?";
                $resCol = $this->db->query($sqlCol, array($array->is_id));
                $coletas = [];
                if ($resCol->num_rows() > 0) {
                    foreach ($resCol->result_array() as $row) {
                        $coletas[] = $row;
                    }
                }
                $cli["coletas"] = $coletas;
            }
        }
        return $cli;
    }

    function editarNew($is_id, $assunto, $data_ini, $origem, $destino, $indicacao, $posto, $nome, $guerra, $numero, $matricula, $data_admissao, $tempo_serv, $comportamento, $lotacao, $data_nascimento, $grau, $nacionalidade, $mae, $pai, $estado_civil, $rg, $orgao_exp, $telefone, $rua, $numero_casa, $bairro, $cidade, $cep, $complemento, $cnh, $renach, $categoria, $validade, $veiculos, $parentes, $info_importantes, $redes_sociais, $cpf, $alteracoes, $pol_tipo, $status_is, $status_entre, $naturalidade, $agente)
    {
        // Configuração do upload
        $config['upload_path'] = './imagens/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size'] = '10000000';
        $config['max_width'] = '5000';
        $config['max_height'] = '5000';
        $config['encrypt_name'] = true;
        $this->load->library('upload', $config);

        // Atualização principal do cecint
        $sql = "UPDATE cecint SET 
        assunto = ?, data_ini = ?, origem = ?, destino = ?, indicacao = ?, posto = ?, 
        nome = ?, guerra = ?, numero = ?, matricula = ?, data_admissao = ?, tempo_serv = ?, 
        comportamento = ?, lotacao = ?, data_nascimento = ?, grau = ?, nacionalidade = ?, mae = ?, 
        pai = ?, estado_civil = ?, rg = ?, orgao_exp = ?, telefone = ?, rua = ?, numero_casa = ?, 
        bairro = ?, cidade = ?, cep = ?, complemento = ?, cnh = ?, renach = ?, categoria = ?, 
        validade = ?, veiculos = ?, parentes = ?, info_importantes = ?, redes_sociais = ?, 
        cpf = ?, alteracoes = ?, pol_tipo = ?, status_is = ?, status_entre = ?, naturalidade = ?, agente = ? 
        WHERE is_id = ?";

        // Passando os parâmetros para o SQL
        $this->db->query($sql, [
            $assunto,
            $data_ini,
            $origem,
            $destino,
            $indicacao,
            $posto,
            $nome,
            $guerra,
            $numero,
            $matricula,
            $data_admissao,
            $tempo_serv,
            $comportamento,
            $lotacao,
            $data_nascimento,
            $grau,
            $nacionalidade,
            $mae,
            $pai,
            $estado_civil,
            $rg,
            $orgao_exp,
            $telefone,
            $rua,
            $numero_casa,
            $bairro,
            $cidade,
            $cep,
            $complemento,
            $cnh,
            $renach,
            $categoria,
            $validade,
            $veiculos,
            $parentes,
            $info_importantes,
            $redes_sociais,
            $cpf,
            $alteracoes,
            $pol_tipo,
            $status_is,
            $status_entre,
            $naturalidade,
            $agente,
            $is_id 
        ]);

        // === Tratamento de Coletas ===
        $coleta_nomes = $this->input->post('coleta_nome');
        $coleta_ids = $this->input->post('coleta_id');

        $pos = 1;
        foreach ($coleta_nomes as $index => $nome) {
            // Remover acentos e outros tratamentos, mas garantir que não substitua o "_" por espaço
            $nome = $this->utilidades->removeAcentos(trim($nome));

            // Verificar se já existe uma coleta com o mesmo nome e is_id
            $this->db->where('col_nome', $nome);
            $this->db->where('is_id', $is_id);
            $existing_coleta = $this->db->get('cecint_coletas')->row();

            // Se já existe, não insira nova coleta
            if ($existing_coleta) {
                continue;
            }

            $col_id = $coleta_ids[$index] ?? null;
            $campo_file = 'coleta_foto_' . $pos;

            $col_img = null;
            if (isset($_FILES[$campo_file]) && $_FILES[$campo_file]['name']) {
                if ($this->upload->do_upload($campo_file)) {
                    $file_data = $this->upload->data();
                    $col_img = "imagens/" . $file_data['file_name'];
                }
            }

            if ($col_id) {
                // Atualizar coleta existente apenas se houver uma mudança de imagem
                if ($col_img) {
                    $this->db->where('col_id', $col_id);
                    $this->db->update('cecint_coletas', [
                        'col_nome' => $nome,
                        'col_img' => $col_img,
                        'col_data_cad' => date('Y-m-d H:i:s')
                    ]);
                } else {
                    // Apenas atualizar o nome da coleta sem imagem
                    $this->db->where('col_id', $col_id);
                    $this->db->update('cecint_coletas', [
                        'col_nome' => $nome,
                        'col_data_cad' => date('Y-m-d H:i:s')
                    ]);
                }
            } else if ($col_img) {
                // Inserir nova coleta
                $this->db->insert('cecint_coletas', [
                    'col_nome' => $nome,
                    'col_img' => $col_img,
                    'col_data_cad' => date('Y-m-d H:i:s'),
                    'is_id' => $is_id
                ]);
            }

            $pos++;
        }

        return $this->db->affected_rows() > 0;
    }



    function salvarNew(
        $assunto, $data_ini, $origem, $destino, $indicacao, $posto, $nome, $guerra, $numero, $matricula, $data_admissao,
        $tempo_serv, $comportamento, $lotacao, $data_nascimento, $grau, $nacionalidade, $mae, $pai, $estado_civil, $rg,
        $orgao_exp, $telefone, $rua, $numero_casa, $bairro, $cidade, $cep, $complemento, $cnh, $renach, $categoria,
        $validade, $veiculos, $parentes, $info_importantes, $redes_sociais, $cpf, $alteracoes, $pol_tipo,
        $status_is, $status_entre, $naturalidade, $agente
    ) {
        // Configuração do upload
        $config['upload_path'] = './imagens/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size'] = '10000000';
        $config['max_width'] = '5000';
        $config['max_height'] = '5000';
        $config['encrypt_name'] = true;
        $this->load->library('upload', $config);
    
        // Inserção no banco principal
        $sql = "INSERT INTO cecint (
            assunto, data_ini, origem, destino, indicacao, posto, nome, guerra, numero, matricula, data_admissao, tempo_serv,
            comportamento, lotacao, data_nascimento, grau, nacionalidade, mae, pai, estado_civil, rg, orgao_exp, telefone, rua,
            numero_casa, bairro, cidade, cep, complemento, cnh, renach, categoria, validade, veiculos, parentes, info_importantes,
            redes_sociais, cpf, alteracoes, pol_tipo, status_is, status_entre, naturalidade, agente
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
        $res = $this->db->query($sql, [
            $assunto, $data_ini, $origem, $destino, $indicacao, $posto, $nome, $guerra, $numero, $matricula,
            $data_admissao, $tempo_serv, $comportamento, $lotacao, $data_nascimento, $grau, $nacionalidade, $mae,
            $pai, $estado_civil, $rg, $orgao_exp, $telefone, $rua, $numero_casa, $bairro, $cidade, $cep, $complemento,
            $cnh, $renach, $categoria, $validade, $veiculos, $parentes, $info_importantes, $redes_sociais, $cpf, $alteracoes,
            $pol_tipo, $status_is, $status_entre, $naturalidade, $agente
        ]);
    
        $is_id = $this->db->insert_id($res);
    
        // Se inseriu com sucesso, processa as coletas
        if ($is_id) {
            $coleta_nomes = $this->input->post('coleta_nome');
            if ($coleta_nomes) {
                foreach ($coleta_nomes as $key => $nome) {
                    $campo_file = 'coleta_foto_' . $key;
                    $arquivo = null;
    
                    if (!empty($_FILES[$campo_file]['name'])) {
                        $_FILES['file_temp'] = $_FILES[$campo_file];
                        $this->upload->initialize($config);
                        if ($this->upload->do_upload('file_temp')) {
                            $data = $this->upload->data();
                            $arquivo = "imagens/" . $data['file_name'];
                        }
                    }
    
                    if ($arquivo) {
                        $this->db->insert('cecint_coletas', [
                            'col_nome' => $nome,
                            'col_img' => $arquivo,
                            'is_id' => $is_id
                        ]);
                    }
                }
            }
    
            return true;
        } else {
            return false;
        }
    }
}
