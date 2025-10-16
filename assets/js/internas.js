function FormataCpfCgc(campo, tammax, teclapres, frmName) {
	if (frmName == undefined) frmName = "form";
	nmCampo = eval("document." + frmName + "." + campo);
	if (nmCampo) {
		vr = limpaCampo(nmCampo.value);
		if (vr.length <= 11) {
			FormataCpf(campo, tammax, teclapres, frmName)
		} else {
			FormataCgc(campo, tammax, teclapres, frmName)
		}
	}
}

function FormataCpf(campo, tammax, teclapres, frmName) {
	if (frmName == undefined) frmName = "form";
	nmCampo = eval("document." + frmName + "." + campo);
	if (nmCampo) {
		var tecla = teclapres.keyCode;
		vr = limpaCampo(nmCampo.value);
		tam = vr.length + 1;

		if (tam > 3) {
			vr = vr.substr(0, 3) + '.' + vr.substr(3);
			if (tam > 6)
				vr = vr.substr(0, 7) + '.' + vr.substr(7);
			if (tam > 9)
				vr = vr.substr(0, 11) + '-' + vr.substr(11);
		}
		nmCampo.value = vr;
	}
}

function FormataCgc(campo, tammax, teclapres, frmName) {
	if (frmName == undefined) frmName = "form";
	nmCampo = eval("document." + frmName + "." + campo);
	if (nmCampo) {
		var tecla = teclapres.keyCode;
		vr = limpaCampo(nmCampo.value);
		tam = vr.length + 1;

		if (tam > 2) {
			vr = vr.substr(0, 2) + '.' + vr.substr(2);
			if (tam > 5)
				vr = vr.substr(0, 6) + '.' + vr.substr(6);
			if (tam > 8)
				vr = vr.substr(0, 10) + '/' + vr.substr(10);
			if (tam > 12)
				vr = vr.substr(0, 15) + '-' + vr.substr(15);
		}
		nmCampo.value = vr;
	}
}

function veriFon(camp) {
	if (camp.value.length < 13) {
		camp.value = "";
	} else if (camp.value.length > 14 && camp.value.length < 15) {
		camp.value = "";
	}
}
function FormataFonImei(campo, tammax, teclapres, frmName) {
	if (frmName == undefined) frmName = "form";
	nmCampo = eval("document." + frmName + "." + campo);
	if (nmCampo) {
		vr = limpaCampo(nmCampo.value);
		if (vr.length <= 11) {
			FormataFon(campo, tammax, teclapres, frmName)
		} else {
			//FormataImei(campo,tammax,teclapres,frmName)
		}
	}
}

function FormataFon(campo, tammax, teclapres, frmName) {
	if (frmName == undefined) frmName = "form";
	nmCampo = eval("document." + frmName + "." + campo);
	if (nmCampo) {
		var tecla = teclapres.keyCode;
		vr = limpaCampo(nmCampo.value);
		tam = vr.length + 1;
		vr = "(" + vr;
		if (tam > 2) {
			vr = vr.substr(0, 3) + ') ' + vr.substr(3);
		}
		nmCampo.value = vr;
	}
}

function FormataImei(campo, tammax, teclapres, frmName) {
	if (frmName == undefined) frmName = "form";
	nmCampo = eval("document." + frmName + "." + campo);
	if (nmCampo) {
		var tecla = teclapres.keyCode;
		vr = limpaCampo(nmCampo.value);
		tam = vr.length + 1;
		if (tam > 12)
			vr = vr.substr(0, 15);
		nmCampo.value = vr;
	}
}
function limpaCampo(valor) {
	// Retira os simbolos de um campo, retornando apenas os seus digitos
	var numeros = "0123456789";
	var cont = 0;
	while (cont < valor.length) {
		if (numeros.indexOf(valor.charAt(cont)) < 0)
			valor = valor.substr(0, cont) + valor.substr(cont + 1);
		else
			cont++;
	}
	return valor;
}

function validaNumeros2(campo, event) {
	var BACKSPACE = 8;
	var key;
	var tecla;

	CheckTAB = 9;
	if (navigator.appName.indexOf("Netscape") != -1)
		tecla = event.which;
	else
		tecla = event.keyCode;

	key = String.fromCharCode(tecla);

	if (tecla == 13) return false;

	if (tecla == BACKSPACE) return true;

	if (tecla == CheckTAB) return true;

	if (tecla == 0) return true;

	return (numerico2(key));
} // fim da funcao validaTecla 

