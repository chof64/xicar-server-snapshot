<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('driver.{userId}', function () {
    return true;
});

// Broadcast::channel('driver', function () {
//     return true;
// });
