<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    private const FALLBACK_ZIP_CODES = [
        'NY 10001', 'DC 20001', 'GA 30303', 'FL 33101', 'OH 44114', 'MN 55401',
        'IL 60601', 'TX 75201', 'TX 77002', 'AZ 85004', 'CA 90012', 'WA 98101',
    ];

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

        $zipCodes = $this->getRandomZipCodes($validated['count']);
        $profiles = [];

        for ($i = 0; $i < $validated['count']; $i++) {
            $firstName = fake()->firstName();
            $lastName  = fake()->firstName('male');
            $cleanName = Str::slug($firstName . $lastName, '');

            $profiles[] = [
                'first_name'  => $firstName,
                'last_name'   => $lastName,
                'postal_code' => $zipCodes[$i],
                'password'    => $this->generatePassword(),
                'email'       => $cleanName . random_int(101, 998),
            ];
        }

        return view('home', compact('profiles'));
    }

    private function getRandomZipCodes(int $count): array
    {
        $path = resource_path('data/us_zip_codes.txt');

        $pool = file_exists($path)
            ? file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)
            : self::FALLBACK_ZIP_CODES;

        if (count($pool) < $count) {
            $pool = self::FALLBACK_ZIP_CODES;
        }

        $selected = [];
        $maxIndex = count($pool) - 1;

        while (count($selected) < $count) {
            $zip = $pool[random_int(0, $maxIndex)];
            if (!in_array($zip, $selected, true)) {
                $selected[] = $zip;
            }
        }

        return $selected;
    }

    private function generatePassword(): string
    {
        $lowercase = range('a', 'z');
        $uppercase = range('A', 'Z');
        $numbers   = array_map('strval', range(0, 9));
        $specials  = ['#', '@', '$', '&'];

        // Pick two distinct letters for the first and last positions
        $allLetters = $this->secureShuffle(array_merge($lowercase, $uppercase));
        $firstChar  = $allLetters[0];
        $lastChar   = $allLetters[1];

        $required = [];

        // Guarantee at least one lowercase and one uppercase letter across the password
        if (empty(array_intersect([$firstChar, $lastChar], $lowercase))) {
            $required[] = $lowercase[random_int(0, count($lowercase) - 1)];
        }

        if (empty(array_intersect([$firstChar, $lastChar], $uppercase))) {
            $required[] = $uppercase[random_int(0, count($uppercase) - 1)];
        }

        // Guarantee at least one number
        $required[] = $numbers[random_int(0, count($numbers) - 1)];

        // Pick 1 or 2 distinct special characters from #, @, $, &
        $specialCount   = random_int(1, 2);
        $chosenSpecials = array_slice($this->secureShuffle($specials), 0, $specialCount);

        // Fill the remaining middle slots with distinct alphanumeric characters (1 + 10 + 1 = 12 total)
        $used          = array_merge([$firstChar, $lastChar], $required, $chosenSpecials);
        $remainingPool = array_values(array_diff(
            array_merge($lowercase, $uppercase, $numbers),
            $used
        ));

        $needed = 10 - count($required) - count($chosenSpecials);
        $middle = array_merge(
            $required,
            $chosenSpecials,
            array_slice($this->secureShuffle($remainingPool), 0, $needed)
        );

        return $firstChar . implode('', $this->secureShuffle($middle)) . $lastChar;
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