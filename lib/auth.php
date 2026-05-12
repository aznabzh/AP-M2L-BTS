<?php
class Auth
{
    public static function connecter(Intervenant $intervenant): void
    {
        $_SESSION['identification'] = true;
        $_SESSION['utilisateur'] = [
            'id' => $intervenant->id,
            'nom' => $intervenant->nom,
            'prenom' => $intervenant->prenom,
            'login' => $intervenant->login,
            'typeIntervenant' => $intervenant->typeIntervenant,
            'roleConnexion' => $intervenant->roleConnexion,
        ];
    }

    public static function deconnecter(): void
    {
        unset($_SESSION['identification'], $_SESSION['utilisateur']);
        $_SESSION['m2lMP'] = 'accueil';
    }

    public static function estConnecte(): bool
    {
        return isset($_SESSION['utilisateur']['id']);
    }

    public static function utilisateur(): ?array
    {
        if (!self::estConnecte()) {
            return null;
        }

        return $_SESSION['utilisateur'];
    }

    public static function idIntervenant(): ?int
    {
        return self::utilisateur()['id'] ?? null;
    }

    public static function role(): ?string
    {
        return self::utilisateur()['roleConnexion'] ?? null;
    }

    public static function estRh(): bool
    {
        return self::role() === 'responsable_rh';
    }

    public static function exigerConnexion(): void
    {
        if (!self::estConnecte()) {
            FlashMessage::set('error', 'Veuillez vous connecter pour acceder a cet espace.');
            header('Location: index.php?m2lMP=connexion');
            exit;
        }
    }
}
