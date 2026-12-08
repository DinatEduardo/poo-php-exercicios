<?php
// Classe utilitária: só métodos static, nenhum estado de instância
class Formatador
{
    public static function moeda($valor)
    {
        return "R$ " . number_format($valor, 2, ',', '.');
    }

    public static function paraMaiusculas($texto)
    {
        return mb_strtoupper($texto, 'UTF-8');
    }

    public static function validarEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
