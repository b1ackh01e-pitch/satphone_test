<form action="mailer/product.php" method="post">
	<input type="hidden" name="tovar" value="">
	<input type="hidden" name="tovar_url" value="">
	<input id="check" name="check" type="hidden" value="" />
	<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Закрыть</span></button>
					<h4 class="modal-title" id="ModalLabel">Форма заказа</h4>
					<hr>
					<h4><span id="order_name"></span></h4>
					<div class="input-group quntity">
						<button type="button" onclick="this.nextElementSibling.stepDown()"><b>-</b></button>
						<input required name='quantity' type="number" min="1" max="10" value="1" readonly class="input_number">
						<button type="button" onclick="this.previousElementSibling.stepUp()"><b>+</b></button>
					</div>

				</div>
				<div class="modal-body">
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-user fa-md"></i></span>
						<input required type="text" class="form-control" placeholder="Ваше имя*" name='u_name'>
					</div>
						<br />
					<div class="input-group">
						<span class="input-group-addon"><i class="fa fa-phone fa-md"></i></span>
						<input required type="text" class="form-control" placeholder="Контактный номер телефона*" name='u_tel'>
					</div>
						<br />
					<div class="input-group">
						<span class="input-group-addon"><b>@</b></span>
						<input type="email" class="form-control" placeholder="E-mail" name='u_mail'>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" onclick="document.getElementById('check').value ='antispamsat';" class="btn btn-primary" type="submit" value="Отправить">Отправить</button>
				</div>
			</div>
		</div>
	</div>
</form>
