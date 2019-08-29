<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Спутниковые телефоны б/у</title>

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
				Б/У спутниковый телефон Iridium 9555
                </h3>
                <ol class="breadcrumb">
                    <li><a href="/">Главная</a>
                    </li>
                    <li><a href="phone-bu.php">Спутниковые телефоны б/у</a>
                    </li>
                    <li class="active">Iridium 9555</li>
                </ol>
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
                        <li data-target="#carousel-example-generic" data-slide-to="1"></li>
                        <li data-target="#carousel-example-generic" data-slide-to="2"></li>
                    </ol>

                    <!-- Wrapper for slides -->
                    <div class="carousel-inner">
                    
                        <div class="item active">
                            <img class="img-responsive" src="img/bu/9555-1.JPG" alt="спутниковый телефон">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/bu/9555-2.JPG" alt="спутниковый телефон">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/bu/9555-3.JPG" alt="спутниковый телефон">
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
        
            </div>

            <div class="col-md-6">
                <h3>Описание модели</h3>
                <p><a href="Iridium-9555.php">Описание спутникового телефона Iridium 9555</a>.</p>
                <p>Телефон в нормальном состоянии, есть мелкие потертости и небольшие следы использования по корпусу (в основном на резиновом покрытии). Работоспособность полностью проверена. <br> Телефон был в режиме разговора чуть более 10 минут. Телефон полностью в рабочем состоянии.</p>
                
            </div>
            <div class="row">
            <div class="col-md-6">
                <b>Комплектация:</b>
                <ul>
            		<li>Телефон Iridium 9555</li>
                    <li>Кожаный чехол</li>
                	<li>Зарядное устройство 220</li>
                	<li>Автомобильное зарядное устройство</li>
                </ul>
                <br>
                <br>
                <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-primary text-center">
                    <div class="panel-heading">
                        <h3 class="panel-title">Купить</h3>
                    </div>
                    <div class="panel-body">
                        <span class="price"><sup>$</sup>800<sup></sup></span>
                        <span class="period"><strong></strong></span>
                    </div>
                    <ul class="list-group">
                        <li class="list-group-item">Качественный сервис</li>
                        <li class="list-group-item">Своевременная доставка</li>
                        <li class="list-group-item">Тех. поддержка</li>
                        <li class="list-group-item">Напоминание о необходимости пополнения счета</li>
                        <li class="list-group-item"><button class="btn btn-primary" data-toggle="modal" data-target="#modal">Заказать</button>
                        </li>
                    </ul>
                </div>
            </div>
          	  </div>
          	 </div> 
            

        </div>
        <!-- /.row -->


    </div>
    <!-- /.container -->
        <!-- Footer -->

        <?php include ("include/footer.htm"); ?>
        <?php include ("include/form_order.php"); ?>

    <!-- jQuery Version 1.11.0 -->
    <script src="js/jquery-1.11.0.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>
    
    <script>$(function() {
            	$("input[name=tovar]").val(document.title);
            	$("input[name=tovar_url]").val(document.URL);
            });
            </script>
    <script type="text/javascript">
$(document).ready(function() {
    $("#order_name").append($(".page-header").html());
});
</script> 

</body>

</html>
