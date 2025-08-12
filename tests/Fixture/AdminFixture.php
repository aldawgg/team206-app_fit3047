<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AdminFixture
 */
class AdminFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'admin';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'admin_id' => '81668bd6-e7a7-4e82-9e04-2ed24f24d0f8',
                'email' => 'Lorem ipsum dolor sit amet',
                'admin_password' => 'Lorem ipsum dolor sit amet',
                'first_name' => 'Lorem ipsum dolor sit amet',
                'last_name' => 'Lorem ipsum dolor sit amet',
                'created' => 1754995936,
                'modified' => 1754995936,
            ],
        ];
        parent::init();
    }
}
