<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Активация симкарт операторов спутниковой связи Iridium, Inmarsat, Thuraya">
    <meta name="keywords" content="Пополнение счета, ваучеры, сим-карты Thuraya, Inmarsat, Iridium, Globalstar, купить sim-карту">

   <title>Активировать сим-карту Thuraya, Inmarsat, Iridium, Globalstar</title>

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

</head>

<body>
 <?php include ("include/header.htm"); ?>

    <!-- Page Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
             <h2 class="page-header">Активировать сим-карту <small>Iridium, Inmarsat, Thuraya, Globalstar</small></h2>
            	<div class="well well-sm">
					<div class="row">
			           	<div class="col-lg-12">
			                <p>Запросы на активацию сим-карты происходят в течении 12 часов. После активации оператор присваивает номер телефона, который мы сообщим Вам любым удобным образом.</p>
			            </div>
			        </div>
				</div>     
            </div>

			 <form action="mailer/balance.php" method="post" name="balans">      
		     <input type="hidden" name="subject" value="Активация Satphone" />
		     <input type="hidden" name="tovar" value="">
			 <input type="hidden" name="tovar_url" value="">
			 <input id="check" name="check" type="hidden" value="" />
				<div class="col-lg-act" style="background-image:url(img/activation-background.jpg); border-radius: 4px;">      
					<div class="col-md-4-me text-center">
		 
						<select class="form-control" id="first" name="operator" style="width: 355px;" onChange="$('.operators-time').hide(); $('#' + this.value).show();">
							<option value="0">Выберите оператора</option>
							<option value="Iridium">Iridium</option>
							<option value="Inmarsat">Inmarsat</option>
							<option value="Thuraya">Thuraya</option>
						</select>

							<br>
						
						<select class="form-control operators-time" name="iridium" id="Iridium" style="width: 355px;display:none;">
							<option value="0">Выберите ваучер</option>
							<option value="75">75 мин (200$)</option>
							<option value="200">200 мин (600$)</option>
							<option value="300">300 мин (700$)</option>
							<option value="500">600 мин (850$)</option>
						</select>

						<select class="form-control operators-time" name="inmarsat" id="Inmarsat" style="width: 355px;display:none;">
							<option value="0">Выберите ваучер</option>
							<option value="50">50 unit (65$)</option>
							<option value="100">100 unit (120$)</option>
							<option value="250">250 unit (280$)</option>
							<option value="500">500 unit (550$)</option>
							<option value="1000">1000 unit (1050$)</option>
						</select>

						<select class="form-control operators-time" name="thuraya" id="Thuraya" style="width: 355px;display:none;">
							<option value="0">Выберите ваучер</option>
							<option value="50">50 unit (70$)</option>
							<option value="160">160 unit (220$)</option>
							<option value="500">500 unit (640$)</option>
						</select>

							<br>

						<div class="form-group">
							<input required type="text" class="form-control" name="sim_number" placeholder="Номер сим-карты (указан под штрих-кодом)">
						</div>
						<div class="form-group">
							<input required type="text" class="form-control" name="u_name" placeholder="Ваше имя">
						</div>
						<div class="form-group">
							<input required type="text" class="form-control" name="u_tel" placeholder="Контактный номер телефона">
						</div>
						<div class="form-group">
							<input type="email" class="form-control" name="u_mail" placeholder="Контактный e-mail">
						</div>
						<div class="checkbox text-left">
						  <label>
						    <input type="checkbox" name="paid" value="Да">
						    Я оплачивал ваучер и активацию
						  </label>
						</div>
							<button type="submit" onclick="document.getElementById('check').value ='antispamsat';" class="btn btn-primary" type="submit" value="Отправить">Заказать</button>
						</div>
					</div>
				</div>
			</form>
			<div class="panel panel-primary">
		  <div class="panel-heading">
		    <h3 class="panel-title">Бесплатно</h3>
		  </div>
		  <div class="panel-body">
		    При пополнении счета или активации сим-карты — бесплатная диагностика и, при необходимости, перепрошивка Вашего оборудования. <br> <a href="repair.php"> Подробнее о прошивках оборудования >>></a>
		  </div>
		</div>
    
</div>  
    </div>
    <!-- /.container -->
        <!-- Footer -->
      <?php include ("include/footer.htm"); ?>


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

	<script type="text/javascript">
		selectList = document.forms["balans"].elements["voucher"];
		selectedIndex = selectList.selectedIndex;
		value = selectList.options[selectedIndex].value;
		text = selectList.options[selectedIndex].text;
	</script>

</body>

</html>
