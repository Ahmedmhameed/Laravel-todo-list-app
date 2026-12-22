<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserSetting>
 */
class UserSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),

            'timezone' => fake()->timezone(),

            'language' => fake()->randomElement([
                'en',
                'ar',
            ]),

            'theme' => 'dark',

            'email_notifications' => true,

            'push_notifications' => true,
        ];
    }
}
