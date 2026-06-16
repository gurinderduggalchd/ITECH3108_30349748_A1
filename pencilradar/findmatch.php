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

?>

<! doctype html>

<html>
<head>
<title>PENCIL RADAR - FIND MATCH </title>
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
<h2>FIND MATCHES</h2>
<table style="border-style:solid; border-color:red; border-width:2px; text-align:center;border-collapse:collapse;">
<tr style="border-style:solid; border-color:red; border-width:2px;">
<th style="width:10%;border-style:solid; border-color:red; border-width:2px;"> USER ID</th>
<th style="width:15%;border-style:solid; border-color:red; border-width:2px;"> USER NAME </th>
<th style="width:15%;border-style:solid; border-color:red; border-width:2px;"> EMAIL </th>
<th style="width:50%;border-style:solid; border-color:red; border-width:2px;"> PROFILE </th>
</tr>
<?php
	$q = "select distinct u2.userid, u3.Name, u3.Email, u3.profile from likes u1, likes u2, user u3 where u1.userid= '$uid' and u1.pencilid = u2.pencilid and u2.userid = u3.id;";
	$r = mysqli_query($dbc, $q);
	
?>
	
<?php
	
	while($row = mysqli_fetch_assoc($r))
	{
		if($row["userid"] == $uid)
		{
			continue;
		}
		else
		{
			echo "<tr style='border-style:solid; border-color:red; border-width:2px;'>";
			echo "<td style='width:10%;border-style:solid; border-color:red; border-width:2px;'>" . $row["userid"] . "</td>" ;
			echo "<td style='width:10%;border-style:solid; border-color:red; border-width:2px;'>" . $row["Name"] . "</td>";
			echo "<td style='width:10%;border-style:solid; border-color:red; border-width:2px;'>" . $row["Email"] . "</td>";
			echo "<td style='width:10%;border-style:solid; border-color:red; border-width:2px;'>" . $row["profile"] . "</td>";
			echo "</tr>";
		}
		
	}
?>
</table>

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

