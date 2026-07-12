<?php

namespace App\Tests\Controller;

use App\Controller\ProductsController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testمنتجات extends TestCase
{
    private $controller;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->controller = new ProductsController($this->pdo);
    }

    public function testGetAllProducts()
    {
        $expectedResponse = ['products' => []];
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM products')
            ->willReturn($this->createMock(\PDOStatement::class));
        $response = $this->controller->getAllProducts();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateProduct()
    {
        $productData = ['name' => 'Product 1', 'price' => 10.99];
        $expectedResponse = ['message' => 'Product created successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO products (name, price) VALUES (:name, :price)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($productData);
        $response = $this->controller->createProduct($productData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateProduct()
    {
        $productId = 1;
        $productData = ['name' => 'Product 1', 'price' => 10.99];
        $expectedResponse = ['message' => 'Product updated successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE products SET name = :name, price = :price WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($productData);
        $response = $this->controller->updateProduct($productId, $productData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteProduct()
    {
        $productId = 1;
        $expectedResponse = ['message' => 'Product deleted successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM products WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $productId]);
        $response = $this->controller->deleteProduct($productId);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file covers the following scenarios:

- `testGetAllProducts`: Tests the `getAllProducts` method to ensure it returns an array of products when queried from the database.
- `testCreateProduct`: Tests the `createProduct` method to ensure it creates a new product in the database when provided with valid data.
- `testUpdateProduct`: Tests the `updateProduct` method to ensure it updates an existing product in the database when provided with valid data.
- `testDeleteProduct`: Tests the `deleteProduct` method to ensure it deletes a product from the database when provided with a valid product ID.