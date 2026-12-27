<?php
require __DIR__ . '/../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)){
        $sql ='INSERT INTO users (name,email,password) VALUES(:name,:email,:password)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':name' => $name,':email' => $email,':password' => $hash]);
        
    }
    header('Location: login.php');
    exit; 
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign up | AstroNight</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Orbitron:wght@700;800&display=swap" rel="stylesheet">
<script>
  tailwind.config = { theme: { extend: {
    colors: { night: '#030816', panel: '#111a2b', aqua: '#00ead3', violet2: '#a855f7' },
    fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Orbitron', 'sans-serif'] }
  } } }
</script>
<style>
  .sky {
    background:
      radial-gradient(1.5px 1.5px at 20% 30%, #fff, transparent),
      radial-gradient(1px 1px at 70% 15%, #fff, transparent),
      radial-gradient(1.5px 1.5px at 85% 60%, #cfe, transparent),
      radial-gradient(1px 1px at 40% 75%, #fff, transparent),
      radial-gradient(1px 1px at 10% 85%, #fff, transparent),
      radial-gradient(1px 1px at 55% 45%, #fff, transparent),
      radial-gradient(ellipse at 10% 90%, rgba(147,51,234,.5), transparent 55%),
      radial-gradient(ellipse at 90% 10%, rgba(13,148,136,.4), transparent 50%),
      #070d20;
  }
</style>
</head>
<body class="min-h-screen bg-night font-sans text-slate-200 lg:grid lg:grid-cols-2">

  <aside class="sky relative hidden overflow-hidden p-12 lg:flex lg:flex-col lg:justify-between">
    <a href="#" class="font-display text-2xl font-bold text-white">🔭 AstroNight</a>
    <div>
      <h2 class="font-display text-4xl font-extrabold uppercase leading-tight text-white">Explore the universe tonight</h2>
      <p class="mt-4 max-w-md text-slate-300">Reserve time on research-grade telescopes and observe with expert astronomers.</p>
    </div>
    <div class="absolute -right-16 top-24 h-48 w-48 rounded-full bg-gradient-to-br from-slate-100 via-slate-400 to-slate-900 opacity-80" aria-hidden="true"></div>
    <p class="text-sm text-slate-400">Your next session starts with one account.</p>
  </aside>

  <main class="flex min-h-screen items-center justify-center p-6">
    <div class="w-full max-w-md">
      <a href="#" class="mb-8 block text-center font-display text-2xl font-bold text-white lg:hidden">🔭 AstroNight</a>

      <div class="rounded-2xl bg-gradient-to-br from-aqua/60 via-slate-700 to-violet2/70 p-px shadow-[0_0_40px_rgba(0,234,211,.12)]">
        <div class="rounded-2xl bg-panel p-8">

          <h1 id="title" class="mb-6 bg-gradient-to-r from-cyan-300 to-violet2 bg-clip-text font-display text-2xl font-bold text-transparent">Create your account</h1>

          <form id="form" class="space-y-4"   method="post">
            <label class="block text-sm">Full name
              <input name="name" type="text" autocomplete="name" required class="field" placeholder="Your name">
            </label>
            <label class="block text-sm">Email
              <input name="email" type="email" autocomplete="email" required class="field" placeholder="you@example.com">
            </label>
            <label class="block text-sm">Password
              <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required class="field" placeholder="Your password">
            </label>
            <label class="block text-sm">Confirm password
              <input id="confirm" name="confirm" type="password" autocomplete="new-password" required class="field" placeholder="Type it again">
            </label>

            <div class="flex items-center justify-between text-sm">
              <label class="flex items-center gap-2 text-slate-400">
                <input id="show" type="checkbox" class="accent-teal-400"> Show password
              </label>
            </div>

            <label class="flex gap-2 text-sm text-slate-400">
              <input type="checkbox" required class="mt-1 accent-teal-400">
              <span>I agree to the <a href="#" class="text-aqua hover:underline">terms and privacy policy</a></span>
            </label>

            <button id="submit" class="w-full rounded-lg bg-aqua py-3 font-semibold text-night shadow-[0_0_20px_rgba(0,234,211,.35)] transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Create account</button>
            <p id="message" role="status" class="min-h-5 text-center text-sm"></p>
          </form>
          <p class="mt-4 text-center text-sm text-slate-400">Already have an account? <a href="login.php" class="font-semibold text-aqua hover:underline">Log in</a></p>
        </div>
      </div>
    </div>
  </main>

  <style type="text/tailwindcss">
    .field { @apply mt-1 w-full rounded-lg border border-slate-700 bg-night px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-aqua focus:ring-1 focus:ring-aqua; }
  </style>

  <script>
    const $ = id => document.getElementById(id);
    $('show').onchange = e => {
      $('password').type = $('confirm').type = e.target.checked ? 'text' : 'password';
    };
    $('form').onsubmit = e => {
      e.preventDefault();
      const msg = $('message');
      if ($('password').value !== $('confirm').value) {
        msg.className = 'text-center text-sm text-orange-400';
        msg.textContent = 'Passwords do not match.';
        return;
      }
      // TODO: send the data to your backend here
      msg.className = 'text-center text-sm text-emerald-400';
      msg.textContent = 'Form is valid. Connect it to your backend.';
    };
  </script>
</body>
</html>