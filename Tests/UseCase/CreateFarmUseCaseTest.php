<?php 


namespace App\Tests\UseCase;

use App\Entity\Farm;
use App\Repository\FarmRepository;
use App\UseCase\Farm\CreateFarmInput;
use App\UseCase\Farm\CreateFarmUseCase;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;


class CreateFarmUseCaseTest extends TestCase{
  public function testExecuteDeveCadastrarUmaFazenda(): void {
    // 1. Arrange
    // Criando um "dublê" (mock) do EntityManager


    $entityManagerMock = $this->createMock(EntityManagerInterface::class);
    $farmRepository = $this->createMock(FarmRepository::class);

    //Realizando a injeção do duplê no UseCase

    $useCase = new CreateFarmUseCase($entityManagerMock, $farmRepository);


    // 2. Act (Agir)
    // Chamando a função para realização de teste

    $input = new CreateFarmInput(
      "Fazenda Cornors",
      12.5,
      'Matheus Seixas'
    );

    $result = $useCase->execute($input);


    // 3. Assert(Verificação)


    $this->assertInstanceOf(Farm::class, $result);
    $this->assertEquals('Fazenda Cornors', $result->getName());
    $this->assertEquals(12.5, $result->getSize());
  }
}