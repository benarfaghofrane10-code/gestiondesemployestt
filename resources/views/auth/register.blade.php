<html>
<head>
<div class="right">
  <link rel="icone"  href="./img/Tunisie-télécom-696x385.jpg" />
</div>
<title>Formulaire de connexion </title>
    <link rel="stylesheet"  href="{{ asset('css/register.css')}}">
<body>
<div id="login-box">
<form action="{{route('register')}}" method="post">
      @csrf
  <div class="left">
    <h1>Sign up</h1>
    
    <input type="text" name="username" placeholder="Username" />
    <input type="text" name="email" placeholder="E-mail" />
    <input type="password" name="password" placeholder="Password" />
    <input type="password" name="password2" placeholder="Retype password" />
    
    <input type="submit" name="signup_submit" value="Sign me up" />
  </div>
 
</div>
</body>
</head>
</html>