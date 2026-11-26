<?php $U=$U??need();[$a,$s]=filtro();$ms=q("select m.id,c.nombre,c.id cid from matriculas m join cursos c on c.id=m.curso_id where m.estudiante_id=? and anio=? and semestre=?",[$U['eid'],$a,$s])->fetchAll();?>
<h2 class="t">📝 Mis Notas Académicas</h2><?=filtroHtml($a,$s)?>
<?php if(!$ms)echo '<div class="card">Sin matrículas en este periodo.</div>';
foreach($ms as $m){$us=q("select u.nombre,u.id from unidades u where curso_id=? order by id",[$m['cid']])->fetchAll();$sum=0;$cnt=0;?>
<div class="card" style="margin-bottom:14px"><h3>🎓 <?=h($m['nombre'])?></h3><div class="grid g2" style="grid-template-columns:3fr 1fr"><div class="tw"><table><tr><th>Unidad Didáctica</th><?php for($i=1;$i<=4;$i++)echo "<th>Semana $i</th>";?></tr>
<?php foreach($us as $u){echo '<tr><td>'.h($u['nombre']).'</td>';$nn=q("select semana,nota from notas where matricula_id=? and unidad_id=?",[$m['id'],$u['id']])->fetchAll(PDO::FETCH_KEY_PAIR);for($i=1;$i<=4;$i++){$v=$nn[$i]??null;if($v!==null){$sum+=$v;$cnt++;}echo '<td>'.($v!==null?(float)$v:'-').'</td>';}echo '</tr>';}$p=$cnt?round($sum/$cnt,1):0;?></table></div>
<div><b>Promedio</b><div class="prom"><b><?=$p?></b></div><div style="text-align:center;margin-top:10px"><?=est($p)?></div></div></div></div><?php }?>
