<?php global $pdo;$U=$U??need();$R=$R??$U['rol'];$P=$P??($_GET['p']??'usuarios');$MENU=$MENU??[];$ent=$P;$opt=fn($sql)=>q($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
$C=[
'usuarios'=>['sel'=>'select id,usuario,nombre,rol from usuarios order by id desc limit 200','cols'=>['usuario'=>'Usuario','nombre'=>'Nombre','rol'=>'Rol'],'f'=>['usuario'=>['Usuario','text'],'nombre'=>['Nombre','text'],'clave'=>['Contraseña','password'],'rol'=>['Rol','sel',['admin'=>'Administrador','doc'=>'Docente','est'=>'Estudiante']]]],
'estudiantes'=>['sel'=>'select e.id,u.usuario,u.nombre,e.anio_ingreso from estudiantes e join usuarios u on u.id=e.usuario_id order by e.id desc limit 200','cols'=>['usuario'=>'Usuario','nombre'=>'Nombre','anio_ingreso'=>'Año ingreso'],'f'=>['usuario'=>['Usuario','text'],'nombre'=>['Nombre','text'],'anio_ingreso'=>['Año de ingreso','number']]],
'docentes'=>['sel'=>'select d.id,u.usuario,u.nombre from docentes d join usuarios u on u.id=d.usuario_id order by d.id','cols'=>['usuario'=>'Usuario','nombre'=>'Nombre'],'f'=>['usuario'=>['Usuario','text'],'nombre'=>['Nombre','text']]],
'cursos'=>['sel'=>'select c.id,c.nombre,u.nombre doc from cursos c left join docentes d on d.id=c.docente_id left join usuarios u on u.id=d.usuario_id order by c.id','cols'=>['nombre'=>'Curso','doc'=>'Docente'],'f'=>['nombre'=>['Curso','text'],'docente_id'=>['Docente','sel',$opt('select d.id,u.nombre from docentes d join usuarios u on u.id=d.usuario_id')]]],
'competencias'=>['sel'=>'select t.id,t.nombre,c.nombre curso from competencias t join cursos c on c.id=t.curso_id order by t.id desc','cols'=>['nombre'=>'Competencia','curso'=>'Curso'],'f'=>['nombre'=>['Competencia','text'],'curso_id'=>['Curso','sel',$opt('select id,nombre from cursos')]]],
'unidades'=>['sel'=>'select t.id,t.nombre,c.nombre curso from unidades t join cursos c on c.id=t.curso_id order by t.id desc','cols'=>['nombre'=>'Unidad didáctica','curso'=>'Curso'],'f'=>['nombre'=>['Unidad','text'],'curso_id'=>['Curso','sel',$opt('select id,nombre from cursos')]]],
'semanas'=>['sel'=>'select * from semanas order by numero','cols'=>['numero'=>'Semana','fecha_inicio'=>'Inicio'],'f'=>['numero'=>['Número','number'],'fecha_inicio'=>['Fecha inicio','date']]],
'matriculas'=>['sel'=>'select m.id,u.nombre est,c.nombre curso,m.anio,m.semestre from matriculas m join estudiantes e on e.id=m.estudiante_id join usuarios u on u.id=e.usuario_id join cursos c on c.id=m.curso_id order by m.id desc limit 200','cols'=>['est'=>'Estudiante','curso'=>'Curso','anio'=>'Año','semestre'=>'Semestre'],'f'=>['estudiante_id'=>['Estudiante','sel',$opt('select e.id,u.nombre from estudiantes e join usuarios u on u.id=e.usuario_id order by u.nombre limit 300')],'curso_id'=>['Curso','sel',$opt('select id,nombre from cursos')],'anio'=>['Año','number'],'semestre'=>['Semestre','sel',['I'=>'I','II'=>'II']]]]];
$E=$C[$ent];
if($_SERVER['REQUEST_METHOD']=='POST'){try{
if(isset($_POST['del'])){$id=(int)$_POST['del'];if($ent=='estudiantes')q('delete from usuarios where id=(select usuario_id from estudiantes where id=?)',[$id]);elseif($ent=='docentes')q('delete from usuarios where id=(select usuario_id from docentes where id=?)',[$id]);else q("delete from $ent where id=?",[$id]);}
else{$d=$_POST;$hash=password_hash($d['clave']??'123456',PASSWORD_DEFAULT);
if($ent=='usuarios')q('insert into usuarios(usuario,clave,rol,nombre) values(?,?,?,?)',[$d['usuario'],$hash,$d['rol'],$d['nombre']]);
elseif($ent=='estudiantes'||$ent=='docentes'){q("insert into usuarios(usuario,clave,rol,nombre) values(?,?,?,?)",[$d['usuario'],$hash,$ent=='estudiantes'?'est':'doc',$d['nombre']]);$uid=$pdo->lastInsertId();
if($ent=='estudiantes')q('insert into estudiantes(usuario_id,anio_ingreso) values(?,?)',[$uid,$d['anio_ingreso']]);else q('insert into docentes(usuario_id) values(?)',[$uid]);}
else{$k=array_keys($E['f']);q("insert into $ent(".implode(',',$k).") values(".implode(',',array_fill(0,count($k),'?')).")",array_map(fn($x)=>$d[$x]??null,$k));}}
$_SESSION['msg']='Guardado correctamente';}catch(Exception $e){$_SESSION['msg']='Error: dato duplicado o inválido';}
header('Location: app.php?p='.$ent);exit;}
$rows=q($E['sel'])->fetchAll();?>
<h2 class="t"><?=$MENU[$R][$P][1].' '.$MENU[$R][$P][0]?></h2>
<form method="post" class="card row" style="margin-bottom:14px"><?php foreach($E['f'] as $n=>$f){echo '<label>'.$f[0].': ';echo $f[1]=='sel'?sel($n,$f[2],''):'<input name="'.$n.'" type="'.$f[1].'" required'.($f[1]=='number'?' value="'.date('Y').'"':'').'>';echo '</label>';}?><button class="btn s">+ Nuevo</button></form>
<div class="card tw"><table><tr><?php foreach($E['cols'] as $l)echo "<th>$l</th>";?><th></th></tr>
<?php foreach($rows as $r){echo '<tr>';foreach($E['cols'] as $k=>$l)echo '<td>'.h($r[$k]).'</td>';echo '<td><form method="post" onsubmit="return confirm(\'¿Eliminar?\')"><button class="btn r s" name="del" value="'.$r['id'].'">🗑</button></form></td></tr>';}?></table></div>
