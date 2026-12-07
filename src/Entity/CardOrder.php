<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CardOrderRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Schema\DefaultExpression\CurrentTimestamp;
use Doctrine\ORM\Mapping as ORM;
use LogicException;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CardOrderRepository::class)]
#[ORM\UniqueConstraint(fields: ['cardId'])]
class CardOrder
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    #[ORM\Column(options: ['default' => new CurrentTimestamp()])]
    public private(set) readonly DateTimeImmutable $createdAt;

    #[ORM\Column]
    public private(set) bool $isPrintOrdered = false;

    #[ORM\Column(nullable: true)]
    #[Assert\Regex('/^[0-9A-F]{2}(:[0-9A-F]{2}){3}((:[0-9A-F]{2}){3})?$/')]
    #[Assert\NotBlank(allowNull: true)]
    public private(set) ?string $cardId = null;

    public function __construct(
        #[ORM\OneToOne(inversedBy: 'cardOrder')]
        #[ORM\JoinColumn(name: '`user`', nullable: false)]
        public private(set) readonly User $user,
    ) {
        $this->createdAt = new DateTimeImmutable();
    }

    public function setCardId(?string $cardId): static
    {
        if (is_string($cardId)) {
            $cardId = strtoupper($cardId);
        }

        $this->cardId = $cardId;

        return $this;
    }

    public function setPrintOrdered(): void
    {
        if ($this->isPrintOrdered) {
            throw new LogicException('print was ordered already');
        }

        $this->isPrintOrdered = true;
    }

    public function isReadyForPickUp(): bool
    {
        return is_string($this->cardId);
    }
}
