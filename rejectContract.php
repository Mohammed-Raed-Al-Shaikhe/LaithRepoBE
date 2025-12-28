<?php
include "./connect.php";
$contractId = filterRequest("contractId");
$contractStatus = "rejected";

$data = array(
    "contract_status" => $contractStatus,
);
updateData("contracts", $data, "contract_id = $contractId")
?>