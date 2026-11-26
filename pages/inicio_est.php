<?php $U=$U??need();$e=$U['eid'];$ing=q('select anio_ingreso from estudiantes where id=?',[$e])->fetchColumn();
$cs=q("select c.nombre,round(avg(n.nota),1) p from matriculas m join cursos c on c.id=m.curso_id join notas n on n.matricula_id=m.id where m.estudiante_id=? group by m.id order by m.id",[$e])->fetchAll();
$g=$cs?round(array_sum(array_column($cs,'p'))/count($cs),1):'-';?>
<div class="grid g2"><div><h2 class="t">🏠 ¡Hola, <?=h(implode(' ',array_slice(explode(' ',$U['nombre']),0,2)))?>!</h2><p>Consulta tus notas y tu progreso académico</p>
<div class="grid g4"><div class="st c1"><div>Año de Ingreso<b><?=$ing?></b></div></div><div class="st c3"><span class="i">🏆</span><div>Promedio General<b><?=$g?></b></div></div></div></div><div class="big-av">👩‍🎓</div></div>
<div class="card" style="margin-top:14px"><h3>Mis Cursos <a style="float:right;font-size:13px" href="app.php?p=notas">Ver todos →</a></h3><?php foreach($cs as $c)echo '<div class="course"><span>🎓 '.h($c['nombre']).'</span><b>Prom. '.$c['p'].'</b></div>';?></div>
