<form method="POST" action="{{ url('/login') }}">
    @csrf
    
    @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div style="color: red; margin-bottom: 10px;">
            {{ session('error') }}
        </div>
    @endif

    <input type="email" id="email" name="email" placeholder="Email" required>
    <div id="emailError" style="color:red; font-size: 0.9em;"></div>
    
    <input type="password" id="password" name="password" placeholder="Password" required>
    <div id="passwordError" style="color:red; font-size: 0.9em;"></div>

    <button type="submit" onclick="return validateForm()">Hyr (Login)</button>
</form>

<script>
// C.3 Validim klienti (JS)
function validateForm() {
    let email = document.getElementById('email').value;
    let password = document.getElementById('password').value;
    let isValid = true;
    
    // Reset errors
    document.getElementById('emailError').innerText = "";
    document.getElementById('passwordError').innerText = "";

    if (!email.includes('@')) {
        document.getElementById('emailError').innerText = "Email duhet te permbaje @.";
        isValid = false;
    }
    
    if (password.length < 6) {
        document.getElementById('passwordError').innerText = "Passwordi duhet te kete te pakten 6 karaktere.";
        isValid = false;
    }

    return isValid;
}
</script>

<div style="text-align: center; margin-top: 15px;">
    <a href="{{ route('register') }}" style="text-decoration: none; color: blue;">Nuk keni llogari? Regjistrohuni këtu.</a>
</div>