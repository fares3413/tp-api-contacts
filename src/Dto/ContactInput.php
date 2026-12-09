<?php
namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class ContactInput
{
    #[Assert\NotBlank(message: 'L\'email est obligatoire.')]
    #[Assert\Email(message: 'L\'email doit être valide.')]
    #[Assert\Length(max: 254, maxMessage: 'L\'email ne doit pas dépasser {{ limit }} caractères.')]
    public mixed $email = null;

    #[Assert\NotBlank(message: 'L\'objet est obligatoire.')]
    #[Assert\Type(type: 'string', message: 'L\'objet doit être une chaîne de caractères.')]
    #[Assert\Length(min: 10, max: 50)]
    public mixed $object = null;

    #[Assert\NotBlank(message: 'Le contenu est obligatoire.')]
    #[Assert\Type(type: 'string', message: 'Le contenu doit être une chaîne de caractères.')]
    #[Assert\Length(min: 10, max: 5000)]
    public mixed $content = null;
}
