<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Cпутниковый терминал BGAN Explorer 510</title>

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
   <?php echo file_get_contents('include/header.htm') ?>
    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
        <div class="row">
            <div class="col-lg-12">
                <h3 class="page-header">
				Cпутниковый терминал BGAN Explorer 510
                </h3>
                <ol class="breadcrumb">
                    <li><a href="/">Главная</a>
                    </li>
                    <li><a href="wae.php">Спутниковое оборудование</a>
                    </li>
                    <li class="active">Cпутниковый терминал BGAN Explorer 510</li>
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
                        <li data-target="#carousel-example-generic" data-slide-to="4"></li>
                    </ol>

                    <!-- Wrapper for slides -->
                    <div class="carousel-inner">
                        <div class="item active">
                            <img class="img-responsive" src="img/earth/explorer-510-1.jpg" alt="BGAN 510">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/earth/explorer-510-2.jpg" alt="BGAN 510">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/earth/explorer-510-3.jpg" alt="BGAN Explorer 510">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/earth/explorer-510-4.jpg" alt="Cobham BGAN 510">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/earth/explorer-510-5.jpg" alt="Cobham Explorer 510">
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
                <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-primary text-center">
                    <div class="panel-heading">
                        <h3 class="panel-title">Купить</h3>
                    </div>
                    <div class="panel-body">
                        <span class="price"><sup>$</sup>2900<sup></sup></span>
                        <span class="period"><b>Уточняйте актуальную цену.</b> Из-за сезонности спроса на подобное оборудование и различных поставщиков, иногда цена может ощутимо меняться в меньшую сторону.</span>
                    </div>
                    <ul class="list-group">
                   		<li class="list-group-item">Качественный сервис</li>
                   		<li class="list-group-item">Своевременная доставка</li>
                        <li class="list-group-item">Тех. поддержка</li>
                        <li class="list-group-item">Напоминание о необходимости пополнения счета</li>
                        <li class="list-group-item"><button class="btn btn-primary" data-toggle="modal" data-target="#BGANExplorer">Заказать</button>
                        </li>
                    </ul>
                </div>
            </div>
        
            </div>
            
           <form action="https://formspree.io/a.bub@me.com" method="POST">
            <input type="hidden" name="_next" value="http://satphone.com.ua/done.php" />
            <input type="hidden" name="_subject" value="Заказ Satphone" />
           <input type="hidden" name="zakaz_type" value="BGANExplorer">
           <input type="hidden" name="tovar" value="">
           <input type="hidden" name="tovar_url" value="">
            <div class="modal fade" id="BGANExplorer" tabindex="-1" role="dialog" aria-labelledby="BGANExplorerLabel" aria-hidden="true">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Закрыть</span></button>
					<h4 class="modal-title" id="BGANExplorerLabel">Форма заказа</h4>
				  </div>
				  <div class="modal-body">
				  	<h4 style="padding-top:0;margin-top:0;">Вы заказываете – BGAN Explorer 510</h4>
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
                <p>Новый спутниковый терминал BGAN Explorer 510 от Cobham ориентирован на беспроводную спутниковую связь для работы на суше. Новое приложение, для смартфонов на базе Android и iOS, под названием Explorer Connect в связке с терминалом Explorer 510 превратит Ваши смартфоны в мощные устройства спутниковой связи.</p>
                <p>Наличие USB порта позволяет подключится к терминалу проводным способом, а опционный USB-стик Explorer LTE dongle дает возможность переключаться на сотовые сети, когда они доступны и наоборот подключаться к системе BGAN, когда Вы находитесь на краю земли. Explorer 510 предоставляет голосовую связь высочайшего качества и скорость обмена данными до 464 кбит/сек. </p>
                <p>BGAN Explorer 510 идеально подходит для репортеров, служб экстренного реагирования, исследователям, путешествинникам и впринципе для любой деятельности связанной с разъездами и необходимостью передачи данных, голосовых звонков и доступа в интернет в полевых условиях. Габариты терминала равны примерно небольшому нэтбуку, терминал является самым маленьким в линейке Explorer BGAN при этом может с легкостью заменить старшие модели. Размеры: 200×200×50 мм и вес 1,3 кг. <br> Обновленный Explorer BGAN 510 впитал все лучшее от предшественников, получил обновленный дизайн и еще более высококачественную и стабильную спутниковую связь.</p>
                <p><a href="blog/blog-20.php">Таблица сравнения всех терминалов BGAN Explorer</a></p>
                <p><a href="https://www.youtube.com/watch?v=n53zBGFhZ7Q" target="_blank">Видео обзор и эксплуатация терминала Explorer 510</a></p>
            </div>
            <div class="col-md-4">
                <h3>Особенности</h3>
                <ul>
                	  <li>WLAN IEEE 802.11 b/g/n и USB, поддержка SMS</li>
                	  <li>Рабочая температура: –25°C ~ +55°C</li>
                	  <li>Защищен от пыли и влаги по стандарту IP-66</li>
                	  <li>Скорость передачи данных стандартная: до 464 Кб/с; Потоковая: 32, 64, 128 Кб/с</li>
                	  <li>Голосовая связь</li>
                	  <li>Время работы от батареи ± 3 часа, в зависимости от режима работы; в режиме ожидания до 36 часов.</li>
                </ul>
            </div>

        </div>
        <!-- /.row -->

		<div>
		<h5>Вы можете купить мобильный спутниковый терминал BGAN 510 у нас в офисе в Киеве, Одессе. Возможна доставка по всей Украине. <br> На всю нашу продукцию распространяется гарантия производителя сроком на 1 год. </h5>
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
