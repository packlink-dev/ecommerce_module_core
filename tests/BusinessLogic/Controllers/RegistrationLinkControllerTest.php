<?php

namespace Logeecom\Tests\BusinessLogic\Controllers;

use Logeecom\Infrastructure\Configuration\Configuration;
use Logeecom\Tests\BusinessLogic\Common\BaseTestWithServices;
use Logeecom\Tests\BusinessLogic\Common\TestComponents\Registration\TestOnboardingShopConfiguration;
use Logeecom\Tests\Infrastructure\Common\TestServiceRegister;
use Packlink\BusinessLogic\Controllers\RegistrationLinkController;
use Packlink\BusinessLogic\Controllers\RegistrationRegionsController;
use Packlink\BusinessLogic\Registration\RegistrationLinkService;

/**
 * Class RegistrationLinkControllerTest
 *
 * @package Logeecom\Tests\BusinessLogic\Controllers
 */
class RegistrationLinkControllerTest extends BaseTestWithServices
{
    /**
     * @before
     * @inheritDoc
     */
    protected function before()
    {
        parent::before();

        Configuration::setUICountryCode('en');

        TestServiceRegister::registerService(
            RegistrationLinkService::CLASS_NAME,
            function () {
                return RegistrationLinkService::getInstance();
            }
        );
    }

    public function testRegistrationLinksFollowRegionsCountriesAndOrder()
    {
        $regionsController = new RegistrationRegionsController();
        $expectedCodes = array();
        foreach ($regionsController->getRegions() as $country) {
            $expectedCodes[] = $country->code;
        }

        $controller = new RegistrationLinkController();
        $links = $controller->getRegistrationLinks();

        $this->assertNotEmpty($expectedCodes);
        $codes = array();
        foreach ($links as $link) {
            $codes[] = $link['code'];
            $this->assertNotEmpty($link['registrationUrl']);
        }

        $this->assertEquals($expectedCodes, $codes);
    }

    public function testRegistrationLinkKeepsCountryFields()
    {
        $regionsController = new RegistrationRegionsController();
        $controller = new RegistrationLinkController();
        $links = $controller->getRegistrationLinks();

        foreach ($regionsController->getRegions() as $index => $country) {
            unset($links[$index]['registrationUrl']);
            $this->assertEquals($country->toArray(), $links[$index]);
        }
    }

    public function testDefaultConfigurationBuildsProUrlWithoutReferer()
    {
        $controller = new RegistrationLinkController();
        $links = $controller->getRegistrationLinks();

        $this->assertEquals(
            'https://pro.packlink.es/authentication/en-GB/pro/register',
            $this->findLink($links, 'ES')['registrationUrl']
        );
        foreach ($links as $link) {
            $this->assertFalse(strpos($link['registrationUrl'], '?referer'));
            $this->assertNotFalse(strpos($link['registrationUrl'], '/pro/register'));
        }
    }

    public function testOverriddenConfigurationBuildsProductUrlWithReferer()
    {
        $this->shopConfig = new TestOnboardingShopConfiguration();

        $controller = new RegistrationLinkController();
        $links = $controller->getRegistrationLinks();

        $this->assertEquals(
            'https://pro.packlink.es/authentication/en-GB/prestashop/register?referer=prestashop-module',
            $this->findLink($links, 'ES')['registrationUrl']
        );
    }

    public function testRegistrationLinkUsesAdminLanguageLocale()
    {
        Configuration::setUICountryCode('de');

        $controller = new RegistrationLinkController();
        $links = $controller->getRegistrationLinks();

        $this->assertEquals(
            'https://pro.packlink.es/authentication/de-DE/pro/register',
            $this->findLink($links, 'ES')['registrationUrl']
        );
    }

    public function testRegistrationLinkKeepsCountryLocaleForUnsupportedAdminLanguage()
    {
        Configuration::setUICountryCode('pt');

        $controller = new RegistrationLinkController();
        $links = $controller->getRegistrationLinks();

        $this->assertEquals(
            'https://pro.packlink.es/authentication/es-ES/pro/register',
            $this->findLink($links, 'ES')['registrationUrl']
        );
    }

    /**
     * @param array $links
     * @param string $code
     *
     * @return array
     */
    private function findLink(array $links, $code)
    {
        foreach ($links as $link) {
            if ($link['code'] === $code) {
                return $link;
            }
        }

        $this->fail("No registration link for country $code.");

        return array();
    }
}
