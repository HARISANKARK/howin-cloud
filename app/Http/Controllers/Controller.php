<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Services\CommonService;
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct(CommonService $common)
    {
        $this->middleware('auth');
        $this->commonService = $common;
    }

}
