<?php
class Autorisation
{
    public static function peutGererRh(array $utilisateur): bool
    {
        return ($utilisateur['roleConnexion'] ?? '') === 'responsable_rh';
    }

    public static function peutConsulterIntervenant(array $utilisateur, int $intervenantId): bool
    {
        if (self::peutGererRh($utilisateur)) {
            return true;
        }

        return (int) ($utilisateur['id'] ?? 0) === $intervenantId;
    }

    public static function peutConsulterContrats(array $utilisateur, Intervenant $intervenant): bool
    {
        if (!self::peutConsulterIntervenant($utilisateur, (int) $intervenant->id)) {
            return false;
        }

        return $intervenant->typeIntervenant === 'salarie';
    }

    public static function peutConsulterBulletins(array $utilisateur, Intervenant $intervenant): bool
    {
        return self::peutConsulterContrats($utilisateur, $intervenant);
    }
}
