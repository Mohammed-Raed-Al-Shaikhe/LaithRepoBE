<?php
include "./connect.php";
$contractId = filterRequest("contractId");
$changes = filterRequest("changes");
$contractStatus = "requested_changes";

$data = array(
    "contract_status" => $contractStatus,
    "changes" => $changes
);
updateData("contracts", $data, "contract_id = $contractId")
?> 