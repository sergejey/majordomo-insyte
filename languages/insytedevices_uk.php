<?php

$dictionary = array(
	'INSYTEDEVICES_GATEWAY_ADDRESS' => 'Адреса шлюзу',
	'INSYTEDEVICES_GATEWAY_PORT' => 'Порт шлюзу',
	'INSYTEDEVICES_ADDRESS' => 'Адреса',
	'INSYTEDEVICES_ADDR' => 'Адр.',
	'INSYTEDEVICES_MANUAL' => 'Інструкція',
	'INSYTEDEVICES_LOG_CONNECT_ERROR' => 'Помилка підключення до %s:%s',
	'INSYTEDEVICES_LOG_RUNNING' => 'запущено %s',
	'INSYTEDEVICES_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
