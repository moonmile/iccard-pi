"use client";

import { useState, useEffect } from "react";

interface UserAuthStatus {
  status: "authenticated" | "unauthenticated" | "user_not_found";
  user?: {
    id: number;
    name: string;
    email: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
  } | null;
  authentication?: {
    uid: string;
    "reader-id": string;
    timestamp: string;
    authenticated_at: string;
  } | null;
}

export default function Home() {
  const [userName, setUserName] = useState("");
  const [isPolling, setIsPolling] = useState(false);
  const [authStatus, setAuthStatus] = useState<UserAuthStatus | null>(null);
  const [error, setError] = useState("");

  useEffect(() => {
    let intervalId: NodeJS.Timeout;

    if (isPolling && userName.trim()) {
      // 1秒ごとにポーリング
      intervalId = setInterval(async () => {
        try {
          const apiBaseUrl = process.env.NEXT_PUBLIC_API_BASE_URL || 'http://localhost:8000';
          const response = await fetch(
            `${apiBaseUrl}/api/auth/status/user?name=${encodeURIComponent(userName.trim())}`,
            {
              method: "GET",
              headers: {
                "Accept": "application/json",
              },
            }
          );

          if (response.ok) {
            const data: UserAuthStatus = await response.json();
            setAuthStatus(data);
            setError("");

            // 認証済みになったらポーリング停止
            if (data.status === "authenticated") {
              setIsPolling(false);
            }
          } else {
            setError("API通信エラーが発生しました");
          }
        } catch (err) {
          setError("ネットワークエラーが発生しました");
          console.error("Polling error:", err);
        }
      }, 1000);
    }

    return () => {
      if (intervalId) {
        clearInterval(intervalId);
      }
    };
  }, [isPolling, userName]);

  const handleStartPolling = () => {
    if (!userName.trim()) {
      setError("ユーザー名を入力してください");
      return;
    }
    setError("");
    setAuthStatus(null);
    setIsPolling(true);
  };

  const handleStopPolling = () => {
    setIsPolling(false);
  };

  const handleReset = () => {
    setIsPolling(false);
    setAuthStatus(null);
    setError("");
    setUserName("");
  };

  return (
    <div className="font-sans min-h-screen bg-gray-50 flex items-center justify-center p-4">
      <div className="max-w-md w-full bg-white rounded-lg shadow-lg p-6">
        <div className="text-center mb-8">
          <h1 className="text-2xl font-bold text-gray-900 mb-2">
            IC-Card 認証システム
          </h1>
          <p className="text-gray-600">
            ユーザー名を入力してIC-Cardをリーダーにかざしてください
          </p>
        </div>

        <div className="space-y-4">
          {/* ユーザー名入力 */}
          <div>
            <label htmlFor="userName" className="block text-sm font-medium text-gray-700 mb-2">
              ユーザー名
            </label>
            <input
              id="userName"
              type="text"
              value={userName}
              onChange={(e) => setUserName(e.target.value)}
              disabled={isPolling}
              className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100"
              placeholder="ユーザー名を入力"
            />
          </div>

          {/* 操作ボタン */}
          <div className="flex gap-2">
            {!isPolling ? (
              <button
                onClick={handleStartPolling}
                className="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                認証開始
              </button>
            ) : (
              <button
                onClick={handleStopPolling}
                className="flex-1 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
              >
                認証停止
              </button>
            )}
            <button
              onClick={handleReset}
              className="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500"
            >
              リセット
            </button>
          </div>

          {/* ポーリング状態表示 */}
          {isPolling && (
            <div className="bg-blue-50 border border-blue-200 rounded-md p-4">
              <div className="flex items-center">
                <div className="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600 mr-2"></div>
                <span className="text-blue-800">IC-Cardの読み取りを待機中...</span>
              </div>
              <p className="text-sm text-blue-600 mt-1">
                {userName} さんの認証を確認しています
              </p>
            </div>
          )}

          {/* エラー表示 */}
          {error && (
            <div className="bg-red-50 border border-red-200 rounded-md p-4">
              <p className="text-red-800">{error}</p>
            </div>
          )}

          {/* 認証状態表示 */}
          {authStatus && (
            <div className="border rounded-md p-4">
              {authStatus.status === "authenticated" && (
                <div className="bg-green-50 border border-green-200 rounded-md p-4">
                  <h3 className="text-green-800 font-semibold mb-2">認証成功！</h3>
                  <div className="text-sm text-green-700">
                    <p><strong>ユーザー:</strong> {authStatus.user?.name}</p>
                    <p><strong>メール:</strong> {authStatus.user?.email}</p>
                    <p><strong>IC-Card UID:</strong> {authStatus.authentication?.uid}</p>
                    <p><strong>リーダーID:</strong> {authStatus.authentication?.["reader-id"]}</p>
                    <p><strong>認証時刻:</strong> {authStatus.authentication?.authenticated_at}</p>
                  </div>
                </div>
              )}

              {authStatus.status === "unauthenticated" && authStatus.user && (
                <div className="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                  <h3 className="text-yellow-800 font-semibold mb-2">認証待機中</h3>
                  <div className="text-sm text-yellow-700">
                    <p><strong>ユーザー:</strong> {authStatus.user.name}</p>
                    <p><strong>メール:</strong> {authStatus.user.email}</p>
                    <p className="mt-2">IC-Cardをリーダーにかざしてください</p>
                  </div>
                </div>
              )}

              {authStatus.status === "user_not_found" && (
                <div className="bg-red-50 border border-red-200 rounded-md p-4">
                  <h3 className="text-red-800 font-semibold mb-2">ユーザーが見つかりません</h3>
                  <p className="text-sm text-red-700">
                    入力されたユーザー名 &quot;{userName}&quot; は登録されていません
                  </p>
                </div>
              )}
            </div>
          )}
        </div>

        {/* システム情報 */}
        <div className="mt-8 pt-4 border-t border-gray-200 text-center">
          <p className="text-xs text-gray-500">
            IC-Card Authentication System v1.0.0
          </p>
        </div>
      </div>
    </div>
  );
}
