<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddNonceToUsers extends BaseMigration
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
        $table = $this->table('users');

        if (!$table->hasColumn('nonce')) {
            $table->addColumn('nonce', 'string', [
                'limit' => 128,
                'null' => true,
                'default' => null,
            ]);
        }

        if (!$table->hasColumn('nonce_expiry')) {
            $table->addColumn('nonce_expiry', 'datetime', [
                'null' => true,
                'default' => null,
            ]);
        }

        $table->update();
    }
}
