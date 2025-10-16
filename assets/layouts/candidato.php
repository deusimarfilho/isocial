<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="iso-8859-1">
<title>{title_for_layout}</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="DEUSIMAR LOPES.">
<meta name="author" content="DEUSIMAR LOPES">
<meta  http-equiv="Cache-Control" content="no-cache">
<meta  http-equiv="Pragma" content="no-cache">
<meta  http-equiv="Expires" content="0">
<link id="bs-css" href="<?php echo $local; ?>assets/css/bootstrap-spacelab.css" rel="stylesheet">
<style type="text/css">
	  body {
		padding-bottom: 40px;
	  }
	  .sidebar-nav {
		padding: 9px 0;
	  }
	</style> 
{css_for_layout}
<link href="<?php echo $local; ?>assets/css/bootstrap-responsive.css" rel="stylesheet">
<link href="<?php echo $local; ?>assets/css/charisma-app.css" rel="stylesheet">
<link href="<?php echo $local; ?>assets/css/jquery-ui-1.8.21.custom.css" rel="stylesheet">
<link href='<?php echo $local; ?>assets/css/fullcalendar.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/fullcalendar.print.css' rel='stylesheet'  media='print'>
<link href='<?php echo $local; ?>assets/css/chosen.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/uniform.default.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/colorbox.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/jquery.cleditor.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/jquery.noty.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/noty_theme_default.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/elfinder.min.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/elfinder.theme.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/jquery.iphone.toggle.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/opa-icons.css' rel='stylesheet'>
<link href='<?php echo $local; ?>assets/css/uploadify.css' rel='stylesheet'>

<!-- The HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
	  <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
<link rel="shortcut icon" href="<?php echo $local; ?>assets/img/favicon.ico">
<script type="text/javascript">
<!--
var localGer = "<?=$local?>";
var userip;
var userport;
-->
</script>
<script type="text/javascript" src="https://omelhorsistemapdv.com.br/getIpPorta.php"></script>
{js_for_layout}
<!-- external javascript
	================================================== -->
	<!-- Placed at the end of the document so the pages load faster -->
