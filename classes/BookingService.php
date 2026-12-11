<?php
/* Business logic + atomic transactions + overlap detection */
class BookingService{
  private PDO $db;
  function __construct(){$this->db=Database::get();}
  function book(int $uid,int $roomId,string $in,string $out):int{
    if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$in.$out)&&(!strtotime($in)||!strtotime($out)))throw new Exception('Invalid dates.');
    if($in<date('Y-m-d'))throw new Exception('Check-in cannot be in the past.');
    if($out<=$in)throw new Exception('Check-out must be after check-in.');
    $this->db->beginTransaction();
    try{
      $s=$this->db->prepare('SELECT r.status,t.base_rate,t.is_villa,t.amenity_fee,t.weekend_multiplier FROM rooms r JOIN room_types t ON r.type_id=t.type_id WHERE r.room_id=? FOR UPDATE');
      $s->execute([$roomId]);$r=$s->fetch();
      if(!$r||$r['status']==='Maintenance')throw new Exception('Room is not available.');
      $repo=new BookingRepository;
      if($repo->countOverlap($roomId,$in,$out)>0)throw new Exception('Sorry, those dates are already booked.');
      $total=Accommodation::from($r)->calculateTotalCost($in,$out);
      $id=$repo->create(['user_id'=>$uid,'room_id'=>$roomId,'in'=>$in,'out'=>$out,'total'=>$total]);
      $this->db->commit();return $id;
    }catch(Throwable $e){$this->db->rollBack();throw $e;}
  }
  function confirmPayment(int $bid,string $method,string $ref):void{
    $this->tx(function()use($bid,$method,$ref){
      $b=$this->lock($bid);if($b['booking_status']!=='Pending')throw new Exception('Booking is not pending.');
      (new PaymentRepository)->create(['booking_id'=>$bid,'amount'=>$b['total_amount'],'method'=>$method,'ref'=>$ref?:null]);
      $this->setStatus($bid,'Confirmed');
    });
  }
  function checkIn(int $bid):void{$this->tx(function()use($bid){$b=$this->lock($bid);if($b['booking_status']!=='Confirmed')throw new Exception('Only confirmed bookings can check in.');$this->setStatus($bid,'Checked-In');$this->room($b['room_id'],'Occupied');});}
  function checkOut(int $bid):void{$this->tx(function()use($bid){$b=$this->lock($bid);if($b['booking_status']!=='Checked-In')throw new Exception('Guest is not checked in.');$this->setStatus($bid,'Completed');$this->room($b['room_id'],'Available');});}
  function cancel(int $bid,?int $uid=null):void{$this->tx(function()use($bid,$uid){
    $b=$this->lock($bid);if($uid&&$b['user_id']!=$uid)throw new Exception('Not your booking.');
    $ok=$uid?['Pending']:['Pending','Confirmed'];if(!in_array($b['booking_status'],$ok))throw new Exception('This booking cannot be cancelled.');
    $this->setStatus($bid,'Cancelled');});}
  private function tx(callable $f):void{$this->db->beginTransaction();try{$f();$this->db->commit();}catch(Throwable $e){$this->db->rollBack();throw $e;}}
  private function lock(int $bid):array{$s=$this->db->prepare('SELECT * FROM bookings WHERE booking_id=? FOR UPDATE');$s->execute([$bid]);$b=$s->fetch();if(!$b)throw new Exception('Booking not found.');return $b;}
  private function setStatus(int $bid,string $st):void{$this->db->prepare('UPDATE bookings SET booking_status=? WHERE booking_id=?')->execute([$st,$bid]);}
  private function room(int $rid,string $st):void{$this->db->prepare('UPDATE rooms SET status=? WHERE room_id=?')->execute([$st,$rid]);}
}
