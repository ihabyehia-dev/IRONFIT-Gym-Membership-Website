<?php
require_once __DIR__.'/includes/functions.php';
post_only();require_login();
if(is_admin()){flash('warning','Use a member account to activate a demo membership.');redirect('plans.php');}
$plan_id=(int)($_POST['plan_id']??0);$user_id=(int)current_user()['id'];
$pdo=db();
try{
 $pdo->beginTransaction();
 // Lock member row, so simultaneous plan changes are serialized.
 $st=$pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE');$st->execute([$user_id]);
 $plan=one('SELECT id,name FROM plans WHERE id=? AND is_active=1',[$plan_id]);
 if(!$plan){$pdo->rollBack();flash('warning','That plan is not available.');redirect('plans.php');}
 execute_sql("UPDATE memberships SET status='cancelled' WHERE user_id=? AND status='active'",[$user_id]);
 execute_sql("INSERT INTO memberships (user_id,plan_id,start_date,end_date,status) VALUES(?,?,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 1 MONTH),'active')",[$user_id,$plan_id]);
 $pdo->commit();flash('success','Your demo '.$plan['name'].' membership is now active! No payment was processed.');
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('error','Could not activate the plan. Please try again.');}
redirect('dashboard.php');
