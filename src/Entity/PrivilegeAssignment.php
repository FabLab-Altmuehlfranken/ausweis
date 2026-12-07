<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PrivilegeAssignmentRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Schema\DefaultExpression\CurrentTimestamp;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrivilegeAssignmentRepository::class)]
#[ORM\UniqueConstraint(fields: ['user', 'privilege'])]
class PrivilegeAssignment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    #[ORM\Column(options: ['default' => new CurrentTimestamp()])]
    public private(set) DateTimeImmutable $timestamp;

    #[ORM\ManyToOne(inversedBy: 'privilegeAssignments')]
    #[ORM\JoinColumn(nullable: false)]
    public private(set) User $user;

    #[ORM\ManyToOne(inversedBy: 'privilegeAssignments')]
    #[ORM\JoinColumn(nullable: false)]
    public private(set) Privilege $privilege;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public private(set) User $assignedBy;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    public private(set) ?Instruction $instruction = null;

    public function __construct()
    {
        $this->timestamp = new DateTimeImmutable();
    }

    public function setUser(User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function setPrivilege(Privilege $privilege): static
    {
        $this->privilege = $privilege;

        return $this;
    }

    public function renewAssignment(): void
    {
        $this->timestamp = new DateTimeImmutable();
    }

    public function setAssignedBy(User $assignedBy): static
    {
        $this->assignedBy = $assignedBy;

        return $this;
    }

    public function setInstruction(?Instruction $instruction): static
    {
        $this->instruction = $instruction;

        return $this;
    }
}
