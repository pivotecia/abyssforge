<?php
/**
 * Tests for abyssforge
 */

use PHPUnit\Framework\TestCase;
use Abyssforge\Abyssforge;

class AbyssforgeTest extends TestCase {
    private Abyssforge $instance;

    protected function setUp(): void {
        $this->instance = new Abyssforge(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Abyssforge::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
