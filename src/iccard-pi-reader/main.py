from smartcard.System import readers
from smartcard.util import toHexString
from smartcard.Exceptions import NoCardException, CardConnectionException
import time
import requests
import json
from datetime import datetime, timezone
import os

import os
from dotenv import load_dotenv

# .envファイルから環境変数を読み込み
load_dotenv()

# 設定
API_BASE_URL = os.getenv('API_BASE_URL', 'http://localhost:8000')
READER_ID = os.getenv('READER_ID', 'PaSoRi-001')

def send_auth_request(uid):
    """
    IC-Card認証リクエストをWeb APIに送信
    
    Args:
        uid (str): IC-CardのUID（16進数文字列）
    
    Returns:
        dict: APIレスポンス
    """
    try:
        # 現在時刻をISO 8601形式で取得（マイクロ秒なし）
        timestamp = datetime.now(timezone.utc).strftime('%Y-%m-%dT%H:%M:%SZ')
        
        payload = {
            "uid": uid,
            "timestamp": timestamp,
            "reader-id": READER_ID
        }
        
        print(f"Sending authentication request to {API_BASE_URL}/api/auth/login")
        print(f"Payload: {json.dumps(payload, ensure_ascii=False)}")
        
        response = requests.post(
            f"{API_BASE_URL}/api/auth/login",
            json=payload,
            headers={
                "Accept": "application/json",
                "Content-Type": "application/json"
            },
            timeout=10
        )
        
        print(f"Response status: {response.status_code}")
        response_data = response.json()
        print(f"Response: {json.dumps(response_data, ensure_ascii=False)}")
        
        return response_data
        
    except requests.exceptions.RequestException as e:
        print(f"API request error: {e}")
        return {"status": "error", "message": f"Network error: {e}"}
    except json.JSONDecodeError as e:
        print(f"JSON decode error: {e}")
        return {"status": "error", "message": f"Invalid response format: {e}"}
    except Exception as e:
        print(f"Unexpected error in API request: {e}")
        return {"status": "error", "message": f"Unexpected error: {e}"}

# リーダーの確認
r = readers()
if not r:
    print("No reader found")
    exit()

print(f"Found {len(r)} reader(s):")
for i, reader in enumerate(r):
    print(f"  {i}: {reader}")

print(f"\nConfiguration:")
print(f"  API Base URL: {API_BASE_URL}")
print(f"  Reader ID: {READER_ID}")

print("\nWaiting for IC card to be placed on the reader...")
print("Press Ctrl+C to exit")

try:
    while True:
        try:
            connection = r[0].createConnection()
            connection.connect()
            print("Card detected! Reading UID...")
            
            # FeliCa UID取得（PaSoRi対応）
            uid_cmd = [0xFF, 0xCA, 0x00, 0x00, 0x00]
            response, sw1, sw2 = connection.transmit(uid_cmd)
            
            uid_hex = toHexString(response).replace(" ", "")  # スペースを除去
            print(f"Card UID: {uid_hex}")
            
            # Web APIに認証リクエストを送信
            api_response = send_auth_request(uid_hex)
            
            if api_response.get("status") == "success":
                print("✅ Authentication successful!")
            else:
                print(f"❌ Authentication failed: {api_response.get('message', 'Unknown error')}")
            
            print("Waiting for card to be removed...")
            
            # カードが取り外されるまで待機
            while True:
                try:
                    # カードとの通信を試行してカードがまだあるか確認
                    connection.transmit(uid_cmd)
                    time.sleep(0.5)
                except:
                    # 通信エラー = カードが取り外された
                    break
            
            connection.disconnect()
            print("Card removed. Waiting for next card...")
            
        except NoCardException:
            # カードが検出されない場合は少し待ってから再試行
            time.sleep(0.5)
        except CardConnectionException as e:
            print(f"Card connection error: {e}")
            time.sleep(1)
        except Exception as e:
            print(f"Unexpected error: {e}")
            time.sleep(1)

except KeyboardInterrupt:
    print("\nProgram terminated by user.")
    try:
        connection.disconnect()
    except:
        pass
