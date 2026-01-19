<?php

declare(strict_types=1);

namespace App\Component\User;

use Symfony\Component\Serializer\Attribute\Groups;

class FullNameDto
{
    public function __construct(
        #[Groups(['user:read', 'user:write'])]
        private string $qivenName,

        #[Groups(['user:read', 'user:write'])]
        private string $familyName,

        #[Groups(['user:read', 'user:write'])]
        private string $isMarried)
    {
    }

    public function getQivenName(): string
    {
        return $this->qivenName;
    }

    public function getFamilyName(): string
    {
        return $this->familyName;
    }

    public function getIsMarried(): string
    {
        return $this->isMarried;
    }
}
