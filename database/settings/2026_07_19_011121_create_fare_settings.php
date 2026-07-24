<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('fare.twoWheelsBaseFare', 44.0);
        $this->migrator->add('fare.twoWheelsRateBelow8Km', 16.0);
        $this->migrator->add('fare.twoWheelsRateAbove8Km', 20.0);
        $this->migrator->add('fare.twoWheelsRatePerMinute', 0.0);

        $this->migrator->add('fare.fourWheelsBaseFare', 50.0);
        $this->migrator->add('fare.fourWheelsRateBelow8Km', 20.0);
        $this->migrator->add('fare.fourWheelsRateAbove8Km', 30.0);
        $this->migrator->add('fare.fourWheelsRatePerMinute', 2.0);

        $this->migrator->add('fare.surgeMultiplier', 1.0);
        $this->migrator->add('fare.extraFee', 0.0);
    }
};
