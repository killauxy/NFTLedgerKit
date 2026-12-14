<?php
/**
 * Tests for NFTLedgerKit
 */

use PHPUnit\Framework\TestCase;
use Nftledgerkit\Nftledgerkit;

class NftledgerkitTest extends TestCase {
    private Nftledgerkit $instance;

    protected function setUp(): void {
        $this->instance = new Nftledgerkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Nftledgerkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
