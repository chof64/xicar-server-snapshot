<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class Firestore extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \App\Services\FirestoreService::class;
    }
}