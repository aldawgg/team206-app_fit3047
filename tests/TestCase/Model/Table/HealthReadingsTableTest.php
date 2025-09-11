<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HealthReadingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HealthReadingsTable Test Case
 */
class HealthReadingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\HealthReadingsTable
     */
    protected $HealthReadings;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.HealthReadings',
        'app.Users',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('HealthReadings') ? [] : ['className' => HealthReadingsTable::class];
        $this->HealthReadings = $this->getTableLocator()->get('HealthReadings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->HealthReadings);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\HealthReadingsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\HealthReadingsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
