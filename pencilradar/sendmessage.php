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
	$msgid = $_POST["msgid"];
	$frmusrid = $uid;
	$tousrid = $_POST["tousrid"];
	$msgdttm = $_POST["msgdttm"];
	$msgtxt = $_POST["msgtxt"];
	
	$q = "select * from message where messageid = '$msgid'";
	$rec = mysqli_query($dbc, $q);
	$rows = mysqli_num_rows($rec);
	
	if($rows == 0)
	{
		
		
		
		$q = "insert into message(messageid, fromuserid, touserid, msgdttime, msgtxt ) values(?, ?, ?, ?, ?)";
		$st = mysqli_prepare($dbc, $q);
		mysqli_stmt_bind_param($st, "sssss", $msgid, $frmusrid, $tousrid, $msgdttm, $msgtxt);
		$success = mysqli_stmt_execute($st);
		if($success)
		{
			$upmsg = "Message Sent Successfully !!!";
			
		}
		else
		{
			$upmsg = "Error inserting data !!!<br/> ";
		
		}
		
		$q1 = "insert into messagelog(frmusrid, tousrid) values(?, ?)";
		$st1 = mysqli_prepare($dbc, $q1);
		mysqli_stmt_bind_param($st1, "ss", $frmusrid, $tousrid);
		$success = mysqli_stmt_execute($st1);
		if($success)
		{
			
		}
		else
		{
			$upmsg = "Error inserting data !!!<br/> ";
		} 
		
		
		
	}
	else
	{
		$upmsg = "Message ID exist !!! <br/>";
	}
}



?>

<! doctype html>

<html>
<head>
<title>PENCIL HARMONY - SEND MESSAGE </title>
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

<section id="sec1" class="seclnk" style="overflow:auto">
<br/>
<h2>SEND MESSAGE</h2>
<form action="sendmessage.php" method="post" style="text-align:justify;">

<label style="margin-left:200px; width:100px;">
	Message ID &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="text" name="msgid" id="msgid" required="required" value= "<?php if(isset($msgid)){ echo $msgid;} ?>" />
</label>
<br/><br/>

<label style="margin-left:200px; width:100px;">
	From User ID &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<input type="text" name="frmusrid" id="frmusrid" required="required" value= "<?php if(isset($uid)){ echo $uid;} ?>" disabled="disabled" />
</label>
<br/><br/>
<label style="margin-left:200px; width:100px;">
	To User ID &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<select name="tousrid">
	<option value=''> --Select User Name-- </option>
	<?php
	$q = "select distinct u2.userid, u3.Name from likes u1, likes u2, user u3  where u1.userid= '$uid' and u1.pencilid = u2.pencilid and u2.userid = u3.id ";
	$r = mysqli_query($dbc, $q);
	while($row = mysqli_fetch_assoc($r))
	{
		if($row["userid"] == $uid)
		{
			continue;
		}
		else
		{
			$q1 = "select * from messagelog where frmusrid= '$uid' and tousrid ='".$row["userid"] ."'" ;
			$r1 = mysqli_query($dbc, $q1);
			$count = mysqli_num_rows($r1);
			if($count == 0)
			{
				echo "<option value='" . $row["userid"] . "'>" . $row["Name"] . "</option>";
			}
		}
	}
	?>
	</select>
</label>
<br/><br/>
<label style="margin-left:200px; width:100px;">
	DATE AND TIME &nbsp;:
	<input type="date" name="msgdttm" id="msgdttm" required="required" value= "<?php if(isset($msgdttm)){ echo $msgdttm;} ?>"  />
</label>
<br/><br/>

<label style="margin-left:200px; width:100px;">
	Message &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
	<textarea name="msgtxt" id="msgtxt" rows= "5" cols="30"></textarea>
</label>
<br/><br/>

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

<br/>
<h4>MY SENT MESSAGES :</h4>
<table style="border-style:solid; border-color:red; border-width:2px; text-align:center;border-collapse:collapse;">
<tr style="border-style:solid; border-color:red; border-width:2px;">
<th style="width:10%;border-style:solid; border-color:red; border-width:2px;"> USER ID</th>
<th style="width:15%;border-style:solid; border-color:red; border-width:2px;"> DATE-TIME </th>
<th style="width:15%;border-style:solid; border-color:red; border-width:2px;"> MESSAGE </th>
</tr>
<?php
	$q = "select touserid, msgdttime,msgtxt from message where fromuserid ='$uid'";
	$rec = mysqli_query($dbc, $q);
	$count = mysqli_num_rows($rec);
	if($count > 0)
	{
?>
	
<?php
	
		while($row = mysqli_fetch_assoc($rec))
		{
			echo "<tr style='border-style:solid; border-color:red; border-width:2px;'>";
			echo "<td style='width:15%;border-style:solid; border-color:red; border-width:2px;'>" . $row["touserid"] . "</td>" ;
			echo "<td style='width:15%;border-style:solid; border-color:red; border-width:2px;'>" . $row["msgdttime"] . "</td>";
			echo "<td style='width:60%;border-style:solid; border-color:red; border-width:2px;'>" . $row["msgtxt"] . "</td>";
			echo "</tr>";

		}
	}
	
?>
</table>

<br/>
<h4>MY RECEIVED MESSAGES :</h4>
<table style="border-style:solid; border-color:red; border-width:2px; text-align:center;border-collapse:collapse;">
<tr style="border-style:solid; border-color:red; border-width:2px;">
<th style="width:10%;border-style:solid; border-color:red; border-width:2px;"> USER ID</th>
<th style="width:15%;border-style:solid; border-color:red; border-width:2px;"> DATE-TIME </th>
<th style="width:15%;border-style:solid; border-color:red; border-width:2px;"> MESSAGE </th>
</tr>
<?php
	$q = "select fromuserid, msgdttime,msgtxt from message where touserid ='$uid'";
	$rec = mysqli_query($dbc, $q);
	$count = mysqli_num_rows($rec);
	if($count > 0)
	{
?>
	
<?php
	
		while($row = mysqli_fetch_assoc($rec))
		{
			echo "<tr style='border-style:solid; border-color:red; border-width:2px;'>";
			echo "<td style='width:15%;border-style:solid; border-color:red; border-width:2px;'>" . $row["fromuserid"] . "</td>" ;
			echo "<td style='width:15%;border-style:solid; border-color:red; border-width:2px;'>" . $row["msgdttime"] . "</td>";
			echo "<td style='width:60%;border-style:solid; border-color:red; border-width:2px;'>" . $row["msgtxt"] . "</td>";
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

