<nav style="padding: 15px; background-color: #222; display: flex; gap: 20px; align-items: center;">

    @auth
        <a href="{{ route('courses.index') }}" style="color: white;">
            Courses
        </a>

        <a href="{{ route('students.index') }}" style="color: white;">
            Students
        </a>

        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit">
                Log Out
            </button>
        </form>
    @endauth

    @guest
        <a href="{{ route('register') }}" style="color: white;">
            Register
        </a>

        <a href="{{ route('login') }}" style="color: white;">
            Login
        </a>
    @endguest

</nav>