function validaNumeros(campo, event) {
  const key = event.key;
  const currentValue = campo.value;
  const cursorPosition = campo.selectionStart;
  const selectionEnd = campo.selectionEnd;
  // 1. Lógica da vírgula (sem alterações)
  if (key === ',') {
    if (currentValue.includes(',')) {
      event.preventDefault();
      return false;
    }
    return true;
  }
  // 2. Permite teclas de controle (sem alterações)
  if (event.ctrlKey || event.altKey || key.length > 1) {
    return true;
  }
  // 3. Bloqueia 'Enter' (sem alterações)
  if (key === 'Enter') {
    event.preventDefault();
    return false;
  }  
  // 4. Permite apenas dígitos a partir daqui
  const isDigit = /[0-9]/.test(key);
  if (!isDigit) {
    event.preventDefault();
    return false;
  }
  // 5. NOVA LÓGICA: Limitar casas decimais
  // Só executa se uma vírgula já existir no campo
  if (currentValue.includes(',')) {
    const parts = currentValue.split(',');
    const decimalPart = parts[1];
    // Se já existem 3 ou mais casas decimais...
    if (decimalPart && decimalPart.length >= 3) {      
      // ...e o usuário NÃO está substituindo um texto selecionado...
      if (cursorPosition === selectionEnd) {
        // ...e o cursor está DEPOIS da vírgula...
        if (cursorPosition > currentValue.indexOf(',')) {          
          // ...então, bloqueia a digitação.
          event.preventDefault();
          return false;
        }
      }
    }
  }
  // Se passou por todas as validações, permite a tecla.
  return true;
} // fim da funcao validaTecla 

function numerico(caractere) {
	var strValidos = "0123456789,";
	if (strValidos.indexOf(caractere) == -1) return false;
	return true;
}

function Maiusculas(id) {
	$("#" + id).val($("#" + id).val().toUpperCase());

}

function Minusculas(id) {
	$("#" + id).val($("#" + id).val().toLowerCase());

}

function numerico2(caractere) {
	var strValidos = "0123456789";
	if (strValidos.indexOf(caractere) == -1) return false;
	return true;
}
function ajaxXml(destino, servidor, param, form, frase, antes, erro) {
	if (form) {
		form_string = $("#" + form).serialize();
		eval("form = document." + form + ";");
	} else {
		form_string = "";
	}
	$.ajax({
		type: "POST",
		url: servidor,
		dataType: "xml",
		data: param + "&" + form_string,
		success: function (msg) {
			var retorno = msg.getElementsByTagName('retorno')[0];
			if (retorno.getElementsByTagName('msg')[0].firstChild.nodeValue == '1') {
				if (frase == 1) {
					//$.msgbox(retorno.getElementsByTagName('alerta')[0].firstChild.nodeValue, {type: "info"});	
					eval(destino);

				} else {
					eval(destino);
				}
				if (form) {
					mudaCampos(form, 1);
				}
				//fechaCar();

			} else {
				//$.msgbox(retorno.getElementsByTagName('alerta')[0].firstChild.nodeValue, {type: "error"});
				eval(erro);
				if (form) {
					mudaCampos(form, 1);
				}
				//fechaCar();

			}
		},
		error: function () {
			//$.msgbox(retorno.getElementsByTagName('alerta')[0].firstChild.nodeValue, {type: "error"});						 				
			if (form) {
				mudaCampos(form, 1);
			}
			//fechaCar();

		},
		beforeSend: function () {
			if (form) {
				//mudaCampos(form,0);
			}
			//abreCar();
			eval(antes);
		}
	});
}

function ajaxHtml(local, servidor, param, carr) {
	$.ajax({
		type: "POST",
		url: servidor,
		dataType: "html",
		data: param,
		success: function (msg) {
			if (msg) {
				$('#' + local).html(msg);

			} else {
				$('#' + local).html('Erro servidor!');
			}
		},
		error: function () {
			$('#' + local).html('Erro servidor!');

		},
		beforeSend: function () {
			if (carr) {
				$('#' + local).html('Carregando...');
			}
		}
	});
}

function ajaxHtml2(local, servidor, param, antes, depois, erro) {
	$.ajax({
		type: "POST",
		url: servidor,
		dataType: "html",
		data: param,
		success: function (msg) {
			if (msg) {
				$('#' + local).html(msg);
				eval(depois);
			} else {
				$('#' + local).html('Erro servidor!');
				eval(erro);
			}
		},
		error: function () {
			$('#' + local).html('Erro servidor!');
			eval(erro);
		},
		beforeSend: function () {
			eval(antes);
		}
	});
}

function ajaxHtmlAppend(local, servidor, param, carr) {
	$.ajax({
		type: "POST",
		url: servidor,
		dataType: "html",
		data: param,
		success: function (msg) {
			if (msg) {
				$('#' + local).append(msg);

			} else {
				//$('#'+local).html('Erro servidor!');
			}
			$('#loading').remove();
		},
		error: function () {
			$('#loading').remove();

		},
		beforeSend: function () {
			$('#content').parent().append('<div id="loading" class="center" style="position:absolute;position:fixed;left:50%;top:50%">Loading...<div class="center"></div></div>');
			if (carr) {

			}
		}
	});
}


function mudaCampos(formulario, acao) {
	var action;
	action = acao == '0' ? true : false;
	for (i = 0; i < formulario.length; i++) {
		formulario.elements[i].disabled = action;
	}
}

function popup(caminho, h, w, title) {
	window.open(caminho, title, 'toolbar=no,location=no,status=no,directories=no,menubar=yes,scrollbars=yes,copyhistory=no,resizable=no,width=' + w + ',height=' + h);
}

function popup2(caminho, w, h) {
	window.open(caminho, 'Impressao', 'toolbar=no,location=no,status=no,directories=no,menubar=yes,scrollbars=yes,copyhistory=no,resizable=no,width=' + w + ',height=' + h);
}

function validaEmailBO(email) {
	if (!(/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(email.val()))) {
		return false;
	}
	return true;
}

