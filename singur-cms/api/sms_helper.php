<?php

function reminderMessage($type, $name, $vehicle, $date){

    $labels = [
        "insurance" => "Insurance",
        "puc" => "PUC Certificate",
        "tax" => "Road Tax",
        "fitness" => "Fitness Certificate"
    ];

    return "Dear $name,
Your vehicle $vehicle {$labels[$type]} expires on $date.
Please renew in time.
– Singur Energy Station";
}
