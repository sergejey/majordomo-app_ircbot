<?php

$dictionary = array(
	'IRC_BOT_SERVER' => 'Server',
	'IRC_BOT_ENCODING' => 'Encoding',
	'IRC_BOT_CHANNEL' => 'Channel',
	'IRC_BOT_NAME' => 'Name',
	'IRC_BOT_NICK' => 'Nick',
	'IRC_BOT_ADMINS' => 'Admins',
	'IRC_BOT_LOG_RUNNING' => 'running %s',
	'IRC_BOT_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
