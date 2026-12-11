<?php
require_once __DIR__.'/../config/config.php';
foreach(['Database','Models','Repositories','BookingService'] as $f) require_once __DIR__."/../classes/$f.php";
if(session_status()===PHP_SESSION_NONE){session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);session_start();}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function money($n){return '₱'.number_format((float)$n,2);}
function csrf(){return $_SESSION['t']??=bin2hex(random_bytes(16));}
function csrfField(){return '<input type="hidden" name="_t" value="'.csrf().'">';}
function flash($m=null,$t='ok'){if($m!==null){$_SESSION['f']=[$m,$t];return;}$f=$_SESSION['f']??null;unset($_SESSION['f']);return $f;}
function go($u){header('Location: '.BASE_URL.'/'.$u);exit;}
function me(){return $_SESSION['u']??null;}
function requireLogin(){if(!me())go('login.php');}
function requireAdmin(){requireLogin();if(me()['role']!=='Admin'){http_response_code(403);die('403 Forbidden');}}
function badge($s){return '<span class="badge b-'.strtolower(str_replace(' ','',$s)).'">'.e($s).'</span>';}
if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals(csrf(),$_POST['_t']??'')){http_response_code(403);die('Invalid CSRF token');}
