<?php

namespace App\Services;

use Google\Cloud\Firestore\FirestoreClient;

class FirestoreService
{
    private FirestoreClient $client;

    public function __construct()
    {
        $this->client = new FirestoreClient([
            'credentials' => config('firebase.projects.app.credentials'),
        ]);
    }

    public function database(): FirestoreClient
    {
        return $this->client;
    }

    public function collection(string $name)
    {
        return $this->client->collection($name);
    }
}