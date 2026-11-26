<?php session_start();
$pdo=new PDO('mysql:host=localhost;dbname=sam;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function q($s,$p=[]){global $pdo;$t=$pdo->prepare($s);$t->execute($p);return $t;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function need(){if(empty($_SESSION['u'])){header('Location: index.php');exit;}return $_SESSION['u'];}
function cfg($k){return q('select valor from config where clave=?',[$k])->fetchColumn();}
function sel($name,$opts,$cur){$o='';foreach($opts as $v=>$l)$o.='<option value="'.h($v).'"'.($v==$cur?' selected':'').'>'.h($l).'</option>';return "<select name=\"$name\">$o</select>";}
function filtro(){$a=$_GET['anio']??cfg('anio');$s=$_GET['sem']??cfg('semestre');return [$a,$s];}
function filtroHtml($a,$s,$extra=''){return '<form class="row" method="get"><input type="hidden" name="p" value="'.h($_GET['p']??'').'">'.$extra.'<label>Año: '.sel('anio',[2024=>2024,2025=>2025,2026=>2026],$a).'</label><label>Semestre: '.sel('sem',['I'=>'I Semestre','II'=>'II Semestre'],$s).'</label><button class="btn s">Buscar</button></form>';}
function est($p){return $p>=11?'<span class="badge ok">✔ Aprobado</span>':'<span class="badge no">✖ Desaprobado</span>';}
