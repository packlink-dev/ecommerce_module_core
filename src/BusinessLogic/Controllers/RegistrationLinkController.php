<?php

namespace Packlink\BusinessLogic\Controllers;

use Logeecom\Infrastructure\ServiceRegister;
use Packlink\BusinessLogic\Configuration;
use Packlink\BusinessLogic\Country\CountryService;
use Packlink\BusinessLogic\Registration\RegistrationLinkService;

/**
 * Class RegistrationLinkController
 *
 * @package Packlink\BusinessLogic\Controllers
 */
class RegistrationLinkController
{
    /**
     * Country service.
     *
     * @var \Packlink\BusinessLogic\Country\CountryService
     */
    private $countryService;
    /**
     * Registration link service.
     *
     * @var \Packlink\BusinessLogic\Registration\RegistrationLinkService
     */
    private $registrationLinkService;
    /**
     * Configuration service.
     *
     * @var \Packlink\BusinessLogic\Configuration
     */
    private $configuration;

    /**
     * RegistrationLinkController constructor.
     */
    public function __construct()
    {
        $this->countryService = ServiceRegister::getService(CountryService::CLASS_NAME);
        $this->registrationLinkService = ServiceRegister::getService(RegistrationLinkService::CLASS_NAME);
        $this->configuration = ServiceRegister::getService(Configuration::CLASS_NAME);
    }

    /**
     * Returns the registration countries, each with its Packlink PRO registration URL in the admin's language.
     *
     * @return array Each item: array('code' => string, 'name' => string, ..., 'registrationUrl' => string).
     */
    public function getRegistrationLinks()
    {
        $product = $this->configuration->getOnboardingProduct();
        $subproduct = $this->configuration->getOnboardingSubproduct();
        $language = Configuration::getUICountryCode();
        $links = array();

        foreach ($this->countryService->getSupportedCountries(false) as $country) {
            $link = $country->toArray();
            $link['registrationUrl'] = $this->registrationLinkService->getRegistrationUrl(
                $country->code,
                $product,
                $subproduct,
                $language
            );
            $links[] = $link;
        }

        return $links;
    }
}
