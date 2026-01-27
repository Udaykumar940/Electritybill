<?php

function showBillOutput(
    $consumer,
    $service,
    $units,
    $base,
    $fine,
    $total,
    $due,
    $date
){

    $pending = ($fine > 0) ? "YES" : "NO";

    echo "
    <div class='container'>
    <div class='card'>

    <h3>Electricity Bill</h3>

    <b>Name:</b> {$consumer['name']}<br>
    <b>Service Number:</b> $service<br>
    <b>Date:</b> $date<br><br>

    <b>Units:</b> $units<br>
    <b>Previous Bill Pending:</b> $pending<br><br>

    <b>Pay Before Due ($due):</b> ₹$base<br>
    <b>Pay After Due:</b> ₹$total<br>

    </div>
    </div>";
}
