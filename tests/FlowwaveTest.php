<?php
/**
 * Tests for FlowWave
 */

use PHPUnit\Framework\TestCase;
use Flowwave\Flowwave;

class FlowwaveTest extends TestCase {
    private Flowwave $instance;

    protected function setUp(): void {
        $this->instance = new Flowwave(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Flowwave::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
