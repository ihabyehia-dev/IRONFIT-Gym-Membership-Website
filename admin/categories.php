<?php
require_once __DIR__.'/../includes/functions.php';require_admin();$admin_title='Categories';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();$action=form_string('action',20);$id=(int)($_POST['id']??0);$name=form_string('name',70);$description=form_string('description',255);
 try{
  if($action==='add'||$action==='edit'){
   if(text_length($name)<2) throw new RuntimeException('Category name is too short.');
   if($action==='add')execute_sql('INSERT INTO categories(name,description) VALUES(?,?)',[$name,$description]);
   else execute_sql('UPDATE categories SET name=?,description=? WHERE id=?',[$name,$description,$id]);
   flash('success','Category saved.');
  }elseif($action==='delete'&&$id>0){execute_sql('DELETE FROM categories WHERE id=?',[$id]);flash('success','Category deleted.');}
 }catch(PDOException $e){flash('warning','Could not change this category. It may already exist or be used by a class.');}
 catch(RuntimeException $e){flash('warning',$e->getMessage());}
 redirect('categories.php');
}
$categories=rows('SELECT cat.*,(SELECT COUNT(*) FROM classes c WHERE c.category_id=cat.id) AS used_count FROM categories cat ORDER BY name');
include __DIR__.'/../includes/admin_header.php';
?>
<div class="admin-two-col"><section class="admin-panel"><div class="panel-title"><h2>Training categories</h2></div><div class="table-wrap"><table><thead><tr><th>Category</th><th>Classes</th><th>Actions</th></tr></thead><tbody><?php foreach($categories as $c): ?><tr><td><strong><?= h($c['name']) ?></strong><br><small><?= h($c['description']) ?></small></td><td><?= (int)$c['used_count'] ?></td><td><form method="post" data-confirm="Delete this category if it is unused?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><input type="hidden" name="action" value="delete"><button class="danger-link" type="submit">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></section>
<section class="admin-panel"><h2>Add category</h2><form method="post" class="admin-form"><?= csrf_field() ?><input type="hidden" name="action" value="add"><div class="form-field"><label for="name">Category name</label><input id="name" name="name" required maxlength="70"></div><div class="form-field"><label for="description">Description</label><textarea id="description" name="description" rows="3" maxlength="255"></textarea></div><button class="btn btn-gold" type="submit">Add category</button></form><p class="small-muted">To rename a category, use the quick editor below.</p></section></div>
<section class="admin-panel"><div class="panel-title"><h2>Quick edit</h2></div><div class="quick-grid"><?php foreach($categories as $c): ?><form method="post" class="quick-editor"><?= csrf_field() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><label>Category name<input required name="name" value="<?= h($c['name']) ?>" maxlength="70"></label><label>Description<input name="description" value="<?= h($c['description']) ?>" maxlength="255"></label><button class="btn btn-outline-dark btn-sm" type="submit">Save</button></form><?php endforeach; ?></div></section>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
