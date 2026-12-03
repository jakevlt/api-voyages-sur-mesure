<?php

// Le « namespace » range la classe dans le dossier src/Entity (comme une adresse).
namespace App\Entity;

// Les « use » importent les outils utilisés plus bas :
// - ApiResource, Get, GetCollection : API Platform (création des routes) ;
// - ORM : Doctrine (lien entre la classe et la table de la base).
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Table `destination` du site (API-05 : référentiel en lecture seule).
 * Routes publiques : GET /api/destinations et GET /api/destinations/{id}.
 */
// (Ce bloc /** */ juste au-dessus s'affiche aussi comme description dans Swagger.)
//
// Principe (à dire au jury) : UNE CLASSE = UNE TABLE, UN OBJET = UNE LIGNE.
// Les lignes qui commencent par #[...] sont des « attributs » : des étiquettes
// qui donnent des instructions à Doctrine et à API Platform.

// Doctrine : cette classe correspond à une table. readOnly = l'API ne la modifie jamais
// (c'est la table du site, on ne fait que la lire).
#[ORM\Entity(readOnly: true)]
// Doctrine : le nom EXACT de la table dans la base site_vitrine.
#[ORM\Table(name: 'destination')]
// API Platform : crée les routes à partir de cette classe.
// - GetCollection → GET /api/destinations      (la liste, en JSON)
// - Get           → GET /api/destinations/{id} (une seule destination ; 404 si l'id n'existe pas)
// Aucune route POST/PATCH/DELETE n'est déclarée → elles répondent 405 (méthode interdite).
#[ApiResource(operations: [new GetCollection(), new Get()])]
class Destination
{
    // Clé primaire : colonne IdDestination, numérotée automatiquement par la base.
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'IdDestination')]
    private ?int $id = null;

    // Chaque propriété est reliée à une colonne. Le nom PHP ($ville) peut différer
    // du nom de la colonne (Ville) : c'est « name: » qui fait le lien.
    #[ORM\Column(name: 'Ville', length: 100)]
    private string $ville = '';

    // nullable: true → la colonne peut être vide (NULL) dans la base.
    #[ORM\Column(name: 'Region', length: 100, nullable: true)]
    private ?string $region = null;

    // Les « getters » : API Platform les appelle pour fabriquer le JSON
    // {"id": 1, "ville": "Aix-en-Provence", "region": "Provence"}.
    // Il n'y a pas de « setters » : personne ne peut modifier une destination par l'API.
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