function deleteUsuario(id) {
	if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
		window.location = localGer + "index.php/Admin/deleteUsuario/" + id;
	}
}

function cadUsuario() {
	$("#campusu_nome").attr("class", "control-group");
	$("#campusu_login").attr("class", "control-group");
	$("#campusu_senha").attr("class", "control-group");
	$(".help-inline").html("");
	if (!$("#usu_nome").val()) {
		$("#msgusu_nome").html("Campo obrigatório!");
		$("#campusu_nome").attr("class", "control-group error");
		alert("Campo nome obrigatório!");
		$("#usu_nome").focus();
		return false;
	} else if (!$("#usu_login").val()) {
		$("#msgusu_login").html("Campo obrigatório!");
		$("#campusu_login").attr("class", "control-group error");
		alert("Campo login obrigatório!");
		$("#usu_login").focus();
		return false;
	} else if (!$("#usu_senha").val()) {
		$("#msgusu_senha").html("Campo obrigatório!");
		$("#campusu_senha").attr("class", "control-group error");
		alert("Campo senha obrigatório!");
		$("#usu_senha").focus();
		return false;
	} else {
		var ret = testaSenha($("#usu_senha").val());
		if (ret) {
			document.formUsuario.submit();
		} else {
			alert('Favor informe uma senha que tenha letras Maiusculas, numeros e carater especial!');
			return false;
		}
	}
}

function testaSenha(val){
	var letras = 0;
	var numeros = 0;
	var letrasMaiusculas = 0;
	var especial = 0;
	$("#maius").css("color","red");
	$("#maius").html("(X)");
	$("#nume").css("color","red");
	$("#nume").html("(X)");
	$("#espe").css("color","red");
	$("#espe").html("(X)");
    var ret = false;
	if(/[a-z]/gm.test(val)){
		letras+=1;
		$("#maius").css("color","green");
		$("#maius").html("(OK)");
	}
	if(/[0-9]/gm.test(val)){
		numeros+=1;
		$("#nume").css("color","green");
		$("#nume").html("(OK)");
	}
	if(/[A-Z]/gm.test(val)){
		letrasMaiusculas+=1;
		$("#maius").css("color","green");
		$("#maius").html("(OK)");
	}
	if(/[!@#$%*()_+^&{}}:;?.]/gm.test(val)){
		especial+=1;
		$("#espe").css("color","green");
		$("#espe").html("(OK)");
	}
	if((letrasMaiusculas>0 || letras>0) && especial>0 && numeros>0){
		ret = true;
	}
	//caso seja uma alteraï¿½ï¿½o desconsidera no caso de nï¿½o mudar a senha
	if($("#senha_ant").val()){
		if($("#senha_ant").val() == val){
			$("#nume").css("color","green");
			$("#nume").html("(OK)");
			$("#maius").css("color","green");
			$("#maius").html("(OK)");
			$("#espe").css("color","green");
			$("#espe").html("(OK)");
			ret = true;			
		}
	}
	return ret;
}

function buscAuditorias() {
	ini = 0;
	fim = 0;
	au_local = $("#au_local").val();
	usu_id = $("#usu_id").val();
	if ($("#ini").val()) {
		ini = escape($("#ini").val().replace("/", "-").replace("/", "-"));
	}
	if ($("#fim").val()) {
		fim = escape($("#fim").val().replace("/", "-").replace("/", "-"));
	}
	window.location = localGer + "index.php/Admin/auditorias/" + ini + "/" + fim + "/" + au_local + "/" + usu_id;
}

function deleteTab_est(id) {
	if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
		window.location = localGer + "index.php/Admin/deleteTab_est/" + id;
	}
}

function cadtab_est() {
	$("#campEST_SIG").attr("class", "control-group");
	$("#campEST_NOM").attr("class", "control-group");
	$(".help-inline").html("");
	if (!$("#EST_SIG").val()) {
		$("#msgEST_SIG").html("Campo obrigatório!");
		$("#campEST_SIG").attr("class", "control-group error");
		alert("Campo sigla obrigatório!");
		$("#EST_SIG").focus();
		return false;
	} else if (!$("#EST_NOM").val()) {
		$("#msgEST_NOM").html("Campo obrigatório!");
		$("#campEST_NOM").attr("class", "control-group error");
		alert("Campo nome obrigatório!");
		$("#EST_NOM").focus();
		return false;
	} else {
		document.formtab_est.submit();
	}
}

function deleteTab_loc(id) {
	if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
		window.location = localGer + "index.php/Admin/deleteTab_loc/" + id;
	}
}

