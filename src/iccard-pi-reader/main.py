from smartcard.System import readers
from smartcard.util import toHexString
from smartcard.Exceptions import NoCardException, CardConnectionException
import time

# リーダーの確認
r = readers()
if not r:
    print("No reader found")
    exit()

print(f"Found {len(r)} reader(s):")
for i, reader in enumerate(r):
    print(f"  {i}: {reader}")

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
            
            print(f"Card UID: {toHexString(response)}")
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
