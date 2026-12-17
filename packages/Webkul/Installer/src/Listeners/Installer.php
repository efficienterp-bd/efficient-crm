<?php

namespace Webkul\Installer\Listeners;

use GuzzleHttp\Client;
use Webkul\User\Repositories\UserRepository;

class Installer
{
    /**
     * Api endpoint
     *
     * @var string
     */
    protected const API_ENDPOINT = 'https://updates.krayincrm.com/api/updates';

    /**
     * Create a new listener instance.
     *
     * @return void
     */
    public function __construct(protected UserRepository $userRepository) {}

    /**
     * After Krayin is successfully installed
     *
     * @return void
     */
    public function installed()
    {
        /**
         * Efficient CRM does not report installations to any outside server, so no
         * client data (domain, admin name or email) leaves the customer's install.
         */
    }
}
