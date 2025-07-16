<?php

namespace App\Http\Controllers;

use App\Actions\Wallets\GetCryptoAddressAction;
use App\Actions\Wallets\IndexDepositsAction;
use App\Docs\Attributes\PaginationQueryParams;
use App\Helpers\Responder;
use App\Models\Wallet;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Header;
use Knuckles\Scribe\Attributes\Subgroup;

class WalletController extends Controller
{
    #[Group('Wallets')]
    #[Endpoint('Get Wallets')]
    #[Header('X-App-ID')]
    #[Header('X-App-Secret')]
    public function index(): JsonResponse
    {
        $wallets = Auth::app()
            ->customers()
            ->with(['wallets.crypto', 'wallets.customer'])
            ->get()
            ->flatMap(function ($customer) {
                return $customer->wallets->map(function ($wallet) use ($customer) {
                    return [
                        'id' => $wallet->id,
                        'balance' => $wallet->balance,
                        'crypto_id' => $wallet->crypto_id,
                        'crypto_name' => $wallet->crypto->name,
                        'customer_id' => $customer->id,
                        'customer_name' => $customer->name,
                    ];
                });
            });

        return Responder::ok(data: $wallets->values()->all());
    }

    /**
     * @throws Exception
     */
    #[Group('Wallets')]
    #[Subgroup('Deposit')]
    #[Endpoint('Get crypto address to deposit crypto into a crypto wallet')]
    #[Header('X-App-ID')]
    #[Header('X-App-Secret')]
    public function getAddress(Request $request, Wallet $wallet, GetCryptoAddressAction $action): JsonResponse
    {
        // Get the first network associated with this wallet's crypto
        $network = $wallet->crypto->networks()->first();

        if (! $network) {
            return Responder::notFound('No network found for this crypto');
        }

        $data = $action->execute($network, $wallet);

        return Responder::ok(data: $data);
    }

    #[Group('Wallets')]
    #[Subgroup('Deposit')]
    #[Endpoint('Get deposit history for a wallet')]
    #[Header('X-App-ID')]
    #[Header('X-App-Secret')]
    #[PaginationQueryParams]
    public function deposits(Request $request, Wallet $wallet, IndexDepositsAction $action): JsonResponse
    {
        try {
            $customer = Auth::app()
                ->customers()
                ->with('wallets')
                ->first();

            if (! $customer) {
                return Responder::notFound();
            }

            if (! $customer->wallets->contains($wallet->id)) {
                return Responder::notFound('Wallet not found or does not belong to the customer');
            }

            $data = $action->execute(
                $wallet,
                $request->query('per_page', 15),
                $request->query('page', 1)
            );

            return Responder::ok(data: $data);
        } catch (Exception $e) {
            Log::error($e);

            return Responder::internalServerError(
                message: 'Failed to fetch deposits',
            );
        }
    }
}
