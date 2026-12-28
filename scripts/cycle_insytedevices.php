<?php
chdir(dirname(__FILE__) . '/../');
include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");
set_time_limit(0);
// connecting to database
$db = new mysql(DB_HOST, '', DB_USER, DB_PASSWORD, DB_NAME);
include_once("./load_settings.php");
include_once(DIR_MODULES . "control_modules/control_modules.class.php");
$ctl = new control_modules();
include_once(DIR_MODULES . 'insytedevices/insytedevices.class.php');
$insytedevices_module = new insytedevices();
$insytedevices_module->getConfig();
$tmp = SQLSelectOne("SELECT ID FROM insytedevices LIMIT 1");
if (!$tmp['ID'])
   exit; // no devices added -- no need to run this cycle
echo date("H:i:s") . ' ' . sprintf($insytedevices_module->t('INSYTEDEVICES_LOG_RUNNING', 'running %s'), basename(__FILE__)) . PHP_EOL;
$latest_check=0;
$checkEvery=1; // poll every 5 seconds
while (1)
{
   setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);
   if ((time()-$latest_check)>$checkEvery) {
    $latest_check=time();
    //echo date('Y-m-d H:i:s').' Polling devices...'."\n";
    $insytedevices_module->processCycle();
   }
   if (file_exists('./reboot') || IsSet($_GET['onetime']))
   {
      $db->Disconnect();
      exit;
   }
   sleep(1);
}
DebMes(sprintf($insytedevices_module->t('INSYTEDEVICES_LOG_UNEXPECTED_CLOSE', 'Unexpected close of cycle: %s'), basename(__FILE__)));
