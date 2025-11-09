<?php

if (isset($_POST['email'])) 
{
	 $message =  $_POST['email'] . ' wil graag de JHMZ nieuwsbrief ontvangen.';

	// Set your email address where you want to receive emails. 
	// $to = 'jang@jobhulpmaatjezoetermeer.nl';
	$subject = 'Aanvraag JHMZ nieuwsbrief';
	$headers = "From: " . $_REQUEST['email'] . "\r\n";
	$headers .= "Reply-To: ". 'no-reply@jobhulpmaatjezoetermeer.nl' . "\r\n";
	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

	// $send_email = mail($to, $subject, $message, $headers);
	$to = 'secretaris@jobhulpmaatjezoetermeer.nl';
	// $send_email = mail($to, $subject, $message, $headers);
}
header('location: index.php?res=suc#footer');
exit();
?>