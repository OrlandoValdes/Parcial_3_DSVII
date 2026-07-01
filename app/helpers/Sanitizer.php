<?php

class Sanitizer
{
    public static function text($value)
    {
        return htmlspecialchars(trim($value));
    }

    public static function titleCase($value)
    {
        return ucwords(strtolower(trim($value)));
    }

    public static function email($value)
    {
        return strtolower(trim($value));
    }
}