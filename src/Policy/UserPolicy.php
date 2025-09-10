<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\User;
use Authorization\IdentityInterface;

/**
 * User policy
 */
class UserPolicy
{
    /**
     * Check if $user can add User
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\User $resource
     * @return bool
     */
    public function canAdd(IdentityInterface $user, User $resource)
    {
    }

    /**
     * Check if $user can edit User
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\User $resource
     * @return bool
     */
    public function canEdit(IdentityInterface $user, User $resource)
    {
    }

    /**
     * Check if $user can delete User
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\User $resource
     * @return bool
     */
    public function canDelete(IdentityInterface $user, User $resource)
    {
    }

    /**
     * Check if $user can view User
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\User $resource
     * @return bool
     */
    public function canView(IdentityInterface $user, User $resource): bool
    {
        return $this->isAdmin($user);
    }

    public function canIndex(IdentityInterface $user, User $resource): bool
    {
        return $this->isAdmin($user);
    }

    public function canAdminDashboard(IdentityInterface $user, User $resource): bool
    {
        return $this->isAdmin($user);
    }

    public function canClinicianDashboard(IdentityInterface $user, User $resource): bool
    {
        return $this->isClinician($user);
    }
        public function canPatientDashboard(IdentityInterface $user, User $resource): bool
    {
        return $this->isPatient($user);
    }

    public function canDashboard(IdentityInterface $user, User $resource): bool
    {
        return true;
    }

    /**
     * Check if the identity is a clinician
     */
    private function isPatient(IdentityInterface $user): bool
    {
        return isset($user->role) && $user->role === 'user';
    }
    /**
     * Check if the identity is an admin
     */
    private function isAdmin(IdentityInterface $user): bool
    {
        return isset($user->role) && $user->role === 'admin';
    }

    /**
     * Check if the identity is a clinician
     */
    private function isClinician(IdentityInterface $user): bool
    {
        return isset($user->role) && $user->role === 'clinician';
    }

}
