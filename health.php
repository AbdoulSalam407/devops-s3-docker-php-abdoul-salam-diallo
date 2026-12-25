<?php
header("Content-Type: application/json");
echo json_encode(["status" => "ok", "time" => date(DATE_ATOM)]);
