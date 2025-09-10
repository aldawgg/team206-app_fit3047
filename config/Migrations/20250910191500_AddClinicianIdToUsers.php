<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddClinicianIdToUsers extends AbstractMigration
{
    public function change(): void
    {
        // Add nullable clinician_id (UUID) after role
        $this->table('users')
            ->addColumn('clinician_id', 'uuid', [
                'null' => true,
                'default' => null,
                'after' => 'role',
            ])
            ->addIndex(['clinician_id'])
            ->update();

        // Self-referencing FK to users(id)
        $this->table('users')
            ->addForeignKey(
                'clinician_id',
                'users',
                'id',
                [
                    'delete'     => 'SET_NULL',
                    'update'     => 'CASCADE',
                    'constraint' => 'fk_users_clinician',
                ]
            )
            ->update();
    }
}

