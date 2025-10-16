import mysql.connector
from mysql.connector import errorcode
import os,json,re,sys
import shutil
from datetime import datetime,timedelta,date
import time,hashlib
import unicodedata
import cx_Oracle

#pega o arquivo do banco de dados
try:
    mysql_connection = mysql.connector.connect(host="localhost", user="root", passwd="coin@2019", database="isocial")
    cursor_mysql = mysql_connection.cursor()
    ora_connection = cx_Oracle.connect(user="COIN_VIEWS", password="T59MS00", dsn="172.24.24.7:1510/SSP3")
    cursor_ora = ora_connection.cursor()
except Exception as ex:
    print('Erro ao conectar banco: '+str(ex))
    exit()
    
def pessoasParaAntecedente(con_id):
    ret = []
    #try:
    sql = f'''select pes.pes_id,pes.pes_nome,pes.pes_mae,pes.pes_nasc from pessoas pes
       inner join concursos con on pes.con_id = con.con_id
       where pes.con_id = {con_id} and pes.pes_data_ant is null
       order by pes.pes_id asc '''
    cursor_mysql.execute(sql)
    column_names = [col[0] for col in cursor_mysql.description]
    rows = cursor_mysql.fetchall()
    if rows:
        for row_tuple in rows:
            row_dict = dict(zip(column_names, row_tuple))
            ret.append(row_dict)
    #except Exception as ex:
        #ret = []
        #print('Erro ao verificar pessoa')
    return ret

def normalizar_nome(nome):
    # Remove acentos e caracteres especiais
    nome_normalizado = unicodedata.normalize('NFKD', nome).encode('ascii', 'ignore').decode('utf-8')
    # Converte para minúsculas e remove espaços extras
    nome_normalizado = nome_normalizado.strip().upper()
    return nome_normalizado

def getAntecedentes(nome,mae,data_nasc):
    ret = []
    try:
        sql = f'''select infra.pessoa,infra.chave_delegacia_procedimento,proc.chave_seq_procedimento,proc.numero_procedimento,infra.chave_ano_procedimento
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
                where TRIM(pes.nome) LIKE '{nome}' and TRIM(pes.mae) LIKE '{mae}'
            '''
        if data_nasc:
            sql+=f''' and pes.data_nascimento = '{data_nasc}' '''
        sql+=''') and ROWNUM <= 5000'''
        cursor_ora.execute(sql)
        column_names = [col[0] for col in cursor_ora.description]
        rows = cursor_ora.fetchall()
        if rows:
            for row_tuple in rows:
                row_dict = dict(zip(column_names, row_tuple))
                ret.append(row_dict)
    except Exception as ex:
        ret = []
        print('Erro ao capturar dados das prisoes ')
    return ret
    
def getAntecedentesMenor(nome,mae,data_nasc):
    ret = []
    try:
        sql = f'''select infra.pessoa,infra.chave_delegacia_procedimento,proc.chave_seq_procedimento,proc.numero_procedimento,infra.chave_ano_procedimento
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
                where TRIM(pes.nome) LIKE '{nome}' and TRIM(pes.mae) LIKE '{mae}'
            '''
        if data_nasc:
            sql+=f''' and pes.data_nascimento = '{data_nasc}' '''
        sql+=''') and ROWNUM <= 5000'''
        cursor_ora.execute(sql)
        column_names = [col[0] for col in cursor_ora.description]
        rows = cursor_ora.fetchall()
        if rows:
            for row_tuple in rows:
                row_dict = dict(zip(column_names, row_tuple))
                ret.append(row_dict)
    except Exception as ex:
        ret = []
        print('Erro ao capturar dados das prisoes ')
    return ret

def setCampPessoa(campo,valor,pes_id):
    ret = False
    #try:
    sql = "update pessoas set "+str(campo)+" = %s where pes_id = %s"
    valores = (valor,pes_id)
    cursor_mysql.execute(sql,valores)
    mysql_connection.commit()
    ret = True
    #except Exception as ex:
        #ret = False
    return ret

