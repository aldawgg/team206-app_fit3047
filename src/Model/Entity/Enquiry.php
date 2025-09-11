<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Enquiry Entity
 *
 * @property string $id
 * @property string $email
 * @property string $body
 * @property string $full_name
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property bool $is_read
 * @property string $user_id
 *
 * @property \App\Model\Entity\User $user
 */
class Enquiry extends Entity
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
        'email' => true,
        'body' => true,
        'full_name' => true,
        'created' => true,
        'modified' => true,
        'is_read' => true,
        'user_id' => true,
        'user' => true,
    ];
}