function cadtab_loc() {
	$("#campEST_ISN").attr("class", "control-group");
	$("#campLOC_NOM").attr("class", "control-group");
	$("#campLOC_NUM_CEP").attr("class", "control-group");
	$("#campLOC_TIP_CEP").attr("class", "control-group");
	$(".help-inline").html("");
	if ($("#EST_ISN").val() < 1) {
		$("#msgEST_ISN").html("Campo obrigatório!");
		$("#campEST_ISN").attr("class", "control-group error");
		alert("Campo estado obrigatório!");
		$("#EST_ISN").focus();
		return false;
	} else if (!$("#LOC_NOM").val()) {
		$("#msgLOC_NOM").html("Campo obrigatório!");
		$("#campLOC_NOM").attr("class", "control-group error");
		alert("Campo nome obrigatório!");
		$("#LOC_NOM").focus();
		return false;
	} else if ($("#LOC_NUM_CEP").val() < 1) {
		$("#msgLOC_NUM_CEP").html("Campo obrigatório!");
		$("#campLOC_NUM_CEP").attr("class", "control-group error");
		alert("Campo cep obrigatório!");
		$("#LOC_NUM_CEP").focus();
		return false;
	} else if ($("#LOC_TIP_CEP").val() < 1) {
		$("#msgLOC_TIP_CEP").html("Campo obrigatório!");
		$("#campLOC_TIP_CEP").attr("class", "control-group error");
		alert("Campo tipo cep obrigatório!");
		$("#LOC_TIP_CEP").focus();
		return false;
	} else {
		document.formtab_loc.submit();
	}
}

function desenhaCidLocais(est) {
	$("#loc_isn_div").html('<select name="LOC_ISN" id="LOC_ISN" style="width:170px" ><option value="0">CIDADE</option></select>');
	if (est > 0) {
		ajaxHtml("loc_isn_div", localGer + "index.php/Admin/desenhaCidBai/" + est, true);
	}
}

function deleteTab_bai(id) {
	if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
		window.location = localGer + "index.php/Admin/deleteTab_bai/" + id;
	}
}

function cadtab_bai() {
	$("#campLOC_ISN").attr("class", "control-group");
	$("#campBAI_NOM_ABR").attr("class", "control-group");
	$("#campBAI_NOM_EXT").attr("class", "control-group");
	$(".help-inline").html("");
	if ($("#LOC_ISN").val() < 1) {
		$("#msgLOC_ISN").html("Campo obrigatório!");
		$("#campLOC_ISN").attr("class", "control-group error");
		alert("Campo cidade obrigatório!");
		$("#LOC_ISN").focus();
		return false;
	} else if (!$("#BAI_NOM_ABR").val()) {
		$("#msgBAI_NOM_ABR").html("Campo obrigatório!");
		$("#campBAI_NOM_ABR").attr("class", "control-group error");
		alert("Campo abreviado obrigatório!");
		$("#BAI_NOM_ABR").focus();
		return false;
	} else if (!$("#BAI_NOM_EXT").val()) {
		$("#msgBAI_NOM_EXT").html("Campo obrigatório!");
		$("#campBAI_NOM_EXT").attr("class", "control-group error");
		alert("Campo nome obrigatório!");
		$("#BAI_NOM_EXT").focus();
		return false;
	} else {
		document.formtab_bai.submit();
	}
}

function desenhaCidade(est) {
	$("#loc_isn_div").html('<select name="LOC_ISN" id="LOC_ISN" data-rel="chosen" style="width:170px" ><option value="0">CIDADE</option></select>');
	if (est > 0) {
		ajaxHtml("loc_isn_div", localGer + "index.php/Admin/desenhaCidade/" + est, true);
	}
}

function desenhaCidadeLocal(est) {
	$("#loc_isn_div_loc").html('<select name="loc_isn_loc" id="loc_isn_loc" data-rel="chosen" style="width:170px" ><option value="0">Selecione</option></select>');
	$("#bai_isn_div_loc").html('<select name="bai_isn_loc" id="bai_isn_loc" data-rel="chosen" style="width:170px" ><option value="0">Selecione</option></select>');

	if (est > 0) {
		ajaxHtml("loc_isn_div_loc", localGer + "index.php/Admin/desenhaCidadeLocal/" + est, true);
	}
}

function desenhaBaiLocal(cid) {
	$("#bai_isn_div_loc").html('<select name="bai_isn_loc" id="bai_isn_loc" data-rel="chosen" style="width:170px" ><option value="0">Selecione</option></select>');

	if (cid > 0) {
		ajaxHtml("bai_isn_div_loc", localGer + "index.php/Admin/desenhaBairroLocal/" + cid, true);
	}
}

function deletePessoas(id) {
	if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
		window.location = localGer + "index.php/Admin/deletePessoas/" + id;
	}
}

