<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.BookingSearchTimeoutSeconds', 10);
        $this->migrator->add('general.LastSeenActiveWindowSeconds', 30);
        $this->migrator->add('general.BookingSearchRadii', [1000, 2000, 3000]);
        $this->migrator->add('general.BookingSearchMaxRetry', 10);
    }
};
