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
     * Packlink PRO registration locale per admin language.
     *
     * @var array
     */
    private static $LANGUAGE_LOCALES = array(
        'es' => 'es-ES',
        'it' => 'it-IT',
        'fr' => 'fr-FR',
        'de' => 'de-DE',
        'en' => 'en-GB',
    );

    /**
     * Builds the Packlink PRO registration URL.
     *
     * @param string $countryCode ISO-2 code of the country selected in the modal (any code; unknown → WW).
     * @param string $product Onboarding product, e.g. 'prestashop'. Empty → 'pro'.
     * @param string|null $subproduct Optional; when empty, no referer param is added.
     * @param string|null $language Admin language, e.g. 'de' or 'de_DE'. It sets the page locale when Packlink PRO
     *  supports it; otherwise the locale of the country's tenant is used.
     *
     * @return string
     */
    public function getRegistrationUrl($countryCode, $product, $subproduct = null, $language = null)
    {
        $tenant = isset(self::$TENANT_LOCALES[$countryCode]) ? $countryCode : 'WW';
        $product = (string)$product === '' ? 'pro' : $product;

        $url = 'https://' . TenantDomainProvider::getDomain($tenant)
            . '/authentication/' . rawurlencode($this->getLocale($tenant, $language))
            . '/' . rawurlencode($product) . '/register';

        if ((string)$subproduct !== '') {
            $url .= '?referer=' . rawurlencode($subproduct);
        }

        return $url;
    }

    /**
     * Returns the locale of the admin language, or the tenant's locale when Packlink PRO has no page in that language.
     *
     * @param string $tenant
     * @param string|null $language
     *
     * @return string
     */
    private function getLocale($tenant, $language)
    {
        $language = strtolower(substr((string)$language, 0, 2));

        if (isset(self::$LANGUAGE_LOCALES[$language])) {
            return self::$LANGUAGE_LOCALES[$language];
        }

        return self::$TENANT_LOCALES[$tenant];
    }
}
