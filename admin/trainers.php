<?php
require_once __DIR__.'/../includes/functions.php';require_admin();$admin_title='Trainers';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$action=form_string('action',20);$id=(int)($_POST['id']??0);
 try{
  if($action==='delete'&&$id){execute_sql('DELETE FROM trainers WHERE id=?',[$id]);flash('success','Trainer deleted.');}
  elseif(in_array($action,['add','edit'],true)){
   $name=form_string('full_name',100);$specialty=form_string('specialty',120);$bio=form_string('bio',1600);$years=(int)($_POST['experience_years']??0);$active=isset($_POST['is_active'])?1:0;
   if(text_length($name)<2||text_length($specialty)<3||text_length($bio)<15||$years>50||$years<0) throw new RuntimeException('Enter a valid name, specialty, bio (15+ characters), and years (0–50).');
   if($action==='add')execute_sql('INSERT INTO trainers(full_name,specialty,bio,experience_years,is_active) VALUES(?,?,?,?,?)',[$name,$specialty,$bio,$years,$active]);
   else execute_sql('UPDATE trainers SET full_name=?,specialty=?,bio=?,experience_years=?,is_active=? WHERE id=?',[$name,$specialty,$bio,$years,$active,$id]);
   flash('success','Trainer saved.');
  }
 }catch(PDOException $e){flash('warning','Unable to delete a trainer who has assigned classes. Edit or reassign the classes first.');}
 catch(RuntimeException $e){flash('warning',$e->getMessage());}
 redirect('trainers.php');
}
$edit_id=(int)($_GET['edit']??0);$editing=$edit_id?one('SELECT * FROM trainers WHERE id=?',[$edit_id]):false;
$trainers=rows('SELECT t.*,(SELECT COUNT(*) FROM classes c WHERE c.trainer_id=t.id) AS class_count FROM trainers t ORDER BY t.id');
include __DIR__.'/../includes/admin_header.php';
?>
<div class="admin-two-col"><section class="admin-panel"><div class="panel-title"><h2>Coach directory</h2></div><div class="table-wrap"><table><thead><tr><th>Trainer</th><th>Classes</th><th>Actions</th></tr></thead><tbody><?php foreach($trainers as $t): ?><tr><td><strong><?= h($t['full_name']) ?></strong><br><small><?= h($t['specialty']) ?> · <?= $t['is_active']?'Active':'Hidden' ?></small></td><td><?= (int)$t['class_count'] ?></td><td class="actions"><a href="trainers.php?edit=<?= (int)$t['id'] ?>">Edit</a><form method="post" data-confirm="Delete this trainer?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><button class="danger-link" type="submit">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></section>
<section class="admin-panel"><div class="panel-title"><h2><?= $editing?'Edit trainer':'Add trainer' ?></h2><?php if($editing): ?><a href="trainers.php">Clear</a><?php endif; ?></div><form method="post" class="admin-form"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $editing?'edit':'add' ?>"><input type="hidden" name="id" value="<?= (int)($editing['id']??0) ?>"><div class="form-field"><label for="full_name">Full name</label><input id="full_name" name="full_name" required minlength="2" value="<?= h($editing['full_name']??'') ?>"></div><div class="form-field"><label for="specialty">Specialty</label><input id="specialty" name="specialty" required minlength="3" value="<?= h($editing['specialty']??'') ?>"></div><div class="form-field"><label for="bio">Biography</label><textarea id="bio" name="bio" required minlength="15" rows="4"><?= h($editing['bio']??'') ?></textarea></div><div class="form-field"><label for="experience_years">Years of experience</label><input id="experience_years" name="experience_years" type="number" min="0" max="50" required value="<?= (int)($editing['experience_years']??1) ?>"></div><label class="checkline"><input name="is_active" type="checkbox" <?= ($editing['is_active']??1)?'checked':'' ?>> Show on website</label><button class="btn btn-gold" type="submit"><?= $editing?'Save trainer':'Add trainer' ?></button></form></section></div>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
