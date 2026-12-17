<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - Bakery Marketplace</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pesanan-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/profil-user.css') }}">
</head>
<body>

@include('user::components.sidebar')

  <main class="main">
    <section class="order-box">
      <header class="order-header">
        <h1>Profil</h1>
      </header>

      <div class="profile-body">
        @if(session('success'))
          <p class="alert success">{{ session('success') }}</p>
        @endif

        @if($errors->any())
          <div class="alert error">
            @foreach($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
          @csrf
          @method('PATCH')
          <h2>Data Diri</h2>

          <label for="name">Nama</label>
          <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>

          <label for="email">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>

          <label for="no_hp">No. HP</label>
          <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">

          <button type="submit">Simpan</button>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="profile-form">
          @csrf
          @method('PATCH')
          <h2>Ganti Password</h2>

          <label for="current_password">Password Lama</label>
          <input id="current_password" type="password" name="current_password" required>

          <label for="password">Password Baru</label>
          <input id="password" type="password" name="password" minlength="8" required>

          <label for="password_confirmation">Ulangi Password Baru</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required>

          <button type="submit">Ganti Password</button>
        </form>

        @if(Route::has('logout'))
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">Keluar</button>
          </form>
        @endif
      </div>
    </section>
  </main>

</body>
</html>