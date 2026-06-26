<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\الملاعبController;
use App\Repository\الملاعبRepository;
use App\Entity\الملاعب;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testالملاعب extends TestCase
{
    private $controller;
    private $repository;

    protected function setUp(): void
    {
        $this->repository = Mockery::mock(الملاعبRepository::class);
        $this->controller = new الملاعبController($this->repository);
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];

        $this->repository->shouldReceive('findAll')->andReturn($expectedResponse['data']);

        $request = Request::create('/الملاعب', 'GET');
        $response = $this->controller->getAll($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testGetOne()
    {
        $expectedResponse = ['data' => []];

        $this->repository->shouldReceive('findOne')->with(1)->andReturn($expectedResponse['data']);

        $request = Request::create('/الملاعب/1', 'GET');
        $response = $this->controller->getOne($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testCreate()
    {
        $expectedResponse = ['data' => []];

        $this->repository->shouldReceive('create')->andReturn($expectedResponse['data']);

        $data = ['name' => 'Test Stadium'];
        $request = Request::create('/الملاعب', 'POST', [], [], [], json_encode($data));
        $response = $this->controller->create($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testUpdate()
    {
        $expectedResponse = ['data' => []];

        $this->repository->shouldReceive('update')->with(1, ['name' => 'Test Stadium'])->andReturn($expectedResponse['data']);

        $data = ['name' => 'Test Stadium'];
        $request = Request::create('/الملاعب/1', 'PUT', [], [], [], json_encode($data));
        $response = $this->controller->update($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testDelete()
    {
        $expectedResponse = ['data' => []];

        $this->repository->shouldReceive('delete')->with(1)->andReturn($expectedResponse['data']);

        $request = Request::create('/الملاعب/1', 'DELETE');
        $response = $this->controller->delete($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }
}



// App\Controller\الملاعبController.php

namespace App\Controller;

use App\Repository\الملاعبRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class الملاعبController
{
    private $repository;

    public function __construct(الملاعبRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(Request $request)
    {
        $data = $this->repository->findAll();
        return new Response(json_encode(['data' => $data]));
    }

    public function getOne(Request $request)
    {
        $id = (int) $request->attributes->get('id');
        $data = $this->repository->findOne($id);
        return new Response(json_encode(['data' => $data]));
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $data = $this->repository->create($data);
        return new Response(json_encode(['data' => $data]), Response::HTTP_CREATED);
    }

    public function update(Request $request)
    {
        $id = (int) $request->attributes->get('id');
        $data = json_decode($request->getContent(), true);
        $data = $this->repository->update($id, $data);
        return new Response(json_encode(['data' => $data]));
    }

    public function delete(Request $request)
    {
        $id = (int) $request->attributes->get('id');
        $data = $this->repository->delete($id);
        return new Response(json_encode(['data' => $data]));
    }
}