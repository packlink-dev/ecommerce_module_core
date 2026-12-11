<?php

namespace Packlink\BusinessLogic\Registration;

use Logeecom\Infrastructure\Http\Exceptions\HttpBaseException;
use Logeecom\Infrastructure\ServiceRegister;
use Packlink\BusinessLogic\BaseService;
use Packlink\BusinessLogic\Http\Proxy;
use Packlink\BusinessLogic\Registration\Exceptions\UnableToRegisterAccountException;

/**
 * Class RegistrationService
 *
 * @package Packlink\BusinessLogic\Registration
 */
class RegistrationService extends BaseService implements \Packlink\BusinessLogic\Registration\Interfaces\RegistrationServiceInterface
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
     * Registers a new user on Packlink PRO.
     *
     * @param RegistrationRequest $request
     *
     * @return string
     *
     * @throws UnableToRegisterAccountException
     *
     * @deprecated since 4.6.0, registration happens on Packlink PRO (MFA); use RegistrationLinkController
     * @see \Packlink\BusinessLogic\Controllers\RegistrationLinkController
     */
    public function register(RegistrationRequest $request)
    {
        try {
            /** @var Proxy $proxy */
            $proxy = ServiceRegister::getService(\Packlink\BusinessLogic\Http\Interfaces\Proxy::CLASS_NAME);

            return $proxy->register($request->toArray());
        } catch (HttpBaseException $e) {
            throw new UnableToRegisterAccountException(
                'Registration failed. Error: ' . $e->getMessage(),
                $e->getCode()
            );
        }
    }
}
