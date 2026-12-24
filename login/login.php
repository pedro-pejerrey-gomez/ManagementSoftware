<?php

function login ($username, $password) {
    if ($username == 'root' && $password == 'password') {
        $user = users::where('username', $username)->first();

        if (!$user->activo) {
            return false;
        }

        return truen;
    }

    return false;
}
?>