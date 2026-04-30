<?php

function checkTemperature($data) {
    if ($data["value"] > 100) {
        $data["status"] = "HIGH";
        $data["message"] = "Fever detected";
    } else {
        $data["status"] = "NORMAL";
        $data["message"] = "Temperature normal";
    }
    return $data;
}

function checkPulse($data) {
    if ($data["value"] > 100) {
        $data["status"] = "HIGH";
        $data["message"] = "Pulse rate high";
    } else {
        $data["status"] = "NORMAL";
        $data["message"] = "Pulse normal";
    }
    return $data;
}

function checkBloodPressure($data) {
    $bp = explode("/", $data["value"]);
    $systolic = $bp[0];

    if ($systolic > 130) {
        $data["status"] = "HIGH";
        $data["message"] = "BP high";
    } else {
        $data["status"] = "NORMAL";
        $data["message"] = "BP normal";
    }
    return $data;
}

?>