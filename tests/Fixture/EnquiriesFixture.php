<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EnquiriesFixture
 */
class EnquiriesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 'b0debff8-ff3f-4598-8ff3-e3242fad74a7',
                'email' => 'Lorem ipsum dolor sit amet',
                'body' => 'Lorem ipsum dolor sit amet',
                'full_name' => 'Lorem ipsum dolor sit amet',
                'created' => 1755598966,
                'modified' => 1755598966,
                'is_read' => 1,
                'user_id' => 'cd423480-c995-44c6-8943-bd32da61d9d1',
            ],
        ];
        parent::init();
    }
}
