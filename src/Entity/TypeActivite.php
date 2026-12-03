<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Table `type_activite` du site : les centres d'intérêt (API-05, lecture seule).
 * Routes publiques : GET /api/types-activite et GET /api/types-activite/{id}.
 * (Sans uriTemplate, API Platform aurait généré /api/type_activites.)
 */
// Même principe que Destination.php (voir les commentaires détaillés là-bas) :
// une classe = une table, #[ApiResource] crée les routes en lecture seule.
#[ORM\Entity(readOnly: true)]
#[ORM\Table(name: 'type_activite')]
#[ApiResource(operations: [
    new GetCollection(uriTemplate: '/types-activite'),
    new Get(uriTemplate: '/types-activite/{id}'),
])]
class TypeActivite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'IdType')]
    private ?int $id = null;

    #[ORM\Column(name: 'Type', length: 100)]
    private string $libelle = '';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelle(): string
    {
        return $this->libelle;
    }
}
