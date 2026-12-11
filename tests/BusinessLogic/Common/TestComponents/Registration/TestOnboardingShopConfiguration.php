<?php

namespace Logeecom\Tests\BusinessLogic\Common\TestComponents\Registration;

use Logeecom\Tests\BusinessLogic\Common\TestComponents\TestShopConfiguration;

/**
 * Test configuration of an integration that overrides the onboarding product and subproduct.
 *
 * @package Logeecom\Tests\BusinessLogic\Common\TestComponents\Registration
 */
class TestOnboardingShopConfiguration extends TestShopConfiguration
{
    /**
     * Singleton instance of this class.
     *
     * @var static
     */
    protected static $instance;
    /**
     * @var string
     */
    public $onboardingProduct = 'prestashop';
    /**
     * @var string|null
     */
    public $onboardingSubproduct = 'prestashop-module';

    /**
     * @inheritDoc
     */
    public function getOnboardingProduct()
    {
        return $this->onboardingProduct;
    }

    /**
     * @inheritDoc
     */
    public function getOnboardingSubproduct()
    {
        return $this->onboardingSubproduct;
    }
}
