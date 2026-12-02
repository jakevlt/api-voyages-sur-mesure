<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Table `destination` du site (API-05 : référentiel en lecture seule).
 * Routes publiques : GET /api/destinations et GET /api/destinations/{id}.
 */
#[ORM\Entity(readOnly: true)]
#[ORM\Table(name: 'destination')]
#[ApiResource(operations: [new GetCollection(), new Get()])]
class Destination
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'IdDestination')]
    private ?int $id = null;

    #[ORM\Column(name: 'Ville', length: 100)]
    private string $ville = '';

    #[ORM\Column(name: 'Region', length: 100, nullable: true)]
    private ?string $region = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVille(): string
    {
        return $this->ville;
    }

    public function getRegion(): ?string
    {
        return $this->region;
    }
}
