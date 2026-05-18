<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ── POST /api/register ────────────────────────────────
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4',
        ]);
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);
        /** @var \App\Models\User|\Laravel\Sanctum\HasApiTokens $user */
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'message' => 'Compte créé avec succès',
            'token' => $token,
            'user' => $user,
        ], 201);
    }
    // ── POST /api/login ───────────────────────────────────
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect.',
            ], 401);
        }
        $user = Auth::user();
        /** @var \App\Models\User|\Laravel\Sanctum\HasApiTokens $user */
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }
    // ── POST /api/logout ──────────────────────────────────
    public function logout(Request $request): JsonResponse
    {
        // Révoque le token courant
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnexion réussie']);
    }
}