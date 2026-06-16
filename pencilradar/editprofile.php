<?php
require('mysql.inc.php');
require('configinc.php');

if(isset($_SESSION['usrid']))
{
	$uid = $_SESSION['usrid'];
	$uname = $_SESSION['usrname'];
	$eml = $_SESSION['emladd'];
	$logged = $_SESSION['logged'];
	
	if(isset($uid) && isset($uname) && isset($eml) && isset($logged))
	{
		$msg = "User ID : " . $uid . "&nbsp; &nbsp; &nbsp;" . "User Name : " . $uname . "<br/>";
	}
}
else
{
	header('Location:login.php');
}

if(isset($_POST["submit"]))
{
	$usrname = $_POST["uname"];
	$passwd =  $_POST["passwd"];
	$hashpasswd = get_password_hash($passwd);
	$eadd = $_POST["eml"];
	$proftxt = $_POST["proftxt"];
	$pentype = $_POST["pentyp"];
	
	$tempname = $_FILES['photofile']['tmp_name'];
	$path = getcwd() . DIRECTORY_SEPARATOR . 'photo';
	$fname = $path . DIRECTORY_SEPARATOR . $_FILES['photofile']['name'];
	$flname = $_FILES['photofile']['name'];
	$success = move_uploaded_file($tempname, $fname);
	if($success)
	{
		$upmsg = $flname . ' has been uploaded '; 
		$_SESSION['picname'] = $flname;
	}
	
	$q = "update user set Name = ?, Password = ?, Email = ?, profile = ?, Photo_url = ? where ID = '$uid'";
	
	$st = mysqli_prepare($dbc, $q);
	mysqli_stmt_bind_param($st, "sssss", $usrname, $hashpasswd, $eadd, $proftxt, $flname);
	$success = mysqli_stmt_execute($st);
	if($success)
	{
		$upmsg .= " &nbsp; &nbsp; Record Updated !!! <br/>";
	}
	
	$q = "insert into likes(userid, pencilid) values(?, ?)";
	$st = mysqli_prepare($dbc, $q);
	mysqli_stmt_bind_param($st, "ss", $uid, $pentype);
	$success = mysqli_stmt_execute($st);
	if($success)
	{
		$upmsg .= " Pencil Like Record also Inserted <br/> ";
	}
	header('Location:home.php');
}



?>

<! doctype html>

<html>
<head>
<title>PENCIL RADAR - EDIT PROFILE </title>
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
		<?php
			if(isset($logged))
			{
		?>
		<li><a href="logout.php">LOGOUT</a></li>
		<?php
			}
			else
			{
		?>
		<li><a href="login.php">LOGIN</a></li>
		<?php
			}
		?>
	</ul>
</div>
<div id="logmsg"  style="width:30%; height:50px; float:right; margin-right:20px;color:red; font-weight:bold;margin-top:5px;">  
	<?php
			
		if(isset($msg))
		{
			echo $msg;
		}
	?>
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
<h2>EDIT PROFILE</h2>
<form action="editprofile.php" method="post" style="text-align:justify;" enctype="multipart/form-data">

<label style="margin-left:200px; width:100px;">
	User ID &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="text" name="uid" id="uid" required="required" value= "<?php if(isset($uid)){ echo $uid;} ?>" disabled="disabled" />
</label>
<br/><br/>

<label style="margin-left:200px; width:100px;">
	User Name &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="text" name="uname" id="uname" required="required" value= "<?php if(isset($uname)){ echo $uname;} ?>" />
</label>
<br/><br/>
<label style="margin-left:200px; width:100px;">
	Password &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="password" name="passwd" id="passwd" required="required" pattern = ".{5,}" title="password should be minimum 5 characters" value= "<?php if(isset($passwd)){ echo $passwd;} ?>" />
</label>
<br/><br/>
<label style="margin-left:200px; width:100px;">
	Email Address &nbsp;:
	<input type="email" name="eml" id="eml" required="required" title="Email address should be in correct format" value= "<?php if(isset($eml)){ echo $eml;} ?>"  />
</label>
<br/><br/>

<label style="margin-left:200px; width:100px;">
	User Profile &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<textarea name="proftxt" id="proftxt" rows= "5" cols="30"></textarea>
</label>
<br/><br/>

<label style="margin-left:200px; width:100px;">
	User Photo &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="file" name="photofile" />
</label>
<br/><br/>
<label style="margin-left:200px; width:100px;">
	Pencils Type &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<select name="pentyp">
	<option value=''> --Select Pencil Type-- </option>
	<?php
	$q = "select * from pencil";
	$r = mysqli_query($dbc, $q);
	while($row = mysqli_fetch_assoc($r))
	{
		echo "<option value='" . $row["id"] . "'>" . $row["title"] . "</option>";
	}
	?>
	</select>
</label> 
<br/>
<input type="submit" value="SUBMIT" name="submit" id="submitid" style="width:100px; height:30px; margin-left:250px;" />

<p style="margin-left:300px; color:red;"> 
	<?php
		if(isset($upmsg))
		{
			echo $upmsg;
		}
	?>
 </p>


</section>

<br/><br/>


<footer id="foot1" class="footlnk">
<div id="footlogo" class="ftlogo">
<a href="index.php"><img src="images/logo2.png" alt="ftlogo" style="width:50%; height:auto; float:left; margin:15px;" /></a>
</div>

<div id="hdlnk" class="hdrlnk">
	<ul style="list-style-type:none;margin-top:50px;margin-right:50px">
		<li><a href="home.php">HOME</a></li>
		<li><a href="signup.php">SIGN UP</a></li>
		<?php
			if(isset($logged))
			{
		?>
		<li><a href="logout.php">LOGOUT</a></li>
		<?php
			}
			else
			{
		?>
		<li><a href="login.php">LOGIN</a></li>
		<?php
			}
		?>
	</ul>
</div>
<br/><br/>
<p style="position:relative; top:70px;font-weight:bold;text-align:center">Copyright &copy; 2019 Pencil Radar. All rights reserved </p>

</footer>



</body>
</html>

