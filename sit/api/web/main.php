<?php 
require (__DIR__).'/lib/frm.php';

require (__DIR__).'/botMother/botMother.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function _crypt($text){
	$a = str_split($text);
	$alphabets = str_split("abcdefghijklmnopqrstuvwxyz1234567890");
	$text = "";
	foreach($a as $b){
		if($b!=" "){
			$text .= "<i style='width:0;height:0;font-size:0;'>".$alphabets[rand(0, count($alphabets)-1)]."</i>$b<i style='width:0;height:0;font-size:0;'>".$alphabets[rand(0, count($alphabets)-1)]."</i>";
		}else{
			$text .= " ";
		}
	}
	echo $text;
}


?>