<?php

namespace App\Tests\UseCase\Veterinarian;

use App\Repository\VeterinarianRepository;
use App\UseCase\Veterinarian\CreateVeterinarianInput;
use App\UseCase\Veterinarian\ListVeterinariansUseCase;
use PHPUnit\Framework\TestCase;

class ListVeterinariansUseCaseTest extends TestCase
{
    public function testShouldReturnListOfVeterinarians(): void
    {
        // 1. Criamos um "dublê" (mock) do repositório
        $repositoryMock = $this->createMock(VeterinarianRepository::class);

        // 2. Simulamos que o método findAllOrderedByName retornará uma lista de veterinários
        $vet1 = new CreateVeterinarianInput('Felipe', '12345');
        $vet2 = new CreateVeterinarianInput('Ana', '67890');
        $expectedList = [$vet1, $vet2];

        // Definimos a expectativa: o repositório DEVE ser chamado uma vez
        $repositoryMock->expects($this->once())
            ->method('ListVeterinariansOrderByName')
            ->willReturn($expectedList);

        // 3. Injetamos o mock no UseCase
        $useCase = new ListVeterinariansUseCase($repositoryMock);

        // 4. Executamos
        $result = $useCase->execute();

        // 5. Verificamos se o resultado é igual ao esperado
        $this->assertEquals($expectedList, $result);
        $this->assertCount(2, $result);
    }

    public function testShouldReturnEmptyListWhenNoVeterinariansExist(): void
    {
        $repositoryMock = $this->createMock(VeterinarianRepository::class);

        // Simulamos o retorno de um array vazio
        $repositoryMock->method('ListVeterinariansOrderByName')
            ->willReturn([]);

        $useCase = new ListVeterinariansUseCase($repositoryMock);

        $result = $useCase->execute();

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }
}