function cadpessoas() {
	$("#camppes_nome").attr("class", "control-group");
	$("#camppes_cpf").attr("class", "control-group");
	$("#camppes_mae").attr("class", "control-group");
	$("#camppes_pai").attr("class", "control-group");
	$("#camppes_data_cad").attr("class", "control-group");
	$("#campest_isn").attr("class", "control-group");
	$("#camploc_isn").attr("class", "control-group");
	$("#campcon_id").attr("class", "control-group");
	$("#campgru_id").attr("class", "control-group");
	$("#camppes_envelope").attr("class", "control-group");
	$("#camppes_matricula").attr("class", "control-group");
	$("#camppes_nasc").attr("class", "control-group");
	$(".help-inline").html("");
	if ($("#con_id").val() == 0) {
		$("#msgcon_id").html("Campo obrigatório!");
		$("#campcon_id").attr("class", "control-group error");
		alert("Concurso obrigatório!");
		$("#con_id").focus();
		return false;
	}/*else if(!$("#pes_envelope").val()){
	$("#msgpes_envelope").html("Campo obrigatório!");
	$("#camppes_envelope").attr("class","control-group error");
	alert("Campo envelope obrigatório!");
	$("#pes_envelope").focus();
	return false;
}else if(!$("#pes_matricula").val()){
	$("#msgcamppes_matricula").html("Campo obrigatório!");
	$("#campcamppes_matricula").attr("class","control-group error");
	alert("Campo inscrição obrigatório!");
	$("#pes_matricula").focus();
	return false;
}*/else if (!$("#pes_nome").val()) {
		$("#msgpes_nome").html("Campo obrigatório!");
		$("#camppes_nome").attr("class", "control-group error");
		alert("Campo Nome obrigatório!");
		$("#pes_nome").focus();
		return false;
	} else if (!$("#pes_cpf").val()) {
		$("#msgpes_cpf").html("Campo obrigatório!");
		$("#camppes_cpf").attr("class", "control-group error");
		alert("Campo CPF obrigatório!");
		$("#pes_cpf").focus();
		return false;
	} else if (!$("#pes_mae").val()) {
		$("#msgpes_mae").html("Campo obrigatório!");
		$("#camppes_mae").attr("class", "control-group error");
		alert("Campo Mãe obrigatório!");
		$("#pes_mae").focus();
		return false;
	}/*else if(!$("#pes_pai").val()){
	$("#msgpes_pai").html("Campo obrigatório!");
	$("#camppes_pai").attr("class","control-group error");
	alert("Campo Pai obrigatório!");
	$("#pes_pai").focus();
	return false;
}*/else {
		$.ajax({
			type: "POST",
			url: localGer + "index.php/Admin/verificaCpf/" + $("#pes_cpf").val() + "/" + $("#pes_id").val() + "/" + $("#con_id").val(),
			dataType: "html",
			data: "pes_cargo=" + $("#pes_cargo").val(),
			success: function (msg) {
				if (msg) {
					msg = msg.split("|");
					if (msg[0] == "1") {
						if (msg[1] != "Ok") {
							alert(msg[1]);
						}
						document.formpessoas.submit();
					} else {
						alert(msg[1]);
						$("#buttonSave").css("display", "block");
					}
				}
				$('#loading').remove();
				$('#content').fadeIn();
			},
			error: function () {
				alert("Falha na verificação do CPF!");
				$('#loading').remove();
				$('#content').fadeIn();
				$("#buttonSave").css("display", "block");
			},
			beforeSend: function () {
				$("#buttonSave").css("display", "none");
				$('#content').fadeOut().parent().append('<div id="loading" class="center">Loading...<div class="center"></div></div>');
			}
		});
	}
}

function deleteConcursos(id) {
	if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
		window.location = localGer + "index.php/Admin/deleteConcursos/" + id;
	}
}

function cadconcursos() {
	$("#campcon_nome").attr("class", "control-group");
	$("#campcon_ano").attr("class", "control-group");
	$("#campcon_data_cad").attr("class", "control-group");
	$("#campest_isn").attr("class", "control-group");
	$("#camploc_isn").attr("class", "control-group");
	$(".help-inline").html("");
	if (!$("#con_nome").val()) {
		$("#msgcon_nome").html("Campo obrigatório!");
		$("#campcon_nome").attr("class", "control-group error");
		alert("Campo Nome obrigatório!");
		$("#con_nome").focus();
		return false;
	} else if ($("#con_ano").val() < 1) {
		$("#msgcon_ano").html("Campo obrigatório!");
		$("#campcon_ano").attr("class", "control-group error");
		alert("Campo Ano obrigatório!");
		$("#con_ano").focus();
		return false;
	} else if ($("#est_isn").val() < 1) {
		$("#msgest_isn").html("Campo obrigatório!");
		$("#campest_isn").attr("class", "control-group error");
		alert("Campo Estado obrigatório!");
		$("#est_isn").focus();
		return false;
	} else if ($("#loc_isn").val() < 1) {
		$("#msgloc_isn").html("Campo obrigatório!");
		$("#camploc_isn").attr("class", "control-group error");
		alert("Campo Cidade obrigatório!");
		$("#loc_isn").focus();
		return false;
	} else {
		document.formconcursos.submit();
	}
}

function deleteGrupos(id) {
	if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
		window.location = localGer + "index.php/Admin/deleteGrupos/" + id;
	}
}

function cadgrupos() {
	$("#campcon_id").attr("class", "control-group");
	$("#campgru_nome").attr("class", "control-group");
	$("#campgru_data_cad").attr("class", "control-group");
	$(".help-inline").html("");
	if ($("#con_id").val() < 1) {
		$("#msgcon_id").html("Campo obrigatório!");
		$("#campcon_id").attr("class", "control-group error");
		alert("Campo con_id obrigatório!");
		$("#con_id").focus();
		return false;
	} else if (!$("#gru_nome").val()) {
		$("#msggru_nome").html("Campo obrigatório!");
		$("#campgru_nome").attr("class", "control-group error");
		alert("Campo gru_nome obrigatório!");
		$("#gru_nome").focus();
		return false;
	} else {
		document.formgrupos.submit();
	}
}

function deletePerguntas(id) {
	if (confirm("Tem certeza que deseja deletar o registro?\nCaso sim clique em ok, senão clique em cancelar.")) {
		window.location = localGer + "index.php/Admin/deletePerguntas/" + id;
	}
}

