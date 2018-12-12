<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">

    <title>Спутниковый трекер Garmin inReach mini</title>

    <link href="css/style.css" rel="stylesheet">
    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/modern-business.css" rel="stylesheet">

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

        <!-- Page Heading/Breadcrumbs -->
        <div class="row">
            <div class="col-lg-12">
                <h3 class="page-header">
				Спутниковый трекер Garmin inReach mini
                </h3>
                <ol class="breadcrumb">
                    <li><a href="/">Главная</a>
                    </li>
                    <li><a href="trackers.php">Спутниковые трекеры</a>
					</li>
                    <li class="active">Garmin inReach mini</li>
                </ol>
            </div>
        </div>
        <!-- /.row -->

        <!-- Portfolio Item Row -->
        <div class="row">

            <div class="col-md-8">
                <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                    <!-- Indicators -->
                    <ol class="carousel-indicators">
                        <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
                        <li data-target="#carousel-example-generic" data-slide-to="1"></li>
                        <li data-target="#carousel-example-generic" data-slide-to="2"></li>
                        <li data-target="#carousel-example-generic" data-slide-to="3"></li>
                    </ol>

                    <!-- Wrapper for slides -->
                    <div class="carousel-inner">
                  		<div class="item active">
                            <img class="img-responsive" src="img/trackers/inreach-mini-1.jpg" alt="inReach mini">
                        </div>
                        
                        <div class="item">
                            <img class="img-responsive" src="img/trackers/inreach-mini-2.jpg" alt="inReach mini">
                        </div>
                        
                        <div class="item">
                            <img class="img-responsive" src="img/trackers/inreach-mini-3.jpg" alt="inReach mini">
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img/trackers/inreach-mini-4.jpg" alt="inReach mini">
                        </div>
                    </div>
                    

                    <!-- Controls -->
                    <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
                        <span class="glyphicon glyphicon-chevron-left"></span>
                    </a>
                    <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
                        <span class="glyphicon glyphicon-chevron-right"></span>
                    </a>
                </div>
                <br />
                <br />
                <div class="col-md-4">
                    <div class="panel panel-default text-center">
                        <div class="panel-heading">
                            <h3 class="panel-title"><b>Цена</b></h3>
                        </div>
                        <div class="panel-body">
                            <span class="price">600<sup>$</sup>
                        </div>
                        <ul class="list-group text-left">
                       		<li class="list-group-item">Спутниковый трекер <br> <b>Garmin inReach mini</b></li>
                       		<li class="list-group-item">Карабин и адаптер крепления</li>
                            <li class="list-group-item">USB кабель</li>
                            <li class="list-group-item">Инструкция</li>
                            <li class="list-group-item text-center"><button class="btn btn-primary" data-toggle="modal" data-target="#Iridium">Заказать</button>
                            </li>
                        </ul>
                    </div>
                </div>
            <div class="col-md-8">
                <div class="panel panel-info text-left">
                    <div class="panel-heading">
                        <h3 class="panel-title text-center">Характеристики</h3>
                    </div>
                    <ul class="list-group">
                        <li class="list-group-item">Габариты:5.17 x 9.90 x 2.61 cm, вес: 120 гр</li>
                   		<li class="list-group-item">Автономность: до 24 дней без подзарядки</li>
                        <li class="list-group-item">Класс защиты: IPX7 и MIL-STD-810F</li>
                   		<li class="list-group-item">Сопряжение с смартфоном через Bluetooth</li>
                        <li class="list-group-item">Кнопка SOS</li>
                        <li class="list-group-item">Двухсторонний обмен текстовыми сообщениями</li>
                        <li class="list-group-item">Трэкеинг и передача локации через портал MapShare®</li>
                        </li>
                    </ul>
                </div>
            </div>
        
            </div>
            
           <form action="https://formspree.io/a.bub@me.com" method="POST">
            <input type="hidden" name="_next" value="http://satphone.com.ua/done.php" />
            <input type="hidden" name="_subject" value="Заказ Satphone" />
           <input type="hidden" name="zakaz_type" value="Трекеры">
           <input type="hidden" name="tovar" value="">
           <input type="hidden" name="tovar_url" value="">
            <div class="modal fade" id="Iridium" tabindex="-1" role="dialog" aria-labelledby="IridiumLabel" aria-hidden="true">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Закрыть</span></button>
					<h4 class="modal-title" id="IridiumLabel">Форма заказа</h4>
				  </div>
				  <div class="modal-body">
				  	<h4 style="padding-top:0;margin-top:0;">Вы заказываете – DeLoreme InReach mini</h4>
					<div class="input-group">
					  <span class="input-group-addon">&#9997</span>
					  <input type="text" class="form-control" placeholder="Ваше имя" name='u_name'>
					</div>
					<br />
					<div class="input-group">
					  <span class="input-group-addon">&#8481</span>
					  <input type="text" class="form-control" placeholder="Контактный номер телефона" name='u_tel'>
					</div>
					<br />
					<div class="input-group">
					  <span class="input-group-addon">&#9993</span>
					  <input type="text" class="form-control" placeholder="E-mail" name='u_mail'>
					</div>
				  </div>
				  <div class="modal-footer">
					<button type="submit" class="btn btn-primary" type="submit" value="Отправить">Отправить</button>
				  </div>
				</div>
			  </div>
			</div>
			</form>

            <div class="col-md-4">
                <h3>Описание модели</h3>
                <p>Garmin InReach mini самый компактный спутниковый трэкер. Основной "фишкой" данного устройства являются именно его размеры - минимальные габариты и вес всего 120 грамм. При этом заявленная автономность работы не сильно уступает старшим моделям InReach SE и Explorer: 90 часов в режиме трэкинга раз в 10 минут и до 24 дней в режиме трэкинга раз в 30 минут.</p>
                <p>Garmin InReach mini идеально подойдет для путешественников которым каждый грамм лишнего веса важен. Хоть по функциональности устройство достаточно ограничено, но все основные возможности трэкера доступны: навигация, трэкинг и даже возможность двухсторонней передачи текстовых сообщений. Работа через спутниковую сеть Iridium обеспечивает возможность работы по всей планете - от полюса до полюса.</p>
                <p>Возможность подключать InReach mini к смартфону через Bluetooth позволяет использовать фирменное приложение Earthmate и получать даже непосредственно на монохромный экран трэкера погоду, минимальную навигацию и сообщения.</p>
                <p>Трэкер оснащен кнопкой SOS для отправки сигнала о бедствии и координат на заранее введенные номера. Класс защиты MIL-STD-810F и водозащита по стандарту IPx7 позволяет использовать устройство в самых тяжелых условиях.</p>
                <p>Все эти возможности доступны по достаточно доступным тарифам от 12$/месяц. В вариациях подписки на месяц или на год.</p>
                <br>
                <br>
                <p class="lead"><a href="#" data-toggle="modal" data-target="#tarif">> Тарифы Garmin InReach</a></p>

                <!-- Тарифы -->
                <div class="modal fade" id="tarif" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Тарифы Garmin inReach</h4>
                      </div>
                      <div class="modal-body">
                        <img src="img/trackers/garmin-tariff.png" class="img-responsive">
                        <br>
                        <p>Подключение и активация может быть произведена пользователем самостоятельно на <a href="https://explore.garmin.com/en-US/inreach/" rel="nofollow" target="_blank">сайте Garmin.</a></p>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Закрыть</button>
                      </div>
                    </div>
                  </div>
                </div>
             </div>
			
        </div>
        <!-- /.row -->

		<div>
		<h5>Проконсультироваться, узнать подробности и купить спутниковый трекер Garmin inReach mini можно в нашем офисе в Киеве или Одессе. <br> На всю нашу продукцию распространяется гарантия производителя сроком на 1 год. Любой заказ бесплатно доставляем по территории Украины.</h5>
		</div>

    </div>
    <!-- /.container -->
        <!-- Footer -->

        <?php include ("include/footer.htm"); ?>

    <!-- jQuery Version 1.11.0 -->
    <script src="js/jquery-1.11.0.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>

    <script>$(function() {
            	$("input[name=tovar]").val(document.title);
            	$("input[name=tovar_url]").val(document.URL);
            });
            </script>
            
</body>

</html>
