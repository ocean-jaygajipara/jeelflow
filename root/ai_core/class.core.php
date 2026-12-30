<?php
/*
	File = class.core.php
	Date = 22-2-2018
*/

// include require files
require_once("class.functions.php");
require_once("class.db.php");
require_once("constants.php");

// basic function call
if(isset($is_admin) && $is_admin == 1 )
	$ai_core->aiCheckLogin();

?>