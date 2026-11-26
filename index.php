<?php require 'includes/boot.php';$err='';
if($_SERVER['REQUEST_METHOD']=='POST'){
$u=q('select * from usuarios where usuario=? and rol=? and activo=1',[trim($_POST['usuario']),$_POST['rol']])->fetch();
if($u&&password_verify($_POST['clave'],$u['clave'])){
$u['eid']=q('select id from estudiantes where usuario_id=?',[$u['id']])->fetchColumn();
$u['did']=q('select id from docentes where usuario_id=?',[$u['id']])->fetchColumn();
$_SESSION['u']=$u;header('Location: app.php');exit;}
$err='Usuario, contraseña o rol incorrectos';}
?><!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SAM - Iniciar Sesión</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div id="login"><div class="lbox"><div class="hero"><div style="font-size:60px">🎓</div><h1>SAM</h1><p>Sistema de Gestión y<br>Consulta de Notas Académicas</p><i>“Ser Excelentes”</i></div>
<form class="lcard" method="post"><div style="font-size:40px">🎓</div><h2>Iniciar Sesión</h2><small>Accede a tu cuenta</small>
<?php if($err)echo '<p class="err">'.h($err).'</p>';?>
<input name="usuario" placeholder="👤 Usuario" required><input name="clave" type="password" placeholder="🔒 Contraseña" required>
<label>Selecciona tu rol<select name="rol"><option value="admin">Administrador</option><option value="doc">Docente</option><option value="est">Estudiante</option></select></label>
<button class="btn" style="width:100%;margin-top:12px">Ingresar</button><p><a href="#" style="font-size:12px;color:var(--pri)">¿Olvidaste tu contraseña?</a></p></form></div></div></body></html>
