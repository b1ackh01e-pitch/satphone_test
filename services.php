<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Хотите купить спутниковый телефон или подключить? Ищите варианты спутниковой связи или тарифы? Тогда вы попали пришли в правильное место.">
    <meta name="keywords" content="спутниковая связь, спутниковые телефоны, подключить спутниковую связь">

   <title>Услуги по подключению, продаже и поддержке в сфере спутниковой связи Iridium, Inmarsat, Thuraya и Globalster.</title>

    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/modern-business.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <style>
    	#support {
    margin-left: 15px;
	background:url("img/support.jpg") no-repeat;
	display: block;
	width: 1111px;
	height: 180px;
	margin-bottom: 7px;
	border-radius: 5px;
		}

		#support:hover {
			background-position: 0 -180px;
		}

		#connection {
    margin-left: 15px;
	background:url("img/connect.jpg") no-repeat;
	display: block;
	width: 1111px;
	height: 180px;
	margin-bottom: 7px;
	border-radius: 5px;
		}

		#connection:hover {
			background-position: 0 -180px;
		}

		#buy {
    margin-left: 15px;
	background:url("img/buy.jpg") no-repeat;
	display: block;
	width: 1111px;
	height: 180px;
	margin-bottom: 7px;
	border-radius: 5px;
		}

		#buy:hover {
			background-position: 0 -180px;
		}

		#services {
    margin-left: 15px;
	background:url("img/services.jpg") no-repeat;
	display: block;
	width: 1111px;
	height: 180px;
	margin-bottom: 7px;
	border-radius: 5px;
		}

		#services:hover {
			background-position: 0 -180px;
		}

		.services-text{
			font-size: 18pt;
			color: #fff;
			padding: 30px;
			text-shadow: 1px 1px 2px black, 0 0 1em black;
		}
    </style>

</head>

<body>
 <?php include ("include/header.htm"); ?>

    <!-- Page Content -->
    <div class="container">
    	<div class="col-lg-12">
                <h4 class="page-header">Мы предоставляем полный спектр услуг в сфере спутниковой связи: продажа, подключение, поддержка и обслуживание.</h4>
            </div>
        <div class="row">

        	<div class="col-lg-12">
        		<div id="buy"><div class="services-text lead"><b>Продажа и аренда спутникового оборудования любого типа</b> <br> Iridium, Inmarsat, Thuraya, Globalstar. <br> От небольших спутниковых телефонов до профессионального спутникового оборудования.</div></div>
			</div>

			<div class="col-lg-12">
        		<div id="connection"><div class="services-text lead"><b>Подключение и пополнение счета</b> <br> Официальное подключение, с сохранением анонимности клиента. <br> Возможность открытия кредитной линии по счету.</div></div>
			</div>

        	<div class="col-lg-12">
        		<div id="support"><div class="services-text lead"><b>Support 24/7</b> <br> Мы всегда на связи для наших клиентов. <br> Постоянная помощь, консультации и поддержка в использовании оборудования.</div></div>
			</div>

			<div class="col-lg-12">
        		<div id="services"><div class="services-text lead"><b>Обслуживание</b> <br> Официальная гарантия. <br> Помощь в обслуживании и ремонт оборудования.</div></div>
			</div>
	
    	</div>
	</div>  

        <!-- Footer -->
        <footer>
      <?php include ("include/footer.htm"); ?>
        </footer>

    </div>
    <!-- /.container -->

    <!-- jQuery Version 1.11.0 -->
    <script src="js/jquery-1.11.0.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>
    
    <script>
    		$(function() {
            	$("input[name=tovar]").val(document.title);
            	$("input[name=tovar_url]").val(document.URL);
        	  });
    </script>
    
    <script type="text/javascript">
		selectList = document.forms["balans"].elements["operator"];
		selectedIndex = selectList.selectedIndex;
		value = selectList.options[selectedIndex].value;
		text = selectList.options[selectedIndex].text;
	</script>

</body>

</html>
