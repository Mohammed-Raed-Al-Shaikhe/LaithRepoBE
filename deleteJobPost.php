<?php
include "./connect.php";

$postId = filterRequest("postId");
deleteData("jobs","job_id = $postId");
?>