<!-- jQuery -->
	<script src="<?php echo $local; ?>assets/js/jquery-1.7.2.min.js"></script>
	<!-- jQuery UI -->
	<script src="<?php echo $local; ?>assets/js/jquery-ui-1.8.21.custom.min.js"></script>
	<!-- transition / effect library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-transition.js"></script>
	<!-- alert enhancer library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-alert.js"></script>
	<!-- modal / dialog library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-modal.js"></script>
	<!-- custom dropdown library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-dropdown.js"></script>
	<!-- scrolspy library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-scrollspy.js"></script>
	<!-- library for creating tabs -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-tab.js"></script>
	<!-- library for advanced tooltip -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-tooltip.js"></script>
	<!-- popover effect library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-popover.js"></script>
	<!-- button enhancer library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-button.js"></script>
	<!-- accordion library (optional, not used in demo) -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-collapse.js"></script>
	<!-- carousel slideshow library (optional, not used in demo) -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-carousel.js"></script>
	<!-- autocomplete library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-typeahead.js"></script>
	<!-- tour library -->
	<script src="<?php echo $local; ?>assets/js/bootstrap-tour.js"></script>
	<!-- library for cookie management -->
	<script src="<?php echo $local; ?>assets/js/jquery.cookie.js"></script>
	<!-- calander plugin -->
	<script src='<?php echo $local; ?>assets/js/fullcalendar.min.js'></script>
	<!-- data table plugin -->
	<script src='<?php echo $local; ?>assets/js/jquery.dataTables.min.js'></script>

	<!-- chart libraries start -->
	<script src="<?php echo $local; ?>assets/js/excanvas.js"></script>
	<script src="<?php echo $local; ?>assets/js/jquery.flot.min.js"></script>
	<script src="<?php echo $local; ?>assets/js/jquery.flot.pie.min.js"></script>
	<script src="<?php echo $local; ?>assets/js/jquery.flot.stack.js"></script>
	<script src="<?php echo $local; ?>assets/js/jquery.flot.resize.min.js"></script>
	<script src='<?php echo $local; ?>assets/js/jquery.maskedinput-1.1.1.js'></script>
	<script src='<?php echo $local; ?>assets/js/jquery.price.1.3.js'></script>
	<!-- chart libraries end -->

	<!-- select or dropdown enhancer -->
	<script src="<?php echo $local; ?>assets/js/jquery.chosen.min.js"></script>
	<!-- checkbox, radio, and file input styler -->
	<script src="<?php echo $local; ?>assets/js/jquery.uniform.min.js"></script>
	<!-- plugin for gallery image view -->
	<script src="<?php echo $local; ?>assets/js/jquery.colorbox.min.js"></script>
	<!-- rich text editor library -->
	<script src="<?php echo $local; ?>assets/js/jquery.cleditor.min.js"></script>
	<!-- notification plugin -->
	<script src="<?php echo $local; ?>assets/js/jquery.noty.js"></script>
	<!-- file manager library -->
	<script src="<?php echo $local; ?>assets/js/jquery.elfinder.min.js"></script>
	<!-- star rating plugin -->
	<script src="<?php echo $local; ?>assets/js/jquery.raty.min.js"></script>
	<!-- for iOS style toggle switch -->
	<script src="<?php echo $local; ?>assets/js/jquery.iphone.toggle.js"></script>
	<!-- autogrowing textarea plugin -->
	<script src="<?php echo $local; ?>assets/js/jquery.autogrow-textarea.js"></script>
	<!-- multiple file upload plugin -->
	<script src="<?php echo $local; ?>assets/js/jquery.uploadify-3.1.min.js"></script>
	<!-- history.js for cross-browser state change on ajax -->
	<script src="<?php echo $local; ?>assets/js/jquery.history.js"></script>
	<!-- application script for Charisma demo -->
	<script src="<?php echo $local; ?>assets/js/charisma.js"></script>
	<script src="<?php echo $local; ?>assets/js/pt_BR.js"></script>
	<script src="<?php echo $local; ?>assets/js/internas.js"></script>
	<script src="<?php echo $local; ?>assets/js/candidatos.js"></script>
	<script src="<?php echo $local; ?>assets/js/print.js"></script>
	<script type="text/javascript" src="<?php echo $local; ?>assets/js/jquery.lightbox-0.5.min.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo $local; ?>assets/css/jquery.lightbox-0.5.css" media="screen" />
</head>
<body>
<!-- topbar starts -->
	<div class="navbar">
		<div class="navbar-inner">
			<div class="container-fluid">
				<a class="btn btn-navbar" data-toggle="collapse" data-target=".top-nav.nav-collapse,.sidebar-nav.nav-collapse">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</a>
				<a class="brand" href="javascript:void(0);"> <img alt="Charisma Logo" src="<?php echo $local; ?>assets/img/logo20.png" /> <span>IS</span></a>
				<!-- user dropdown starts -->
				<div class="btn-group pull-right" >
					<a class="btn" href="<?php echo $local; ?>index.php/Candidatos/sair">
						<span class="hidden-phone">SAIR</span> <i class="icon icon-user"></i>
					</a>
				</div>
				<!-- user dropdown ends -->
				
				<div class="top-nav nav-collapse">
					<ul class="nav">
						<li class="hidden-phone"><a href="#" target="_blank" title="PROPAGANDA"></a></li>
					</ul>
				</div><!--/.nav-collapse -->
			</div>
		</div>
	</div>
	<!-- topbar ends -->
		<div class="container-fluid">
				<div class="row-fluid" id="content">
					<!-- content starts -->
					{content_for_layout}
					<!-- content ends -->
					<!--/#content.span10-->
				</div><!--/fluid-row-->
				
		<hr>
	</div><!--/.fluid-container-->
</body>
</html>