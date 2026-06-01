<?php

namespace App\Http\Controllers;

use App\Mail\ContactAutoReplyMail;
use App\Mail\ContactMessageMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactMessageController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ], [
            'first_name.required' => 'Lūdzu, ievadiet vārdu.',
            'first_name.max' => 'Vārds nedrīkst pārsniegt 100 rakstzīmes.',
            'last_name.required' => 'Lūdzu, ievadiet uzvārdu.',
            'last_name.max' => 'Uzvārds nedrīkst pārsniegt 100 rakstzīmes.',
            'email.required' => 'Lūdzu, ievadiet e-pasta adresi.',
            'email.email' => 'Lūdzu, ievadiet derīgu e-pasta adresi.',
            'email.max' => 'E-pasts nedrīkst pārsniegt 150 rakstzīmes.',
            'message.required' => 'Lūdzu, ievadiet ziņu.',
            'message.max' => 'Ziņa nedrīkst pārsniegt 3000 rakstzīmes.',
        ]);

        try {
            Mail::to('info@finsmart.lv')->send(new ContactMessageMail($validated));
            Mail::to($validated['email'])->send(new ContactAutoReplyMail($validated));

            return response()->json([
                'success' => true,
                'message' => 'Ziņa veiksmīgi nosūtīta.',
            ]);
        } catch (Throwable) {
            return response()->json([
                'success' => false,
                'message' => 'Neizdevās nosūtīt ziņu. Lūdzu, mēģiniet vēlreiz.',
            ], 500);
        }
    }
}
