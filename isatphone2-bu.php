<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Спутниковый телефон Inmarsat IsatPhone 2 б/у</title>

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
				Б/У спутниковый телефон Inmarsat IsatPhone 2
                </h3>
                <ol class="breadcrumb">
                    <li><a href="/">Главная</a>
                    </li>
                    <li><a href="phone-bu.php">Спутниковые телефоны б/у</a>
                    </li>
                    <li class="active">IsatPhone 2</li>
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
                            <img class="img-responsive" src="img/bu/isatphone2-1.jpg" alt="Isatphone 2">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/bu/isatohone2-2.jpg" alt="isatphone 2">
                        </div>
                        <div class="item">
                            <img class="img-responsive" src="img/bu/isatphone2-3.jpg" alt="isatpnone 2">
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
                <p>В хорошем состоянии, использовался всего несколько раз. Небольшие потертости на антенне от использования, пара мелких царапаин на корпусе. Состояние на 4+/5. В комплектации всё, кроме оригинального зарядного устройства (утеряно).</p>
                <p><b>В подарок активная сим-карта с 400 юнитами (400$) на счету.</b></p>
                
            </div>
            <div class="row">
            <div class="col-md-6">
                <b>Комплектация:</b>
                <ul>
            		<li>Inmarsat IsatPhone 2</li>
                    <li>Чехол и клипса для ношения на поясе</li>
                    <li>Зарядное от прикуривателя</li>
                    <li>Зарядное 220 (не оригинальное)</li>
                    <li>Кабель для подключения USB</li>
                </ul>
                <br>
                <br>
                <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-primary text-center">
                    <div class="panel-heading">
                        <h3 class="panel-title">Цена</h3>
                    </div>
                    <div class="panel-body">
                        <span class="price"><sup>$</sup>700<sup></sup></span>
                        <span class="period"><strong></strong></span>
                    </div>
                    <ul class="list-group">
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
