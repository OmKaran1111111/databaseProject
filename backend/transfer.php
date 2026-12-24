<?php
include __DIR__ . "/db.php";
$d = json_decode(file_get_contents("php://input"), true) ?? [];
function fail($m) { http_response_code(422); die(json_encode(["message" => $m])); }
function run($c, $sql, $t, ...$v) { $s = $c->prepare($sql); $s->bind_param($t, ...$v); $s->execute(); return $s; }
$from=(int)($d['senderWalletId']??0); $to=(int)($d['receiverWalletId']??0); $amt=round((float)($d['amount']??0),2);
if ($amt<=0 || $from===$to) fail("Choose two different wallets and an amount above zero.");
$conn->begin_transaction();
if (run($conn,"UPDATE customers SET balance=balance-? WHERE id=? AND balance>=?","did",$amt,$from,$amt)->affected_rows!==1
 || run($conn,"UPDATE customers SET balance=balance+? WHERE id=?","di",$amt,$to)->affected_rows!==1) { $conn->rollback(); fail("Insufficient balance or unknown wallet."); }
run($conn,"INSERT INTO transactions(reference_code,sender_id,receiver_id,amount,status,transaction_type,notes) VALUES(?,?,?,?,'completed','transfer',?)","siids","TX".bin2hex(random_bytes(4)),$from,$to,$amt,$d['note']??'');
$conn->commit();
echo json_encode(["message" => "Transfer successful"]);
