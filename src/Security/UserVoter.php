<?php

    namespace App\Security;

    use App\Entity\User;
    use LogicException;
    use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
    use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class UserVoter extends Voter
{
    public const ADD = 'add';
    public const VIEW = 'view';
    public const EDIT = 'edit';
    public const DELETE = 'delete';

    protected function supports(string $attribute, mixed $subject): bool
    {
        if (! in_array($attribute, [self::VIEW, self::ADD, self::DELETE, self::EDIT])) {
            return false;
        }

        if (! $subject instanceof User) {
            return false;
        }

        return true;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (! $user instanceof User) {
            return false;
        }

        // superadmin peut tout faire
        if ($user->hasRole('ROLE_SUPER_ADMIN')) {
            return true;
        }

        return match ($attribute) {
            self::VIEW => $this->canView($user, $user),
            self::ADD => $this->canAdd($user, $user),
            self::EDIT => $this->canEdit($user, $user),
            self::DELETE => $this->canDelete($user, $user),
            default => throw new LogicException('This code should not be reached!')
        };
    }

    private function canView(User $object, User $user): bool
    {
        if ($this->canEdit($object, $user)) {
            return true;
        }

        return false;
    }

    private function canEdit(User $object, User $user): bool
    {
        return ($user->hasRole('ROLE_SUPER_ADMIN') || $user->getId() === $object->getId());
    }

    private function canAdd(User $object, User $user): bool
    {
        if ($this->canEdit($object, $user)) {
            return true;
        }

        return false;
    }

    private function canDelete(User $object, User $user)
    {
        if ($this->canEdit($object, $user)) {
            return true;
        }

        return false;
    }
}
