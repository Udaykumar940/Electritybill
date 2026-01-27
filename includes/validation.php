<?php

function validName($n){
    return preg_match("/^[A-Z][a-zA-Z]{0,31}$/",$n);
}

function validPhone($p){
    return preg_match("/^[0-9]{10}$/",$p);
}

function validService($s){
    return preg_match("/^[0-9]{10}$/",$s);
}

function serviceExists($c,$s){
    return $c->query(
        "SELECT id FROM consumers WHERE service_no='$s'"
    )->num_rows>0;
}

function generateService($c){
    do{
        $s=strval(rand(1000000000,9999999999));
    }while(serviceExists($c,$s));
    return $s;
}
