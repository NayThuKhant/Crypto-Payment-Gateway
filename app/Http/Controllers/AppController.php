<?php

namespace App\Http\Controllers;

use App\Helpers\Responder;
use Illuminate\Support\Facades\Auth;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Header;

class AppController extends Controller
{
    #[Group('App')]
    #[Endpoint('Get App')]
    #[Header('X-App-ID')]
    #[Header('X-App-Secret')]
    public function __invoke()
    {
        return Responder::ok(data: Auth::app());
    }
}
