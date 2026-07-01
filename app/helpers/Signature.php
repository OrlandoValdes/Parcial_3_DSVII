<?php

class Signature
{
    private static $privateKeyFile =
        __DIR__ . '/../../keys/private.pem';

    /**
     * Genera una firma digital usando OpenSSL
     */
    public static function generate(
        $salario,
        $colaboradorId,
        $tipoPlanillaId,
        $ocupacionId,
        $fechaInicio
    ) {
        $data =
            $salario .
            $colaboradorId .
            $tipoPlanillaId .
            $ocupacionId .
            $fechaInicio;

        $privateKey = openssl_pkey_get_private(
            file_get_contents(self::$privateKeyFile)
        );

        openssl_sign(
            $data,
            $signature,
            $privateKey,
            OPENSSL_ALGO_SHA256
        );

        return base64_encode($signature);
    }

    /**
     * Verifica que la firma siga siendo válida
     */
    public static function verify(
        $salario,
        $colaboradorId,
        $tipoPlanillaId,
        $ocupacionId,
        $fechaInicio,
        $storedSignature
    ) {
        $data =
            $salario .
            $colaboradorId .
            $tipoPlanillaId .
            $ocupacionId .
            $fechaInicio;

        $publicKey = openssl_pkey_get_public(
            file_get_contents(
                __DIR__ . '/../../keys/public.pem'
            )
        );

        $result = openssl_verify(
            $data,
            base64_decode($storedSignature),
            $publicKey,
            OPENSSL_ALGO_SHA256
        );

        return $result === 1;
    }
}