<?php

    namespace App\Security;

    use App\Entity\Translation\KleapAppTranslation;
    use App\Entity\User;
    use LogicException;
    use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
    use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class TranslationVoter extends Voter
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

        if (! $subject instanceof KleapAppTranslation) {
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
        if ($user->hasRole('ROLE_SUPER_ADMIN') || $user->hasRole('ROLE_MANAGER')) {
            return true;
        }

        /** @var KleapAppTranslation $record */
        $record = $subject;

        return match ($attribute) {
            self::VIEW => $this->canView($subject, $user),
            self::ADD => $this->canAdd($subject, $user),
            self::EDIT => $this->canEdit($subject, $user),
            self::DELETE => $this->canDelete($subject, $user),
            default => throw new LogicException('This code should not be reached!')
        };
    }

    private function canView(KleapAppTranslation $object, User $user): bool
    {
        if ($this->canEdit($object, $user)) {
            return true;
        }

        return false;
    }

    private function canEdit(KleapAppTranslation $object, User $user): bool
    {
        return ($user->hasRole('ROLE_SUPER_ADMIN') || $user->hasRole('ROLE_MANAGER'));
    }

    private function canAdd(KleapAppTranslation $object, User $user): bool
    {
        if ($this->canEdit($object, $user)) {
            return true;
        }

        return false;
    }

    private function canDelete(KleapAppTranslation $object, User $user)
    {
        if ($this->canEdit($object, $user)) {
            return true;
        }

        return false;
    }
}
