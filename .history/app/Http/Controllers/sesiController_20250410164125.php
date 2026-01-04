public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate(); // Penting!
        return redirect()->intended('/admin');
    }

    return redirect()->back()
        ->withErrors(['email' => 'Username dan password salah'])
        ->withInput();
}
