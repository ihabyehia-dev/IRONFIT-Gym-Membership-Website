<?php
require_once __DIR__.'/../includes/functions.php';require_admin();$admin_title='Membership plans';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$action=form_string('action',20);$id=(int)($_POST['id']??0);
 try{
  if($action==='delete'&&$id){execute_sql('DELETE FROM plans WHERE id=?',[$id]);flash('success','Plan deleted.');}
  elseif(in_array($action,['add','edit'],true)){
   $name=form_string('name',80);$price=(float)($_POST['monthly_price']??-1);$desc=form_string('description',240);$perks=form_string('perks',1200);$featured=isset($_POST['featured'])?1:0;$allows=isset($_POST['allows_classes'])?1:0;$active=isset($_POST['is_active'])?1:0;
   if(text_length($name)<2||text_length($desc)<10||text_length($perks)<10||$price<0||$price>10000)throw new RuntimeException('Enter a valid plan name, price, description, and benefits.');
   if($action==='add')execute_sql('INSERT INTO plans(name,monthly_price,description,perks,featured,allows_classes,is_active) VALUES(?,?,?,?,?,?,?)',[$name,$price,$desc,$perks,$featured,$allows,$active]);
   else execute_sql('UPDATE plans SET name=?,monthly_price=?,description=?,perks=?,featured=?,allows_classes=?,is_active=? WHERE id=?',[$name,$price,$desc,$perks,$featured,$allows,$active,$id]);
   flash('success','Plan saved.');
  }
 }catch(PDOException $e){flash('warning','Unable to change this plan: it may be used by members or its name already exists.');}
 catch(RuntimeException $e){flash('warning',$e->getMessage());}
 redirect('plans.php');
}
$edit_id=(int)($_GET['edit']??0);$editing=$edit_id?one('SELECT * FROM plans WHERE id=?',[$edit_id]):false;
$plans=rows('SELECT p.*,(SELECT COUNT(*) FROM memberships m WHERE m.plan_id=p.id) AS membership_count FROM plans p ORDER BY monthly_price');
include __DIR__.'/../includes/admin_header.php';
?>
<div class="admin-two-col"><section class="admin-panel"><div class="panel-title"><h2>Current plans</h2></div><div class="table-wrap"><table><thead><tr><th>Plan</th><th>Price</th><th>Members</th><th>Actions</th></tr></thead><tbody><?php foreach($plans as $p): ?><tr><td><strong><?= h($p['name']) ?></strong><br><small><?= $p['is_active']?'Visible':'Hidden' ?></small></td><td><?= money($p['monthly_price']) ?></td><td><?= (int)$p['membership_count'] ?></td><td class="actions"><a href="plans.php?edit=<?= (int)$p['id'] ?>">Edit</a><form method="post" data-confirm="Delete this plan?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="danger-link" type="submit">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></section>
<section class="admin-panel"><div class="panel-title"><h2><?= $editing?'Edit membership plan':'Add membership plan' ?></h2><?php if($editing): ?><a href="plans.php">Clear</a><?php endif; ?></div><form method="post" class="admin-form"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $editing?'edit':'add' ?>"><input type="hidden" name="id" value="<?= (int)($editing['id']??0) ?>"><div class="form-field"><label for="name">Plan name</label><input id="name" name="name" required minlength="2" value="<?= h($editing['name']??'') ?>"></div><div class="form-field"><label for="monthly_price">Monthly price ($)</label><input id="monthly_price" type="number" step="0.01" min="0" max="10000" name="monthly_price" required value="<?= h((string)($editing['monthly_price']??35)) ?>"></div><div class="form-field"><label for="description">Description</label><textarea id="description" name="description" required minlength="10" rows="2"><?= h($editing['description']??'') ?></textarea></div><div class="form-field"><label for="perks">Benefits (separate with |)</label><textarea id="perks" name="perks" required minlength="10" rows="3" placeholder="Gym access|Locker room|Classes"><?= h($editing['perks']??'') ?></textarea></div><label class="checkline"><input name="allows_classes" type="checkbox" <?= ($editing['allows_classes']??1)?'checked':'' ?>> Allow group class booking</label><label class="checkline"><input name="featured" type="checkbox" <?= ($editing['featured']??0)?'checked':'' ?>> Mark as most popular</label><label class="checkline"><input name="is_active" type="checkbox" <?= ($editing['is_active']??1)?'checked':'' ?>> Visible for members</label><button class="btn btn-gold" type="submit"><?= $editing?'Save plan':'Add plan' ?></button></form></section></div>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
