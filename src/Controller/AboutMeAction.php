<?php

declare(strict_types=1);

namespace App\Controller;

use ApiPlatform\Metadata\AsController;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Core\User\UserInterface;

#[AsController]
class AboutMeAction extends AbstractController
{
    public function __invoke(): UserInterface
    {
        return $this->getUser();
    }
}
