<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Touch_id_model::class, function (Faker\Generator $faker) {
    $enabled = $faker->boolean(75);

    return [
        'enabled' => $enabled ? 'True' : 'False',
        'unlock' => $enabled && $faker->boolean(80) ? 'True' : 'False',
        'fingerprints' => $enabled ? (string) $faker->numberBetween(1, 5) : '0',
        'timeout' => '48',
        'match_timeout' => '15',
        'passcode_input_timeout' => '60',
    ];
});
