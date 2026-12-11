<?php
/* ABSTRACTION: all SQL lives in repositories behind IRepository */
interface IRepository{function findById(int $id);function findAll():array;function create(array $d):int;function update(int $id,array $d):bool;function delete(int $id):bool;}
abstract class BaseRepo implements IRepository{
  protected PDO $db; protected string $table; protected string $pk;
  function __construct(){$this->db=Database::get();}
  protected function q(string $sql,array $p=[]):PDOStatement{$s=$this->db->prepare($sql);$s->execute($p);return $s;}
  function findById(int $id){return $this->q("SELECT * FROM {$this->table} WHERE {$this->pk}=?",[$id])->fetch()?:null;}
  function findAll():array{return $this->q("SELECT * FROM {$this->table}")->fetchAll();}
  function delete(int $id):bool{return $this->q("DELETE FROM {$this->table} WHERE {$this->pk}=?",[$id])->rowCount()>0;}
}
class RoomRepository extends BaseRepo{
  protected string $table='rooms'; protected string $pk='room_id';
  const SEL='SELECT r.*,t.type_name,t.base_rate,t.max_guests,t.description,t.amenities,t.is_villa,t.amenity_fee,t.weekend_multiplier FROM rooms r JOIN room_types t ON r.type_id=t.type_id';
  function findById(int $id){return $this->q(self::SEL.' WHERE r.room_id=?',[$id])->fetch()?:null;}
  function findAll():array{return $this->q(self::SEL.' ORDER BY r.room_number')->fetchAll();}
  function search(string $in,string $out,int $guests,int $type):array{
    $w=["r.status<>'Maintenance'"];$p=[];
    if($guests){$w[]='t.max_guests>=?';$p[]=$guests;}
    if($type){$w[]='t.type_id=?';$p[]=$type;}
    if($in){$w[]="NOT EXISTS(SELECT 1 FROM bookings b WHERE b.room_id=r.room_id AND b.booking_status IN('Pending','Confirmed','Checked-In') AND b.check_in_date<? AND b.check_out_date>?)";$p[]=$out;$p[]=$in;}
    return $this->q(self::SEL.' WHERE '.implode(' AND ',$w).' ORDER BY t.base_rate',$p)->fetchAll();
  }
  function types():array{return $this->q('SELECT * FROM room_types ORDER BY type_name')->fetchAll();}
  function create(array $d):int{$this->q('INSERT INTO rooms(room_number,type_id,status) VALUES(?,?,?)',[$d['room_number'],$d['type_id'],$d['status']]);return (int)$this->db->lastInsertId();}
  function update(int $id,array $d):bool{$this->q('UPDATE rooms SET room_number=?,type_id=?,status=? WHERE room_id=?',[$d['room_number'],$d['type_id'],$d['status'],$id]);return true;}
}
class BookingRepository extends BaseRepo{
  protected string $table='bookings'; protected string $pk='booking_id';
  const SEL='SELECT b.*,u.full_name,u.email,r.room_number,t.type_name FROM bookings b JOIN users u ON b.user_id=u.user_id JOIN rooms r ON b.room_id=r.room_id JOIN room_types t ON r.type_id=t.type_id';
  function findById(int $id){return $this->q(self::SEL.' WHERE b.booking_id=?',[$id])->fetch()?:null;}
  function findAll(string $status='',string $q=''):array{
    $w=['1=1'];$p=[];if($status){$w[]='b.booking_status=?';$p[]=$status;}if($q){$w[]='u.full_name LIKE ?';$p[]="%$q%";}
    return $this->q(self::SEL.' WHERE '.implode(' AND ',$w).' ORDER BY b.check_in_date DESC',$p)->fetchAll();
  }
  function forUser(int $uid):array{return $this->q(self::SEL.' WHERE b.user_id=? ORDER BY b.created_at DESC',[$uid])->fetchAll();}
  function countOverlap(int $room,string $in,string $out):int{
    return (int)$this->q("SELECT COUNT(*) FROM bookings WHERE room_id=? AND booking_status IN('Pending','Confirmed','Checked-In') AND check_in_date<? AND check_out_date>?",[$room,$out,$in])->fetchColumn();
  }
  function upcoming():array{return $this->q(self::SEL." WHERE b.booking_status IN('Confirmed','Checked-In') AND (b.check_in_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 7 DAY) OR b.check_out_date=CURDATE()) ORDER BY b.check_in_date")->fetchAll();}
  function stats():array{ // HashMap-style aggregate
    $v=fn($sql)=>$this->q($sql)->fetchColumn();
    return ['Total Rooms'=>(int)$v('SELECT COUNT(*) FROM rooms'),
      'Available Units'=>(int)$v("SELECT COUNT(*) FROM rooms WHERE status='Available'"),
      'Occupied / Checked-In'=>(int)$v("SELECT COUNT(*) FROM bookings WHERE booking_status='Checked-In'"),
      'Pending Reservations'=>(int)$v("SELECT COUNT(*) FROM bookings WHERE booking_status='Pending'"),
      'Confirmed Revenue'=>(float)$v("SELECT COALESCE(SUM(p.amount_paid),0) FROM payments p JOIN bookings b ON p.booking_id=b.booking_id WHERE b.booking_status<>'Cancelled'")];
  }
  function create(array $d):int{$this->q('INSERT INTO bookings(user_id,room_id,check_in_date,check_out_date,total_amount) VALUES(?,?,?,?,?)',[$d['user_id'],$d['room_id'],$d['in'],$d['out'],$d['total']]);return (int)$this->db->lastInsertId();}
  function update(int $id,array $d):bool{$this->q('UPDATE bookings SET booking_status=? WHERE booking_id=?',[$d['status'],$id]);return true;}
}
class PaymentRepository extends BaseRepo{
  protected string $table='payments'; protected string $pk='payment_id';
  function findAll():array{return $this->q('SELECT p.*,u.full_name,b.room_id FROM payments p JOIN bookings b ON p.booking_id=b.booking_id JOIN users u ON b.user_id=u.user_id ORDER BY p.payment_date DESC')->fetchAll();}
  function forBooking(int $id){return $this->q('SELECT * FROM payments WHERE booking_id=? ORDER BY payment_id DESC',[$id])->fetch()?:null;}
  function create(array $d):int{$this->q('INSERT INTO payments(booking_id,amount_paid,payment_method,reference_no) VALUES(?,?,?,?)',[$d['booking_id'],$d['amount'],$d['method'],$d['ref']]);return (int)$this->db->lastInsertId();}
  function update(int $id,array $d):bool{return false;}
}
