<?php
include __DIR__ . "/db.php";
$d = json_decode(file_get_contents("php://input"), true) ?? [];
function fail($m) { http_response_code(422); die(json_encode(["message" => $m])); }
function run($c, $sql, $t, ...$v) { $s = $c->prepare($sql); $s->bind_param($t, ...$v); $s->execute(); return $s; }
if (isset($d['disputeId'])) {
    $status = ($d['approved']??'')==='true' ? 'approved' : 'rejected'; // records the decision only
    run($conn,"UPDATE disputes SET status=? WHERE id=? AND status='open'","si",$status,(int)$d['disputeId']);
} else {
    if (empty($d['transactionId']) || empty($d['reason'])) fail("Choose a transaction and give a reason.");
    run($conn,"INSERT INTO disputes(transaction_id,customer_id,reason,status) VALUES(?,?,?,'open')","iis",(int)$d['transactionId'],(int)$d['customerUserId'],$d['reason']);
}
echo json_encode(["message" => "Case saved"]);
