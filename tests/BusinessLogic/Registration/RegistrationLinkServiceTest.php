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
