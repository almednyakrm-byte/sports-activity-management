<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\Panther\PantherTestCase;
use Symfony\Component\Panther\DomCrawler\Crawler;

class Testالمناسبات extends PantherTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createPantherClient();
    }

    public function testGetAll(): void
    {
        $this->client->request('GET', '/المناسبات');
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testGetById(): void
    {
        $this->client->request('GET', '/المناسبات/1');
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testPost(): void
    {
        $crawler = $this->client->request('POST', '/المناسبات', [
            'name' => 'Test Event',
            'description' => 'This is a test event',
        ]);
        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    public function testPut(): void
    {
        $crawler = $this->client->request('PUT', '/المناسبات/1', [
            'name' => 'Updated Event',
            'description' => 'This is an updated test event',
        ]);
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testDelete(): void
    {
        $this->client->request('DELETE', '/المناسبات/1');
        $this->assertResponseStatusCodeSame(Response::HTTP_NO_CONTENT);
    }
}



// Mock PDO statements
class MockPDO
{
    public function query($sql)
    {
        // Mock query results
        if (strpos($sql, 'SELECT') === 0) {
            return new MockPDOStatement();
        } elseif (strpos($sql, 'INSERT') === 0) {
            return new MockPDOStatement();
        } elseif (strpos($sql, 'UPDATE') === 0) {
            return new MockPDOStatement();
        } elseif (strpos($sql, 'DELETE') === 0) {
            return new MockPDOStatement();
        }
    }
}

class MockPDOStatement
{
    public function execute()
    {
        // Mock execution
    }
}