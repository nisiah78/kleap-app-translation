<?php // phpcs:disable PSR1.Files.SideEffects.FoundWithSymbols

declare(strict_types=1);

namespace App\Security;

use App\Entity\Kleap\User;
use App\Exception\ForbiddenAccessException;
use App\Repository\Kleap\UserRepository;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserInterface as SymfonyUserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface as SymfonyUserProviderInterface;

final readonly class UserProvider implements SymfonyUserProviderInterface
{
    public function __construct(
        private UserRepository $userRepos,
    ) {
    }

    public function supportsClass($class)
    {
        return $class instanceof UserInterface;
    }

    public function loadUserByIdentifier(string $identifier): SymfonyUserInterface
    {

        $user = $this->userRepos->findByEmail($identifier);
        if ($user instanceof User && $user->getProvider() === 'internal') {
            if ($user->getIsBlacklisted()) {
                throw new ForbiddenAccessException('You are not allowed to use this service.');
            }

            return $user;
        }
        if ($user && ! $user->getProvider()) {
            $user->setProvider('internal');
            $this->userRepos->save($user);

            return $user;
        }

        throw new ForbiddenAccessException('Credentials not valid.');
    }

    public function refreshUser(SymfonyUserInterface $user)
    {
        if (! $user instanceof UserInterface) {
            throw new UnsupportedUserException();
        }

        return $user;
    }

    public function loadByUserModel(User $user): SymfonyUserInterface
    {
        return $user;
    }
}
