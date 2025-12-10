<?php

namespace App\Interfaces;

interface AuthInterface
{
    public function register(array $data);
    public function login(array $data);
    public function userDetail(object $request);
    public function logout(object $request);
}
