<?php

declare(strict_types=1);

namespace App\Controller;

use ApiPlatform\Validator\ValidatorInterface;
use App\Component\User\UserFactory;
use App\Component\User\UserManager;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class UserCreateAction extends AbstractController
{
    public function __construct(
        private readonly UserFactory $userFactory,
        private readonly UserManager $userManager,
        private readonly ValidatorInterface $validator,
        private readonly SerializerInterface $serializer
    )
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $data */
        $data = $this->serializer->deserialize(
            $request->getContent(),
            User::class,
            'json',
            ['groups' => ['user:write']]
        );

        $this->validator->validate($data);

        $user = $this->userFactory->create(
            $data->getEmail(),
            $data->getAge(),
            $data->getPhone(),
            $data->getGender(),
            $data->getPassword()
        );

        $this->userManager->save($user, true);

        $json = $this->serializer->serialize(
            $user,
            'json',
            ['groups' => ['user:read']]
        );

        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }
}
