<?php

declare(strict_types=1);

namespace App\Brand\Entity;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Resource\Metadata\AsResource;
use Sylius\Resource\Metadata\Create;
use Sylius\Resource\Metadata\Delete;
use Sylius\Resource\Metadata\Index;
use Sylius\Resource\Metadata\Update;
use Sylius\Resource\Model\ResourceInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity]
#[ORM\Table(name: 'app_brand')]
#[AsResource(section: 'admin', templatesDir: '@SyliusAdmin/shared/crud')]
#[Index(routePrefix: 'admin', grid: 'app_admin_brand')]
#[Create(routePrefix: 'admin')]
#[Update(routePrefix: 'admin')]
#[Delete(routePrefix: 'admin')]
#[UniqueEntity(fields: ['code'])]
class Brand implements ResourceInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $name = null;

    #[Orm\Column(type: 'string', unique: true, nullable: true)]
    private ?string $code = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): void
    {
        $this->code = $code;
    }
}
