<?php require_once __DIR__.'/includes/init.php';
$repo=new RoomRepository;$in=$_GET['in']??'';$out=$_GET['out']??'';$g=(int)($_GET['g']??0);$t=(int)($_GET['t']??0);
$ok=$in&&$out&&$out>$in&&$in>=date('Y-m-d');
$rooms=$repo->search($ok?$in:'',$ok?$out:'',$g,$t);$types=$repo->types();
include __DIR__.'/includes/header.php';?>
<section class="hero"><h1>Your perfect staycation awaits</h1><p>Browse rooms &amp; private villas, check real-time availability, and book in minutes.</p>
<form class="glass search" method="get">
<div class="field"><label>Check-in</label><input type="date" name="in" min="<?=date('Y-m-d')?>" value="<?=e($in)?>"></div>
<div class="field"><label>Check-out</label><input type="date" name="out" min="<?=date('Y-m-d')?>" value="<?=e($out)?>"></div>
<div class="field"><label>Guests</label><input type="number" name="g" min="0" value="<?=$g?:''?>" placeholder="Any"></div>
<div class="field"><label>Category</label><select name="t"><option value="0">All</option><?php foreach($types as $ty):?><option value="<?=$ty['type_id']?>" <?=$t==$ty['type_id']?'selected':''?>><?=e($ty['type_name'])?></option><?php endforeach;?></select></div>
<button class="btn">Search</button></form></section>
<div class="grid"><?php foreach($rooms as $i=>$r):?>
<a class="card" style="animation-delay:<?=$i*.05?>s" href="<?=BASE_URL?>/room.php?id=<?=$r['room_id']?><?=$ok?'&in='.e($in).'&out='.e($out):''?>">
<div class="img"><?=$r['is_villa']?'🏡':'🛏️'?></div><div class="body"><h3><?=e($r['type_name'])?> · <?=e($r['room_number'])?></h3>
<p class="muted">👥 Up to <?=$r['max_guests']?> guests</p><p class="price"><?=money($r['base_rate'])?> <small class="muted">/ night</small></p><?=badge($r['status'])?></div></a>
<?php endforeach;if(!$rooms):?><p class="muted">No rooms match your search.</p><?php endif;?></div>
<?php include __DIR__.'/includes/footer.php';
