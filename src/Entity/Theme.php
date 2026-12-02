<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Table `theme` du site (API-05 : référentiel en lecture seule).
 * Routes publiques : GET /api/themes et GET /api/themes/{id}.
 */
#[ORM\Entity(readOnly: true)]
#[ORM\Table(name: 'theme')]
#[ApiResource(operations: [new GetCollection(), new Get()])]
class Theme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'IdTheme')]
    private ?int $id = null;

    #[ORM\Column(name: 'Theme', length: 100)]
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
