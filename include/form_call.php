<form action="mailer/product.php" method="post">
  <input type="hidden" name="subject" value="Заказ Satphone" />
  <input type="hidden" name="tovar" value="">
  <input type="hidden" name="tovar_url" value="">
  <div class="modal fade" id="zvonok" tabindex="-1" role="dialog" aria-labelledby="zvonokLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Закрыть</span></button>
          <h4 class="modal-title text-center" id="zvonokLabel">Обратный звонок</h4>
        </div>
        <div class="modal-body">
          <p class="lead text-center" style="padding-top:0;margin-top:0;">Нет времени искать на сайте? <br> Оставьте Ваш номер телефона. Мы сами перезвоним и c удовольствием ответим на все Ваши вопросы.</p>
          <br>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-user fa-lg"></i></span>
            <input required type="text" class="form-control" placeholder="Ваше имя" name='u_name'>
          </div>
          <br />
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-phone fa-lg"></i></span>
            <input required type="text" class="form-control" placeholder="Контактный номер телефона" name='u_tel'>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" value="Send">Отправить</button>
        </div>
      </div>
    </div>
  </div>
</form>