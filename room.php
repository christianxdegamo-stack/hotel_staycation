<?php require_once __DIR__.'/includes/init.php';
$repo=new RoomRepository;$r=$repo->findById((int)($_GET['id']??0));
if(!$r){http_response_code(404);die('Room not found.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 requireLogin();
 try{if(me()['role']!=='Guest')throw new Exception('Only guests can book rooms.');
  $id=(new BookingService)->book(me()['id'],$r['room_id'],$_POST['in']??'',$_POST['out']??'');go('payment.php?id='.$id);
 }catch(Exception $ex){flash($ex->getMessage(),'err');}
}
include __DIR__.'/includes/header.php';?>
<div class="two"><div class="glass"><div class="card" style="animation:none"><div class="img" style="height:180px;font-size:5rem"><?=$r['is_villa']?'🏡':'🛏️'?></div></div>
<h1 style="margin-top:16px"><?=e($r['type_name'])?> · <?=e($r['room_number'])?></h1><?=badge($r['status'])?>
<p style="margin:14px 0"><?=e($r['description'])?></p><p class="muted">✨ <?=e($r['amenities'])?></p><p class="muted">👥 Max <?=$r['max_guests']?> guests</p>
<p class="price"><?=money($r['base_rate'])?> / night</p>
<?php if($r['is_villa']):?><p class="muted">Villa extras: <?=money($r['amenity_fee'])?> amenity fee · weekend (Fri/Sat) rate ×<?=e($r['weekend_multiplier'])?></p><?php endif;?></div>
<form class="glass" method="post" id="bookform" data-room="<?=$r['room_id']?>" data-base="<?=BASE_URL?>"><?=csrfField()?><h2 style="margin-top:0">Book this stay</h2>
<label>Check-in</label><input type="date" name="in" min="<?=date('Y-m-d')?>" value="<?=e($_GET['in']??'')?>" required><br><br>
<label>Check-out</label><input type="date" name="out" min="<?=date('Y-m-d')?>" value="<?=e($_GET['out']??'')?>" required>
<div id="res"></div><button class="btn" disabled><?=me()?'Confirm Booking':'Login to book'?></button></form></div>
<?php include __DIR__.'/includes/footer.php';
