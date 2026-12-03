<?php
session_start();
require_once __DIR__.'/db.php';
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function token(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function check_token(){if(!hash_equals(token(),$_POST['csrf']??'')){http_response_code(419);exit('Invalid form token. Refresh and try again.');}}
function customer(){if(empty($_SESSION['customer'])){header('Location: ../login.php');exit;}}
function admin(){if(empty($_SESSION['admin'])){header('Location: login.php');exit;}}
function log_event($pdo,$customer,$event){$s=$pdo->prepare('INSERT INTO activity_logs(customer_id,event_type,ip_hash) VALUES(?,?,?)');$s->execute([$customer,$event,hash('sha256',$_SERVER['REMOTE_ADDR']??'unknown')]);}
