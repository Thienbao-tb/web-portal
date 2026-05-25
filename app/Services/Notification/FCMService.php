<?php

namespace App\Services\Notification;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class FCMService
{
    private $credentials;
    private $projectId = 'kimdocustomerapp';

    public function __construct()
    {
        $credentialsPath = storage_path('app/firebase/credentials.json');

        if (!file_exists($credentialsPath)) {
            throw new Exception('Firebase credentials file not found at: ' . $credentialsPath);
        }

        $this->credentials = json_decode(file_get_contents($credentialsPath), true);
    }

    /**
     * Gửi thông báo đến 1 thiết bị
     *
     * @param string $deviceToken FCM device token
     * @param string $title Tiêu đề thông báo
     * @param string $body Nội dung thông báo
     * @param array $data Custom data (optional)
     * @return array
     */
    public function sendToDevice($deviceToken, $title, $body, $data = [])
    {
        $accessToken = $this->getAccessToken();
        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        // Convert tất cả values trong data thành string
        $dataStringified = [];
        foreach ($data as $key => $value) {
            if (is_array($value) || is_object($value)) {
                $dataStringified[$key] = json_encode($value);
            } elseif (is_bool($value)) {
                $dataStringified[$key] = $value ? 'true' : 'false';
            } elseif (is_null($value)) {
                $dataStringified[$key] = '';
            } else {
                $dataStringified[$key] = (string) $value;
            }
        }

        $payload = [
            'message' => [
                'token' => $deviceToken,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => $dataStringified, // Dùng data đã convert
                'android' => [
                    'priority' => 'high',
                    'notification' => [
                        'sound' => 'default',
                    ],
                ],
                'apns' => [
                    'headers' => [
                        'apns-priority' => '10',
                    ],
                    'payload' => [
                        'aps' => [
                            'sound' => 'default',
                        ],
                    ],
                ],
            ]
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            if ($response->successful()) {
                Log::info('FCM notification sent successfully', [
                    'token' => substr($deviceToken, 0, 20) . '...',
                    'title' => $title,
                    'response' => $response->json()
                ]);

                return [
                    'success' => true,
                    'message_id' => $response->json()['name'] ?? null,
                    'response' => $response->json()
                ];
            }

            Log::error('FCM notification failed', [
                'token' => substr($deviceToken, 0, 20) . '...',
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            return [
                'success' => false,
                'error' => $response->json()['error'] ?? 'Unknown error',
                'response' => $response->json()
            ];
        } catch (Exception $e) {
            Log::error('FCM Exception: ' . $e->getMessage(), [
                'token' => substr($deviceToken, 0, 20) . '...',
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Gửi thông báo đến nhiều thiết bị
     *
     * @param array $deviceTokens Mảng FCM device tokens
     * @param string $title
     * @param string $body
     * @param array $data
     * @return array
     */
    public function sendToMultipleDevices($deviceTokens, $title, $body, $data = [])
    {
        $results = [
            'success_count' => 0,
            'failure_count' => 0,
            'results' => []
        ];

        foreach ($deviceTokens as $token) {
            $result = $this->sendToDevice($token, $title, $body, $data);

            if ($result['success']) {
                $results['success_count']++;
            } else {
                $results['failure_count']++;
            }

            $results['results'][] = [
                'token' => substr($token, 0, 20) . '...',
                'success' => $result['success'],
                'error' => $result['error'] ?? null
            ];
        }

        return $results;
    }

    /**
     * Gửi data-only message (không hiện notification popup)
     *
     * @param string $deviceToken
     * @param array $data
     * @return array
     */
    public function sendDataMessage($deviceToken, $data)
    {
        $accessToken = $this->getAccessToken();
        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        $payload = [
            'message' => [
                'token' => $deviceToken,
                'data' => $data,
                'android' => [
                    'priority' => 'high',
                ],
            ]
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            if ($response->successful()) {
                Log::info('FCM data message sent successfully');
                return [
                    'success' => true,
                    'response' => $response->json()
                ];
            }

            Log::error('FCM data message failed', $response->json());
            return [
                'success' => false,
                'response' => $response->json()
            ];
        } catch (Exception $e) {
            Log::error('FCM data message exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Lấy Access Token từ Google OAuth2
     * Token được cache 58 phút (expire sau 60 phút)
     *
     * @return string
     */
    private function getAccessToken()
    {
        return Cache::remember('firebase_access_token', 3480, function () {
            $now = time();

            // Tạo JWT Header
            $header = json_encode([
                'alg' => 'RS256',
                'typ' => 'JWT'
            ]);

            // Tạo JWT Claim Set
            $claimSet = json_encode([
                'iss' => $this->credentials['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => 'https://oauth2.googleapis.com/token',
                'iat' => $now,
                'exp' => $now + 3600,
            ]);

            // Encode Base64Url
            $base64UrlHeader = $this->base64UrlEncode($header);
            $base64UrlClaimSet = $this->base64UrlEncode($claimSet);

            // Tạo signature
            $signatureInput = $base64UrlHeader . '.' . $base64UrlClaimSet;

            $signature = '';
            $signResult = openssl_sign(
                $signatureInput,
                $signature,
                $this->credentials['private_key'],
                OPENSSL_ALGO_SHA256
            );

            if (!$signResult) {
                throw new Exception('Failed to sign JWT');
            }

            $base64UrlSignature = $this->base64UrlEncode($signature);

            // JWT hoàn chỉnh
            $jwt = $signatureInput . '.' . $base64UrlSignature;

            // Đổi JWT lấy Access Token
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]);

            if (!$response->successful()) {
                Log::error('Failed to get Firebase access token', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                throw new Exception('Failed to get access token: ' . $response->body());
            }

            $accessToken = $response->json()['access_token'];

            Log::info('Firebase access token refreshed successfully');

            return $accessToken;
        });
    }

    /**
     * Encode Base64Url (khác với Base64 thông thường)
     */
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Clear cached access token (dùng khi cần force refresh)
     */
    public function clearCache()
    {
        Cache::forget('firebase_access_token');
        Log::info('Firebase access token cache cleared');
    }
}
