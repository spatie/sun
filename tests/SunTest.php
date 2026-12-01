<?php

use Carbon\Carbon;
use Spatie\Sun\Sun;
use Spatie\TestTime\TestTime;

beforeEach(function () {
    date_default_timezone_set('Europe/Brussels');

    $now = Carbon::create(2020, 1, 1, 8, 0, 0, 'Europe/Brussels');

    TestTime::freeze($now);

    $coordinatesOfAntwerp = ['lat' => 51.260197, 'lng' => 4.402771];

    $this->sun = new Sun($coordinatesOfAntwerp['lat'], $coordinatesOfAntwerp['lng']);
});


it('can determine if the sun is up now', function () {
    TestTime::freeze($this->sun->sunrise());
    TestTime::subSecond();
    expect($this->sun->sunIsUp())->toBeFalse();

    TestTime::addSecond();
    expect($this->sun->sunIsUp())->toBeTrue();

    TestTime::freeze($this->sun->sunset());
    expect($this->sun->sunIsUp())->toBeTrue();

    TestTime::addSecond();
    expect($this->sun->sunIsUp())->toBeFalse();
});

it('uses the day of the given date in its own timezone', function () {
    $tokyo = new Sun(35.68, 139.69);

    // 06:00 in Tokyo is still the previous day in the default timezone (Europe/Brussels)
    $morning = Carbon::create(2026, 6, 21, 6, 0, 0, 'Asia/Tokyo');

    expect($tokyo->sunrise($morning)->setTimezone('Asia/Tokyo')->toDateString())->toBe('2026-06-21')
        ->and($tokyo->zenith($morning)->setTimezone('Asia/Tokyo')->toDateString())->toBe('2026-06-21')
        ->and($tokyo->sunset($morning)->setTimezone('Asia/Tokyo')->toDateString())->toBe('2026-06-21')
        ->and($tokyo->sunIsUp($morning))->toBeTrue();
});
