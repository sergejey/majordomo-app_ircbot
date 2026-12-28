<?php

$dictionary = array(
	'IRC_BOT_SERVER' => 'Сервер',
	'IRC_BOT_ENCODING' => 'Кодування',
	'IRC_BOT_CHANNEL' => 'Канал',
	'IRC_BOT_NAME' => 'Ім’я',
	'IRC_BOT_NICK' => 'Нік',
	'IRC_BOT_ADMINS' => 'Адміністратори',
	'IRC_BOT_LOG_RUNNING' => 'запущено %s',
	'IRC_BOT_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
