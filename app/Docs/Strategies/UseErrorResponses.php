<?php

namespace App\Docs\Strategies;

use App\Helpers\Responder;
use Knuckles\Camel\Extraction\ExtractedEndpointData;
use Knuckles\Scribe\Extracting\ParamHelpers;
use Knuckles\Scribe\Extracting\Strategies\Strategy;

class UseErrorResponses extends Strategy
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
        return collect([
            401 => Responder::unauthenticated(),
            403 => Responder::unauthorized(),

            422 => Responder::invalidated(errors: [
                'field' => ['The field is required.'],
            ]),

            500 => Responder::internalServerError(),
            503 => Responder::retryAfter(),
        ])->map(function ($response, $status) {
            $response = (array) $response->getData();

            $description = $response['message'];

            return [
                'status' => $status,
                'description' => $description,
                'content' => $response,
            ];
        })->values()->all();
    }
}
