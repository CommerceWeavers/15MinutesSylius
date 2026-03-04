<?php

declare(strict_types=1);

namespace App\Brand\Entity;

use App\Brand\Form\Type\BrandType as BrandFormType;
use App\Brand\Model\BrandType;
use App\Entity\Product\Product;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Sylius\Resource\Metadata\ApplyStateMachineTransition;
use Sylius\Resource\Metadata\AsResource;
use Sylius\Resource\Metadata\Create;
use Sylius\Resource\Metadata\Delete;
use Sylius\Resource\Metadata\Index;
use Sylius\Resource\Metadata\Update;
use Sylius\Resource\Model\ResourceInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity]
#[ORM\Table(name: 'app_brand')]
#[AsResource(section: 'admin', formType: BrandFormType::class, templatesDir: '@SyliusAdmin/shared/crud')]
#[Index(routePrefix: 'admin', grid: 'app_admin_brand')]
#[Create(routePrefix: 'admin')]
#[Update(routePrefix: 'admin')]
#[Delete(routePrefix: 'admin')]
#[ApplyStateMachineTransition(
    routePrefix: 'admin',
    name: 'app_admin_brand_mark_premium',
    stateMachineTransition: 'mark_premium',
    stateMachineGraph: 'app_brand',
)]
#[ApplyStateMachineTransition(
    routePrefix: 'admin',
    name: 'app_admin_brand_mark_supreme',
    stateMachineTransition: 'mark_supreme',
    stateMachineGraph: 'app_brand',
)]
#[ApplyStateMachineTransition(
    routePrefix: 'admin',
    name: 'app_admin_brand_degrade',
    stateMachineTransition: 'degrade',
    stateMachineGraph: 'app_brand',
)]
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

    #[ORM\Column(type: 'string', enumType: BrandType::class, options: ['default' => BrandType::Regular])]
    private BrandType $type = BrandType::Regular;

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $email = null;

    #[ORM\OneToMany(targetEntity: Product::class, mappedBy: 'brand')]
    private Collection $products;

    public function __construct()
    {
        $this->products = new ArrayCollection();
    }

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

    public function getType(): string
    {
        return $this->type->name;
    }

    public function setType(string $type): void
    {
        $this->type = BrandType::from($type);
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getProducts(): Collection
    {
        return $this->products;
    }

    public function setProducts(Collection $products): void
    {
        $this->products = $products;
    }

    public function countProducts(): int
    {
        return $this->products->count();
    }

    public function countNegativeReviews(): int
    {
        $count = 0;
        /** @var Product $product */
        foreach ($this->getProducts() as $product) {
            $count += $product->countNegativeReviews();
        }

        return $count;
    }

    public function countPositiveReviews(): int
    {
        $count = 0;
        foreach ($this->getProducts() as $product) {
            $count += $product->countPositiveReviews();
        }

        return $count;
    }
}
