<?php

namespace Packlink\BusinessLogic\Registration;

use Packlink\BusinessLogic\BaseService;
use Packlink\BusinessLogic\OAuth\Services\TenantDomainProvider;

/**
 * Class RegistrationLinkService
 *
 * @package Packlink\BusinessLogic\Registration
 */
class RegistrationLinkService extends BaseService
{
    /**
     * Fully qualified name of this class.
     */
    const CLASS_NAME = __CLASS__;
    /**
     * Singleton instance of this class.
     *
     * @var static
     */
    protected static $instance;
    /**
     * Packlink PRO registration locale per tenant.
     *
     * @var array
     */
    private static $TENANT_LOCALES = array(
        'ES' => 'es-ES',
        'IT' => 'it-IT',
        'FR' => 'fr-FR',
        'DE' => 'de-DE',
        'WW' => 'en-GB',
    );

    /**
     * Builds the Packlink PRO registration URL.
     *
     * @param string $countryCode ISO-2 code of the country selected in the modal (any code; unknown → WW).
     * @param string $product Onboarding product, e.g. 'prestashop'. Empty → 'pro'.
     * @param string|null $subproduct Optional; when empty, no referer param is added.
     *
     * @return string
     */
    public function getRegistrationUrl($countryCode, $product, $subproduct = null)
    {
        $tenant = isset(self::$TENANT_LOCALES[$countryCode]) ? $countryCode : 'WW';
        $product = (string)$product === '' ? 'pro' : $product;

        $url = 'https://' . TenantDomainProvider::getDomain($tenant)
            . '/authentication/' . rawurlencode(self::$TENANT_LOCALES[$tenant])
            . '/' . rawurlencode($product) . '/register';

        if ((string)$subproduct !== '') {
            $url .= '?referer=' . rawurlencode($subproduct);
        }

        return $url;
    }
}
