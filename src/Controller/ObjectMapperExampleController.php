<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use App\Dto\SourceDto;
use App\Dto\TargetDto;
use App\Dto\SourceChildDto;

class ObjectMapperExampleController extends AbstractController
{
    #[\Symfony\Component\Routing\Attribute\Route('/', name: 'object_mapper_example')]
    public function index(ObjectMapperInterface $objectMapper, #[Autowire(service: 'service_container')] ContainerInterface $container): Response
    {
        $source = new SourceDto();
        $source->firstName = 'Jean';
        $source->lastName = 'Dupont';
        $source->age = 42;
        $child1 = new SourceChildDto();
        $child1->name = 'Alice';
        $child1->age = 10;
        $child2 = new SourceChildDto();
        $child2->name = 'Bob';
        $child2->age = 8;
        $source->children = [$child1, $child2];
        /** @var TargetDto $target */
        $target = $objectMapper->map($source, TargetDto::class);

        // devrait afficher "TargetChildDto"
        dd($target->children);

        return new Response();
    }
}
