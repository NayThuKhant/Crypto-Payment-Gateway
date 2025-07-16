<?php

namespace App\Docs\Strategies;

use App\Docs\Attributes\PaginationQueryParams;
use Knuckles\Camel\Extraction\ExtractedEndpointData;
use Knuckles\Scribe\Extracting\ParamHelpers;
use Knuckles\Scribe\Extracting\Strategies\Strategy;

class UsePaginationQueryParams extends Strategy
{
    use ParamHelpers;

    /**
     * This strategy is used to add pagination parameters to the endpoint's query parameters
     *
     * @author naythukhant644@gmail.com
     */

    /**
     * @link https://scribe.knuckles.wtf/laravel/advanced/plugins
     *
     * @param  ExtractedEndpointData  $endpointData  The endpoint we are currently processing.
     *                                               Contains details about httpMethods, controller, method, route, url, etc, as well as already extracted data.
     * @param  array  $settings  Settings to be applied to this strategy
     *
     * See the documentation linked above for more details about writing custom strategies.
     */
    public function __invoke(ExtractedEndpointData $endpointData, array $settings = []): ?array
    {
        $method = $endpointData->method;

        if ($endpointData->method && count($method->getAttributes(PaginationQueryParams::class))) {
            return [
                'page' => [
                    'description' => 'Page number',
                    'required' => false,
                    'type' => 'number',
                    'example' => 1,
                ],
                'per_page' => [
                    'description' => 'Number of items per page',
                    'required' => false,
                    'type' => 'number',
                    'example' => 10,
                ],
            ];
        }

        return null;
    }
}
