<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">

    <title>Информация о безопасности спутниковой связи</title>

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
                Информация о безопасности спутниковой связи
                </h3>
            </div>
        </div>
        <!-- /.row -->

        <!-- Portfolio Item Row -->
        <div class="row">

            <div class="col-md-6">
                <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                    <!-- Indicators -->
                    <ol class="carousel-indicators">
                        <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
                    </ol>

                    <!-- Wrapper for slides -->
                    <div class="carousel-inner">
                        <div class="item active">
                            <img class="img-responsive" src="img/SatComm-schema.jpg" alt="Как работает спутниковый телефон">
                        </div>
                    </div>
                    

                    <!-- Controls -->
                </div>
             </div>   

            <div class="col-md-6">
                <p>На данный момент спутниковая связь является наиболее безопасным и надежным видом связи из доступных вариантов.</p>
                <p>Для того, чтобы понять преимущества спутниковой связи, необходимо сказать несколько слов о там, как это работает на примере Iridium (другие спутниковые системы функционирует по такому же принципу):<p>
                <p>Iridium работает на 66 низкоорбитальных спутниках, которые постоянно вращаются вокруг Земли. Совершая звонок со спутникового телефона на мобильный/стационарный телефон, сигнал направляется через ближайший спутник на наземную стацию сопряжения, откуда направляется по наземным сетям к абоненту. <br> При звонке со спутникового телефона на другой спутниковый телефон, сигнал не касается земли и через спутники направляется сразу абоненту.</p>
                <p>Именно когда сигнал проходит через наземную станцию сопряжения — является наиболее подверженным к взлому/отслеживанию. Таких наземных станций <a href="https://en.wikipedia.org/wiki/Iridium_Communications#Earth_base-stations" rel="nofollow" target="_blank">10 по всему миру</a>. Ближайшая к Украине находится в Москве, что негативно влияет на безопасность связи, в связи с событиями последних лет.</p>
            </div>
            <div class="col-md-12">    
                <p>В целях повышения безопасности связи, <mark><b>мы подключаем наших абонентов только к наземным станциям сопряжения в США</b></mark> (или Англии при выборе Inmarsat). Соответственно цены на наше оборудование и тарифы, в некоторых случаях, могут быть выше на 5-10%, чем в среднем на рынке. Также, для подключения к любому оператору, мы не берем никаких персональных данных абонента.</p>
                <p>Основные преимущества спутниковой связи: 
                    <li>Минимальное количество сбоев</li>
                    <li>Связь по всей планете</li>
                    <li>Один тариф на любые направления</li> 
                    <li>Практически невозможно отследить/прослушать</li>
                    <li>Полная анонимность пользователя</li>
                </p>
                <br>
                <p>Более подробно о безопасности спутниковой связи можно почитать <a href="blog/blog-18.php">тут</a>.</p>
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
