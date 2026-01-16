<?php
class Mailer
{
    /**
     * 
     * 
     * @param string $to      Recipient email
     * @param string $subject Subject of the email
     * @param string $message Message body (HTML or plain text)
     * @param string $from    Sender email
     * 
     * @return bool True if sent, false otherwise
     */
    public static function send($to, $subject, $message, $from = 'no-reply@example.com')
    {
        
        $headers = "From: $from\r\n";
        $headers .= "Reply-To: $from\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";

        return mail($to, $subject, $message, $headers);
    }
}
?>
