<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HealthReadingsFixture
 */
class HealthReadingsFixture extends TestFixture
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
                'id' => '70672955-0103-49af-ab91-c0c3c9dcf2c7',
                'forced_vital_capacity' => 1.5,
                'forced_expiratory_volume' => 1.5,
                'oxygen_saturation_level' => 1,
                'respiratory_rate' => 1,
                'blood_pressure' => 1,
                'blood_oxygen_saturation' => 1,
                'heart_rate' => 1,
                'fatigue' => 1,
                'chest_tightness' => 1,
                'wheezing' => 1,
                'trouble_breathing' => 1,
                'created' => 1757424860,
                'modified' => 1757424860,
                'user_id' => '0edca1d0-eff8-4b6d-9b6c-50bcd9ae9704',
            ],
        ];
        parent::init();
    }
}
