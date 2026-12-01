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
                'password'    => Str::password(10),
                'email'       => $cleanName . random_int(101, 998),
            ];
        }

        return view('home', compact('profiles'));
    }
}
