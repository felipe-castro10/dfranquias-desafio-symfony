<?php

namespace App\Tests\UseCase\Cow;

use App\Entity\Cow;
use App\Entity\Farm;
use App\Repository\CowRepository;
use App\Repository\FarmRepository;
use App\UseCase\Cow\CreateCowInput;
use App\UseCase\Cow\CreateCowUseCase;
use App\UseCase\Farm\CreateFarmInput;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Exception;

class CreateCowUseCaseTest extends TestCase
{
    private $entityManager;
    private $cowRepository;
    private $farmRepository;
    private $useCase;

    protected function setUp(): void
    {
        // 1. Arrange: Criamos os mocks das dependências
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->cowRepository = $this->createMock(CowRepository::class);
        $this->farmRepository = $this->createMock(FarmRepository::class);

        // 2. Injetamos os mocks no UseCase
        $this->useCase = new CreateCowUseCase(
            $this->entityManager,
            $this->cowRepository,
            $this->farmRepository
        );
    }

    public function testDeveCriarUmaVacaComSucesso(): void
    {
        // Arrange
        $input = new CreateCowInput("C001", 10.5, 5.0, 500.0, "2023-01-01", 1);

        
        $this->cowRepository->expects($this->once())
            ->method('findOneByCode')
            ->willReturn(null); // Simulamos que não existe vaca com esse código

        $this->farmRepository->expects($this->once())
            ->method('findOneById')
            ->willReturn(1,"Farm-teste", 12.5,200,"teste"); // Simulamos que a fazenda existe

        // Act
        $result = $this->useCase->execute($input);

        // Assert
        $this->assertInstanceOf(Cow::class, $result);
        $this->assertEquals("C001", $result->getCode());
    }

    public function testDeveLancarExcecaoSeCodigoJaExistir(): void
    {
        // Arrange
        $input = new CreateCowInput("C001", 10.5, 5.0, 500.0, "2023-01-01", 1);
        
        $this->cowRepository->method('findOneByCode')
            ->willReturn(new Cow()); // Simulamos que JÁ existe uma vaca com esse código

        // Assert
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("O código informado já está cadastrado.");

        // Act
        $this->useCase->execute($input);
    }
}