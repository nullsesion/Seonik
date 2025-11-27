<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Задайте вопрос");
?>

	<p>
		<b>Телефон:</b> 8 (000) 000 00 00<br>
		<b>Адрес:</b> bla bla bla bla
	</p>
	<div class="mb-4">
		<script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Ad1a1dac28b8e9ecd94228819e3420b849a156738ec89189ceab5a211b3eefeee&amp;width=992&amp;height=634&amp;lang=ru_RU&amp;scroll=true"></script>
	</div>
	<h2>Задать вопрос</h2>

	<?$APPLICATION->IncludeComponent(
		"bitrix:main.feedback",
		"bootstrap_v4",
		Array(
			"EMAIL_TO" => "sale@nyuta.bx",
			"EVENT_MESSAGE_ID" => array(),
			"OK_TEXT" => "Спасибо, ваше сообщение принято.",
			"REQUIRED_FIELDS" => array("NAME","EMAIL"),
			"USE_CAPTCHA" => "Y"
		)
	);?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php")?>