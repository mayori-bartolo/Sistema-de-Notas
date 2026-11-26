<?php require 'includes/boot.php';$U=need();$R=$U['rol'];
$MENU=['admin'=>['inicio'=>['Inicio','🏠'],'usuarios'=>['Usuarios','👥'],'estudiantes'=>['Estudiantes','🎓'],'docentes'=>['Docentes','🧑‍🏫'],'cursos'=>['Cursos','📘'],'competencias'=>['Competencias','🏅'],'unidades'=>['Unidades Didácticas','📚'],'semanas'=>['Semanas','🗓️'],'matriculas'=>['Matrículas','📝'],'asistencia'=>['Asistencia','✅'],'reportes'=>['Reportes','📊'],'importar'=>['Importar Excel','📥'],'config'=>['Configuración','⚙️']],
'doc'=>['inicio'=>['Inicio','🏠'],'notas_reg'=>['Registrar Notas','✏️'],'asistencia'=>['Asistencia','✅'],'reportes'=>['Reportes','📊'],'importar'=>['Importar Excel','📥']],
'est'=>['inicio'=>['Inicio','🏠'],'notas'=>['Mis Notas','📝'],'asistencia'=>['Asistencia','✅'],'historial'=>['Historial Académico','📜'],'perfil'=>['Perfil','👤']]];
$P=$_GET['p']??'inicio';if(!isset($MENU[$R][$P]))$P='inicio';
$CRUD=['usuarios','estudiantes','docentes','cursos','competencias','unidades','semanas','matriculas'];
$file=in_array($P,$CRUD)?'crud':($P=='inicio'?"inicio_$R":$P);
if(isset($_GET['export'])){$EXPORT=1;include "pages/reportes.php";exit;}
$T=['admin'=>'Panel Administrador','doc'=>'Panel Docente','est'=>'Panel Estudiante'][$R];$AV=['admin'=>'👨‍💼','doc'=>'👨‍🏫','est'=>'👩‍🎓'][$R];$ROLN=['admin'=>'Administrador','doc'=>'Docente','est'=>'Estudiante'][$R];
?><!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SAM - <?=h($MENU[$R][$P][0])?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<aside id="side"><div class="logo"><span>🎓</span>SAM</div><small><?=$T?></small>
<?php foreach($MENU[$R] as $k=>$m)echo '<a href="app.php?p='.$k.'" class="'.($k==$P?'on':'').'">'.$m[1].' '.$m[0].'</a>';?>
<a href="logout.php">🚪 Cerrar Sesión</a></aside>
<main><header><button id="menu" onclick="document.getElementById('side').classList.toggle('open')">☰</button><div class="user"><span>🔔</span><div class="av"><?=$AV?></div><div><b><?=h($U['nombre'])?></b><br><small><?=$ROLN?></small></div></div></header>
<?php if(!empty($_SESSION['msg'])){echo '<div class="flash">'.h($_SESSION['msg']).'</div>';unset($_SESSION['msg']);} include "pages/$file.php";?></main></body></html>
