<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use App\State\MoiProvider;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use ApiPlatform\Metadata\Patch; //créer la route
use Symfony\Component\Validator\Constraints as Assert;// vérifie les données

/**
 * Table `utilisateur` du site : les comptes (membres et gérante).
 *
 * - Sert à la CONNEXION (API-01) : Symfony cherche le compte par sa colonne `Login`.
 * - Exposé par GET /api/moi (API-03, lecture) : le membre connecté voit SON compte.
 *
 * Sécurité : seuls les champs du groupe 'moi:lecture' sont renvoyés en JSON.
 * Le mot de passe (Password) n'a pas ce groupe : il n'apparaît JAMAIS dans une réponse.
 */
// Pas de readOnly ici : plus tard, l'API modifiera le profil (PATCH /api/moi).
#[ORM\Entity]
#[ORM\Table(name: 'utilisateur')]
#[ApiResource(
    operations: [
        new Get(
            uriTemplate: '/moi',
            provider: MoiProvider::class,          // renvoie l'utilisateur du jeton (pas d'id dans l'URL)
            security: "is_granted('ROLE_USER')",   // sans jeton valide → 401
        ),
        new Patch( //declarer la route
            uriTemplate: '/gerante/membres/{id}',
            security: "is_granted('ROLE_ADMIN') and object != user",
            denormalizationContext: ['groups' => ['role:ecriture']],
        ),
    ],
    // « normalisation » = transformer l'objet PHP en JSON.
    // Seules les propriétés marquées #[Groups(['moi:lecture'])] sont mises dans le JSON.
    normalizationContext: ['groups' => ['moi:lecture']],
)]
// « implements » = la classe signe un contrat avec Symfony Security :
// elle doit fournir un identifiant (getUserIdentifier), des rôles (getRoles)
// et un mot de passe haché (getPassword). C'est ce qui permet la connexion.
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'IdUser')]
    #[Groups(['moi:lecture'])]
    private ?int $id = null;

    /** L'identifiant de connexion (une adresse email) est dans la colonne `Login`. */
    #[ORM\Column(name: 'Login', length: 50, unique: true)]
    #[Groups(['moi:lecture'])]
    private string $login = '';

    /**
     * Empreinte (hash bcrypt) du mot de passe, identique au site. Jamais renvoyée.
     * Pas de #[Groups] ici : c'est CE QUI GARANTIT que le mot de passe n'est pas dans le JSON.
     * Un hash ne se « déchiffre » pas : à la connexion, Symfony hache le mot de passe saisi
     * et compare les deux empreintes.
     */
    #[ORM\Column(name: 'Password', length: 255)]
    private string $password = '';

    #[ORM\Column(name: 'Nom', length: 100)]
    #[Groups(['moi:lecture'])]
    private string $nom = '';

    #[ORM\Column(name: 'Prenom', length: 100)]
    #[Groups(['moi:lecture'])]
    private string $prenom = '';

    #[ORM\Column(name: 'Contact', length: 150, nullable: true)]
    #[Groups(['moi:lecture'])]
    private ?string $contact = null;

    #[ORM\Column(name: 'Telephone', length: 20, nullable: true)]
    #[Groups(['moi:lecture'])]
    private ?string $telephone = null;

    /** 'user' (membre) ou 'admin' (gérante), comme l'ENUM de la base. */
    #[ORM\Column(name: 'Role', length: 20)]
    #[Groups(['moi:lecture', 'role:ecriture'])]
    #[Assert\Choice(choices: ['user', 'collaborateur', 'admin'], message: 'Rôle inconnu.')] //vérifie l'entré de la donnée
    private string $role = 'user';

    public function setRole(string $role): static // nouvelle valeur doctrine fait la maj
    {
        $this->role = $role;

        return $this;
    }

    #[ORM\Column(name: 'Date_inscription', type: 'date_immutable')]
    #[Groups(['moi:lecture'])]
    private ?\DateTimeImmutable $dateInscription = null;

    /** Rempli quand le membre a demandé la suppression de son compte sur le site : il ne peut plus se connecter. */
    #[ORM\Column(name: 'Date_suppression', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateSuppression = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getContact(): ?string
    {
        return $this->contact;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getDateInscription(): ?\DateTimeImmutable
    {
        return $this->dateInscription;
    }

    public function isSuppressionDemandee(): bool
    {
        return null !== $this->dateSuppression;
    }

    // --- Méthodes imposées par Symfony Security (UserInterface) ---

    /** L'identifiant unique utilisé par Symfony et mis dans le jeton JWT. */
    public function getUserIdentifier(): string
    {
        return $this->login;
    }

    /** Rôles Symfony : tout le monde a ROLE_USER, la gérante a en plus ROLE_ADMIN. */
    public function getRoles(): array
    {
        return 'admin' === $this->role ? ['ROLE_USER', 'ROLE_ADMIN'] : ['ROLE_USER'];
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function eraseCredentials(): void
    {
        // Rien à effacer : on ne stocke jamais le mot de passe en clair.
    }
}
