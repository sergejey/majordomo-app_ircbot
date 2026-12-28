<?php

$dictionary = array(
	'IRC_BOT_SERVER' => 'Сервер',
	'IRC_BOT_ENCODING' => 'Кодировка',
	'IRC_BOT_CHANNEL' => 'Канал',
	'IRC_BOT_NAME' => 'Имя',
	'IRC_BOT_NICK' => 'Ник',
	'IRC_BOT_ADMINS' => 'Администраторы',
	'IRC_BOT_LOG_RUNNING' => 'запущен %s',
	'IRC_BOT_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
