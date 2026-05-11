<div>
    <form method="POST" action={{ route('login_user') }}>
        @csrf
        <input type="text" name="username" placeholder="Username" />
        <input type="password" name="password" placeholder="Password" />
        <button>Login</button>
    </form>
</div>