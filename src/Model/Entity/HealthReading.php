<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * HealthReading Entity
 *
 * @property string $id
 * @property string $forced_vital_capacity
 * @property string $forced_expiratory_volume
 * @property int $oxygen_saturation_level
 * @property int $respiratory_rate
 * @property int $blood_pressure
 * @property int $blood_oxygen_saturation
 * @property int $heart_rate
 * @property bool|null $fatigue
 * @property bool|null $chest_tightness
 * @property bool|null $wheezing
 * @property bool|null $trouble_breathing
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property string $user_id
 *
 * @property \App\Model\Entity\User $user
 */
class HealthReading extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'forced_vital_capacity' => true,
        'forced_expiratory_volume' => true,
        'oxygen_saturation_level' => true,
        'respiratory_rate' => true,
        'blood_pressure' => true,
        'blood_oxygen_saturation' => true,
        'heart_rate' => true,
        'fatigue' => true,
        'chest_tightness' => true,
        'wheezing' => true,
        'trouble_breathing' => true,
        'messages' => true,
        'created' => true,
        'modified' => true,
        'user_id' => true,
        'user' => true,
    ];
}
