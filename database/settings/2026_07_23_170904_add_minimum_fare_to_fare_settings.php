<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('fare.twoWheelsMinimumFare', 44.0);
        $this->migrator->add('fare.fourWheelsMinimumFare', 70.0);
        $this->migrator->update('fare.twoWheelsBaseFare', fn () => 20.0);
    }
};
