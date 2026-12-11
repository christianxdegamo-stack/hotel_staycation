<?php require_once __DIR__.'/../includes/init.php';header('Content-Type: application/json');
$r=(new RoomRepository)->findById((int)($_GET['room_id']??0));$in=$_GET['in']??'';$out=$_GET['out']??'';
if(!$r||!strtotime($in)||!strtotime($out)||$out<=$in||$in<date('Y-m-d')){echo json_encode(['ok'=>false,'msg'=>'Select valid dates (check-out after check-in).']);exit;}
$free=$r['status']!=='Maintenance'&&(new BookingRepository)->countOverlap($r['room_id'],$in,$out)===0;
echo json_encode(['ok'=>true,'available'=>$free,'nights'=>Accommodation::nights($in,$out),'total'=>Accommodation::from($r)->calculateTotalCost($in,$out)]);
