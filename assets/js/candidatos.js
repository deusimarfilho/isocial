function cadPasso(){
	$(".help-inline").html("");
	$(".control-group").attr("class","control-group");
	var erro = '';
	$("#ip").val(userip);
	$("#porta").val(userport);
	$('.obgc').each(function (){
		if($(this).attr('type')=='checkbox'){
			if(!$(this).is(':checked')){
				erro+='Confirme para gravar os dados!\n';
			}
		}else {
			if(!$(this).val()){
				erro+='Campo '+$(this).attr('name').replaceAll('_',' ')+' obrigatório!\n';
				$("#msg"+$(this).attr('id')).html("Campo obrigatório!");
				$("#camp"+$(this).attr('id')).attr("class","control-group error");
			}
		}
	});
	if(erro){
		alert(erro);
		return false;
	}else {
		$('#content').parent().append('<div id="loading" class="center" style="position:absolute;position:fixed;left:50%;top:50%">Loading...<div class="center"></div></div>');	
		document.formcad1.action = localGer+'index.php/Candidatos/fichaCad';
		document.formcad1.submit();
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
	//caso seja uma alteração desconsidera no caso de não mudar a senha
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

function cadPin(){
	if(!$("#pin").val()){
		alert("Informe a senha!");
		$("#pin").focus();
		return false;
	}else if(!$("#pinrep").val()){
		alert("Repita a senha!");
		$("#pinrep").focus();
		return false;
	}else if($("#pinrep").val()!=$("#pin").val()){
		alert("As senhas tem que ser iguais!");
		$("#pinrep").focus();
		return false;
	}else {
		var ret = testaSenha($("#pin").val());
		if(ret){
			$('#content').parent().append('<div id="loading" class="center" style="position:absolute;position:fixed;left:50%;top:50%">Loading...<div class="center"></div></div>');	
			document.formPin.action = localGer+'index.php/Candidatos/setarSenhaCad';
			document.formPin.submit();
		}else {
			alert("Favor informe uma senha que tenha letra, numero e carater especial!");
			return false;
		}
	}
}