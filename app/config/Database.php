<?php

class Database
{
    private static $host = "localhost";
    private static $db = "parcial_itech";
    private static $user = "root";
    private static $pass = "";

    public static function connect()
    {
        return new PDO(
            "mysql:host=".self::$host.";dbname=".self::$db,
            self::$user,
            self::$pass
        );
    }
}