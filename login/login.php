<?php

function login ($username, $password) {
    if ($username == 'root' && $password == 'password') {
        return true;
    }

    return false;
}
?>