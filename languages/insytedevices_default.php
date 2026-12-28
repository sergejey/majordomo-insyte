<?php

$dictionary = array(
	'INSYTEDEVICES_GATEWAY_ADDRESS' => 'Gateway Address',
	'INSYTEDEVICES_GATEWAY_PORT' => 'Gateway Port',
	'INSYTEDEVICES_ADDRESS' => 'Address',
	'INSYTEDEVICES_ADDR' => 'Addr',
	'INSYTEDEVICES_MANUAL' => 'Manual',
	'INSYTEDEVICES_LOG_CONNECT_ERROR' => 'Error connecting to %s:%s',
	'INSYTEDEVICES_LOG_RUNNING' => 'running %s',
	'INSYTEDEVICES_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
