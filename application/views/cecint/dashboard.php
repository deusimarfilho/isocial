<link href='<?php echo $local; ?>assets/js/chart/highcharts.css' rel='stylesheet'>
<script src="<?php echo $local; ?>assets/js/chart/code/highcharts.js"></script>
<script src="<?php echo $local; ?>assets/js/chart/code/highcharts-3d.js"></script>
<script src="<?php echo $local; ?>assets/js/chart/code/modules/exporting.js"></script>
<script src="<?php echo $local; ?>assets/js/chart/code/modules/export-data.js"></script>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6" style="float:right">
                <form class="form-horizontal" name="formBusc" id="formBusc" action="#" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return false;">
                    <div style="float:left">
                        <input type="hidden" name="ini" id="ini" value="<?php echo $ini ? $this->utilidades->dataBr($ini) : ""; ?>" class="form-control datepicker dtt" style="width:90px" placeholder="Inicio" />
                    </div>
                    <div style="float:left;margin-left:5px">
                        <input type="hidden" name="fim" id="fim" value="<?php echo $fim ? $this->utilidades->dataBr($fim) : ""; ?>" style="width:90px;" class="form-control datepicker dtt" placeholder="Fim" />
                    </div>
                    <!--<button type="button" class="btn btn-primary" onclick="$('#loader').css('display','block'); document.formBusc.submit();">BUSCAR</button>-->
                </form>
            </div>
        </div>

        <div class="row">
            <!-- Chart 1: OcorrÃªncias por MÃªs -->
            <div id="graf3" style="width: 49%; height: 400px; margin: 0 auto; float: left;"></div>

            <!-- Chart 2: Totais OcorrÃªncias por Ano -->
            <div id="graf2" style="width: 49%; height: 400px; margin: 0 auto; float: left;"></div>
        </div>
        
        <div class="row">
            <!-- Chart 3: OcorrÃªncias por Tipo -->
            <div id="graf1" style="width: 99%; height: 400px; margin: 0 auto; float: left; margin-top: 10px;"></div>
        </div>
        <div class="row">
            <!-- Chart 3: OcorrÃªncias por Tipo -->
            <div id="graf6" style="width: 99%; height: 800px; margin: 0 auto; float: left; margin-top: 10px;"></div>
        </div>
        <div class="row">
            <!-- Chart 3: OcorrÃªncias por Tipo -->
            <div id="graf7" style="width: 99%; height: 400px; margin: 0 auto; float: left; margin-top: 10px;"></div>
        </div>
    </div>


</div>
</div>
<script type="text/javascript">
    Highcharts.setOptions({
        lang: {
            decimalPoint: ',',
            thousandsSep: '.'
        }
    });

    <?php
    if (isset($graf1Data) && !empty($graf1Data)) {
        // Define all months for the year (Update the year as needed)
        $months = [
            '2025-01' => 'Janeiro',
            '2025-02' => 'Fevereiro',
            '2025-03' => 'Março',
            '2025-04' => 'Abril',
            '2025-05' => 'Maio',
            '2025-06' => 'Junho',
            '2025-07' => 'Julho',
            '2025-08' => 'Agosto',
            '2025-09' => 'Setembro',
            '2025-10' => 'Outubro',
            '2025-11' => 'Novembro',
            '2025-12' => 'Dezembro',
            // and so on...
        ];

        // Initialize data array with zeroes for the year
        $graf1Categories = [];
        foreach ($months as $month => $monthName) {
            $graf1Categories[$month] = 0;
        }

        // Update the data array with actual values
        foreach ($graf1Data as $month => $total) {
            if (isset($graf1Categories[$month])) {
                $graf1Categories[$month] = $total;
            }
        }

        // Convert data array to JavaScript format
        $graf1DataFormatted = [];
        foreach ($graf1Categories as $month => $total) {
            $graf1DataFormatted[] = "['" . $months[$month] . "', $total]";
        }
    ?>
        Highcharts.chart('graf1', {
            chart: {
                type: 'areaspline'
            },
            title: {
                text: 'Total de IS por MÊS 2025'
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
            series: [{
                name: 'Valor',
                data: [
                    <?php echo implode(',', $graf1DataFormatted); ?>
                ],
                dataLabels: {
                    enabled: true,
                    rotation: 0,
                    color: '#FFFFFF',
                    align: 'center',
                    y: 10,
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

    <?php if (isset($graf2Data) && !empty($graf2Data)) { ?>
        <?php
        $graf2Categories = [];
        foreach ($graf2Data as $year => $total) {
            $graf2Categories[] = "['$year', $total]";
        }
        ?>
        Highcharts.chart('graf2', {
            chart: {
                type: 'spline'
            },
            title: {
                text: 'IS por ANO '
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
            series: [{
                name: 'Valor',
                data: [
                    <?php echo implode(',', $graf2Categories); ?>
                ],
                dataLabels: {
                    enabled: true,
                    rotation: 0,
                    color: '#FFFFFF',
                    align: 'center',
                    y: 10,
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

    <?php if (isset($graf3Data) && !empty($graf3Data)) { ?>
        <?php
        $graf3Categories = [];
        foreach ($graf3Data as $tipo => $total) {
            $graf3Categories[] = "['$tipo', $total]";
        }
        ?>
        Highcharts.chart('graf3', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'IS por Assunto '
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
            series: [{
                name: 'Valor',
                data: [
                    <?php echo implode(',', $graf3Categories); ?>
                ],
                dataLabels: {
                    enabled: true,
                    rotation: 0,
                    color: '#FFFFFF',
                    align: 'center',
                    y: 10,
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

    <?php if (isset($graf7Data) && !empty($graf7Data)) { ?>
        <?php
        $graf7Categories = [];
        foreach ($graf7Data as $tipo => $total) {
            $graf7Categories[] = "['$tipo', $total]";
        }
        ?>
        Highcharts.chart('graf7', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'IS por Orgão de origem'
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
            series: [{
                name: 'Valor',
                data: [
                    <?php echo implode(',', $graf7Categories); ?>
                ],
                dataLabels: {
                    enabled: true,
                    rotation: 0,
                    color: '#FFFFFF',
                    align: 'center',
                    y: 10,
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


    <?php if (isset($graf6Data) && !empty($graf6Data)) { ?>
        <?php
        $graf6Categories = [];
        foreach ($graf6Data as $municipio => $total) {
            $graf6Categories[] = "['$municipio', $total]";
        }
        ?>
        Highcharts.chart('graf6', {
            chart: {
                type: 'pie'
            },
            title: {
                text: 'IS por Destino '
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b> ({point.y} ocorrências)' // Exibe o valor e a porcentagem
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '{point.name}: {point.y} ocorrências', // Exibe o nome do município e a quantidade
                        style: {
                            fontSize: '13px',
                            fontFamily: 'Verdana, sans-serif',
                            color: 'black' // Cor do texto
                        }
                    }
                }
            },
            series: [{
                name: 'Quantidade',
                data: [
                    <?php echo implode(',', $graf6Categories); ?>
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



    
</script>