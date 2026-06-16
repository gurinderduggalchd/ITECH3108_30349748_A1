<?php 
require('mysql.inc.php');
require('configinc.php');

if(isset($_POST['login']))
{
	$uid = $_POST['uid'];
	$passwd = $_POST['passwd'];
	$hashpasswd = get_password_hash($passwd);
	
	$msg = "";
	$q = "select * from user where ID = '$uid'";
	$rec = mysqli_query($dbc, $q);
	$count  = mysqli_num_rows($rec);
	
	if($count == 1)
	{
		$row = mysqli_fetch_assoc($rec);
		if(password_verify($passwd, $row["Password"]))
		{
			$_SESSION['usrid'] = $row['ID'];
			$_SESSION['usrname'] = $row['Name'];
			$_SESSION['emladd'] = $row['Email'];
			$_SESSION['logged'] = 'success';
			header('Location:home.php');	
		}
		else
		{
			$msg = "User Name or Password do not match <br/>";
		}
	}
	
	
}


?>

<! doctype html>

<html>
<head>
<title>PENCIL RADAR - LOGIN </title>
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
<h2>LOGIN USER</h2>
<form action="login.php" method="post" style="text-align:justify;">

<label style="margin-left:300px; width:100px;">
	User ID &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="text" name="uid" id="uid" required="required" value= "<?php if(isset($uid)){ echo $uid;} ?>" />
</label>
<br/><br/>

<label style="margin-left:300px; width:100px;">
	Password &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="password" name="passwd" id="passwd" required="required" pattern = ".{5,}" title="password should be minimum 5 characters" value= "<?php if(isset($passwd)){ echo $passwd;} ?>" />
</label>
<br/><br/>

<input type="submit" value="LOGIN" name="login" id="loginbtn" style="width:100px; height:30px; margin-left:350px;" />

<p style="margin-left:300px; color:red;"> 
	<?php
		if(isset($msg))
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

