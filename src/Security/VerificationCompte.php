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
    public function checkPreAuth(UserInterface $user): void
    {
        if ($user instanceof Utilisateur && $user->isSuppressionDemandee()) {
            throw new CustomUserMessageAccountStatusException('Compte supprimé.');
        }
    }

    public function checkPostAuth(UserInterface $user): void
    {
    }
}
