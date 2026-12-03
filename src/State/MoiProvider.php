<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * « Provider » API Platform de GET /api/moi : il fournit la donnée à renvoyer.
 * Au lieu de chercher un utilisateur par un id dans l'URL, on renvoie celui
 * identifié par le jeton JWT. Un membre ne peut donc voir QUE son compte.
 */
class MoiProvider implements ProviderInterface
{
    // « Injection de dépendances » : Symfony fournit automatiquement le service Security,
    // qui sait quel utilisateur est connecté (celui dont le jeton a été vérifié).
    public function __construct(private Security $security)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        // Renvoie l'utilisateur du jeton → API Platform le transforme en JSON.
        // Exemple : un membre ne peut pas demander /api/moi?id=2 pour voir un autre compte.
        return $this->security->getUser();
    }
}
