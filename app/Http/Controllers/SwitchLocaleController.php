<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Persists the chosen UI language on the user (and session for guests).
 */
final class SwitchLocaleController
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, (array) config('rfm.locales')), 404);

        $request->session()->put('locale', $locale);

        $user = $request->user();
        if ($user instanceof User && $user->locale !== $locale) {
            $user->forceFill(['locale' => $locale])->save();
        }

        return redirect()->back();
    }
}
