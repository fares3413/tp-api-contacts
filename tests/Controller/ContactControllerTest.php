<?php
namespace App\Tests\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ContactControllerTest extends WebTestCase
{
    protected function setUp(): void
    {
        static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $tool = new \Doctrine\ORM\Tools\SchemaTool($em);
        $metadata = $em->getMetadataFactory()->getAllMetadata();
        $tool->dropSchema($metadata);
        $tool->createSchema($metadata);
        static::ensureKernelShutdown();
    }

    public function testCreateGetAndPatchContact(): void
    {
        $client = static::createClient();
        $client->jsonRequest('POST', '/contact', ['email'=>'alice@example.com','object'=>'Premier objet valide','content'=>'Contenu suffisamment long.']);
        self::assertResponseStatusCodeSame(201);
        $created = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $client->request('GET', '/contact/'.$created['id']);
        self::assertResponseIsSuccessful();
        $client->jsonRequest('PATCH', '/contact/'.$created['id'], ['email'=>'alice@example.com','object'=>'Objet mis à jour','content'=>'Nouveau contenu valide.']);
        self::assertResponseIsSuccessful();
        $updated = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('Objet mis à jour', $updated['object']);
    }

    public function testErrorsAndRateLimit(): void
    {
        $client = static::createClient();
        $client->jsonRequest('POST', '/contact', ['email'=>'bad','object'=>'court','content'=>'court']);
        self::assertResponseStatusCodeSame(422);
        $payload = ['email'=>'rate@example.com','object'=>'Objet du message','content'=>'Contenu du message valide.'];
        $client->jsonRequest('POST', '/contact', $payload);
        self::assertResponseStatusCodeSame(201);
        $client->jsonRequest('POST', '/contact', $payload);
        self::assertResponseStatusCodeSame(429);
        $client->request('GET', '/contact/999999');
        self::assertResponseStatusCodeSame(404);
    }
}
