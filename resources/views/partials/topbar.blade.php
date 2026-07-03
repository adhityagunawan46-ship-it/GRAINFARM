<nav class="topbar">

    <div class="topbar-left">

        <h4>@yield('title','Dashboard')</h4>

    </div>

    <div class="topbar-right">

        <span class="me-3">

            <i class="bi bi-person-circle"></i>

            {{ Auth::user()->name }}

        </span>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="btn btn-danger btn-sm">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </button>

        </form>

    </div>

</nav>