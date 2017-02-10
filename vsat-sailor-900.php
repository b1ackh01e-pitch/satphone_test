<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Спутниковый терминал VSAT SAILOR 900 Ka</title>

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
				Cпутниковый терминал VSAT Sailor 900
                </h3>
                <ol class="breadcrumb">
                    <li><a href="/">Главная</a>
                    </li>
                    <li><a href="vsat.php">VSAT</a>
                    </li>
                    <li class="active">VSAT Sailor 900 Ka</li>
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
                            <img class="img-responsive" src="img/vsat/900-1.jpg" alt="VSAT Sailor 900">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/vsat/900-2.JPG" alt="VSAT Sailor 900">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/vsat/900-3.JPG" alt="VSAT Sailor 900">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/vsat/900-4.jpg" alt="VSAT Sailor 900">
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
                        <h3 class="panel-title">Цена</h3>
                    </div>
                    <div class="panel-body">
                        <span class="price"><sup>$ </sup>51 495<sup> +НДС</sup></span>
                        <span class="period"><b>Уточняйте актуальную цену.</b> Из-за сезонности спроса на подобное оборудование и различных поставщиков, иногда цена может ощутимо меняться в меньшую сторону.</span>
                    </div>
                    <ul class="list-group">
                   		<li class="list-group-item">Качественный сервис</li>
                   		<li class="list-group-item">Своевременная доставка</li>
                        <li class="list-group-item">Тех. поддержка</li>
                        <li class="list-group-item"><button class="btn btn-primary" data-toggle="modal" data-target="#BGANExplorer">Заказать</button>
                        </li>
                    </ul>
                </div>
            </div>
        
            </div>
            
           <form action="https://formspree.io/a.bub@me.com" method="POST">
            <input type="hidden" name="_next" value="http://satphone.com.ua/done.php" />
            <input type="hidden" name="_subject" value="Заказ Satphone" />
           <input type="hidden" name="zakaz_type" value="VSAT">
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
				  	<h4 style="padding-top:0;margin-top:0;">Вы заказываете – VSAT Sailor 900</h4>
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
                <p>SAILOR 900 VSAT – совершенная стабилизированная антенная система Ku-диапазона для морских судов, созданная с тем же высоким качеством и превосходными характеристиками, которые позволили системе SAILOR десятилетиями удерживать лидерство в производстве профессиональных морских средств связи. Сотни систем, распроданных по всему миру в кратчайшее время реально устанавливают новый стандарт.</p>
                <p>SAILOR 900 VSAT – простая и быстрая в развертывании, стабилизированная по трем осям антенна VSAT с превосходными радиочастотными характеристиками в метровом диапазоне. Всестороннее тестирование Eutelsat показало, что SAILOR 900 VSAT работает со всеми передовыми платформами VSAT, представленными на рынке.</p>
                <p>Каждая антенная система SAILOR 900 VSAT проходит заводские испытания, оснащена стандартизированными радиочастотными компонентами высшего качества – 8-ваттным BUC (антенным преобразователем частоты), LNB (малошумными блокираторами), блоком управления объектами/диплексером, – и всего с одним кабелем между антенной и подпалубными помещениями. Антенна поставляется полностью сбалансированной, конфигурированной и не требует никаких предустановочных операций. Это позволяет экономить время и деньги, а также обеспечивает превосходные радиочастотные характеристики, делая SAILOR 900 VSAT наиболее экономичной антенной Ku-диапазона на рынке.</p>
                <p>SAILOR 900 VSAT может работать с двумя антенными системами при одном модеме без необходимости в дополнительном блоке для управления этой функцией. Необходимость в этом возникает, когда судну необходима связь со спутником при наличии помехи этой связи. Соединением между спутником и модемом управляют два антенных контроллера SAILOR.</p>
                <h3 style="text-align: center;"><a href="vsat-rates.php">Тарифы VSAT >>></a></h3>
            </div>
            <div class="col-md-6">
                <h3>Технические характеристики системы</h3>
                <ul>
                	 <li><b>Полоса частот:</b> Ku / Ka-диапазон (VSAT)</li>
                	  <li><b>Размер отражателя:</b> 103 см/40,6 дюйма</li>
                	  <li><b>Сертификация:</b> Соответствует требованиям CE (морской вариант), ETSI, FCC</li>
                	  <li><b>Рабочий диапазон источника питания:</b> 20 - 32 В пост. тока (пусковое напряжение: 22 В пост. тока гарантировано)</li>
                	  <li><b>Полная потребляемая мощность:</b> 370 Вт пиковая, 175 Вт в обычном режиме</li>
                    <li><b>Полоса частот:</b> Rx От 10,70 до 12.75 ГГц; Tx От 13,75 до 14,50 ГГц (расширенная).</li>
                    <li><b>Антенный кабель:</b> Кабель от блока управления антенной (ACU) к надпалубному блоку (ADU) — Один коаксиальный, 50 Ом для Rx, Tx, модема ACU-ADU и питания.</li>
                    <li><b>Требования к кабелю от ACU к ADU:</b> Радиочастотные потери при 1950 MHz < 20 дБ, 4450 MHz < 35 дБ. Сопротивление пост. току: < 0,9 Ом </li>
                    <li><b>Антенные разъемы: </b>Гнездовой разъем типа N (50 Ом)</li>
                    <li><b>Техническое обслуживание, регламентное:</b> Нет</li>
                    <li><b>Техническое обслуживание, внеплановое:</b> Заменяются все электронные, электромеханические модули и ленты</li>
                    <li><b>Встроенное тестирование:</b> Самотестирование при включении питания, запуск тестирования оператором и непрерывный мониторинг с записью ошибок в журнал</li>
                    <li><b>Выключение питания:</b> Автоматический безопасный режим</li>
                    <li><b>Интерфейсы:</b> 1 x разъем типа N для антенного радиочастотного кабеля (50 Ом) <br>
                        с автоматической компенсацией потерь в кабеле <br>
                        2 x разъем типа F (75 Ом) для диапазонов Rx / Tx к модему VSAT <br>
                        1 x Ethernet Data (управление по модему VSAT) <br>
                        1 x RS-422 Data (управление по модему VSAT) <br>
                        1 x RS-232 Data (управление по модему VSAT) <br>
                        1 x NMEA 0183 (RS-422) и NMEA 2000 для входа Gyro/GPS Compass <br>
                        2 x Ethernet (пользовательский) <br>
                        1 x Ethernet (ThraneLink, обслуживание, установка и т.д.) <br>
                        1 x ввод питания пост. тока <br>
                        1 x болт заземления
                        </li>
                    <li><b>Входная мощность: </b>20-32 В пост. тока, 370 Вт пик., 175 Вт обычн.</li>
                    <li><b>Протокол модема (ABS): </b>iDirect OpenAMIP и пользовательский протокол <br>
                    Comtech ROSS Open Antenna Management (ROAM) <br>
                    ESS Satroaming <br>
                    STM SatLink
                    </li>
                    <li><b>Дисплей: </b>Дисплей на органических светодиодах (красный), 5 кнопок, 3 независимых светодиодных индикатора и выключатель</li>
                    <li><b>Класс электробезопасности: </b>IP20</li>
                    <li><b>Зоны, закрытые для передачи: </b>8 зон, программируемых по азимуту и возвышению</li>
                    <li><b>Поддерживаемые типы модемов: </b>iDirect iNFINITI серии 5000 <br>
                    iDirect Evolution X5 <br>
                    Comtech CDM-570L/625L <br>
                    Comtech CDM-570L с ROSS (ROAM) <br>
                    Обычный модем VSAT <br>
                    Gilat SkyEdgeII <br>
                    STM SatLink 2900
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <h3>Надпалубный блок</h3>
                <ul>
                     <li><b>Тип антенны, опорно-поворотное устройство:</b> Стабилизация антенны слежения по 3 осям (плюс автоматическое рысканье) со встроенным GPS</li>
                      <li><b>Тип антенны, система отражателей:</b> Отражатель/вспомогательный отражатель, кольцевой фокус</li>
                      <li><b>Коэффициент усиления при передаче:</b> 41,6 дБи норм. при 14,25 ГГц (без обтекателя)</li>
                      <li><b>Коэффициент усиления при приеме:</b> 40,6 дБи норм. при 11,70 ГГц (без обтекателя)</li>
                      <li><b>Выходная мощность BUC (антенного преобразователя частоты):</b> 8 Вт</li>
                      <li><b>Мощность эквивалентного изотропного излучателя :</b>≥50,1 дБВт (вкл. обтекатель)</li>
                      <li><b>Малошумный блокиратор (LNB):</b> 2 многополосных блока LNB (выбор полосы – при помощи ACU)</li>
                      <li><b>Приёмник слежения:</b> Внутренний "широкополосный/модуляционный" и модем RSSI VSAT</li>
                      <li><b>Угол места:</b> от -28° до +120°</li>
                      <li><b>Перекрестное возвышение:</b> +/-42°</li>
                      <li><b>Азимут:</b> Неограниченный (вращающееся соединение)</li>
                      <li><b>Колебания судна, комбинированные угловые мин.:</b> Бортовая качка +/-30°, килевая качка +/-15°, рысканье +/-10°</li>
                      <li><b>Корабль, скорость поворота и ускорение:</b>15°/с и 15°/с2</li>
                      <li><b>Колебания ADU, линейные:</b> Линейные ускорения макс. +/-2,5 g в любом направлении</li>
                      <li><b>Захват спутника:</b> Автоматически – со входом Gyro/GPS Compass</li>
                      <li><b>Ударная нагрузка:</b> Военный стандарт MIL-STD-81 0F 516.5 (Proc. II), IEC EN 60721 -4-6</li>
                      <li><b>Влажность:</b> 100 %, конденсация</li>
                      <li><b>Класс герметичности корпуса:</b> IEC 945 открытый / IPX6</li>
                      <li><b>Ветер:</b> 80 узлов (150 км/час) в рабочем режиме, 110 узлов (200 км/час) максимальная</li>
                      <li><b>Обледенение, максимально допустимое:</b> 25 мм/1 дюйм</li>
                      <li><b>Солнечное излучение:</b> 1120 Вт/м2 в соответствии с военным стандартом MIL-STD-81 0F 505.4</li>
                      <li><b>Безопасное отклонение от курса:</b>1 м / 40 дюймов " в соответствии с EN60945</li>
                      <li><b>Размеры (габаритные):</b> Высота: H 150 см / 58.9 дюйма; Диаметр: ∅ 130 см/51,3 дюйма</li>
                      <li><b>Вес:</b> 126,5 кг/279 фунтов</li>
                </ul>
                <br>
                <img src="img/vsat/vsat-antenna.png">
            </div>

        </div>
        <!-- /.row -->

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
