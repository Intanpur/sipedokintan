<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    // Mengaktifkan $this->authorize() untuk policy (app/Policies)
    use AuthorizesRequests;
}