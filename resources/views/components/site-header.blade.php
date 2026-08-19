<header class="site-header">
  <a href="#" class="logo">
    <svg class="logo-mark" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M6 25V6C6 4.34315 7.34315 3 9 3H16C19.3137 3 22 5.68629 22 9C22 12.3137 19.3137 15 16 15H10V25" stroke="#18A558" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span class="logo-text">PharmCare</span>
  </a>

  @auth
    @if (auth()->user()->role==='admin')
      <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard</a>
    @else
      <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
    @endif
  @else
      <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
  @endauth
</header>