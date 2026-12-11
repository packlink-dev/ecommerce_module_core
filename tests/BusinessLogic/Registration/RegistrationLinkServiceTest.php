<?php

namespace Logeecom\Tests\BusinessLogic\Registration;

use Logeecom\Tests\BusinessLogic\Common\BaseTestWithServices;
use Packlink\BusinessLogic\Registration\RegistrationLinkService;

/**
 * Class RegistrationLinkServiceTest
 *
 * @package Logeecom\Tests\BusinessLogic\Registration
 */
class RegistrationLinkServiceTest extends BaseTestWithServices
{
    /**
     * @param string $countryCode
     * @param string $product
     * @param string|null $subproduct
     * @param string $expectedUrl
     *
     * @dataProvider registrationUrlProvider
     */
    public function testGetRegistrationUrl($countryCode, $product, $subproduct, $expectedUrl)
    {
        $service = RegistrationLinkService::getInstance();

        $this->assertEquals($expectedUrl, $service->getRegistrationUrl($countryCode, $product, $subproduct));
    }

    public function testGetRegistrationUrlWithoutSubproductArgument()
    {
        $service = RegistrationLinkService::getInstance();

        $this->assertEquals(
            'https://pro.packlink.es/authentication/es-ES/prestashop/register',
            $service->getRegistrationUrl('ES', 'prestashop')
        );
    }

    /**
     * @param string $countryCode
     * @param string|null $language
     * @param string $expectedUrl
     *
     * @dataProvider languageLocaleProvider
     */
    public function testGetRegistrationUrlUsesAdminLanguageLocale($countryCode, $language, $expectedUrl)
    {
        $service = RegistrationLinkService::getInstance();

        $this->assertEquals($expectedUrl, $service->getRegistrationUrl($countryCode, 'prestashop', null, $language));
    }

    /**
     * @return array
     */
    public static function languageLocaleProvider()
    {
        return array(
            'German admin registering in Spain' => array(
                'ES',
                'de',
                'https://pro.packlink.es/authentication/de-DE/prestashop/register',
            ),
            'French admin outside the four markets' => array(
                'NL',
                'fr',
                'https://pro.packlink.com/authentication/fr-FR/prestashop/register',
            ),
            'English admin registering in Italy' => array(
                'IT',
                'en',
                'https://pro.packlink.it/authentication/en-GB/prestashop/register',
            ),
            'region-qualified language' => array(
                'FR',
                'es_ES',
                'https://pro.packlink.fr/authentication/es-ES/prestashop/register',
            ),
            'uppercase language' => array(
                'DE',
                'IT',
                'https://pro.packlink.de/authentication/it-IT/prestashop/register',
            ),
            'unsupported language keeps the country locale' => array(
                'IT',
                'pt',
                'https://pro.packlink.it/authentication/it-IT/prestashop/register',
            ),
            'empty language keeps the country locale' => array(
                'DE',
                '',
                'https://pro.packlink.de/authentication/de-DE/prestashop/register',
            ),
            'no language keeps the worldwide locale' => array(
                'NL',
                null,
                'https://pro.packlink.com/authentication/en-GB/prestashop/register',
            ),
        );
    }

    /**
     * @return array
     */
    public static function registrationUrlProvider()
    {
        return array(
            'ES keeps its tenant' => array(
                'ES',
                'prestashop',
                null,
                'https://pro.packlink.es/authentication/es-ES/prestashop/register',
            ),
            'IT keeps its tenant' => array(
                'IT',
                'prestashop',
                null,
                'https://pro.packlink.it/authentication/it-IT/prestashop/register',
            ),
            'FR keeps its tenant' => array(
                'FR',
                'prestashop',
                null,
                'https://pro.packlink.fr/authentication/fr-FR/prestashop/register',
            ),
            'DE keeps its tenant' => array(
                'DE',
                'prestashop',
                null,
                'https://pro.packlink.de/authentication/de-DE/prestashop/register',
            ),
            'NL falls back to WW' => array(
                'NL',
                'prestashop',
                null,
                'https://pro.packlink.com/authentication/en-GB/prestashop/register',
            ),
            'WW uses the worldwide tenant' => array(
                'WW',
                'prestashop',
                null,
                'https://pro.packlink.com/authentication/en-GB/prestashop/register',
            ),
            'empty product falls back to pro' => array(
                'ES',
                '',
                null,
                'https://pro.packlink.es/authentication/es-ES/pro/register',
            ),
            'subproduct is sent as encoded referer' => array(
                'FR',
                'prestashop',
                'shop one&two',
                'https://pro.packlink.fr/authentication/fr-FR/prestashop/register?referer=shop%20one%26two',
            ),
            'empty subproduct adds no query string' => array(
                'DE',
                'prestashop',
                '',
                'https://pro.packlink.de/authentication/de-DE/prestashop/register',
            ),
            'product path segment is encoded' => array(
                'IT',
                'my/shop',
                null,
                'https://pro.packlink.it/authentication/it-IT/my%2Fshop/register',
            ),
        );
    }
}
