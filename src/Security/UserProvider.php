<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Override;
use RuntimeException;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\AttributesBasedUserProviderInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Webmozart\Assert\Assert;

/**
 * @implements AttributesBasedUserProviderInterface<User>
 */
final readonly class UserProvider implements AttributesBasedUserProviderInterface
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param array<mixed> $attributes
     */
    #[Override]
    public function loadUserByIdentifier(string $identifier, array $attributes = []): User
    {
        $displayName = $attributes['name'] ?? null;
        if (!is_string($displayName) || '' === $displayName) {
            throw new RuntimeException('got no display name from keycloak response');
        }

        $mail = $attributes['email'] ?? null;
        if (!is_string($mail) || '' === $mail) {
            throw new RuntimeException('got no mail from keycloak response');
        }

        $user = $this->userRepository->findOneBy(['username' => $identifier])
            ?? new User($identifier, $displayName, $mail);

        $user->setRoles($this->getRoles($attributes))
            ->setDisplayName($displayName)
            ->setMail($mail);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }

    #[Override]
    public function refreshUser(UserInterface $user): User
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException('Invalid user class "'.$user::class.'".');
        }

        return $this->userRepository->find($user->id)
            ?? throw new UserNotFoundException('User with ID "'.$user->id.'" not found.');
    }

    #[Override]
    public function supportsClass(string $class): bool
    {
        return User::class === $class || is_subclass_of($class, User::class);
    }

    /**
     * @param array<mixed> $attributes
     *
     * @return list<non-empty-string>
     */
    private function getRoles(array $attributes): array
    {
        /* @phpstan-ignore-next-line */
        $roles = $attributes['resource_access']['ausweis']['roles'] ?? [];

        Assert::isArray($roles);
        Assert::allStringNotEmpty($roles);

        return array_values($roles);
    }
}
