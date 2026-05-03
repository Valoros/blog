<h1>REGISTER</h1>


<form method="POST" action="{{ route('storeRegister') }}">
    @csrf 
    
    <input type="text" name="name" placeholder="Name">
    <br> 

    <input type="email" name="email" placeholder="Email">
    <br>

    <input type="password" name="password" placeholder="Password">
    <br> 

    <button type="submit">ЗАРЕГАТЬСЯ!</button>
</form>