<form action="mailer/product.php" method="post">
	<input type="hidden" name="subject" value="Заказ Satphone" />
	<input type="hidden" name="tovar" value="">
	<input type="hidden" name="tovar_url" value="">
	<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Закрыть</span></button>
					<h4 class="modal-title" id="ModalLabel">Форма заказа</h4>
				</div>
				<div class="modal-body">
					<div class="input-group">
						<span class="input-group-addon">&#9997</span>
						<input required type="text" class="form-control" placeholder="Ваше имя*" name='u_name'>
					</div>
						<br />
					<div class="input-group">
						<span class="input-group-addon">&#8481</span>
						<input required type="text" class="form-control" placeholder="Контактный номер телефона*" name='u_tel'>
					</div>
						<br />
					<div class="input-group">
						<span class="input-group-addon">&#9993</span>
						<input type="email" class="form-control" placeholder="E-mail" name='u_mail'>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary" type="submit" value="Отправить">Отправить</button>
				</div>
			</div>
		</div>
	</div>
</form>