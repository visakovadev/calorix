<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Password;

class PasswordResetLinkController extends Controller
{
   
    public function create(Request $request)
    {
        return view('auth.forgot-password', [
            'status' => $request->session()->get('status'),
        ]);
    }

   
    public function store(Request $request): Response|RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($request->expectsJson()) {
            return response()->json([
                'status' => __('A reset link will be sent if the account exists.'),
                'ok' => true,
            ]);
        }

        return back()->with('status', __('A reset link will be sent if the account exists.'));
    }
}
