<?php

/**
 * amadeus-enterprise
 *
 * Copyright 2015 Amadeus Benelux NV
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * @package Amadeus
 * @license https://opensource.org/licenses/Apache-2.0 Apache 2.0
 */

namespace Amadeus\Client\RequestOptions\Ticket;

use Amadeus\Client\LoadParamsFromArray;
use Amadeus\Client\RequestOptions\Fare\PricePnr\AwardPricing;

/**
 * FrequentFlyer
 *
 * @package Amadeus\Client\RequestOptions\Ticket
 * @author Dieter Devlieghere <dermikagh@gmail.com>
 * @author Wycliffe Odhiambo <santosdave86@gmail.com>
 */
class FrequentFlyer extends LoadParamsFromArray
{

    /**
     * Airline code (2 characters)
     * 
     * @var string
     */
    public $airlineCode;

    /**
     * Frequent flyer card number (up to 25 characters)
     * 
     * @var string
     */
    public $cardNumber;

    /**
     * Card owner last name
     * 
     * @var string
     */
    public $lastName;

    /**
     * Card owner first name
     * 
     * @var string
     */
    public $firstName;

    /**
     * Card owner title
     * 
     * @var string
     */
    public $title;

    /**
     * Request identifier for mapping
     * 
     * @var string
     */
    public $requestId;

    /**
     * Mileage accrual requests
     * 
     * @var MileageRequest[]
     */
    public $mileageRequests = [];

    /**
     * Redemption requests (award bookings)
     * 
     * @var RedemptionRequest[]
     */
    public $redemptionRequests = [];

    /**
     * Upgrade requests
     * 
     * @var UpgradeRequest[]
     */
    public $upgradeRequests = [];
}
