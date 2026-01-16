<?php
declare(strict_types=1);

namespace App\Controller;

use App\Component\User\UserFactory;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\SerializerInterface;

#[AsController]
class UserCreateAction extends AbstractController
{
    public function __construct(
        private readonly UserFactory $userFactory,
        private readonly EntityManagerInterface $entityManager,
        private readonly SerializerInterface $serializer
    ) {}

    /**
     * @throws ExceptionInterface
     * @throws \Exception
     */
    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $data */
        $data = $this->serializer->deserialize(
            $request->getContent(),
            User::class,
            'json',
            ['groups' => ['user:write']]
        );

        $user = $this->userFactory->    create(
            $data->getEmail(),
            $data->getAge(),
            $data->getPhone(),
            $data->getGender(),
            $data->getPassword()
        );

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $json = $this->serializer->serialize($user, 'json', ['groups' => ['user:read']]);

        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }
}
