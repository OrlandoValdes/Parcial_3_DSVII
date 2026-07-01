<?php

class Signature
{
    public static function generate($salario, $colaboradorId, $tipoPlanillaId, $ocupacionId, $fechaInicio)
    {

        return hash('sha256', $salario . $colaboradorId . $tipoPlanillaId . $ocupacionId . $fechaInicio);
    }

    public static function verify($salario, $colaboradorId, $tipoPlanillaId, $ocupacionId, $fechaInicio, $firmaHash)
{
    $generated = self::generate(
        $salario,
        $colaboradorId,
        $tipoPlanillaId,
        $ocupacionId,
        $fechaInicio
    );

    return $generated === $firmaHash;
}
}