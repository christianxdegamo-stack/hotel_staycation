<?php require_once __DIR__.'/../includes/init.php';requireAdmin();
$br=new BookingRepository;$s=$br->stats();$up=$br->upcoming();
include __DIR__.'/../includes/header.php';?>
<h1>Occupancy &amp; Revenue Dashboard</h1><div class="stats">
<?php foreach($s as $k=>$v):?><div class="glass stat"><span><?=e($k)?></span><b data-count="<?=$v?>" <?=$k==='Confirmed Revenue'?'data-money="1"':''?>>0</b></div><?php endforeach;?></div>
<h2>Arrivals &amp; Departures (next 7 days)</h2><div class="glass wrap"><table><thead><tr><th>ID</th><th>Guest</th><th>Room</th><th>In</th><th>Out</th><th>Status</th></tr></thead><tbody>
<?php foreach($up as $b):?><tr><td>#<?=$b['booking_id']?></td><td><?=e($b['full_name'])?></td><td><?=e($b['room_number'])?></td><td><?=e($b['check_in_date'])?></td><td><?=e($b['check_out_date'])?></td><td><?=badge($b['booking_status'])?></td></tr>
<?php endforeach;if(!$up):?><tr><td colspan="6" class="muted">Nothing scheduled.</td></tr><?php endif;?></tbody></table></div>
<?php include __DIR__.'/../includes/footer.php';
