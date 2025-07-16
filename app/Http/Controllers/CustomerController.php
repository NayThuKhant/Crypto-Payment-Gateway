<?php

namespace App\Http\Controllers;

use App\Helpers\Responder;
use App\Http\Requests\StoreCustomerRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Header;

class CustomerController extends Controller
{
    #[Group('Customers')]
    #[Endpoint('Store Customer')]
    #[Header('X-App-ID')]
    #[Header('X-App-Secret')]
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $customer = Auth::app()->customers()->create([
            'name' => $request->name,
        ]);

        return Responder::ok(data: $customer);
    }
}
