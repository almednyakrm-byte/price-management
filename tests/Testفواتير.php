<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\FatouraController;
use App\Repository\FatouraRepository;
use App\Service\FatouraService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestFatoura extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(FatouraRepository::class);
        $this->service = $this->createMock(FatouraService::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new FatouraController($this->repository, $this->service, $this->router);
    }

    public function testGetFatouras()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Fatoura 1'],
                ['id' => 2, 'name' => 'Fatoura 2'],
            ]);

        $request = new Request();
        $response = $this->controller->getFatouras($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateFatoura()
    {
        $this->repository->expects($this->once())
            ->method('save')
            ->with(['name' => 'Fatoura 1']);

        $request = new Request([], [], ['name' => 'Fatoura 1']);
        $response = $this->controller->createFatoura($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateFatoura()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Fatoura 1']);

        $this->repository->expects($this->once())
            ->method('save')
            ->with(['id' => 1, 'name' => 'Fatoura 1']);

        $request = new Request([], [], ['id' => 1, 'name' => 'Fatoura 1']);
        $response = $this->controller->updateFatoura($request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteFatoura()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Fatoura 1']);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with(1);

        $request = new Request();
        $response = $this->controller->deleteFatoura($request, 1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This code assumes that the `FatouraController` class has methods `getFatouras`, `createFatoura`, `updateFatoura`, and `deleteFatoura` that handle the respective CRUD operations. The `FatouraRepository` and `FatouraService` classes are also assumed to have methods `findAll`, `save`, `find`, and `remove` that interact with the database.