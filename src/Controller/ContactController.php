<?php
namespace App\Controller;

use App\Dto\ContactInput;
use App\Entity\Contact;
use App\Repository\ContactRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/contact')]
final class ContactController extends AbstractController
{
    #[Route('', name: 'contact_create', methods: ['POST'])]
    public function create(Request $request, ValidatorInterface $validator, ContactRepository $repository, EntityManagerInterface $em): JsonResponse
    {
        $input = $this->readAndValidate($request, $validator);
        if ($input instanceof JsonResponse) return $input;
        if ($repository->existsRecentlyForEmail($input->email, new \DateTimeImmutable('-1 minute'))) {
            return $this->json(['error' => 'Un contact avec cet email a déjà été enregistré il y a moins d’une minute.'], 429);
        }
        $contact = new Contact($input->email, $input->object, $input->content);
        $em->persist($contact);
        $em->flush();
        return $this->json($contact->toArray(), 201, ['Location' => $this->generateUrl('contact_get', ['id' => $contact->getId()])]);
    }

    #[Route('/{id<\d+>}', name: 'contact_get', methods: ['GET'])]
    public function getOne(int $id, ContactRepository $repository): JsonResponse
    {
        $contact = $repository->find($id);
        return $contact ? $this->json($contact->toArray()) : $this->json(['error' => 'Contact introuvable.'], 404);
    }

    #[Route('/{id<\d+>}', name: 'contact_update', methods: ['PATCH'])]
    public function update(int $id, Request $request, ValidatorInterface $validator, ContactRepository $repository, EntityManagerInterface $em): JsonResponse
    {
        $contact = $repository->find($id);
        if (!$contact) return $this->json(['error' => 'Contact introuvable.'], 404);
        $input = $this->readAndValidate($request, $validator);
        if ($input instanceof JsonResponse) return $input;
        $contact->update($input->email, $input->object, $input->content);
        $em->flush();
        return $this->json($contact->toArray());
    }

    private function readAndValidate(Request $request, ValidatorInterface $validator): ContactInput|JsonResponse
    {
        try { $payload = $request->toArray(); }
        catch (\JsonException) { return $this->json(['error' => 'Le corps doit contenir un JSON valide.'], 400); }
        $input = new ContactInput();
        $input->email = $payload['email'] ?? null;
        $input->object = $payload['object'] ?? null;
        $input->content = $payload['content'] ?? null;
        $violations = $validator->validate($input);
        return count($violations) ? $this->json(['error' => 'Données invalides.', 'violations' => $this->formatViolations($violations)], 422) : $input;
    }

    private function formatViolations(ConstraintViolationListInterface $violations): array
    {
        $errors = [];
        foreach ($violations as $violation) $errors[$violation->getPropertyPath()][] = $violation->getMessage();
        return $errors;
    }
}
