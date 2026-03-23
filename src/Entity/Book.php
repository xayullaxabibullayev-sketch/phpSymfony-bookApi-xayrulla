<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\{Operation, Parameter};
use App\Controller\GetBooksByCategoryAction;
use App\Controller\GetBooksByHardExampleAction;
use App\Repository\BookRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: BookRepository::class)]
#[ApiResource(
    types: ['https://schema.org/Book'],
    operations: array(
        new GetCollection(
            uriTemplate: '/books/by-category',
            controller: GetBooksByCategoryAction::class,
            openapi: new Operation(
                summary: 'Kategoriyaga tegishli kitoblar',
                parameters: array(
                    new Parameter(
                        name: 'categoryId',
                        in: 'query',
                        description: 'Kategoriya ID si',
                        required: true,
                        schema: array('type' => 'integer')
                    )
                )
            ),
            name: 'getBooks'
        ),
        new GetCollection(
            uriTemplate: '/books/hard-example',
            controller: GetBooksByHardExampleAction::class,
            name: 'booksHardExample',
        ),
        new GetCollection(),
        new Post(),
        new Put(),
        new Get(),
        new Delete()
    ),
    normalizationContext: ['groups' => ['book:read']],
    denormalizationContext: ['groups' => ['book:write']]
)]
class   Book
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['book:read', 'book:write'])]
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[Groups(['book:read', 'book:write'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[Groups(['book:read', 'book:write'])]
    #[ORM\Column(type: Types::TEXT)]
    private ?string $text = null;

    #[Groups(['book:read', 'book:write'])]
    #[ORM\ManyToOne(inversedBy: 'books')]
    private ?Category $category = null;

    #[Groups(['book:read', 'book:write'])]
    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?MediaObject $image = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): static
    {
        $this->text = $text;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getImage(): ?MediaObject
    {
        return $this->image;
    }

    public function setImage(?MediaObject $image): static
    {
        $this->image = $image;

        return $this;
    }
}