def getArtigosProc(ch_del,ch_proc,ch_ano,ch_pessoa):
    ret = []
    try:
        sql = f'''select cp.lei,cp.artigo,cp.paragrafo,cp.inciso,cp.alinea,cp.complemento,to_char(cp.data_inclusao, 'yyyy-mm-dd') data_inclusao
				from SIP.vw_idseg_capitulacoes_penais cp
				where cp.chave_delegacia_procedimento = {ch_del} and cp.chave_seq_procedimento = {ch_proc}
				and cp.chave_ano_procedimento = {ch_ano} and cp.pessoa = {ch_pessoa} '''
        cursor_ora.execute(sql)
        column_names = [col[0] for col in cursor_ora.description]
        rows = cursor_ora.fetchall()
        if rows:
            for row_tuple in rows:
                row_dict = dict(zip(column_names, row_tuple))
                ret.append(row_dict)
    except Exception as ex:
        ret = []
        print('Erro ao capturar dados dos artigos ')
    return ret

def traduz_lei_antecedente(lei, art, paragrafo, inciso, pac_alinea, complemento):
    """
    Traduz o número da lei e artigo para a descrição do crime correspondente.
    """
    lei = str(lei).strip()
    art = str(art).strip()
    paragrafo = str(paragrafo).strip()
    inciso = str(inciso).strip()
    pac_alinea = str(pac_alinea).strip()
    complemento = str(complemento).strip()

    codigos = {
        # Código Penal (Decreto-Lei nº 2.848/1940)
        '2848': {
            '14': 'Crime Consumado',
            '33': 'Superveniência de Doença Mental',
            '71': 'Crime continuado',
            '121': 'Homicídio',
            '129': 'Lesão Corporal',
            '129_3': 'Lesão Corporal seguida de morte',
            '138': 'Calúnia',
            '139': 'Difamação',
            '140': 'Injúria',
            '146': 'Constrangimento Ilegal',
            '147': 'Ameaça',
            '150': 'Invasão de Domicílio',
            '155': 'Furto',
            '157': 'Roubo',
            '157_3': 'Latrocínio',  # Roubo com resultado morte
            '158': 'Extorsão',
            '159': 'Extorsão Mediante Sequestro',
            '163': 'Crime de Dano',
            '168': 'Apropriação Indébita',
            '171': 'Estelionato',
            '180': 'Receptação',
            '202': 'Invasão de Estabelecimento',
            '213': 'Estupro',
            '215': 'Violação sexual mediante fraude',
            '217-A': 'Estupro de Vulnerável',
            '217_A': 'Estupro de Vulnerável',
            '218-B': 'Favorecimento da Prostituição',
            '218_B': 'Favorecimento da Prostituição',
            '218': 'Corrupção de menores',
            '227': 'Mediação para servir a lascívia de outrem',
            '228': 'Favorecimento da prostituição ou de outra forma de exploração sexual de vulnerável',
            '229': 'Casa de prostituição',
            '250': 'Causar Incêndio',
            '287': 'Apologia ao Crime',
            '293': 'Falsificação de Documento Público',
            '297': 'Falsificação de Documento Particular',
            '298': 'Falsificação Ideológica',
            '288': 'Associação Criminosa',
            '304': 'Uso Documento Falso',
            '306': 'Falsificação de Marcas e Sinais Usados Pelo Poder Público',
            '307': 'Falsa Identidade',
            '311': 'Adulterar Sinal Identificador de Veículo',
            '312': 'Peculato',
            '317': 'Corrupção Passiva',
            '327': 'Corrupção Ativa',
            '329': 'Resistência',
            '330': 'Desobediência',
            '331': 'Desacato',
            '333': 'Resistência',
            '344': 'Coação no curso do processo',
            '349': 'Favorecimento Real',
            '349_A': 'Ingresso de Aparelho em Presídio',
            '354': 'Motim de Preso',
        },
        # Outras leis
        '11343': {
            '28': 'Porte de Drogas para Consumo',
            '33': 'Tráfico de Drogas',
            '35': 'Associação para o Tráfico'
        },  # Lei de Drogas
        '6368': {'12': 'Tráfico de Drogas'},  # Antiga Lei de Drogas
        '11340': 'Lei Maria da Penha',
        '13104': 'Feminicídio',  # Na verdade, é uma alteração do art. 121
        '12850': 'Organização Criminosa',
        '8137': 'Crimes contra a Ordem Tributária',
        '13718': 'Crimes contra a Dignidade Sexual',
        '14245': 'Crimes sexuais',
        '15035': 'Crimes sexuais',
        '10741': 'Crime contra Idoso',
        '528': 'Ação Civil',  # Presumo que seja uma referência a algo cível
        '12015': 'Estupro de Vulnerável',
        '10826': 'Posse e Porte Ilegal de Arma',  # Estatuto do Desarmamento
        '8069': {
            '244_B': 'Corrupção de Menor',
        },
        '9503': 'Código de Trânsito',
        '2252': 'Corrupção de Menores',
        '3688': {
            '': 'Contravenção Penal', # Adicionado para caso genérico
            '19': 'Porte de Arma Branca',
        },
        '9437': {
            '10': 'Porte Ilegal de Arma',
        },
    }

    # Constrói a chave para o dicionário. Por exemplo: '157_3'
    chave_artigo = art
    if paragrafo:
        chave_artigo += '_' + paragrafo
    if inciso:
        chave_artigo += '_' + inciso
    if pac_alinea:
        chave_artigo += '_' + pac_alinea
    if complemento:
        chave_artigo += '_' + complemento

    # Busca a tradução no dicionário
    lei_info = codigos.get(lei)
    if lei_info:
        if isinstance(lei_info, dict):
            # Se a lei tem artigos específicos (ex: 2848)
            # Tenta encontrar a chave mais específica primeiro, depois a mais genérica (só o artigo)
            return lei_info.get(chave_artigo, lei_info.get(art, ''))
        else:
            # Se a lei tem uma tradução genérica (ex: 11340)
            return lei_info
    
    return ''

