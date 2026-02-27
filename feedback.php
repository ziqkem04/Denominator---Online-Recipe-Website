<?php
$name=$_POST["name"];
$email=$_POST["email"];
$subject=$_POST["subject"];
$message=$_POST["message"];
$mydate=$_POST["date"];
echo"<h1>Your Feedback Form</h1>";
echo "<h2>Thank you for choosing our website!</h2>";
echo "<table width='450' height='20'>";
echo "<tr>";
echo "<td>Your name </td><td><b>:$name</b></td>";
echo "</tr>";
echo "<tr>";
echo "<td>Your Email</td><td><b>:$email</b></td>";
echo "</tr>";
echo "<tr>";
echo "<td>Your Subject</td><td><b>:$subject</b></td>";
echo "</tr>";
echo "<tr>";
echo "<td>Your Message</td><td><b>:$message</b></td>";
echo "</tr>";
echo "<tr>";
echo "<td>Date Received</td><td><b>:$mydate</b></td>";
echo "</tr>";
echo"</table>";

?>