<?php

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $mobile = $_POST['phone'];
    $email = $_POST['email'];
    $message = $_POST['course'];

    $to = "akashcollegejind@yahoo.in";
    $subject = "AFTE Enquiry";

    $message = '
        <h3 align="center">Akash College of Education</h3>
        <table border="1" width="100%" cellpadding="5" cellspacing="5">
          <tr>
            <td width="30%"> Name</td>
            <td width="70%">' . $_POST["name"] . '</td>
          </tr>

          <tr>
            <td width="30%">Mobile</td>
            <td width="70%">' . $_POST["phone"] . '</td>
          </tr>
          
          <tr>
            <td width="30%">Email Id</td>
            <td width="70%">' . $_POST["email"] . '</td>
          </tr>
         
            <tr>
            <td width="30%">Message</td>
            <td width="70%">' . $_POST["course"] . '</td>
          </tr>
          
        </table>
      ';

    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    // More headers
    $headers .= 'From: <websiteenquiry>' . "\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo '<script>alert("Thank you for informing me soon contact you!!");  window.location.href="index.html";</script>'
        ;

    } else {
        echo "error";

    }

}
?>