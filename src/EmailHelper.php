<?php

class EmailHelper {
    /**
     * Composes the email message body.
     *
     * @param string $name
     * @param string $email
     * @param string $msg
     * @return string
     */
    public static function composeMessage($name, $email, $msg) {
        return "Name: ".$name."\n"."Email:	".$email."\n". "Wrote the following: "."\n\n".$msg;
    }

    /**
     * Gets the email headers.
     *
     * @param string $email
     * @return string
     */
    public static function getHeaders($email) {
        return "From: ".$email;
    }
}