function cadperguntas() {
	$("#campper_pergunta").attr("class", "control-group");
	$("#campper_opcoes").attr("class", "control-group");
	$("#campper_quant_resp").attr("class", "control-group");
	$("#campcon_id").attr("class", "control-group");
	$("#camploca_tipo").attr("class", "control-group");
	$(".help-inline").html("");
	if (!$("#per_pergunta").val()) {
		$("#msgper_pergunta").html("Campo obrigatório!");
		$("#campper_pergunta").attr("class", "control-group error");
		alert("Campo per_pergunta obrigatório!");
		$("#per_pergunta").focus();
		return false;
	} else if ($("#per_opcoes").val() < 1) {
		$("#msgper_opcoes").html("Campo obrigatório!");
		$("#campper_opcoes").attr("class", "control-group error");
		alert("Campo per_opcoes obrigatório!");
		$("#per_opcoes").focus();
		return false;
	} else if ($("#per_quant_resp").val() < 1) {
		$("#msgper_quant_resp").html("Campo obrigatório!");
		$("#campper_quant_resp").attr("class", "control-group error");
		alert("Campo per_quant_resp obrigatório!");
		$("#per_quant_resp").focus();
		return false;
	} else if ($("#con_id").val() < 1) {
		$("#msgcon_id").html("Campo obrigatório!");
		$("#campcon_id").attr("class", "control-group error");
		alert("Campo con_id obrigatório!");
		$("#con_id").focus();
		return false;
	} else if ($("#loca_tipo").val() < 1) {
		$("#msgloca_tipo").html("Campo obrigatório!");
		$("#camploca_tipo").attr("class", "control-group error");
		alert("Campo loca_tipo obrigatório!");
		$("#loca_tipo").focus();
		return false;
	} else {
		document.formperguntas.submit();
	}
}

function addOp() {
	if (!$("#op").val()) {
		alert("Informe a opção!");
	} else {
		$("#opsadd").prepend('<tr><td class="center">' + $("#op").val() + '</td><td class="center"><i class="icon-trash" style="cursor:pointer" onclick="$(this).parent().parent().remove()" title="Remover"></i><input type="hidden" value="' + $("#op").val() + '|$0" name="opsadd[]" class="opsadd"/></td></tr>');
		$("#op").val('');
	}
}

function desenhaGrupo(con_id) {
	$("#gru_id_div").html('<select data-rel="chosen" name="gru_id" id="gru_id" style="width:170px" ><option value="0">Selecione</option></select>');
	if (con_id > 0) {
		ajaxHtml("gru_id_div", localGer + "index.php/Admin/desenhaGrupo/" + con_id, true);
	}
	$('[data-rel="chosen"],[rel="chosen"]').chosen();
}

