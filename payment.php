<?php require_once __DIR__.'/includes/init.php';requireLogin();
$br=new BookingRepository;$b=$br->findById((int)($_GET['id']??0));
if(!$b||$b['user_id']!=me()['id']){http_response_code(403);die('403 Forbidden');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{$m=$_POST['method']??'';if(!in_array($m,['Cash','GCash','Bank Transfer','Credit Card']))throw new Exception('Choose a payment method.');
  (new BookingService)->confirmPayment($b['booking_id'],$m,substr(trim($_POST['ref']??''),0,50));flash('Payment recorded. Booking confirmed!');go('payment.php?id='.$b['booking_id']);
 }catch(Exception $ex){flash($ex->getMessage(),'err');}
}
$pay=(new PaymentRepository)->forBooking($b['booking_id']);$n=Accommodation::nights($b['check_in_date'],$b['check_out_date']);
include __DIR__.'/includes/header.php';?>
<div class="glass" style="max-width:620px;margin:auto"><h1><?=$pay?'🎉 Booking Confirmation':'Payment'?></h1>
<p class="sum"><b>Booking #<?=$b['booking_id']?></b> <?=badge($b['booking_status'])?></p>
<p><?=e($b['type_name'])?> · <?=e($b['room_number'])?></p><p class="muted"><?=e($b['check_in_date'])?> → <?=e($b['check_out_date'])?> (<?=$n?> night<?=$n>1?'s':''?>)</p>
<p class="sum">Total: <span class="price"><?=money($b['total_amount'])?></span></p>
<?php if($b['booking_status']==='Pending'):?>
<form method="post"><?=csrfField()?><label>Payment method</label><select name="method"><option>GCash</option><option>Bank Transfer</option><option>Credit Card</option><option>Cash</option></select><br><br>
<label>Reference number (optional)</label><input name="ref" maxlength="50"><br><br><button class="btn">Pay <?=money($b['total_amount'])?></button></form>
<?php elseif($pay):?><p>Paid via <b><?=e($pay['payment_method'])?></b> on <?=e($pay['payment_date'])?><?=$pay['reference_no']?' · Ref '.e($pay['reference_no']):''?></p>
<p class="noprint" style="margin-top:16px"><button class="btn" onclick="print()">🖨 Print Receipt</button> <a class="btn" href="<?=BASE_URL?>/my_bookings.php">My Bookings</a></p><?php endif;?></div>
<?php include __DIR__.'/includes/footer.php';
