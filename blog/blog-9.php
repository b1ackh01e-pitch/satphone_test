<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">

    <title>Использование Inmarsat IsatPhone 2 как модем</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/modern-business.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>
  <?php include ("../include/header.htm"); ?> 

    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
        <div class="row">
            <div class="col-lg-12">
                <h3 class="page-header">Статьи о спутниковых телефонах, оборудовании и спутниковой связи.
                  <br>  <small>Inmarsat, Iridium, Thuraya, Globalstar </small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="../index.php">Главная</a>
                    </li>
                    <li class="active">Статьи</li>
                </ol>
            </div>
        </div>
        <!-- /.row -->

        <!-- Content Row -->
       <div class="row">
            <div class="col-lg-12">
				<p class="lead">Найстройка и использование Inmarsat IsatPhone 2 для подключения к интернету.</p>
				<div class="col-md-3">
						<img class="img-responsive" src="../img/blog/isatphone2_service.png" alt="IsatPhone">
				</div>
				<p>Спутниковый телефон IsatPhone 2 отличное средство связи с возможностью передачи данных. Именно настройку телефона и компьютера на передачу данных рассмотрим в этой статье. Подключение к интернету происходит при помощи подключения телефона к персональном компьютеру через USB шнур, который идет в комплекте.</p>
				<p>Скорость подключения достаточно ограничена и подходит только для работы с почтой и передачи малых файлов, просматривания интернет страниц может быть проблематичной. Для максимально качественного использования интернет-соединения обязательно отключите все приложения и программы, которые могут пытаться получить данные или выйти в сеть в фоновом режиме (такие как скайп, погода, средства автоматического обновления и т.п.). Также для подключения к интернету сигнал на телефоне должен быть хотя бы 60%. Тарификация передачи данных поминутная, и ровняется стоимости обычного звонка на любой мобильный или стационарный телефон по миру = 1 unit за минуту.</p>
				<p>Также, очень рекомендуется использовать оптимизированные приложения для работы при использовании низкоскоростного интернета, такие как почтовый клиент Skyfile Mail. Таким образом оптимизируется скорость передачи данных и затраченные средства на использование интернет-соединения. </p>
				<p>Первое что необходимо сделать, это установить на Ваш компьютер драйвера Inmarsat, они загружены на фирменную флешку, которая также идет в комплекте с телефоном, или же их можно скачать: http://www.inmarsat.com/support/isatphone-2-support/ </p>
				<p><b>Быстрая настройка.</b></p>
				<p><b>1.</b> Установите на вашем ПК USB-драйверы. Для этого запустите USB-накопитель, поставляемый с вашим телефоном. Загрузите USB-драйверы и прочитайте руководство «Как установить USB-драйверы». Их также можно скачать с сайта http://www.inmarsat.com/support/isatphone-2-support/</p>
				<p><b>2.</b> Положите телефон на бок, направьте вверх антенну и убедитесь, что телефон готов к работе.</p>
				<p><b>3.</b> Подсоедините телефон к ПК при помощи USB-кабеля.</p>
				<p><b>4.</b> Определите COM-порт модема, к которому подсоединен телефон в режиме передачи данных. Для использования приложения передачи данных вам понадобится номер COM-порта. Для этого в Панели управления вашего ПК выберите Телефон и модем и зайдите на вкладку Модемы. Вы увидите название модема IsatPhone 2 Modem и COM-порт, к которому от подключен, напр. COM6. Или в Панели управления > Система перейдите на вкладку Оборудование. Щелкните клавишу Диспетчер устройств и прокрутите вниз список до пункта Модемы. Если USB-драйверы установлены, отобразится индикация IsatPhone 2 Modem. Щелкните правой кнопкой мыши элемент IsatPhone 2 Modem и выберите Свойства. Вы увидите Com-порт, напр. COM6.</p>
				<p><b>5.</b> Если это еще не сделано, установите выбранное приложение приема-передачи данных и следуйте инструкциям на экране.Описанные выше шаги следует выполнить только один раз. Для последующих соединений запустите приложение передачи данных и следуйте инструкциям на экране.</p>
				<p>Номер дозвона: <b>28</b>. Имя пользователя и пароль, большими буквами <b>INMARSAT</b>.</p>
				<br>
				<p>Если при быстрой настройке возникли какие-то проблемы, необходимо пройти полную настройку, ниже приведена подробная инструкция о полной настройке и установке драйверов для использования IsatPhone 2 в качестве модема.</p>
				<br>
				<img class="img-responsive" src="../img/blog/usb41.png">
				<br>
				<p><b>Установка драйвера на компьютер.</b> Запустите setup.exe и следуйте инструкциям на экране. При появлении сообщения о том, что это программное обеспечение не прошло тестирование Windows нажмите кнопку "Продолжить в любом случае" или в английском варианте "Continue Anyway". По окончанию установки должно появится сообщения об удачной установке драйвера.</p>
				<br>
				<img class="img-responsive" src="../img/blog/usb7-300x212.png">
				<p>Далее, включите Ваш IsatPhone 2 и с помощью USB кабеля подключите телефон к компьютеру. Компьютер распознает новое устройство и предложит найти драйвера. Выберите пункт "Не сейчас" и нажмите "Далее". В следующем окне выберите "Установить автоматически". Все, драйвер установлен и готов к использованию. Чтобы в этом удостовериться зайдите Пуск -> Панель управления -> Установка и удаление программ. В списке найдите установленный драйвер "IsatPhone USD Driver".</p>

				<br>
				<img class="img-responsive" src="../img/blog/ipp1-263x300-2.png">
				<p><b>Установка телефона в режим модема.</b> Зайдите меню Пуск -> Панель управления -> Телефоны и модемы -> вкладка Модемы. В списке выберите Isatphone Modem и нажмите Настройки.  </p>			
				<br>
				<img class="img-responsive" src="../img/blog/ipp21.png">
				<p>Во вкладке "Advanced" или "Продвинутые" впишите в строку "&FE0&D2". Нажмите "Ок"</p>
				<br>
				<img class="img-responsive" src="../img/blog/ipp3-12.png">
				<br>
				<img class="img-responsive" src="../img/blog/ipp3-2.png">
				<br>
				<img class="img-responsive" src="../img/blog/ipp3-3.png">
				<p><b>Настройка подключения</b>. Панель управления -> Центр управления сетями и общим доступом ("Network and Sharing Center") -> Настройка Dial-up подключения ("Set up a dial-up connection"). В появившемся окне нажмите Настройки ("Configure"), в стройке максимальная скорость укажите "2400" и сделайте активными пункты hardware flow control”, “modem error control” and “modem compression”; Нажмите ОК. </p>
				<br>
				<img class="img-responsive" src="../img/blog/ipp4-246x300.png">
				<p>Во вкладке Опции ("Options") укажите все как на картинке выше.</p>
				<br>
				<img class="img-responsive" src="../img/blog/ipp5.png">
				<p>Вкладка Безопасность ("Security") выберите пункт Обычные (рекомендованные).</p>
				<br>
				<img class="img-responsive" src="../img/blog/ipp6-1-244x300.png">
				<br>
				<img class="img-responsive" src="../img/blog/ipp6-2.png">
				<p>Вкладка Сеть ("Networking"). Нажмите Настройки ("Settings") и проверьте активны ли пункты "Расширения LCP" ("LCP extensions") и "Программное сжатие" ("Software compression"). Нажмите Ок -> Ок. </p>
				<br>
				<img class="img-responsive" src="../img/blog/ipp3-12.png">
				<p>Вернитесь назад к окну установки соединения Dial-up. В строке имя пользователя и пароль укажите "<b>INMARSAT</b>" (большими буквами), в строке номер дозвона: "<b>28</b>" </p>
				<p>Настройка произведена. Эту настройку нужно производить только один раз, в дальнейшем просто нажимайте "Подключиться", на экране вашего <a href="../IsatPhone2.php">IsatPhone 2</a> должен быть отображен вызов.</p>
				<p>Антенна телефона должна быть обязательно открыта и вертикально в небо, очень желательно при этом видимость открытого неба, без внешних преград. Для этого можно просто положить телефон на бок и передвинуть антенну так, чтобы она была направлена вертикально в небо.</p>
				<hr>
            </div>
            
            <div style="text-align:center">
			<nav>
			  <ul class="pagination">
				<li><a href="blog-8.php"><span aria-hidden="true">&laquo;</span><span class="sr-only">Previous</span></a></li>
				<li><a href="blog.php">1</a></li>
				<li><a href="blog-2.php">2</a></li>
				<li><a href="blog-3.php">3</a></li>
				<li><a href="blog-4.php">4</a></li>
				<li><a href="blog-5.php">5</a></li>
				<li><a href="blog-6.php">6</a></li>
				<li><a href="blog-7.php">7</a></li>
				<li><a href="blog-8.php">8</a></li>
				<li class="active"><span>9 <span class="sr-only">(current)</span></span></li>
				<li><a href="blog-10.php">10</a></li>
				<li><a href="blog-11.php">11</a></li>
				<li><a href="blog-10.php"><span aria-hidden="true">&raquo;</span><span class="sr-only">Next</span></a>
			  </ul>
			</nav>
			</div>
        </div>
        <!-- /.row -->


        <!-- Footer -->
    	<footer>
		   <?php include ("../include/footer.htm"); ?>
        </footer>

    </div>
    <!-- /.container -->

    <!-- jQuery Version 1.11.0 -->
    <script src="../js/jquery-1.11.0.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>

</body>

</html>
