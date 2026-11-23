<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
$id=(int)($_GET['id']??0);$record=$id?one('SELECT * FROM classes WHERE id=?',[$id]):false;
if($id&&!$record){http_response_code(404);exit('Class not found');}
$admin_title=$id?'Edit class':'Add class';$errors=[];
$cats=rows('SELECT id,name FROM categories ORDER BY name');$trainers=rows('SELECT id,full_name FROM trainers WHERE is_active=1 OR id=? ORDER BY full_name',[$record['trainer_id']??0]);
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$title=form_string('title',120);$description=form_string('description',2000);$category=(int)($_POST['category_id']??0);$trainer=(int)($_POST['trainer_id']??0);$date=form_string('starts_at',25);$duration=(int)($_POST['duration_minutes']??0);$capacity=(int)($_POST['capacity']??0);$level=form_string('level',30);$active=isset($_POST['is_active'])?1:0;
 if(text_length($title)<3)$errors[]='Class title must be at least 3 characters.';
 if(text_length($description)<15)$errors[]='Description must be at least 15 characters.';
 if(!one('SELECT id FROM categories WHERE id=?',[$category]))$errors[]='Choose a valid category.';
 if(!one('SELECT id FROM trainers WHERE id=?',[$trainer]))$errors[]='Choose a valid trainer.';
 $d=DateTime::createFromFormat('Y-m-d\TH:i',$date);if(!$d||$d->format('Y-m-d\TH:i')!==$date)$errors[]='Choose a valid class date and time.';
 if($duration<15||$duration>240)$errors[]='Duration must be 15–240 minutes.';
 if($capacity<1||$capacity>100)$errors[]='Capacity must be 1–100.';
 if(!in_array($level,['All levels','Beginner','Intermediate','Advanced'],true))$errors[]='Choose a valid level.';
 if(!$errors){
  try {
   $at=$d->format('Y-m-d H:i:s');
   if($id){execute_sql('UPDATE classes SET title=?,description=?,category_id=?,trainer_id=?,starts_at=?,duration_minutes=?,capacity=?,level=?,is_active=? WHERE id=?',[$title,$description,$category,$trainer,$at,$duration,$capacity,$level,$active,$id]);}
   else{execute_sql('INSERT INTO classes (title,description,category_id,trainer_id,starts_at,duration_minutes,capacity,level,is_active) VALUES(?,?,?,?,?,?,?,?,?)',[$title,$description,$category,$trainer,$at,$duration,$capacity,$level,$active]);}
   flash('success',$id?'Class updated.':'Class created.');redirect('classes.php');
  }catch(PDOException $e){$errors[]='Could not save the class. Check database fields.';}
 }
 $record=['title'=>$title,'description'=>$description,'category_id'=>$category,'trainer_id'=>$trainer,'starts_at'=>str_replace('T',' ',$date),'duration_minutes'=>$duration,'capacity'=>$capacity,'level'=>$level,'is_active'=>$active];
}
include __DIR__.'/../includes/admin_header.php';
?>
<div class="admin-panel form-panel"><div class="panel-title"><h2><?= $id?'Edit class details':'Create a training class' ?></h2><a href="classes.php">← Back</a></div>
<?php if($errors): ?><div class="error-box" role="alert"><?php foreach($errors as $e): ?><p><?= h($e) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="admin-form validate-form"><?= csrf_field() ?><div class="form-field"><label for="title">Class title *</label><input name="title" id="title" required minlength="3" maxlength="120" value="<?= h($record['title']??'') ?>"></div>
<div class="form-field"><label for="description">Description *</label><textarea id="description" name="description" rows="4" required minlength="15"><?= h($record['description']??'') ?></textarea></div>
<div class="form-row"><div class="form-field"><label for="category_id">Category *</label><select name="category_id" id="category_id" required><option value="">Choose category</option><?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)($record['category_id']??0)===(int)$c['id']?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></div><div class="form-field"><label for="trainer_id">Trainer *</label><select name="trainer_id" id="trainer_id" required><option value="">Choose coach</option><?php foreach($trainers as $t): ?><option value="<?= (int)$t['id'] ?>" <?= (int)($record['trainer_id']??0)===(int)$t['id']?'selected':'' ?>><?= h($t['full_name']) ?></option><?php endforeach; ?></select></div></div>
<div class="form-row"><div class="form-field"><label for="starts_at">Starts at *</label><input name="starts_at" id="starts_at" required type="datetime-local" value="<?= h(isset($record['starts_at'])?date('Y-m-d\TH:i',strtotime($record['starts_at'])):'') ?>"></div><div class="form-field"><label for="level">Level</label><select name="level" id="level"><?php foreach(['All levels','Beginner','Intermediate','Advanced'] as $level): ?><option <?= ($record['level']??'All levels')===$level?'selected':'' ?>><?= h($level) ?></option><?php endforeach; ?></select></div></div>
<div class="form-row"><div class="form-field"><label for="duration_minutes">Minutes</label><input id="duration_minutes" name="duration_minutes" type="number" min="15" max="240" required value="<?= (int)($record['duration_minutes']??60) ?>"></div><div class="form-field"><label for="capacity">Max spots</label><input id="capacity" name="capacity" type="number" min="1" max="100" required value="<?= (int)($record['capacity']??12) ?>"></div></div>
<label class="checkline"><input type="checkbox" name="is_active" <?= ($record['is_active']??1)?'checked':'' ?>> Show class on website</label><button class="btn btn-gold" type="submit"><?= $id?'Save changes':'Create class' ?> ↗</button></form></div>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
