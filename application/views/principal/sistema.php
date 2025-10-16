<link href='<?php echo $local; ?>assets/js/chart/highcharts.css' rel='stylesheet'>
<style type="text/css">
#container {
	height: 400px;
	max-width: 800px;
	min-width: 320px;
	margin: 0 auto;
}
.highcharts-pie-series .highcharts-point {
	stroke: #EDE;
	stroke-width: 2px;
}
.highcharts-pie-series .highcharts-data-label-connector {
	stroke: silver;
	stroke-dasharray: 2, 2;
	stroke-width: 2px;
}
.highcharts-credits{
	display:none;
}
		</style>
<script src="<?php echo $local; ?>assets/js/chart/code/highcharts.js"></script>
<script src="<?php echo $local; ?>assets/js/chart/code/highcharts-3d.js"></script>
<script src="<?php echo $local; ?>assets/js/chart/code/modules/exporting.js"></script>
<script src="<?php echo $local; ?>assets/js/chart/code/modules/export-data.js"></script>
<div style="float:right">
	<form class="form-horizontal" name="formBusc" id="formBusc" action="#" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
		Ano <select name="ano" id="ano" >
			<option value="<?php echo date("Y"); ?>" <?php if($ano==date("Y")){ echo "selected='selected'"; } ?>><?php echo date("Y"); ?></option>
			<option value="<?php echo date("Y")-1; ?>" <?php if($ano==(date("Y")-1)){ echo "selected='selected'"; } ?>><?php echo date("Y")-1; ?></option>
			<option value="<?php echo date("Y")-2; ?>" <?php if($ano==(date("Y")-2)){ echo "selected='selected'"; } ?>><?php echo date("Y")-2; ?></option>
			<option value="<?php echo date("Y")-3; ?>" <?php if($ano==(date("Y")-3)){ echo "selected='selected'"; } ?>><?php echo date("Y")-3; ?></option>
		</select>
			
			<button type="button" class="btn btn-primary" onclick="document.formBusc.submit();">BUSCAR</button>
			
		
		</form>
</div>
<div style="height:20px">&nbsp;</div>
<div class="row-fluid sortable" style="margin-top:30px;">
	<div id="graf1" style="width: 49%; height: 400px; margin: 0 auto;float:left"></div>
	<div id="graf2" style="width: 49%; height: 400px; margin: 0 auto;float:left;margin-left:20px"></div>
	<div id="graf3" style="width: 99%; height: 400px; margin: 0 auto;float:left;margin-top:10px"></div>
</div><!-- fim-->
<script type="text/javascript">
Highcharts.setOptions({
    lang: {
        decimalPoint: ',',
        thousandsSep: '.'
    }
});
<?php 
	if($graf1){ 
		$categorias = "";
		for($g1=0;$g1<count($graf1);$g1++){
			$categorias.= '["'.$this->utilidades->mostrarAcentos($graf1[$g1]["con_nome"]).'",'.$graf1[$g1]["total"].']';
			if($g1<(count($graf1)-1)){
				$categorias.= ",";
			}
		}
?>
Highcharts.chart('graf1', {
    chart: {
        type: 'pie',
        options3d: {
            enabled: true,
            alpha: 45,
            beta: 0
        }
    },
    title: {
        text: 'Total pessoas por concurso <?php echo $ano; ?>'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            depth: 35,
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.percentage:.1f} %'
            }
        }
    },
    series: [{
        type: 'pie',
        name: 'Pessoas',
        data: [
            <?php echo $categorias; ?>
        ]
    }],
	exporting: {
        buttons: {
            contextButton: {
                menuItems: ["printChart", "separator", "downloadPNG", "downloadJPEG", "downloadPDF", "downloadSVG"]
            }
        }
    }
});
<?php } ?>
<?php 
	if($graf1){
?>
Highcharts.chart('graf2', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Total Pessoas por concurso <?php echo $ano; ?>'
    },
    subtitle: {
        text: ''
    },
    xAxis: {
        type: 'category',
        labels: {
            rotation: -45,
            style: {
                fontSize: '13px',
                fontFamily: 'Verdana, sans-serif'
            }
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Quantidade'
        }
    },
    legend: {
        enabled: false
    },
    tooltip: {
        pointFormat: '<b>{point.y:.1f}</b>'
    },
    series: [{
        name: 'Concurso',
        data: [
           <?php echo $categorias; ?>
        ],
        dataLabels: {
            enabled: true,
            rotation: 0,
            color: '#FFFFFF',
            align: 'right',
            format: '{point.y:.1f}', // one decimal
            y: 10, // 10 pixels down from the top
            style: {
                fontSize: '13px',
                fontFamily: 'Verdana, sans-serif'
            }
        }
    }],
	exporting: {
        buttons: {
            contextButton: {
                menuItems: ["printChart", "separator", "downloadPNG", "downloadJPEG", "downloadPDF", "downloadSVG"]
            }
        }
    }
});
<?php } ?>
<?php 
	if($graf3){
		$categorias = "";
		$series = "";
		for($g3=0;$g3<count($graf3);$g3++){
			$categorias.= '"'.$this->utilidades->mostrarAcentos($graf3[$g3]["con_nome"]).'"';
			if($g3<(count($graf3)-1)){
				$categorias.= ",";
			}
		}
		//pega os valores das situacoes
		for($x=0;$x<6;$x++){
			$series.= '{';
			$series.= 'name: "'.$this->utilidades->getRelaFinal($x).'",';
			$series.= 'data: [';
			$poss = 0;
			foreach($graf3 as $g3){
				$series.=$g3["situacao"][$x];
				if($poss<(count($graf3)-1)){
					$series.= ",";
				}
				$poss+=1;
			}
			$series.= ']';
			$series.= '}';
			if($x<5){
				$series.= ',';
			}
		}
?>
	Highcharts.chart('graf3', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Situacao por concurso <?php echo $ano; ?>'
    },
    subtitle: {
        text: 'Situacao por concurso'
    },
    xAxis: {
        categories: [
            <?php echo $categorias; ?>
        ],
        crosshair: true
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Quantidade'
        }
    },
    tooltip: {
        headerFormat: '{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y}</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [
	<?php echo $series; ?>	
	],
	exporting: {
        buttons: {
            contextButton: {
                menuItems: ["printChart", "separator", "downloadPNG", "downloadJPEG", "downloadPDF", "downloadSVG"]
            }
        }
    }
});
<?php } ?>
</script>