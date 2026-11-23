<?php
require_once __DIR__.'/../includes/functions.php';require_admin();post_only();
$id=(int)($_POST['id']??0);
if($id>0){execute_sql('DELETE FROM classes WHERE id=?',[$id]);flash('success','Class deleted.');}
redirect('classes.php');
