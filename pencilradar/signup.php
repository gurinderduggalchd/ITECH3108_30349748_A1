<?php 
require('mysql.inc.php');
require('configinc.php');

if(isset($_POST['submit']))
{
	$uid = $_POST['uid'];
	$uname = $_POST['uname'];
	$passwd = $_POST['passwd'];
	$eml = $_POST['eml'];
	$msg = "";
	$q = "select * from user where ID = '$uid'";
	$rec = mysqli_query($dbc, $q);
	$rows = mysqli_num_rows($rec);
	$flag = 0;
	if($rows == 0)
	{
		$hashpasswd = get_password_hash($passwd);
		
		$q = "insert into user(ID, Name, Email, Password) values(?, ?, ?, ?)";
		$st = mysqli_prepare($dbc, $q);
		mysqli_stmt_bind_param($st, "ssss", $uid, $uname, $eml, $hashpasswd);
		$success = mysqli_stmt_execute($st);
		
		if($success)
		{
			$count = mysqli_affected_rows($dbc);
			$msg = "thanks for registering \n $count Record added !!!\n  ";
			mysqli_close($dbc);
			
			$flag = 1; 
			$loglink = "<a href='login.php'> CLICK HERE TO LOGIN </a><br/>";
		} 
		else
		{
             $msg = "Error inserting data !!!<br/> ";
			 mysqli_close($dbc);
		}
	}
	else
	{
		$msg = "User ID exist !!! <br/>";
		
	}
	
}


?>

<! doctype html>

<html>
<head>
<title>PENCIL RADAR - SIGN UP </title>
<meta name=”viewport” content=”width=device-width, initialscale=1.0, maximum-scale=1.0” />
<meta charset="UTF-8" />
<link href="css/style.css" rel="stylesheet" type="text/css" />
</head>
<body>
<header id="hd1" class="hdr">
<a href="index.php"><img src="images/logo1.png" alt="logo" style="width:17%; height:auto; float:left; margin:15px;" /></a>
<div id="hdlnk" class="hdrlnk">
	<ul style="list-style-type:none;margin-top:80px;margin-right:30px;">
		<li><a href="home.php">HOME</a></li>
		<li><a href="signup.php">SIGN UP</a></li>
		<li><a href="login.php">LOGIN</a></li>
	</ul>
</div>
</header>
<br/><br/>
<nav id="nav1" class="navlnk">
<h2>SERVICES : </h2>

<ul style="list-style-type: none; width:80%;text-align:center;margin-top:15px;">
	<li><a href="editprofile.php">EDIT PROFILE</a></li>
	<br/>
	<li><a href="findmatch.php">FIND MATCHES</a></li>
	<br/>
	<li><a href="sendmessage.php">SEND MESSAGES</a></li>
	<br/>
	<li><a href="aggregrate.php">AGGREGRATE DATA</a></li>
</ul>
<br/>
<img src="images/pencilcup.png" alt="pencil" style = "width:40%; height:auto;" />
</nav>
<section id="sec1" class="seclnk">
<br/>
<h2>SIGN UP NEW USER</h2>
<form action="signup.php" method="post" style="text-align:justify;">

<label style="margin-left:300px; width:100px;">
	User ID &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="text" name="uid" id="uid" required="required" value= "<?php if(isset($uid)){ echo $uid;} ?>" />
</label>
<br/><br/>

<label style="margin-left:300px; width:100px;">
	User Name &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="text" name="uname" id="uname" required="required" value= "<?php if(isset($uname)){ echo $uname;} ?>" />
</label>
<br/><br/>
<label style="margin-left:300px; width:100px;">
	Password &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="password" name="passwd" id="passwd" required="required" pattern = ".{5,}" title="password should be minimum 5 characters" value= "<?php if(isset($passwd)){ echo $passwd;} ?>" />
</label>
<br/><br/>
<label style="margin-left:300px; width:100px;">
	Email Address &nbsp;:
	<input type="email" name="eml" id="eml" required="required" title="Email address should be in correct format" value= "<?php if(isset($eml)){ echo $eml;} ?>"  />
</label>
<br/><br/>

<input type="submit" value="SUBMIT" name="submit" id="submitid" style="width:100px; height:30px; margin-left:350px;" />

<p style="margin-left:300px; color:red;"> 
	<?php
		if(isset($msg) && $flag == 1 && isset($loglink))
		{
			echo $msg;
			echo $loglink;
		}
		else if(isset($msg) && (!isset($loglink)))
		{
			echo $msg;
		}
	?>
 </p>

</form>
</section>

<br/><br/>


<footer id="foot1" class="footlnk">
<div id="footlogo" class="ftlogo">
<a href="index.php"><img src="images/logo2.png" alt="ftlogo" style="width:50%; height:auto; float:left; margin:15px;" /></a>
</div>

<div id="hdlnk" class="hdrlnk">
	<ul style="list-style-type:none;margin-top:50px;margin-right:50px">
		<li><a href="home.php">HOME</a></li>
		<li><a href="signup">SIGN UP</a></li>
		<li><a href="login.php">LOGIN</a></li>
	</ul>
</div>
<br/><br/>
<p style="position:relative; top:70px;font-weight:bold;text-align:center">Copyright &copy; 2019 Pencil Radar. All rights reserved </p>

</footer>



</body>
</html>

