<?php

  // Tijdelijk is het emailen met dit formulier uitgezet omdat er teveel junkmail mee verstuurd werd. (18-6-2022)

 function MailRoom ($nameTo, $emailTo, $onderwerp, $tekst)
  {   
     $subject = $onderwerp;
     $mail_body = $tekst;
     
     $header = "From: " . 'no-reply@jobhulpmaatjezoetermeer.nl' . " (" . 'no-reply@jobhulpmaatjezoetermeer.nl' . ")\r\n";
     $header .= 'MIME-Version: 1.0' . "\r\n";
     $header .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
     
     // return mail($emailTo, $subject, $mail_body, $header);
     return TRUE;
  }
  
  /*****
  ******  Hier start het prog
  *****/
  if (!isset($_POST['email']) || $_POST['email'] == '')
  {
    header('location: index.php?resc=2#contact');
    exit(); 
  }
  $nameFrom = $_POST['name'];
  $emailFrom = $_POST['email'];
  $subject = $_POST['subject'];
  $message = 'Beste ' . $nameFrom . "<br/><br/>";
  $message .= 'Je hebt het volgende bericht naar JobHulpMaatje Zoetermeer verzonden:<br/><br/>Onderwerp:<br/><br/>';
  $message .= $_POST['subject'];
  $message .= '<br/><br/>Tekst:<br/><br/>';
  $message .= $_POST['message'];
  $message .= "<br/><br/>" . 'Wij zullen zo spoedig mogelijk antwoorden op uw vraag of opmerking.';
  $message .= "<br/><br/>" . 'Met vriendelijke groeten,';
  $message .= "<br/>" . 'JobHulpMaatje Zoetermeer';
  
  if (!MailRoom ($nameFrom, $emailFrom, $subject, $message))
  {
    header('location: index.php?resc=1#contact');
    exit(); 
  }
  
  $receiving_email_address = 'info@jobhulpmaatjezoetermeer.nl';

  $message = $nameFrom . ' (' . $emailFrom . ') heeft het volgende bericht verzonden:' . "<br/><br/>";
  $message .= $_POST['message'];
  MailRoom ($receiving_email_address, $receiving_email_address , $subject, $message);
  header('location: index.php?resc=0#contact');
  exit(); 
  
?>
