<?php

namespace Tests\Unit;

use App\Models\DigitalStock;
use Tests\TestCase;

class DigitalStockTest extends TestCase
{
    /**
     * Test isCredentials() method returns true for credentials account type.
     */
    public function test_is_credentials_returns_true_for_credentials_type(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'credentials';
        
        $this->assertTrue($stock->isCredentials());
    }

    /**
     * Test isCredentials() method returns false for license account type.
     */
    public function test_is_credentials_returns_false_for_license_type(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'license';
        
        $this->assertFalse($stock->isCredentials());
    }

    /**
     * Test isLicense() method returns true for license account type.
     */
    public function test_is_license_returns_true_for_license_type(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'license';
        
        $this->assertTrue($stock->isLicense());
    }

    /**
     * Test isLicense() method returns false for credentials account type.
     */
    public function test_is_license_returns_false_for_credentials_type(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'credentials';
        
        $this->assertFalse($stock->isLicense());
    }

    /**
     * Test getDisplayIdentifier() returns email for credentials type.
     */
    public function test_get_display_identifier_returns_email_for_credentials(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'credentials';
        $stock->email = 'user@example.com';
        $stock->username = 'testuser';
        
        $this->assertEquals('user@example.com', $stock->getDisplayIdentifier());
    }

    /**
     * Test getDisplayIdentifier() returns username when email is null for credentials type.
     */
    public function test_get_display_identifier_returns_username_when_email_is_null(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'credentials';
        $stock->username = 'testuser';
        
        $this->assertEquals('testuser', $stock->getDisplayIdentifier());
    }

    /**
     * Test getDisplayIdentifier() returns license code for license type.
     */
    public function test_get_display_identifier_returns_license_code_for_license(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'license';
        $stock->license_code = 'ABC123XYZ';
        
        $this->assertEquals('ABC123XYZ', $stock->getDisplayIdentifier());
    }

    /**
     * Test getDisplayIdentifier() returns 'N/A' when no identifier is available for credentials.
     */
    public function test_get_display_identifier_returns_na_for_credentials_without_email_or_username(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'credentials';
        
        $this->assertEquals('N/A', $stock->getDisplayIdentifier());
    }

    /**
     * Test getDisplayIdentifier() returns 'N/A' when license code is null.
     */
    public function test_get_display_identifier_returns_na_when_license_code_is_null(): void
    {
        $stock = new DigitalStock();
        $stock->account_type = 'license';
        
        $this->assertEquals('N/A', $stock->getDisplayIdentifier());
    }
}
