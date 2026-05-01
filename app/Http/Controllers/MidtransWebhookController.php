<?php
namespace App\Http\Controllers;
use App\Services\MidtransWebhookService;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransWebhookService $service)
    {
        $result = $service->handle($request);
        return response()->json($result, $result['status'] === 'ok' ? 200 : 403);
    }
}
