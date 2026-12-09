<?php 

function _getUserIP() {
    $keys = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_CLIENT_IP',
        'REMOTE_ADDR'
    ];

    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ipList = explode(',', $_SERVER[$key]);
            foreach ($ipList as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
    }
    return '1.1.1.1';
}



class Visor{
    public $file_path = (__DIR__)."/visits.txt";

    function __construct(){
        if(!file_exists($this->file_path)){
            $fp = fopen((__DIR__)."/visits.txt", "a");
            fclose($fp);
        }
    }
   


    function addVisit(){
        $visits = file_get_contents($this->file_path);
        $count = is_numeric($visits) ? (int)$visits : 0;
        $count++;
        file_put_contents($this->file_path, $count);
    }

    function getVisits(){
        return file_get_contents($this->file_path);
    }
    
}



function getIpInfo($data){
    $api = "http://ip-api.com/json/"._getUserIp()."?fields=status,country,zip";
    $c = curl_init($api);
    curl_setopt($c, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($c, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($c, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($c);
    $json_data = json_decode($res, true);
    if (!is_array($json_data) || !isset($json_data[$data])) {
        return null;
    }
    return $json_data[$data];
}




?>