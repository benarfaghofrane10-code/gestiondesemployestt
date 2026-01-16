<html>
<head>
<link rel="icon"  href="./img/Tunisie-télécom-696x385.jpg" />
<title>Formulaire de connexion </title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/login.css')}}">
<body>
    <div class="loginbox">
    <img src="{{ asset('img/user.png')}}" class="avatar">
        <h1>Connectez-vous ici</h1>
        <form action="{{route('login')}}" method="post">
         @csrf
            <p>Email</p>
            <input type="text" name="email" placeholder="Entrer Votre Email">
            <p>Mot de passe</p>
            <input type="password" name="password" placeholder="Entrer Votre Passe">
            <input type="submit" name="" value="Login">
            @include('includes.messages')
            <a href="{{route('register')}}">Vous n'avez pas de compte ?</a>
        </form>
        
    </div>

</body>
</head>
</html>
