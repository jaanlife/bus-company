<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" x-data="themeHandler()" :class="darkMode?'dark':''">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SmartTransport Pro</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 flex items-center justify-center h-screen">
    <div class="w-full max-w-md p-8 bg-white dark:bg-gray-800 rounded shadow-lg animate-fade-in">
        <h2 class="text-3xl font-bold text-center mb-6">Register</h2>
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <input type="text" name="name" placeholder="Full Name" required class="w-full p-3 rounded border dark:border-gray-600">
            <input type="email" name="email" placeholder="Email" required class="w-full p-3 rounded border dark:border-gray-600">
            <input type="password" name="password" placeholder="Password" required class="w-full p-3 rounded border dark:border-gray-600">
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required class="w-full p-3 rounded border dark:border-gray-600">
            <select name="role_id" required class="w-full p-3 rounded border dark:border-gray-600">
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded hover:bg-indigo-500 font-bold">Register</button>
        </form>
        <p class="text-center mt-4">Already have an account? <a href="{{ route('login') }}" class="text-indigo-500 hover:underline">Login</a></p>
    </div>

<script>
function themeHandler() {
    return { darkMode: localStorage.getItem('darkMode')==='true', toggleDarkMode(){ this.darkMode=!this.darkMode; localStorage.setItem('darkMode', this.darkMode)} }
}
</script>
</body>
</html>
