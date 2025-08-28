<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserIccard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Exception;

class AuthController extends Controller
{
    /**
     * IC-Card認証ログイン
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        // バリデーション
        $validator = Validator::make($request->all(), [
            'uid' => 'required|string|regex:/^[0-9A-Fa-f]+$/',
            'timestamp' => 'required|date_format:Y-m-d\TH:i:s\Z',
            'reader-id' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid request parameters: ' . $validator->errors()->first()
            ], 400);
        }

        try {
            $uid = $request->input('uid');
            $timestamp = $request->input('timestamp');
            $readerId = $request->input('reader-id');

            // IC-CardのUIDでユーザーを検索
            $userIccard = UserIccard::where('iccard_uid', $uid)->first();

            if (!$userIccard) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Card not registered or unauthorized access'
                ]);
            }

            // ユーザー情報を取得
            $user = $userIccard->user;

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found'
                ]);
            }

            // 認証情報をキャッシュに保存（1分間有効）
            $sessionKey = 'auth_session_' . md5($uid . $timestamp);
            $authData = [
                'status' => 'authenticated',
                'uid' => $uid,
                'reader-id' => $readerId,
                'timestamp' => $timestamp,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'email_verified_at' => $user->email_verified_at ? $user->email_verified_at->toISOString() : null,
                    'created_at' => $user->created_at->toISOString(),
                    'updated_at' => $user->updated_at->toISOString(),
                ]
            ];

            Cache::put($sessionKey, $authData, 60); // 1分間有効
            Cache::put('latest_auth', $authData, 60); // 最新の認証情報

            return response()->json([
                'status' => 'success',
                'message' => 'Authentication successful'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    /**
     * 認証状態確認
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function status(Request $request): JsonResponse
    {
        try {
            $sessionId = $request->query('session_id');

            // セッションIDが指定されている場合は特定のセッションを確認
            if ($sessionId) {
                $authData = Cache::get('auth_session_' . $sessionId);
            } else {
                // 最新の認証情報を取得
                $authData = Cache::get('latest_auth');
            }

            if ($authData) {
                return response()->json($authData);
            }

            // 認証されていない場合
            return response()->json([
                'status' => 'unauthenticated',
                'uid' => null,
                'reader-id' => null,
                'timestamp' => null,
                'user' => null
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => 'InternalServerError',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    /**
     * ユーザー固有の認証状態確認
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getUserStatus(Request $request): JsonResponse
    {
        // バリデーション
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid request parameters: ' . $validator->errors()->first()
            ], 400);
        }

        try {
            $name = $request->query('name');
            $email = $request->query('email');

            // ユーザーを検索（name は必須、email は任意の追加フィルタ）
            $userQuery = User::where('name', $name);
            if ($email) {
                $userQuery->where('email', $email);
            }
            $user = $userQuery->first();

            if (!$user) {
                return response()->json([
                    'status' => 'user_not_found',
                    'user' => null,
                    'authentication' => null
                ]);
            }

            // 最新の認証情報を確認
            $authData = Cache::get('latest_auth');

            // 認証データが存在し、かつ該当ユーザーの認証である場合
            if ($authData &&
                isset($authData['user']) &&
                $authData['user']['id'] === $user->id) {

                return response()->json([
                    'status' => 'authenticated',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'email_verified_at' => $user->email_verified_at ? $user->email_verified_at->toISOString() : null,
                        'created_at' => $user->created_at->toISOString(),
                        'updated_at' => $user->updated_at->toISOString(),
                    ],
                    'authentication' => [
                        'uid' => $authData['uid'],
                        'reader-id' => $authData['reader-id'],
                        'timestamp' => $authData['timestamp'],
                        'authenticated_at' => $authData['timestamp']
                    ]
                ]);
            }

            // ユーザーは存在するが認証されていない
            return response()->json([
                'status' => 'unauthenticated',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'email_verified_at' => $user->email_verified_at ? $user->email_verified_at->toISOString() : null,
                    'created_at' => $user->created_at->toISOString(),
                    'updated_at' => $user->updated_at->toISOString(),
                ],
                'authentication' => null
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }
}
