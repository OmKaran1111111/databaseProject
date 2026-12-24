<?php
include __DIR__ . "/db.php";
$d = json_decode(file_get_contents("php://input"), true) ?? [];
function fail($m) { http_response_code(422); die(json_encode(["message" => $m])); }
function run($c, $sql, $t, ...$v) { $s = $c->prepare($sql); $s->bind_param($t, ...$v); $s->execute(); return $s; }
$limit=(float)($d['spendingLimit']??0); $type=$d['cardType']??'';
if ($limit<=0 || !in_array($type,['burner','permanent'])) fail("Enter a valid card type and limit.");
run($conn,"INSERT INTO cards(user_id,card_label,card_type,masked_number,spending_limit,status) VALUES(?,?,?,?,?,'active')","isssd",(int)$d['userId'],$d['cardLabel'],$type,"**** **** **** ".random_int(1000,9999),$limit);
echo json_encode(["message" => "Card issued"]);
