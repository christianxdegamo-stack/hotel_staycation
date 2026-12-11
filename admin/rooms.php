<?php require_once __DIR__.'/../includes/init.php';requireAdmin();
$repo=new RoomRepository;
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{$a=$_POST['action']??'';
  if($a==='delete'){$repo->delete((int)$_POST['id']);flash('Room deleted.');}
  else{$d=['room_number'=>trim($_POST['room_number']??''),'type_id'=>(int)($_POST['type_id']??0),'status'=>$_POST['status']??''];
   if(!$d['room_number']||!$d['type_id']||!in_array($d['status'],['Available','Occupied','Maintenance']))throw new Exception('Please complete all fields.');
   if(!empty($_POST['id'])){$repo->update((int)$_POST['id'],$d);flash('Room updated.');}else{$repo->create($d);flash('Room added.');}}
 }catch(PDOException $e){flash($e->getCode()==23000?'Cannot save/delete: duplicate room number or room has bookings.':'Database error.','err');}
 catch(Exception $e){flash($e->getMessage(),'err');}
 go('admin/rooms.php');
}
$edit=isset($_GET['edit'])?$repo->findById((int)$_GET['edit']):null;$types=$repo->types();$rooms=$repo->findAll();
include __DIR__.'/../includes/header.php';?>
<h1>Manage Rooms</h1>
<form class="glass search" method="post"><?=csrfField()?><input type="hidden" name="id" value="<?=e($edit['room_id']??'')?>">
<div class="field"><label>Room number</label><input name="room_number" value="<?=e($edit['room_number']??'')?>" maxlength="15" required></div>
<div class="field"><label>Category</label><select name="type_id"><?php foreach($types as $t):?><option value="<?=$t['type_id']?>" <?=($edit['type_id']??0)==$t['type_id']?'selected':''?>><?=e($t['type_name'])?> (<?=money($t['base_rate'])?>)</option><?php endforeach;?></select></div>
<div class="field"><label>Status</label><select name="status"><?php foreach(['Available','Occupied','Maintenance'] as $st):?><option <?=($edit['status']??'')===$st?'selected':''?>><?=$st?></option><?php endforeach;?></select></div>
<button class="btn"><?=$edit?'Update Room':'Add New Room'?></button><?php if($edit):?><a class="btn red" href="rooms.php">Cancel</a><?php endif;?></form>
<div class="glass wrap" style="margin-top:20px"><table><thead><tr><th>Room</th><th>Category</th><th>Rate</th><th>Max</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rooms as $r):?><tr><td><?=e($r['room_number'])?></td><td><?=e($r['type_name'])?></td><td><?=money($r['base_rate'])?></td><td><?=$r['max_guests']?></td><td><?=badge($r['status'])?></td>
<td><a class="btn sm" href="?edit=<?=$r['room_id']?>">Edit</a> <form method="post" style="display:inline" onsubmit="return confirm('Delete this room?')"><?=csrfField()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['room_id']?>"><button class="btn sm red">Delete</button></form></td></tr><?php endforeach;?></tbody></table></div>
<?php include __DIR__.'/../includes/footer.php';
