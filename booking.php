<?php
require_once __DIR__.'/includes/functions.php';
post_only();require_login();
$class_id=(int)($_POST['class_id']??0);$action=(string)($_POST['action']??'');$user_id=(int)current_user()['id'];
if(!in_array($action,['book','cancel'],true)||$class_id<1){flash('warning','Invalid booking request.');redirect('classes.php');}
$pdo=db();
try{
 $pdo->beginTransaction();
 $st=$pdo->prepare('SELECT id,title,capacity,starts_at,is_active FROM classes WHERE id=? FOR UPDATE');$st->execute([$class_id]);$cl=$st->fetch();
 if(!$cl)throw new RuntimeException('Class not found.');
 $existing=one('SELECT id,status FROM bookings WHERE user_id=? AND class_id=?',[$user_id,$class_id]);
 if($action==='cancel'){
  if(!$existing||$existing['status']!=='booked')throw new RuntimeException('No active booking found.');
  execute_sql("UPDATE bookings SET status='cancelled' WHERE id=?",[$existing['id']]);
  $message='Your class booking was cancelled.';
 }else{
  if(!(int)$cl['is_active']||strtotime($cl['starts_at'])<=time())throw new RuntimeException('This class is no longer available.');
  $membership=active_membership($user_id);
  if(!$membership)throw new RuntimeException('Please activate a membership first.');
  if(!(int)$membership['allows_classes'])throw new RuntimeException('Group classes require Plus or Elite membership.');
  if($existing&&$existing['status']==='booked')throw new RuntimeException('You are already booked into this class.');
  $count=one("SELECT COUNT(*) AS total FROM bookings WHERE class_id=? AND status='booked'",[$class_id]);
  if((int)$count['total'] >= (int)$cl['capacity'])throw new RuntimeException('Sorry, this class is fully booked.');
  if($existing){execute_sql("UPDATE bookings SET status='booked' WHERE id=?",[$existing['id']]);}
  else{execute_sql("INSERT INTO bookings(user_id,class_id,status) VALUES(?,?,'booked')",[$user_id,$class_id]);}
  $message='Booked successfully! See your session in My Account.';
 }
 $pdo->commit();flash('success',$message);
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('warning',$e instanceof RuntimeException?$e->getMessage():'There was a booking problem. Please try again.');}
redirect('class.php?id='.$class_id);
