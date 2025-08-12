<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EnquiryFixture
 */
class EnquiryFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'enquiry';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => '841165d1-7dd5-4379-80cd-231d8cd5d714',
                'email' => 'Lorem ipsum dolor sit amet',
                'body' => 'Lorem ipsum dolor sit amet',
                'full_name' => 'Lorem ipsum dolor sit amet',
                'created' => 1754995952,
                'modified' => 1754995952,
                'is_read' => 1,
                'user_id' => '23841b5b-2392-434f-a66a-bb0654f9ae0c',
            ],
        ];
        parent::init();
    }
}
