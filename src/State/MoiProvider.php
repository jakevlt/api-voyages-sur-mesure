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
    public function __construct(private Security $security)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        return $this->security->getUser();
    }
}
