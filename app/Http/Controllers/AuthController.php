<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::findByLogin($validated['login']);

        if ($user && Hash::check($validated['password'], $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('forum.index'))
                ->with('success', 'Bem-vindo de volta à Cabana de Redmont!');
        }

        return back()->withErrors([
            'login' => 'Credenciais de patrulha inválidas. Verifique seu login/e-mail e palavra de passe.',
        ])->onlyInput('login');
    }

    public function showRegister(): Response
    {
        return Inertia::render('Auth/Register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'username' => ['required', 'string', 'min:3', 'max:40', 'regex:/^[a-zA-Z0-9._-]+$/'],
            'email' => ['required', 'email', 'max:120'],
            'fief' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $emailHash = User::blindIndex($validated['email']);
        $usernameHash = User::blindIndex($validated['username']);

        if (User::where('email_hash', $emailHash)->exists()) {
            return back()->withErrors(['email' => 'Este e-mail já está registrado nos arquivos da Ordem.'])->onlyInput('name', 'username', 'fief');
        }

        if (User::where('username_hash', $usernameHash)->exists()) {
            return back()->withErrors(['username' => 'Este login já está em uso por outro arqueiro.'])->onlyInput('name', 'email', 'fief');
        }

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'fief' => $validated['fief'],
            'rank' => 'bronze',
            'password' => $validated['password'],
        ]);

        Auth::login($user);

        return redirect()->route('forum.index')
            ->with('success', 'Alistamento concluído! Seus dados estão criptografados e você recebeu a Folha de Bronze.');
    }

    public function showForgotPassword(): Response
    {
        return Inertia::render('Auth/ForgotPassword');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $emailHash = User::blindIndex($validated['email']);
        $user = User::where('email_hash', $emailHash)->first();

        if ($user) {
            $plainToken = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email_hash' => $emailHash],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => now(),
                ]
            );

            $resetUrl = route('password.reset', [
                'token' => $plainToken,
                'email' => $user->email,
            ]);

            Mail::to($user->email)->send(new ResetPasswordMail($user, $resetUrl));
        }

        // Mensagem neutra para não vazar se o e-mail existe no banco
        return back()->with(
            'success',
            'Se o e-mail estiver cadastrado, enviamos o link de recuperação a partir de comercial@coutotech.com.br.'
        );
    }

    public function showResetPassword(Request $request, string $token): Response
    {
        return Inertia::render('Auth/ResetPassword', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $emailHash = User::blindIndex($validated['email']);
        $record = DB::table('password_reset_tokens')->where('email_hash', $emailHash)->first();

        if (!$record || !Hash::check($validated['token'], $record->token)) {
            return back()->withErrors(['email' => 'Link de recuperação inválido ou já utilizado.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email_hash', $emailHash)->delete();

            return back()->withErrors(['email' => 'Este link de recuperação expirou. Solicite um novo.']);
        }

        $user = User::where('email_hash', $emailHash)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Conta não encontrada.']);
        }

        $user->update(['password' => $validated['password']]);
        DB::table('password_reset_tokens')->where('email_hash', $emailHash)->delete();

        return redirect()->route('forum.index')
            ->with('success', 'Palavra de passe redefinida com sucesso! Já pode entrar na Cabana.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Você deixou a patrulha. Até breve nas florestas de Araluen.');
    }
}
