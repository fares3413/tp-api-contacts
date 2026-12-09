<?php
namespace App\Entity;

use App\Repository\ContactRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContactRepository::class)]
#[ORM\Index(name: 'IDX_CONTACT_EMAIL_CREATED', columns: ['email', 'date_of_creation'])]
#[ORM\HasLifecycleCallbacks]
class Contact
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\Column]
    private \DateTimeImmutable $dateOfCreation;
    #[ORM\Column]
    private \DateTimeImmutable $dateOfUpdate;
    #[ORM\Column(length: 254)]
    private string $email;
    #[ORM\Column(length: 50)]
    private string $object;
    #[ORM\Column(type: Types::TEXT)]
    private string $content;

    public function __construct(string $email, string $object, string $content)
    {
        $this->email = $email;
        $this->object = $object;
        $this->content = $content;
        $this->dateOfCreation = $this->dateOfUpdate = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function updateTimestamp(): void { $this->dateOfUpdate = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function update(string $email, string $object, string $content): void
    {
        $this->email = $email;
        $this->object = $object;
        $this->content = $content;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'dateOfCreation' => $this->dateOfCreation->format(DATE_ATOM),
            'dateOfUpdate' => $this->dateOfUpdate->format(DATE_ATOM),
            'email' => $this->email,
            'object' => $this->object,
            'content' => $this->content,
        ];
    }
}
