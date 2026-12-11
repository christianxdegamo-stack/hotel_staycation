<?php
/* ENCAPSULATION + INHERITANCE: abstract User -> Guest, Admin */
abstract class User{
  private int $userId; private string $fullName; private string $email;
  function __construct(array $r){$this->userId=(int)$r['user_id'];$this->fullName=$r['full_name'];$this->email=$r['email'];}
  function getId():int{return $this->userId;}
  function getName():string{return $this->fullName;}
  function getEmail():string{return $this->email;}
  abstract function getRole():string;
  function toSession():array{return ['id'=>$this->userId,'name'=>$this->fullName,'role'=>$this->getRole()];}
  static function login(string $email,string $pw):?User{
    $s=Database::get()->prepare('SELECT * FROM users WHERE email=?');$s->execute([$email]);$r=$s->fetch();
    if(!$r||!password_verify($pw,$r['password_hash']))return null;
    return $r['role']==='Admin'?new Admin($r):new Guest($r);
  }
  static function register(string $name,string $email,string $phone,string $pw):void{
    $db=Database::get();$c=$db->prepare('SELECT 1 FROM users WHERE email=?');$c->execute([$email]);
    if($c->fetch())throw new Exception('Email is already registered.');
    $db->prepare("INSERT INTO users(full_name,email,password_hash,contact_no,role) VALUES(?,?,?,?,'Guest')")
       ->execute([$name,$email,password_hash($pw,PASSWORD_DEFAULT),$phone]);
  }
}
class Guest extends User{
  function getRole():string{return 'Guest';}
  function viewMyBookings():array{return (new BookingRepository)->forUser($this->getId());}
  function createBooking(int $room,string $in,string $out):int{return (new BookingService)->book($this->getId(),$room,$in,$out);}
}
class Admin extends User{
  function getRole():string{return 'Admin';}
  function manageRooms():array{return (new RoomRepository)->findAll();}
  function verifyPayment(int $bookingId):void{(new BookingService)->confirmPayment($bookingId,'Cash','ADMIN-VERIFIED');}
}
/* POLYMORPHISM: calculateTotalCost() overridden by StaycationVilla */
abstract class Accommodation{
  function __construct(protected array $r){}
  static function from(array $r):Accommodation{return $r['is_villa']?new StaycationVilla($r):new StandardRoom($r);}
  static function nights(string $in,string $out):int{return (new DateTime($in))->diff(new DateTime($out))->days;}
  abstract function calculateTotalCost(string $in,string $out):float;
}
class StandardRoom extends Accommodation{
  function calculateTotalCost(string $in,string $out):float{return round(self::nights($in,$out)*(float)$this->r['base_rate'],2);}
}
class StaycationVilla extends Accommodation{
  function calculateTotalCost(string $in,string $out):float{
    $t=0;$d=new DateTime($in);$end=new DateTime($out);
    for(;$d<$end;$d->modify('+1 day')){$rate=(float)$this->r['base_rate'];if(in_array($d->format('N'),['5','6']))$rate*=(float)$this->r['weekend_multiplier'];$t+=$rate;}
    return round($t+(float)$this->r['amenity_fee'],2);
  }
}
