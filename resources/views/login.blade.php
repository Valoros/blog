<h1>LOGIN</h1>


<form method="POST" action="{{ route('login') }}">
    @csrf 
    
    <input type="text" name="name" placeholder="Name">
    <br> 

    <input type="email" name="email" placeholder="Email">
    <br>

    <input type="password" name="password" placeholder="Password">
    <br> 

    <button type="submit">ЗАЛОГИНИТЬСЯ!</button>
</form>