<?php require_once __DIR__.'/init.php'; $u=me(); $fl=flash(); $B=BASE_URL; ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Azure Staycation</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?=$B?>/assets/css/style.css"></head><body>
<nav><a class="brand" href="<?=$B?>/index.php">🏨 Azure Staycation</a><button id="burger" aria-label="Menu">☰</button>
<div class="links" id="links"><a href="<?=$B?>/index.php">Rooms</a>
<?php if($u&&$u['role']==='Admin'):?><a href="<?=$B?>/admin/dashboard.php">Dashboard</a><a href="<?=$B?>/admin/rooms.php">Manage Rooms</a><a href="<?=$B?>/admin/reservations.php">Reservations</a>
<?php elseif($u):?><a href="<?=$B?>/my_bookings.php">My Bookings</a><?php endif;?>
<?php if($u):?><a href="<?=$B?>/logout.php">Logout (<?=e($u['name'])?>)</a><?php else:?><a href="<?=$B?>/login.php">Login / Register</a><?php endif;?></div></nav>
<?php if($fl):?><div class="toast <?=e($fl[1])?>"><?=e($fl[0])?></div><?php endif;?><main>