function addLocaPes() {
	if ($("#est_isn_loc option:selected").val() == 0 || $("#loc_isn_loc option:selected").val() == 0 || $("#bai_isn_loc option:selected").val() == 0 || !$("#loca_end").val()) {
		alert("Prrencha todos os campos para adicionar o local!");
	} else {
		if (!$("#loca_nome").val() && $("#loca_tipo option:selected").val() > 1) {
			alert("Informe o nome do local!");
		} else if ($("#loca_peri_ini").val() > $("#loca_peri_fim").val()) {
			alert("O ano inicio deve ser maior ou igual ao ano fim!");
		} else {
			val = $("#est_isn_loc option:selected").val() + "|$" + $("#loc_isn_loc option:selected").val() + "|$" + $("#bai_isn_loc option:selected").val() + "|$" + $("#loca_nome").val().replace(/["|$%']/g, "") + "|$" + $("#loca_end").val().replace(/["|$%']/g, "") + "|$" + $("#loca_peri_ini").val() + "|$" + $("#loca_peri_fim").val() + "|$" + $("#loca_tipo option:selected").val() + "|$0" + "|$" + $("#loca_tempo").val().replace(/["|$%']/g, "");
			$("#addlocapes").prepend('<tr><td class="center">' + $("#loca_tipo option:selected").text() + '</td><td class="center">' + $("#loca_nome").val().replace(/["|$%']/g, "") + '</td><td class="center">' + $("#loca_end").val().replace(/["|$%']/g, "") + ', ' + $("#bai_isn_loc option:selected").text() + ' ' + $("#loc_isn_loc option:selected").text() + ', ' + $("#est_isn_loc option:selected").text() + '</td><td class="center">' + $("#loca_peri_ini").val() + ' - ' + $("#loca_peri_fim").val() + " " + $("#loca_tempo").val().replace(/["|$%']/g, "") + '</td><td class="center"><i class="icon-trash" style="cursor:pointer" onclick="$(this).parent().parent().remove()" title="Remover"></i><input type="hidden" value="' + val + '" name="addlocapes[]" class="addlocapes"/></td></tr>');
			$("#loca_nome").val("");
			$("#loca_end").val("");
			$("#loca_peri_ini").val("");
			$("#loca_peri_fim").val("");
			$("#loca_tempo").val("");
		}
	}
}

function addColeta() {
	pos = parseInt($("#controle_coletas").val()) + 1;
	$("#addcoletas").prepend('<tr><td class="center"><input class="input-file uniform_on" name="coleta_foto_' + pos + '" type="file" /></td><td class="center"><input class="input-xlarge focused " type="text" value="" name="coleta_nome[' + pos + ']" maxlength="255" placeholder="Nome" /></td><td class="center"><i class="icon-trash" style="cursor:pointer" onclick="removeColeta(' + pos + ',$(this).parent().parent());" title="Remover"></i><input type="hidden" value="0" name="coleta_id[' + pos + ']" class="addcoletas"/></td></tr>');
	$("#controle_coletas").val(pos);
}

function removeColeta(pos, tr) {
	//pos = parseInt($("#controle_coletas").val())-1;
	//$("#controle_coletas").val(pos);
	tr.remove();
}

function addDig() {
	pos = parseInt($("#controle_digs").val()) + 1;
	$("#adddigs").prepend('<tr><td class="center"><input class="input-file uniform_on" name="dig_foto_' + pos + '" type="file" /></td><td class="center"><input class="input-xlarge focused " type="text" value="" name="dig_nome[' + pos + ']" maxlength="255" placeholder="Nome" /></td><td class="center"><i class="icon-trash" style="cursor:pointer" onclick="removeDig(' + pos + ',$(this).parent().parent());" title="Remover"></i><input type="hidden" value="0" name="dig_id[' + pos + ']" class="adddigs"/></td></tr>');
	$("#controle_digs").val(pos);
}

function removeDig(pos, tr) {
	tr.remove();
}

function addPessoaConcurso() {
	desenha = true;
	$(".addPesCon").each(function () {
		if ($(this).val() == $("#pes_id").val()) {
			desenha = false;
			alert("O agente já foi adicionado ao concurso!");
		}
	});
	if (desenha) {
		$("#addPesCon").prepend('<tr><td class="center">' + $("#pes_id option:selected").text() + '</td><td class="center"><i class="icon-trash" style="cursor:pointer" onclick="$(this).parent().parent().remove()" title="Remover"></i><input type="hidden" value="' + $("#pes_id").val() + '" name="addPesCon[]" class="addPesCon"/></td></tr>');
	}
}

function checkRel(pes_id, camp, val, pisca) {
	cor = "black";
	if (val == 1) {
		cor = "blue";
	} else if (val == 2) {
		cor = "red";
	} else if (val == 3) {
		cor = "green";
	} else if (val == 4) {
		cor = "pink";
	} else if (val == 5) {
		cor = "brown";
	}
	var tds = $(camp).parents('tr').find('td');
	if (cor == "black" && pisca) {
		$(tds[2]).attr("class", "center pisca");
		$(tds[3]).attr("class", "center pisca");
		$(tds[4]).attr("class", "center pisca");
		$(tds[5]).attr("class", "center pisca");
		$(tds[6]).attr("class", "center pisca");
		$(tds[7]).attr("class", "center pisca");
		$(tds[8]).attr("class", "center pisca");

	} else {
		$(tds[2]).attr("class", "center");
		$(tds[2]).css("border-color", "rgb(221, 221, 221) rgb(0, 0, 0) rgb(0, 0, 0) rgb(221, 221, 221)");
		$(tds[3]).attr("class", "center");
		$(tds[3]).css("border-color", "rgb(221, 221, 221) rgb(0, 0, 0) rgb(0, 0, 0) rgb(221, 221, 221)");
		$(tds[4]).attr("class", "center");
		$(tds[4]).css("border-color", "rgb(221, 221, 221) rgb(0, 0, 0) rgb(0, 0, 0) rgb(221, 221, 221)");
		$(tds[5]).attr("class", "center");
		$(tds[5]).css("border-color", "rgb(221, 221, 221) rgb(0, 0, 0) rgb(0, 0, 0) rgb(221, 221, 221)");
		$(tds[6]).attr("class", "center");
		$(tds[6]).css("border-color", "rgb(221, 221, 221) rgb(0, 0, 0) rgb(0, 0, 0) rgb(221, 221, 221)");
		$(tds[7]).attr("class", "center");
		$(tds[7]).css("border-color", "rgb(221, 221, 221) rgb(0, 0, 0) rgb(0, 0, 0) rgb(221, 221, 221)");
		$(tds[8]).attr("class", "center");
		$(tds[8]).css("border-color", "rgb(221, 221, 221) rgb(0, 0, 0) rgb(0, 0, 0) rgb(221, 221, 221)");

	}
	$(camp).parents('tr').css("color", cor);
	$.ajax({
		type: "POST",
		url: localGer + "index.php/Admin/checkRel",
		dataType: "html",
		data: "pes_id=" + pes_id + "&posicao=" + val,
		success: function (msg) {
			if (msg) {

			} else {

			}
		},
		beforeSend: function () {

		}
	});
}

function cadImportpessoas() {
	$("#campcon_id").attr("class", "control-group");
	$(".help-inline").html("");
	if ($("#con_id").val() == 0) {
		$("#msgcon_id").html("Campo obrigatório!");
		$("#campcon_id").attr("class", "control-group error");
		alert("Concurso obrigatório!");
		$("#con_id").focus();
		return false;
	} else if (!$("#arquivo").val()) {
		alert("Envie o arquivo csv!");
		return false;
	} else {
		document.formpessoas.submit();
	}
}

function doBlink() {
	$(".pisca").each(function () {
		if ($(this).css("border-color") == "rgb(255, 0, 0)" || $(this).css("border-color") == "#FF0000") {
			$(this).css("border-color", "rgb(221, 221, 221) rgb(0, 0, 0) rgb(0, 0, 0) rgb(221, 221, 221)");
		} else {
			$(this).css("border-color", "#FF0000");
		}
	});
}

function checkCtl(pes_id, camp, val) {
	if (val == 1) { $(camp).css("border", "1px solid green"); } else { $(camp).css("border", "1px solid red"); }
	$.ajax({
		type: "POST",
		url: localGer + "index.php/Admin/checkCtl",
		dataType: "html",
		data: "pes_id=" + pes_id + "&posicao=" + val,
		success: function (msg) {
			if (msg) {

			} else {

			}
		},
		beforeSend: function () {

		}
	});
}

function editNotificacao(pes_id, noti) {
	$("#localNotificacao_" + pes_id).html('<input class="input-xlarge" id="notific_' + pes_id + '" type="text" value="' + noti + '" name="notific_' + pes_id + '" autocomplete="off" style="width:80px" maxlength="80"/>');
	$("#notific_" + pes_id).select();
	$("#notific_" + pes_id).on('keyup', function (e) {
		if (e.which == 13) enviaNumeroNoti(pes_id, $(this).val());
	});
}

function enviaNumeroNoti(pes_id, notificacao) {
	$.ajax({
		type: "POST",
		url: localGer + "index.php/Admin/editaNotificacao",
		dataType: "html",
		data: "pes_id=" + pes_id + "&notificacao=" + escape(notificacao),
		success: function (msg) {
			if (msg) {
				if (msg == "ok") {
					$("#localNotificacao_" + pes_id).html(notificacao + ' <i class="icon-pencil" style="cursor:pointer" onclick="editNotificacao(' + pes_id + ',\'' + notificacao + '\')"></i>');
				} else {
					alert(msg);
				}
			}
			$('#loading').remove();
		},
		error: function () {
			alert("Erro no envio da notificação!");
			$('#loading').remove();

		},
		beforeSend: function () {
			$('#content').parent().append('<div id="loading" class="center" style="position:absolute;position:fixed;left:50%;top:50%">Loading...<div class="center"></div></div>');
		}
	});
}

function mantemSessao() {
	$.ajax({
		type: "POST",
		url: localGer + "index.php/Admin/mantemSessao",
		dataType: "html",
		data: "",
		success: function (msg) {

		},
		error: function () {

		},
		beforeSend: function () {

		}
	});
}

function addCertFic() {
	pos = parseInt($("#controle_certs").val()) + 1;
	$("#addcerts").prepend('<tr><td class="center"><select name="cert_obg[' + pos + ']" style="width:100%"><option value="0" >NÃO</option><option value="1" selected="selected">SIM</option></select></td><td class="center"><input class="input-xlarge focused " type="text" value="" name="cert_nome[' + pos + ']" maxlength="255" placeholder="Nome" /></td><td class="center"><input class="input-xlarge focused " type="text" value="" name="cert_txt[' + pos + ']" placeholder="Texto" style="width:90%"/></td><td class="center"><i class="icon-trash" style="cursor:pointer" onclick="removeCertFic(' + pos + ',$(this).parent().parent());" title="Remover"></i><input type="hidden" value="0" name="cert_id[' + pos + ']" class="addcerts"/></td></tr>');
	$("#controle_certs").val(pos);
}

function removeCertFic(pos, tr) {
	tr.remove();
}

function cadcecint() {

	document.formcecint.submit();

}

function verFichaimpr(dest) {
	str = "";
	$(".imprcamp").each(function () {
		if ($(this).is(":checked")) {
			str += "/1";
		} else {
			str += "/0";
		}
	});
	popup(dest + str);
}


function excluirFoto(campo) {
	// Envia a requisição AJAX para o controller
	$.ajax({
		url: 'index.php/Admin/ExcluirFoto',  // A URL do controller
		type: 'POST',
		data: { campo: campo },  // Envia o nome do campo para excluir
		success: function (response) {
			// Se a resposta for bem-sucedida, remove a foto do DOM
			if (response.success) {
				$('#foto_' + campo).remove();  // Remove a foto
				$('#' + campo).val(null);  // Limpa o valor do campo de arquivo
				alert('Foto excluída com sucesso!');
			} else {
				alert('Erro ao excluir a foto.');
			}
		},
		error: function () {
			alert('Ocorreu um erro na requisição.');
		}
	});
}

function getAntecedentsSip(pes_id,fluxo_interno){
	$.ajax({
		type: "POST",
		url: localGer+"index.php/Admin/getAntecedentes/"+pes_id+"/"+fluxo_interno,
		dataType: "html",
		data: "pes_id="+pes_id,
		success: function(msg){
			alert(msg);
			window.location.reload();
		},
		error: function(){	
			alert("Erro ao capturar dados sip!");
			$('#loading').remove();
		},
		beforeSend: function(){
			$('#content').parent().append('<div id="loading" class="center" style="position:absolute;position:fixed;left:50%;top:50%">Loading...<div class="center"></div></div>');
		}
	});
}