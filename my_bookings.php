<?php require_once __DIR__.'/includes/init.php';requireLogin();
if($_SERVER['REQUEST_METHOD']==='POST'){try{(new BookingService)->cancel((int)$_POST['id'],me()['id']);flash('Booking cancelled.');}catch(Exception $e){flash($e->getMessage(),'err');}go('my_bookings.php');}
$rows=(new BookingRepository)->forUser(me()['id']);
include __DIR__.'/includes/header.php';?>
<h1>My Bookings</h1><div class="glass wrap"><table><thead><tr><th>ID</th><th>Room / Villa</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rows as $b):?><tr><td>#<?=$b['booking_id']?></td><td><?=e($b['type_name'])?> · <?=e($b['room_number'])?></td><td><?=e($b['check_in_date'])?></td><td><?=e($b['check_out_date'])?></td><td><?=money($b['total_amount'])?></td><td><?=badge($b['booking_status'])?></td>
<td><?php if($b['booking_status']==='Pending'):?><a class="btn sm grn" href="<?=BASE_URL?>/payment.php?id=<?=$b['booking_id']?>">Pay</a>
<form method="post" style="display:inline" onsubmit="return confirm('Cancel this booking?')"><?=csrfField()?><input type="hidden" name="id" value="<?=$b['booking_id']?>"><button class="btn sm red">Cancel</button></form>
<?php elseif($b['booking_status']!=='Cancelled'):?><a class="btn sm" href="<?=BASE_URL?>/payment.php?id=<?=$b['booking_id']?>">Receipt</a><?php endif;?></td></tr>
<?php endforeach;if(!$rows):?><tr><td colspan="7" class="muted">No bookings yet.</td></tr><?php endif;?></tbody></table></div>
<?php include __DIR__.'/includes/footer.php';
