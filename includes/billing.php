<?php

function computeUnits($curr, $prev){
    if ($curr < $prev) return -1;
    return $curr - $prev;
}

function slabAmount($units, $type){

    if ($units == 0) return 25;

    $extra = ($type == "commercial") ? 1 :
             (($type == "industrial") ? 2 : 0);

    $rates = [
        1.5 + $extra,
        2.5 + $extra,
        3.5 + $extra,
        4.5 + $extra
    ];

    $amount = 0;
    $remaining = $units;

    $x = min(50, $remaining);
    $amount += $x * $rates[0];
    $remaining -= $x;

    if ($remaining > 0) {
        $x = min(50, $remaining);
        $amount += $x * $rates[1];
        $remaining -= $x;
    }

    if ($remaining > 0) {
        $x = min(50, $remaining);
        $amount += $x * $rates[2];
        $remaining -= $x;
    }

    if ($remaining > 0) {
        $amount += $remaining * $rates[3];
    }

    return $amount;
}

function fine($conn, $service){

    $r = $conn->query(
        "SELECT status FROM bills
         WHERE service_no='$service'
         ORDER BY id DESC LIMIT 1"
    );

    if ($r->num_rows && $r->fetch_assoc()['status'] === "unpaid") {
        return 150;
    }

    return 0;
}