def get_tipo_proc_sip(tip):
    """
    Retorna a sigla do tipo de procedimento com base no número fornecido.
    Esta função usa um dicionário para um mapeamento limpo e eficiente.
    """
    tipos_procedimento = {
        1: "BO",
        2: "IP",
        3: "TCO",
        4: "ATO",
        5: "COMUNIC. DESAP./ENCONT",
        6: "REL. DE CRIME"
    }

    # O método .get() busca a chave 'tip' no dicionário.
    # Se a chave não for encontrada, ele retorna o valor padrão "SEM",
    # que é exatamente o comportamento do código PHP original.
    return tipos_procedimento.get(tip, "")

pessoas = pessoasParaAntecedente(34)

if len(pessoas)>0:
    print('Processamento de '+str(len(pessoas))+' pessoas!')
    for (p) in pessoas:
        time.sleep(2)
        #seta a data da atualização do antecedente
        setCampPessoa("pes_data_ant",datetime.now().strftime("%Y-%m-%d %H:%M:%S"),str(p['pes_id']))
        print('Buscando antecedentes '+str(p['pes_nome'])+' mae '+str(p['pes_mae']))
        nome_norm = normalizar_nome(str(p['pes_nome']))
        mae_norm = normalizar_nome(str(p['pes_mae']))
        data_nasc = None
        if p['pes_nasc']:
            data_nasc = str(p['pes_nasc'].strftime("%d-%b-%Y"))
        antecedentes_n = getAntecedentes(nome_norm,mae_norm,data_nasc)
        antecedentes_nn = getAntecedentes(str(p['pes_nome']),str(p['pes_mae']),data_nasc)
        antecedentes_nmenor = getAntecedentesMenor(nome_norm,mae_norm,data_nasc)
        antecedentes_nnmenor = getAntecedentesMenor(str(p['pes_nome']),str(p['pes_mae']),data_nasc)
        antecedentes = antecedentes_n+antecedentes_nn+antecedentes_nmenor+antecedentes_nnmenor
        str_antecedentes = 'SEM ANTECEDENTES ENCONTRADOS '
        if len(antecedentes)>0:
            print('Achou antecedentes!')
            addOco = 0
            str_antecedentes = ''
            for (ant) in antecedentes:
                pan_data = ''
                if ant["DATA_OCORRENCIA"]:
                    pan_data = str(ant["DATA_OCORRENCIA"].strftime("%Y-%m-%d"))
                pan_nome_del = str(ant["NOME_DELEGACIA"]).strip()
                pan_del_num = str(ant["CHAVE_DELEGACIA_PROCEDIMENTO"]).strip()
                if ant["NOME_DELEGACIA_DESTINO"]:
                    pan_nome_del = str(ant["NOME_DELEGACIA_DESTINO"]).strip()
                    pan_del_num = str(ant["DELEGACIA_DESTINO"]).strip()
                #pega os artigos da ocorrencia
                str_artigos = ''
                artigos = getArtigosProc(str(ant["CHAVE_DELEGACIA_PROCEDIMENTO"]).strip(),str(ant["CHAVE_SEQ_PROCEDIMENTO"]).strip(),str(ant["CHAVE_ANO_PROCEDIMENTO"]).strip(),str(ant["PESSOA"]).strip())					
                if len(artigos)>0:
                    for (art) in artigos:
                        artigo = ''
                        if art["ARTIGO"]:
                            artigo = 'ART.'+str(art["ARTIGO"]).strip()+' '
                        paragrafo = ''
                        if art["PARAGRAFO"]:
                            paragrafo = ', § '+str(art["PARAGRAFO"]).strip()+' '
                        inciso = ''
                        if art["INCISO"]:
                            inciso = ', '+str(art["INCISO"]).strip()+' '
                        alinea = ''
                        if art["ALINEA"]:
                            alinea = ', '+str(art["ALINEA"]).strip()+' '
                        complemento = ''
                        if art["COMPLEMENTO"]:
                            complemento = ', '+str(art["COMPLEMENTO"]).strip()+' '
                        #monta o artigo
                        str_artigos+=artigo+paragrafo+inciso+alinea+', '+str(art["LEI"]).strip()+complemento
                        str_artigos+=' - ('+traduz_lei_antecedente(str(art["LEI"]).strip(),str(art["ARTIGO"]).strip(),str(art["PARAGRAFO"]).strip(),str(art["INCISO"]).strip(),str(art["ALINEA"]).strip(),str(art["COMPLEMENTO"]).strip())+')'
                        str_artigos+='<br />'
                addOco+=1
                #desenha as linhas
                str_antecedentes+='Procedimento: '+get_tipo_proc_sip(ant["TIPO_PROCEDIMENTO"])+' '+pan_del_num+'-'+str(ant["NUMERO_PROCEDIMENTO"]).strip()+'/'+str(ant["ANO_PROCEDIMENTO"]).strip()+'@'
                str_antecedentes+='Data: '+pan_data+' '+str(ant["HORA_OCORRENCIA"]).strip()+'@'
                str_antecedentes+='Lei: '+str_artigos+'@'
                if data_nasc==None:
                    str_antecedentes+='(busca sem data nascimento)'
                str_antecedentes+='$$'
            print(f'Processou {addOco} antecedentes!')            
        else:
            print('Sem antecedentes encontrados.')
        #cadastra o antecedente na pessoa do concurso
        setCampPessoa("pes_antecedentes",str_antecedentes,str(p['pes_id']))  
print('Busca concluida...')