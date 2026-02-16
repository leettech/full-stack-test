<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('billet-code', function () {
    return auth()->check();
});
