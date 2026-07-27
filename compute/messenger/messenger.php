<?php
$data = $data??[];
use MiMFa\Module\Messenger\MessageForm;

module("messenger\MessageForm");
$module = new MessageForm(received("Relation"));
$res = $module->Handle();
if($module->Result && receivePost()) reload();
return $res;