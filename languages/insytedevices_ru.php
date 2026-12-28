<?php

$dictionary = array(
	'INSYTEDEVICES_GATEWAY_ADDRESS' => 'Адрес шлюза',
	'INSYTEDEVICES_GATEWAY_PORT' => 'Порт шлюза',
	'INSYTEDEVICES_ADDRESS' => 'Адрес',
	'INSYTEDEVICES_ADDR' => 'Адр.',
	'INSYTEDEVICES_MANUAL' => 'Инструкция',
	'INSYTEDEVICES_LOG_CONNECT_ERROR' => 'Ошибка подключения к %s:%s',
	'INSYTEDEVICES_LOG_RUNNING' => 'запущен %s',
	'INSYTEDEVICES_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
