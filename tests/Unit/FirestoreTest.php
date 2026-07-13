<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Facades\Firestore;

class FirestoreTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $ridersDocument = Firestore::collection('riders');
        $this->assertNotNull($ridersDocument);
    }
}
