<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddRecipientIdToEnquiries extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('enquiries');
        $table
            ->addColumn('recipient_id', 'char', [
                'limit' => 36,
                'null' => true,
                'default' => null,
                'after' => 'user_id',
            ])
            ->addForeignKey('recipient_id', 'users', 'id', [
                'delete' => 'SET_NULL',
                'update' => 'CASCADE',
                'constraint' => 'enquiries_recipient_user_fk',
            ])
            ->update();
    }
}
