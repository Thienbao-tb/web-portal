<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ValidateErpWebhookSignature
{
    /**
     * Handle webhook validation với 2 layers bảo mật:
     * 1. X-API-Key authentication
     * 2. HMAC-SHA256 signature verification
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ============================================
        // LAYER 1: X-API-Key Validation (DISABLED FOR TESTING)
        // TODO: Bật lại sau khi ERP thêm X-API-Key header
        // ============================================
        // $apiKey = $request->header('X-API-Key');
        // $validApiKey = config('services.erp.api_key');
        // 
        // if (!$apiKey) {
        //     Log::warning('[WEBHOOK] Missing X-API-Key header', [
        //         'ip' => $request->ip(),
        //         'url' => $request->fullUrl(),
        //         'user_agent' => $request->userAgent(),
        //     ]);
        //     
        //     return response()->json([
        //         'success' => false,
        //         'error' => 'unauthorized',
        //         'message' => 'Missing API key',
        //     ], 401);
        // }
        // 
        // if (!hash_equals($validApiKey, $apiKey)) {
        //     Log::warning('[WEBHOOK] Invalid X-API-Key', [
        //         'ip' => $request->ip(),
        //         'provided_key_prefix' => substr($apiKey, 0, 10) . '***',
        //     ]);
        //     
        //     return response()->json([
        //         'success' => false,
        //         'error' => 'unauthorized',
        //         'message' => 'Invalid API key',
        //     ], 401);
        // }
        
        // ============================================
        // LAYER 2: HMAC Signature Verification
        // ============================================
        $signature = $request->header('X-Signature');
        $secret = config('services.erp.webhook_secret');
        
        if (!$signature) {
            Log::warning('[WEBHOOK] Missing X-Signature header', [
                'ip' => $request->ip(),
                'event' => $request->header('X-Event'),
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'unauthorized',
                'message' => 'Missing signature',
            ], 401);
        }
        
        // Lấy raw body để tính signature (QUAN TRỌNG: phải dùng getContent())
        $rawBody = $request->getContent();
        
        if (empty($rawBody)) {
            Log::warning('[WEBHOOK] Empty request body', [
                'ip' => $request->ip(),
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'bad_request',
                'message' => 'Empty request body',
            ], 400);
        }
        
        // Tính expected signature với HMAC-SHA256
        $expectedSignature = hash_hmac('sha256', $rawBody, $secret);
        
        // So sánh timing-safe để chống timing attack
        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('[WEBHOOK] Invalid signature', [
                'ip' => $request->ip(),
                'event' => $request->header('X-Event'),
                'delivery_id' => $request->header('X-Delivery-Id'),
                'expected_prefix' => substr($expectedSignature, 0, 10) . '***',
                'received_prefix' => substr($signature, 0, 10) . '***',
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'invalid_signature',
                'message' => 'Webhook signature verification failed',
            ], 401);
        }
        
        // ============================================
        // VALIDATION SUCCESSFUL
        // ============================================
        Log::info('[WEBHOOK] Validation passed', [
            'ip' => $request->ip(),
            'event' => $request->header('X-Event'),
            'delivery_id' => $request->header('X-Delivery-Id'),
            'source' => $request->header('X-Sent-At'),
        ]);
        
        return $next($request);
    }
}
