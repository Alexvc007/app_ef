<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DispositivosiotTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DispositivosiotTable Test Case
 */
class DispositivosiotTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DispositivosiotTable
     */
    protected $Dispositivosiot;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Dispositivosiot',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Dispositivosiot') ? [] : ['className' => DispositivosiotTable::class];
        $this->Dispositivosiot = $this->getTableLocator()->get('Dispositivosiot', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Dispositivosiot);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DispositivosiotTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\DispositivosiotTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
