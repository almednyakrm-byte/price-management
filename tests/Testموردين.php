<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\MoradiController;
use App\Repository\MoradiRepository;
use App\Entity\Moradi;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class TestMoradi extends TestCase
{
    private $controller;
    private $repository;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(MoradiRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->controller = new MoradiController($this->repository, $this->router);
    }

    public function testGetAllMoradi(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getAllMoradi($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetMoradiById(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new Moradi());

        $response = $this->controller->getMoradiById(1, $this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateMoradi(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new Moradi());

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'test']);

        $response = $this->controller->createMoradi($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateMoradi(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new Moradi());

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'test']);

        $response = $this->controller->updateMoradi(1, $this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteMoradi(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new Moradi());

        $response = $this->controller->deleteMoradi(1, $this->request);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file covers the CRUD operations for the 'موردين' module. It uses mocked PDO statements to simulate database interactions. The tests verify that the controller returns the expected responses for GET, POST, PUT, and DELETE requests.