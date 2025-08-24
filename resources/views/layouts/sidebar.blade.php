<!-- Sidebar simple menu -->
<nav class="space-y-2 text-gray-700">
    <a href="{{ route('dashboard') }}" class="block hover:text-blue-600">Dashboard</a> <br>
    <a href="{{ route('jobs.index') }}" class="block hover:text-blue-600">All Jobs</a> <br>
    <a href="{{ route('applications.index') }}" class="block hover:text-blue-600">All Applications</a> <br>
<form method="POST" action="{{ route('logout') }}" style="display: inline;">
    @csrf
    <button type="submit" class="btn btn-link"
     style="background: none; border: none; padding: 0; color: blue; cursor: pointer;"> 
        Logout
    </button>
</form>
</nav>

