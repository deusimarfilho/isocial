<div>
    <ul class="breadcrumb">
        <li>
            <a href="#">Ficha - Investigação Social</a>
        </li>
    </ul>
</div>
<div class="row-fluid sortable">
    <div class="box span12">
        <div class="box-header well" data-original-title>
            <h2><i class="icon-edit"></i> Formulário - Investigação Social</h2>
            <div class="box-icon">
                <a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
                <a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
            </div>
        </div>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.0/jquery.mask.js"></script>

        <div class="box-content">
            <form class="form-horizontal" name="formcecint" id="formcecint" action="<?php echo $local; ?>index.php/admin/cecintCadNew" method="post" enctype="multipart/form-data" onsubmit="return false;"> <input type="hidden" name="is_id" id="is_id" value="<?php echo $cecintAt ? $cecintAt["is_id"] : 0; ?>" />
                <fieldset>
                    <ul class="nav nav-tabs" id="myTab">
                        <li><a href="#dad">Dados</a></li>
                        <li><a href="#imagens">Imagens</a></li>



                    </ul>
                    <?php if ($cecintAt) { ?>
                        <legend>Ficha de ID <?php echo $cecintAt["is_id"]; ?></legend>
                    <?php } ?>
                    <div id="myTabContent" class="tab-content">
                        <div class="tab-pane active" id="dad">
                            <div class="control-group" id="campagente">
                                <label class="control-label" for="agente">Agente Responsável</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="agente" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["agente"]);
                                                                                                        } ?>" name="agente" maxlength="45" />
                                    <span class="help-inline" id="msgagente"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campassunto">
                                <label class="control-label" for="assunto">Assunto</label>
                                <div class="controls">
                                    <select class="input-xlarge focused" id="assunto" name="assunto">
                                        <option value="">Selecione</option>
                                        <option value="DEMANDA SSPDS" <?php if ($cecintAt && $cecintAt["assunto"] == "DEMANDA SSPDS") echo 'selected'; ?>>DEMANDA SSPDS</option>
                                        <option value="DEMANDA SENASP" <?php if ($cecintAt && $cecintAt["assunto"] == "DEMANDA SENASP") echo 'selected'; ?>>DEMANDA SENASP</option>
                                        <option value="DEMANDA MP ESTADUAL" <?php if ($cecintAt && $cecintAt["assunto"] == "DEMANDA MP ESTADUAL") echo 'selected'; ?>>DEMANDA MP ESTADUAL</option>
                                        <option value="DEMANDA MP UNIAO" <?php if ($cecintAt && $cecintAt["assunto"] == "DEMANDA MP UNIAO") echo 'selected'; ?>>DEMANDA MP UNIAO</option>
                                        <option value="DEMANDA POLICIA FEDERAL" <?php if ($cecintAt && $cecintAt["assunto"] == "DEMANDA POLICIA FEDERAL") echo 'selected'; ?>>DEMANDA POLICIA FEDERAL</option>
                                        <option value="DEMANDA/OUTROS" <?php if ($cecintAt && $cecintAt["assunto"] == "DEMANDA/OUTROS") echo 'selected'; ?>>DEMANDA/OUTROS</option>
                                        <option value="RECRUTAMENTO/COIN" <?php if ($cecintAt && $cecintAt["assunto"] == "RECRUTAMENTO/COIN") echo 'selected'; ?>>RECRUTAMENTO/COIN</option>
                                        <option value="RECRUTAMENTO/ASINT" <?php if ($cecintAt && $cecintAt["assunto"] == "RECRUTAMENTO/ASINT") echo 'selected'; ?>>RECRUTAMENTO/ASINT</option>
                                        <option value="RECRUTAMENTO/DIP" <?php if ($cecintAt && $cecintAt["assunto"] == "RECRUTAMENTO/DIP") echo 'selected'; ?>>RECRUTAMENTO/DIP</option>
                                        <option value="RECRUTAMENTO/COI-BM" <?php if ($cecintAt && $cecintAt["assunto"] == "RECRUTAMENTO/COI-BM") echo 'selected'; ?>>RECRUTAMENTO/COI-BM</option>
                                        <option value="CURSO" <?php if ($cecintAt && $cecintAt["assunto"] == "CURSO") echo 'selected'; ?>>CURSO</option>


                                    </select>
                                    <span class="help-inline" id="msgassunto"></span>
                                </div>
                            </div>

                            <div class="control-group" id="campdata_ini">
                                <label class="control-label" for="data_ini">Data</label>
                                <div class="controls">
                                    <input class="input-xlarge focused datepicker dtt" id="data_ini" type="text" value="<?php if ($cecintAt) {
                                                                                                                            echo $this->utilidades->dataBr($cecintAt["data_ini"]);
                                                                                                                        } ?>" name="data_ini" autocomplete="off" />
                                    <span class="help-inline" id="msgdata_ini"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camporigem">
                                <label class="control-label" for="origem">Origem</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="origem" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["origem"]);
                                                                                                        } ?>" name="origem" maxlength="45" />
                                    <span class="help-inline" id="msgorigem"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campdestino">
                                <label class="control-label" for="destino">Destino</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="destino" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $this->utilidades->mostrarAcentos($cecintAt["destino"]);
                                                                                                            } ?>" name="destino" maxlength="45" />
                                    <span class="help-inline" id="msgdestino"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campindicacao">
                                <label class="control-label" for="indicacao">Indicação</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="indicacao" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $this->utilidades->mostrarAcentos($cecintAt["indicacao"]);
                                                                                                            } ?>" name="indicacao" />
                                    <span class="help-inline" id="msgindicacao"></span>
                                </div>
                            </div>


                            <hr>
                            <div class="control-group" id="campstatus_entre">
                                <label class="control-label" for="status_entre"><b>Recomendação Entrevista</b></label>
                                <div class="controls">
                                    <select class="input-xlarge focused" id="status_entre" name="status_entre" onchange="toggleInput('status_entre', 'comentario_entre')">
                                        <option value="">Selecione</option>
                                        <option value="APTO" <?php if (isset($cecintAt["status_entre"]) && $cecintAt["status_entre"] === "APTO") echo 'selected'; ?>>APTO</option>
                                        <option value="INAPTO" <?php if (isset($cecintAt["status_entre"]) && $cecintAt["status_entre"] === "INAPTO") echo 'selected'; ?>>INAPTO</option>
                                    </select>
                                    <span class="help-inline" id="msgstatus_entre"></span>
                                </div>

                            </div>

                            <div class="control-group" id="campstatus_is">
                                <label class="control-label" for="status_is"><b>Recomendação Coletas</b></label>
                                <div class="controls">
                                    <select class="input-xlarge focused" id="status_is" name="status_is" onchange="toggleInput('status_is', 'comentario_is')">
                                        <option value="">Selecione</option>
                                        <option value="COM ALTERACAO" <?php if (isset($cecintAt["status_is"]) && $cecintAt["status_is"] === "COM ALTERACAO") echo 'selected'; ?>>COM ALTERAÇÃO</option>
                                        <option value="SEM ALTERACAO" <?php if (isset($cecintAt["status_is"]) && $cecintAt["status_is"] === "SEM ALTERACAO") echo 'selected'; ?>>SEM ALTERAÇÃO</option>
                                    </select>
                                    <span class="help-inline" id="msgstatus_is"></span>
                                </div>

                            </div>

                            <div class="control-group" id="campalteracoes">
                                <label class="control-label" for="alteracoes"><b>Alterações</b></label>
                                <div class="controls">
                                    <textarea id="alteracoes" name="alteracoes" style="width: 100%; min-height: 100px;">
            <?php if ($cecintAt) {
                echo $this->utilidades->mostrarAcentos($cecintAt["alteracoes"]);
            } ?>
        </textarea>
                                    <span class="help-inline" id="msgalteracoes"></span>
                                </div>
                            </div>

                            <hr>
                            <script>
                                $(document).ready(function() {
                                    $("#alteracoes").cleditor({
                                        width: '40%',
                                        height: 200,
                                        controls: "bold italic underline | color highlight removeformat | bullets numbering | undo redo | source"
                                    });
                                    $("#info_importantes").cleditor({
                                        width: '40%',
                                        height: 200,
                                        controls: "bold italic underline | color highlight removeformat | bullets numbering | undo redo | source"
                                    });
                                });
                            </script>

                            <div class="control-group" id="campposto">
                                <label class="control-label" for="posto">Posto/Graduação/Cargo</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="posto" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["posto"]);
                                                                                                        } ?>" name="posto" maxlength="45" />
                                    <span class="help-inline" id="msgposto"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camppol_tipo">
                                <label class="control-label" for="pol_tipo">Orgão de Origem</label>
                                <div class="controls">
                                    <select class="input-xlarge focused" id="pol_tipo" name="pol_tipo">
                                        <option value="" disabled selected>Selecione</option>
                                        <option value="POLICIA MILITAR" <?php if ($cecintAt && $cecintAt['pol_tipo'] == 'POLICIA MILITAR') echo 'selected'; ?>>POLICIA MILITAR</option>
                                        <option value="POLICIA CIVIL" <?php if ($cecintAt && $cecintAt['pol_tipo'] == 'POLICIA CIVIL') echo 'selected'; ?>>POLICIA CIVIL</option>
                                        <option value="BOMBEIRO MILITAR" <?php if ($cecintAt && $cecintAt['pol_tipo'] == 'BOMBEIRO MILITAR') echo 'selected'; ?>>BOMBEIRO MILITAR</option>
                                        <option value="POLICIAL PENAL" <?php if ($cecintAt && $cecintAt['pol_tipo'] == 'POLICIAL PENAL') echo 'selected'; ?>>POLICIAL PENAL</option>
                                        <option value="PEFOCE" <?php if ($cecintAt && $cecintAt['pol_tipo'] == 'PEFOCE') echo 'selected'; ?>>PEFOCE</option>
                                        <option value="TERCEIRIZADO" <?php if ($cecintAt && $cecintAt['pol_tipo'] == 'TERCEIRIZADO') echo 'selected'; ?>>TERCEIRIZADO</option>
                                        <option value="OUTROS" <?php if ($cecintAt && $cecintAt['pol_tipo'] == 'OUTROS') echo 'selected'; ?>>OUTROS</option>
                                    </select>
                                    <span class="help-inline" id="msgpol_tipo"></span>
                                </div>
                            </div>




                            <div class="control-group" id="campnome">
                                <label class="control-label" for="nome">Nome</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="nome" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["nome"]);
                                                                                                        } ?>" name="nome" />
                                    <span class="help-inline" id="msgnome"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campcpf">
                                <label class="control-label" for="cpf">CPF</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="cpf" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $cecintAt["cpf"];
                                                                                                        } ?>" name="cpf" />
                                    <span class="help-inline" id="msgcpf"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campguerra">
                                <label class="control-label" for="guerra">Nome de Guerra</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="guerra" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["guerra"]);
                                                                                                        } ?>" name="guerra" maxlength="45" />
                                    <span class="help-inline" id="msgguerra"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campnumero">
                                <label class="control-label" for="numero">Nº na Polícia</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="numero" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $cecintAt["numero"];
                                                                                                        } ?>" name="numero" maxlength="45" />
                                    <span class="help-inline" id="msgnumero"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campmatricula">
                                <label class="control-label" for="matricula">Matricula</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="matricula" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $cecintAt["matricula"];
                                                                                                            } ?>" name="matricula" maxlength="45" />
                                    <span class="help-inline" id="msgmatricula"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campdata_admissao">
                                <label class="control-label" for="data_admissao">Data de Admissao</label>
                                <div class="controls">
                                    <input class="input-xlarge focused datepicker dtt" id="data_admissao" type="text" value="<?php if ($cecintAt) {
                                                                                                                                    echo $this->utilidades->dataBr($cecintAt["data_admissao"]);
                                                                                                                                } ?>" name="data_admissao" />
                                    <span class="help-inline" id="msgdata_admissao"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camptempo_serv">
                                <label class="control-label" for="tempo_serv">Tempo de Serviço</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="tempo_serv" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $cecintAt["tempo_serv"];
                                                                                                            } ?>" name="tempo_serv" maxlength="45" />
                                    <span class="help-inline" id="msgtempo_serv"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campcomportamento">
                                <label class="control-label" for="comportamento">Comportamento na Polícia</label>
                                <div class="controls">
                                    <select class="input-xlarge" id="comportamento" name="comportamento">
                                        <option value="">Selecione o comportamento</option>
                                        <option value="EXCELENTE" <?php if ($cecintAt && $this->utilidades->mostrarAcentos($cecintAt["comportamento"]) == "EXCELENTE") echo 'selected'; ?>>EXCELENTE</option>
                                        <option value="ÓTIMO" <?php if ($cecintAt && $this->utilidades->mostrarAcentos($cecintAt["comportamento"]) == "ÓTIMO") echo 'selected'; ?>>ÓTIMO</option>
                                        <option value="BOM" <?php if ($cecintAt && $this->utilidades->mostrarAcentos($cecintAt["comportamento"]) == "BOM") echo 'selected'; ?>>BOM</option>
                                        <option value="REGULAR" <?php if ($cecintAt && $this->utilidades->mostrarAcentos($cecintAt["comportamento"]) == "REGULAR") echo 'selected'; ?>>REGULAR</option>
                                        <option value="MAU" <?php if ($cecintAt && $this->utilidades->mostrarAcentos($cecintAt["comportamento"]) == "MAU") echo 'selected'; ?>>MAU</option>
                                    </select>
                                    <span class="help-inline" id="msgcomportamento"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camplotacao">
                                <label class="control-label" for="lotacao">Lotacao Atual</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="lotacao" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $this->utilidades->mostrarAcentos($cecintAt["lotacao"]);
                                                                                                            } ?>" name="lotacao" maxlength="45" />
                                    <span class="help-inline" id="msglotacao"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campdata_nascimento">
                                <label class="control-label" for="data_nascimento">Data de Nascimento</label>
                                <div class="controls">
                                    <input class="input-xlarge focused datepicker dtt" id="data_nascimento" type="text" value="<?php if ($cecintAt) {
                                                                                                                                    echo $this->utilidades->dataBr($cecintAt["data_nascimento"]);
                                                                                                                                } ?>" name="data_nascimento" />
                                    <span class="help-inline" id="msgdata_nascimento"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campgrau">
                                <label class="control-label" for="grau">Grau de instrução</label>
                                <div class="controls">
                                    <select class="input-xlarge" id="grau" name="grau">
                                        <option value="">Selecione o grau de instrução</option>
                                        <option value="ENSINO FUNDAMENTAL" <?php if ($cecintAt && $cecintAt["grau"] == "ENSINO FUNDAMENTAL") echo 'selected'; ?>>ENSINO FUNDAMENTAL</option>
                                        <option value="ENSINO FUNDAMENTAL INCOMPLETO" <?php if ($cecintAt && $cecintAt["grau"] == "ENSINO FUNDAMENTAL INCOMPLETO") echo 'selected'; ?>>ENSINO FUNDAMENTAL INCOMPLETO</option>
                                        <option value="ENSINO MEDIO" <?php if ($cecintAt && $cecintAt["grau"] == "ENSINO MEDIO") echo 'selected'; ?>>ENSINO MÉDIO</option>
                                        <option value="ENSINO MEDIO INCOMPLETO" <?php if ($cecintAt && $cecintAt["grau"] == "ENSINO MEDIO INCOMPLETO") echo 'selected'; ?>>ENSINO MÉDIO INCOMPLETO</option>
                                        <option value="ENSINO SUPERIOR" <?php if ($cecintAt && $cecintAt["grau"] == "ENSINO SUPERIOR") echo 'selected'; ?>>ENSINO SUPERIOR</option>
                                        <option value="ENSINO SUPERIOR INCOMPLETO" <?php if ($cecintAt && $cecintAt["grau"] == "ENSINO SUPERIOR INCOMPLETO") echo 'selected'; ?>>ENSINO SUPERIOR INCOMPLETO</option>
                                    </select>
                                    <span class="help-inline" id="msggrau"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campnacionalidade">
                                <label class="control-label" for="nacionalidade">Nacionalidade</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="nacionalidade" type="text" value="<?php if ($cecintAt) {
                                                                                                                    echo $cecintAt["nacionalidade"];
                                                                                                                } ?>" name="nacionalidade" maxlength="45" />
                                    <span class="help-inline" id="msgnacionalidade"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campnaturalidade">
                                <label class="control-label" for="nacionalidade">Naturalidade</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="naturalidade" type="text" value="<?php if ($cecintAt) {
                                                                                                                    echo $this->utilidades->mostrarAcentos($cecintAt["naturalidade"]);
                                                                                                                } ?>" name="naturalidade" maxlength="45" />
                                    <span class="help-inline" id="msgnacionalidade"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campmae">
                                <label class="control-label" for="mae">Nome da Mãe</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="mae" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["mae"]);
                                                                                                        } ?>" name="mae" />
                                    <span class="help-inline" id="msgmae"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camppai">
                                <label class="control-label" for="pai">Nome do Pai</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="pai" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["pai"]);
                                                                                                        } ?>" name="pai" />
                                    <span class="help-inline" id="msgpai"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campestado_civil">
                                <label class="control-label" for="estado_civil">Estado Civil</label>
                                <div class="controls">
                                    <select class="input-xlarge" id="estado_civil" name="estado_civil">
                                        <option value="">Selecione o estado civil</option>
                                        <option value="SOLTEIRO(A)" <?php if ($cecintAt && $cecintAt["estado_civil"] == "SOLTEIRO(A)") echo 'selected'; ?>>SOLTEIRO(A)</option>
                                        <option value="CASADO(A)" <?php if ($cecintAt && $cecintAt["estado_civil"] == "CASADO(A)") echo 'selected'; ?>>CASADO(A)</option>
                                        <option value="DIVORCIADO(A)" <?php if ($cecintAt && $cecintAt["estado_civil"] == "DIVORCIADO(A)") echo 'selected'; ?>>DIVORCIADO(A)</option>
                                        <option value="VIÚVO(A)" <?php if ($cecintAt && $cecintAt["estado_civil"] == "VIÚVO(A)") echo 'selected'; ?>>VIÚVO(A)</option>
                                    </select>
                                    <span class="help-inline" id="msgestado_civil"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camprg">
                                <label class="control-label" for="rg">Nº do RG</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="rg" type="number" value="<?php if ($cecintAt) {
                                                                                                            echo $cecintAt["rg"];
                                                                                                        } ?>" name="rg" maxlength="45" />
                                    <span class="help-inline" id="msgrg"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camporgao_exp">
                                <label class="control-label" for="orgao_exp">Orgão Expeditor</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="orgao_exp" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $cecintAt["orgao_exp"];
                                                                                                            } ?>" name="orgao_exp" maxlength="45" />
                                    <span class="help-inline" id="msgorgao_exp"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camptelefone">
                                <label class="control-label" for="telefone">Nº de Telefone</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="telefone" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $cecintAt["telefone"];
                                                                                                            } ?>" name="telefone" maxlength="45" />
                                    <span class="help-inline" id="msgtelefone"></span>
                                </div>
                            </div>
                            <div class="control-group" id="camprua">
                                <label class="control-label" for="rua">Endereço</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="rua" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["rua"]);
                                                                                                        } ?>" name="rua" />
                                    <span class="help-inline" id="msgrua"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campnumero_casa">
                                <label class="control-label" for="numero_casa">Número da casa</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="numero_casa" type="text" value="<?php if ($cecintAt) {
                                                                                                                    echo $cecintAt["numero_casa"];
                                                                                                                } ?>" name="numero_casa" maxlength="45" />
                                    <span class="help-inline" id="msgnumero_casa"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campcomplemento">
                                <label class="control-label" for="complemento">Complemento</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="complemento" type="text" value="<?php if ($cecintAt) {
                                                                                                                    echo $this->utilidades->mostrarAcentos($cecintAt["complemento"]);
                                                                                                                } ?>" name="complemento" />
                                    <span class="help-inline" id="msgcomplemento"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campbairro">
                                <label class="control-label" for="bairro">Bairro</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="bairro" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["bairro"]);
                                                                                                        } ?>" name="bairro" maxlength="45" />
                                    <span class="help-inline" id="msgbairro"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campcidade">
                                <label class="control-label" for="cidade">Cidade</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="cidade" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $this->utilidades->mostrarAcentos($cecintAt["cidade"]);
                                                                                                        } ?>" name="cidade" maxlength="45" />
                                    <span class="help-inline" id="msgcidade"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campcep">
                                <label class="control-label" for="cep">CEP</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="cep" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $cecintAt["cep"];
                                                                                                        } ?>" name="cep" maxlength="45" />
                                    <span class="help-inline" id="msgcep"></span>
                                </div>
                            </div>

                            <div class="control-group" id="campcnh">
                                <label class="control-label" for="cnh">CNH</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="cnh" type="text" value="<?php if ($cecintAt) {
                                                                                                            echo $cecintAt["cnh"];
                                                                                                        } ?>" name="cnh" />
                                    <span class="help-inline" id="msgcnh"></span>
                                </div>
                            </div>
                            <!--
                            <div class="control-group" id="camprenach">
                                <label class="control-label" for="renach">Renach</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="renach" type="text" value="<?php //if ($cecintAt) {
                                                                                                        //echo $cecintAt["renach"];
                                                                                                        //} 
                                                                                                        ?>" name="renach" />
                                    <span class="help-inline" id="msgrenach"></span>
                                </div>
                            </div>-->

                            <div class="control-group" id="campcategoria">
                                <label class="control-label" for="categoria">Categoria</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="categoria" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $cecintAt["categoria"];
                                                                                                            } ?>" name="categoria" maxlength="45" />
                                    <span class="help-inline" id="msgcategoria"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campvalidade">
                                <label class="control-label" for="validade">Validade</label>
                                <div class="controls">
                                    <input class="input-xlarge focused datepicker dtt" id="validade" type="text" value="<?php if ($cecintAt) {
                                                                                                                            echo $this->utilidades->dataBr($cecintAt["validade"]);
                                                                                                                        } ?>" name="validade" />
                                    <span class="help-inline" id="msgvalidade"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campveiculos">
                                <label class="control-label" for="veiculos">Veiculos</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="veiculos" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $this->utilidades->mostrarAcentos($cecintAt["veiculos"]);
                                                                                                            } ?>" name="veiculos" />
                                    <span class="help-inline" id="msgveiculos"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campparentes">
                                <label class="control-label" for="parentes">Parentes na Policia</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="parentes" type="text" value="<?php if ($cecintAt) {
                                                                                                                echo $this->utilidades->mostrarAcentos($cecintAt["parentes"]);
                                                                                                            } ?>" name="parentes" />
                                    <span class="help-inline" id="msgparentes"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campinfo_importantes">
                                <label class="control-label" for="info_importantes"><b>Informações Importantes</b></label>
                                <div class="controls">
                                    <textarea id="info_importantes" name="info_importantes" style="width: 100%; min-height: 100px;">
            <?php if ($cecintAt) {
                echo $this->utilidades->mostrarAcentos($cecintAt["info_importantes"]);
            } ?>
        </textarea>
                                    <span class="help-inline" id="msgnfo_importantes"></span>
                                </div>
                            </div>
                            <div class="control-group" id="campredes_sociais">
                                <label class="control-label" for="redes_sociais">Redes Sociais</label>
                                <div class="controls">
                                    <input class="input-xlarge focused " id="redes_sociais" type="text" value="<?php if ($cecintAt) {
                                                                                                                    echo $this->utilidades->mostrarAcentos($cecintAt["redes_sociais"]);
                                                                                                                } ?>" name="redes_sociais" />
                                    <span class="help-inline" id="msgredes_sociais"></span>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                var $seuCampoCpf = $("#cpf");
                                $seuCampoCpf.mask('000.000.000-00', {
                                    reverse: true
                                });
                            });

                            $(document).ready(function() {
                                var $matricula = $("#matricula");
                                $matricula.mask('000.000-0-A', {
                                    reverse: true,
                                    translation: {
                                        'A': {
                                            pattern: /[0-9x]/
                                        } // Aceita números (0-9) ou 'X'
                                    }
                                });
                            });

                            $(document).ready(function() {
                                var $cep = $("#cep");
                                $cep.mask('00.000-000', {
                                    reverse: true
                                });
                            });
                        </script>

                        <!-- FOTOS -->

                        <div class="tab-pane active" id="imagens">
                            <div class="tab-pane active" id="cole">
                                <!--Coletas-->
                                <fieldset>
                                    <legend> Coletas, Pesquisas sobre o candidato
                                        <button type="button" class="btn btn-primary" onclick="addColeta()">Adicionar +</button>
                                    </legend>
                                </fieldset>
                                <span style="font-size:11px;color:red">*Somente fotos jpg/png/pdf</span>
                                <table class="table table-bordered table-striped table-condensed">
                                    <thead>
                                        <tr style="background:#696969;color:#FFF8DC">
                                            <th width="30%">Arquivo</th>
                                            <th width="65%">Nome</th>
                                            <th width="5%"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="addcoletas">
                                        <?php
                                        if ($cecintAt) {
                                            if ($cecintAt["coletas"]) {
                                                $pos = 1;
                                                foreach ($cecintAt["coletas"]  as $c) {
                                        ?>
                                                    <tr>
                                                        <td class="center">
                                                            <?php if (preg_match("/jpg|png|JPG|JPEG|PNG/i", $c["col_img"])) { ?>
                                                                <img src="<?php echo $local . $c["col_img"]; ?>" title="<?php echo $this->utilidades->mostrarAcentos($c["col_nome"]); ?>" width="120" />
                                                            <?php } else if (preg_match("/pdf|PDF/i", $c["col_img"])) { ?>
                                                                <img src="<?php echo $local . "assets/images/pdf.png"; ?>" title="<?php echo $this->utilidades->mostrarAcentos($c["col_nome"]); ?>" width="120" />
                                                            <?php } ?>
                                                            <input class="input-file uniform_on" name="coleta_foto_<?php echo $pos; ?>" type="file" />

                                                            <a href="<?php echo $local; ?>index.php/Admin/baixarColetaCecint/<?php echo $c["col_id"]; ?>" title="ARQUIVO">BAIXAR</a>
                                                        </td>
                                                        <td class="center">
                                                            <input class="input-xlarge focused " type="text" value="<?php echo $this->utilidades->mostrarAcentos($c["col_nome"]); ?>" name="coleta_nome[<?php echo $pos; ?>]" maxlength="255" placeholder="Nome">
                                                        </td>
                                                        <td class="center">
                                                            <i class="icon-trash" style="cursor:pointer" onclick="removeColeta(<?php echo $pos; ?>,$(this).parent().parent());" title="Remover"></i>
                                                            <input type="hidden" value="<?php echo $c["col_id"]; ?>" name="coleta_id[<?php echo $pos; ?>]" class="addcoletas" />
                                                        </td>
                                                    </tr>
                                        <?php $pos += 1;
                                                }
                                            }
                                        } ?>
                                    </tbody>
                                </table>
                                <!-- fim coletas -->
                            </div>
                        </div>



                        <div class="form-actions">
                            <button type="button" class="btn btn-primary" onclick="cadcecint()">Salvar</button>
                            <button type="reset" class="btn" onclick="window.location = '<?php echo $local; ?>index.php/admin/cecint'; ">Cancel</button>
                        </div>
                </fieldset>
                <script>
                    function addColeta() {
                        // Pega o maior índice atual e soma 1
                        let maxIndex = 0;
                        $('input[name^="coleta_nome["]').each(function() {
                            const match = $(this).attr('name').match(/\[(\d+)\]/);
                            if (match) {
                                const idx = parseInt(match[1]);
                                if (idx > maxIndex) maxIndex = idx;
                            }
                        });
                        const nextIndex = maxIndex + 1;

                        const html = `
        <tr>
            <td class="center">
                <input class="input-file uniform_on" name="coleta_foto_${nextIndex}" type="file" />
            </td>
            <td class="center">
                <input class="input-xlarge focused" type="text" name="coleta_nome[${nextIndex}]" maxlength="255" placeholder="Nome">
            </td>
            <td class="center">
                <i class="icon-trash" style="cursor:pointer" onclick="removeColeta(${nextIndex}, $(this).closest('tr'));" title="Remover"></i>
                <input type="hidden" name="coleta_id[${nextIndex}]" value="" class="addcoletas" />
            </td>
        </tr>`;

                        $('#addcoletas').append(html);
                    }


                    function excluirFoto(campo) {
                        if (confirm('Tem certeza que deseja excluir esta foto?')) {
                            // Enviar uma requisição AJAX para o servidor
                            var xhr = new XMLHttpRequest();
                            xhr.open('POST', '<?php echo $local; ?>index.php/admin/excluir/', true); // Altere para o caminho correto
                            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                            xhr.onreadystatechange = function() {
                                if (xhr.readyState === XMLHttpRequest.DONE) {
                                    if (xhr.status === 200) {
                                        // Supondo que o servidor retorne um JSON com uma mensagem de sucesso
                                        var response = JSON.parse(xhr.responseText);
                                        if (response.status === 'success') {
                                            // Remover a imagem e o botão de exclusão do DOM
                                            document.getElementById('camp' + campo).innerHTML = `
                            <label class="control-label" for="${campo}">${campo}</label>
                            <div class="controls">
                                <input type="file" id="${campo}" name="${campo}" accept=".jpg, .jpeg, .png" style="width:350px;" />
                                <span class="help-inline" id="msg${campo}"></span>
                            </div>
                        `;
                                        } else {
                                            alert('Erro ao excluir a foto: ' + response.message);
                                        }
                                    } else {
                                        alert('Imagem excluida com sucesso.');
                                    }
                                }
                            };

                            // Enviar o campo da foto a ser excluída e o is_id
                            var is_id = '<?php echo $cecintAt["is_id"]; ?>'; // Certifique-se de que o is_id está disponível no seu contexto
                            xhr.send('campo=' + encodeURIComponent(campo) + '&is_id=' + encodeURIComponent(is_id));
                        }
                    }

                    function removeColeta(pos, tr) {
                        var $tr = $(tr); // Converta para jQuery object
                        var coleta_id = $tr.find('input[name^="coleta_id"]').val();

                        if (confirm('Tem certeza que deseja excluir esta coleta?')) {
                            $.post('<?php echo $local; ?>index.php/admin/deleteColetas', {
                                id: coleta_id
                            }, function(response) {
                                if (response.success) {
                                    $tr.remove();
                                } else {
                                    alert(response.message || 'Erro ao remover coleta');
                                    location.reload(); // Recarrega se houver erro
                                }
                            }, 'json').fail(function() {
                                alert('Imagem excluida com sucesso!');
                            });
                        }
                    }
                </script>
            </form>
        </div>
    </div><!--/span-->
</div><!--/row-->