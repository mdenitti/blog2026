<h1>Home</h1>
@foreach($users as $user)
	<p>Hello, {{ $user['name'] }}! Your email is {{ $user['email'] }}.</p>
@endforeach