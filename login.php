<?php require_once __DIR__.'/includes/init.php';
if(me())go('index.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
  if(($_POST['action']??'')==='login'){
   if(($_SESSION['lock']??0)>time())throw new Exception('Too many attempts. Try again in a few minutes.');
   $user=User::login(trim($_POST['email']??''),$_POST['password']??'');
   if(!$user){$_SESSION['fails']=($_SESSION['fails']??0)+1;if($_SESSION['fails']>=5){$_SESSION['lock']=time()+300;$_SESSION['fails']=0;}throw new Exception('Invalid email or password.');}
   session_regenerate_id(true);$_SESSION['u']=$user->toSession();$_SESSION['fails']=0;
   go($user->getRole()==='Admin'?'admin/dashboard.php':'index.php');
  }else{
   $n=trim($_POST['name']??'');$em=trim($_POST['email']??'');$ph=trim($_POST['phone']??'');$pw=$_POST['password']??'';
   if(strlen($n)<2||!filter_var($em,FILTER_VALIDATE_EMAIL)||!preg_match('/^[0-9+\-\s]{7,20}$/',$ph))throw new Exception('Please enter a valid name, email and contact number.');
   if(strlen($pw)<6)throw new Exception('Password must be at least 6 characters.');
   User::register($n,$em,$ph,$pw);flash('Account created! Please log in.');go('login.php');
  }
 }catch(Exception $ex){flash($ex->getMessage(),'err');}
}
include __DIR__.'/includes/header.php';?>
<div class="glass auth"><div class="tabs"><button class="on" data-tab="lf">Login</button><button data-tab="rf">Register</button></div>
<form id="lf" class="on" method="post"><?=csrfField()?><input type="hidden" name="action" value="login">
<input type="email" name="email" placeholder="Email" required><input type="password" name="password" placeholder="Password" required><button class="btn">Login</button></form>
<form id="rf" method="post"><?=csrfField()?><input type="hidden" name="action" value="register">
<input name="name" placeholder="Full name" required><input type="email" name="email" placeholder="Email" required><input name="phone" placeholder="Contact number" required><input type="password" name="password" placeholder="Password (min 6)" required><button class="btn">Create Guest Account</button></form></div>
<?php include __DIR__.'/includes/footer.php';
