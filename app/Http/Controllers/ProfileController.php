<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'count' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $request->flash();

        $profiles = [];

        for ($i = 0; $i < $validated['count']; $i++) {
            $firstName = fake()->firstName();
            $lastName  = fake()->firstName('male');
            $cleanName = Str::slug($firstName . $lastName, '');

            $profiles[] = [
                'first_name'  => $firstName,
                'last_name'   => $lastName,
                'postal_code' => fake()->numerify('#####'),
                'password'    => $this->generatePassword(),
                'email'       => $cleanName . random_int(101, 998),
            ];
        }

        return view('home', compact('profiles'));
    }

    private function generatePassword(): string
    {
        $lowercase = range('a', 'z');
        $uppercase = range('A', 'Z');
        $numbers   = array_map('strval', range(0, 9));
        $specials  = ['#', '@', '$', '&'];

        // Always start with a letter (uppercase or lowercase)
        $allLetters = array_merge($lowercase, $uppercase);
        $firstChar  = $allLetters[random_int(0, count($allLetters) - 1)];

        // Guarantee at least one lowercase, one uppercase, and one number
        $lowerChar = $lowercase[random_int(0, count($lowercase) - 1)];
        while ($lowerChar === $firstChar) {
            $lowerChar = $lowercase[random_int(0, count($lowercase) - 1)];
        }

        $upperChar = $uppercase[random_int(0, count($uppercase) - 1)];
        while ($upperChar === $firstChar) {
            $upperChar = $uppercase[random_int(0, count($uppercase) - 1)];
        }

        $numberChar = $numbers[random_int(0, count($numbers) - 1)];
        $required   = [$lowerChar, $upperChar, $numberChar];

        // Pick 1 or 2 distinct special characters from #, @, $, &
        $specialCount   = random_int(1, 2);
        $chosenSpecials = array_slice($this->secureShuffle($specials), 0, $specialCount);

        // Fill remaining slots with distinct alphanumeric characters to reach 15 total
        $used          = array_merge([$firstChar], $required, $chosenSpecials);
        $remainingPool = array_values(array_diff(
            array_merge($lowercase, $uppercase, $numbers),
            $used
        ));

        $needed = 14 - count($required) - count($chosenSpecials);
        $rest   = array_merge(
            $required,
            $chosenSpecials,
            array_slice($this->secureShuffle($remainingPool), 0, $needed)
        );

        return $firstChar . implode('', $this->secureShuffle($rest));
    }

    private function secureShuffle(array $items): array
    {
        for ($i = count($items) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]];
        }

        return $items;
    }
}