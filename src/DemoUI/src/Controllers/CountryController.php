<?php

namespace Packlink\DemoUI\Controllers;

use Logeecom\Infrastructure\ServiceRegister;
use Packlink\BusinessLogic\Controllers\RegistrationLinkController;
use Packlink\BusinessLogic\Country\CountryService;

class CountryController extends BaseHttpController
{
    /**
     * @var bool
     */
    protected $requiresAuthentication = false;

    /**
     * Returns the registration countries, each with its Packlink PRO registration URL.
     */
    public function getRegistrationLinks()
    {
        $controller = new RegistrationLinkController();

        $this->output($controller->getRegistrationLinks());
    }

    /**
     * Returns list of Packlink supported countries.
     */
    public function getShippingCountries()
    {
        /** @var CountryService $countryService */
        $countryService = ServiceRegister::getService(CountryService::CLASS_NAME);
        $result = array();

        /**
         * @var string $code
         * @var \Packlink\BusinessLogic\Country\Models\Country $country
         */
        foreach ($countryService->getSupportedCountries() as $code => $country) {
            $result[] = array('value' => $code, 'label' => $country->name);
        }

        $this->output($result);
    }
}