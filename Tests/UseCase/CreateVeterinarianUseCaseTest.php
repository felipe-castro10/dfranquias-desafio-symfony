<?php

namespace App\Tests\UseCase;

use App\Entity\Veterinarian;
use App\Repository\VeterinarianRepository;
use App\UseCase\Veterinarian\CreateVeterinarianInput;
use App\UseCase\Veterinarian\CreateVeterinarianUseCase;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;


class CreateVeterinarianUseCaseTest extends TestCase
{
    public function testExecuteDeveCriarUmVeterinario(): void
    {
        // 1. Arrange (Preparar)
        // Criamos um "dublê" (mock) do EntityManager
        $entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $veterinarianRepository = $this->createMock(VeterinarianRepository::class);
        
        // Injetamos esse dublê no nosso UseCase
        $useCase = new CreateVeterinarianUseCase($entityManagerMock, $veterinarianRepository);

        // 2. Act (Agir)
        // Chamamos a função que queremos testar

        $input = new CreateVeterinarianInput('Veterinarian teste', '12345-BA');
        $result = $useCase->execute($input);

        // 3. Assert (Verificar)
        // Verificamos se o que saiu está correto
        $this->assertInstanceOf(Veterinarian::class, $result);
        $this->assertEquals('Veterinarian teste', $result->getName());
        $this->assertEquals('12345-BA', $result->getCrmv());
    }
}