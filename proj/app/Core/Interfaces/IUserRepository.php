<?php
interface IUserRepository {
    public function create($user);
    public function findByEmail($email);
}