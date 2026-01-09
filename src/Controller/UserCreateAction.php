<?php

declare(strict_types=1);
 
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class UserCreateAction extends AbstractController
{
    public function __invoke(): void
    {
        // TODO: Implement __invoke() method.
        print "Hello World!";
        exit;
    }
}