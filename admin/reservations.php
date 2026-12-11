<?php require_once __DIR__.'/../includes/init.php';requireAdmin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $svc=new BookingService;$id=(int)($_POST['id']??0);
 try{switch($_POST['action']??''){
  case 'confirm':$svc->confirmPayment($id,'Cash','ADMIN-CONFIRMED');flash('Payment confirmed.');break;
  case 'checkin':$svc->checkIn($id);flash('Guest checked in.');break;
  case 'checkout':$svc->checkOut($id);flash('Guest checked out.');break;
  case 'cancel':$svc->cancel($id);flash('Booking cancelled.');break;}
 }catch(Exception $e){flash($e->getMessage(),'err');}
 go('admin/reservations.php');
}
$st=$_GET['status']??'';$q=trim($_GET['q']??'');$rows=(new BookingRepository)->findAll($st,$q);
function act($a,$id,$label,$cls=''){return '<form method="post" style="display:inline">'.csrfField().'<input type="hidden" name="action" value="'.$a.'"><input type="hidden" name="id" value="'.$id.'"><button class="btn sm '.$cls.'">'.$label.'</button></form> ';}
include __DIR__.'/../includes/header.php';?>
<h1>Reservation Management</h1>
<form class="glass search" method="get"><div class="field"><label>Status</label><select name="status"><option value="">All</option><?php foreach(['Pending','Confirmed','Checked-In','Completed','Cancelled'] as $s):?><option <?=$st===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select></div>
<div class="field"><label>Guest name</label><input name="q" value="<?=e($q)?>" placeholder="Search…"></div><button class="btn">Filter</button></form>
<div class="glass wrap" style="margin-top:20px"><table><thead><tr><th>ID</th><th>Guest</th><th>Room</th><th>Dates</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $b):?><tr><td>#<?=$b['booking_id']?></td><td><?=e($b['full_name'])?></td><td><?=e($b['room_number'])?></td><td><?=e($b['check_in_date'])?> → <?=e($b['check_out_date'])?></td><td><?=money($b['total_amount'])?></td><td><?=badge($b['booking_status'])?></td><td>
<?php $s=$b['booking_status'];$i=$b['booking_id'];
if($s==='Pending')echo act('confirm',$i,'Confirm Payment','grn').act('cancel',$i,'Cancel','red');
if($s==='Confirmed')echo act('checkin',$i,'Check-In','grn').act('cancel',$i,'Cancel','red');
if($s==='Checked-In')echo act('checkout',$i,'Check-Out');?></td></tr>
<?php endforeach;if(!$rows):?><tr><td colspan="7" class="muted">No reservations found.</td></tr><?php endif;?></tbody></table></div>
<?php include __DIR__.'/../includes/footer.php';
