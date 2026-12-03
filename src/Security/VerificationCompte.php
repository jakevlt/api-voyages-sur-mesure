<?php

namespace App\Security;

use App\Entity\Utilisateur;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Vérifications faites par Symfony à la connexion, une fois le compte trouvé.
 * Un compte dont la suppression a été demandée sur le site ne peut plus se connecter.
 */
class VerificationCompte implements UserCheckerInterface
{
    // Appelée AVANT la vérification du mot de passe.
    public function checkPreAuth(UserInterface $user): void
    {
        if ($user instanceof Utilisateur && $user->isSuppressionDemandee()) {
            throw new CustomUserMessageAccountStatusException('Compte supprimé.');
        }
    }

    // Appelée APRÈS la vérification du mot de passe : rien à contrôler pour l'instant
    // (plus tard : refuser un compte désactivé par la gérante, colonne Actif).
    public function checkPostAuth(UserInterface $user): void
    {
    }
}
