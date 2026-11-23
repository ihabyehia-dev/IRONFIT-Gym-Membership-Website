<?php
require_once __DIR__.'/includes/functions.php';
post_only();
$_SESSION=[];
session_regenerate_id(true);
flash('success','You have logged out.');
redirect('index.php');
