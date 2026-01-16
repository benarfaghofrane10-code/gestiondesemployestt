<!DOCTYPE html>
<!-- Created By CodingNepal - www.codingnepalweb.com -->
<html>
<head>
       <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link href="https://fonts.googleapis.com/css2?family=Arapey:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.typekit.net/zws6eqh.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon"  href="./img/Tunisie-télécom-696x385.jpg" />

    <title>telecom</title>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</head>
<body>

  <nav class="navbar">
    <div class="content">
      <div class="logo"><a href="#">Tunisie Telecom</a></div>
      <ul class="menu-list">
        <div class="icon cancel-btn">
          <i class="fas fa-times"></i>
        </div>
        <li><a  href="#home">Home</a></li>
        <li><a   href="#a_propos">A Propos</a></li>
      
        
        <li><a href="#contact">Contact</a></li>
        @guest
                            @if (Route::has('login'))
        <li><a href="{{ url('login') }}">login</a></li>
        @endif
                            @if (Route::has('register'))
        <li><a href="{{ url('register') }}">register</a></li>
        @endif
       
        @else
        @if(Auth::user()->type=="webmaster")
        <li><a href="{{ url('admin/home') }}">Dashbord</a></li>
        <li><a href="{{ url('home') }}">Dashbord</a></li>
        @endif
        @endguest
      </ul>
      <div class="icon menu-btn">
        <i class="fas fa-bars"></i>
      </div>
      
    </div>
  </nav>
  <div class="tt">
</div>
<footer class="ss">
 <p> Tous droits réservés © 2016 -  <a href="www.tunisietelecom.tn" >www.tunisietelecom.tn</a> - Informations légales - Plan du site</p>
</footer>
  
  <script>
    const body = document.querySelector("body");
    const navbar = document.querySelector(".navbar");
    const menu = document.querySelector(".menu-list");
    const menuBtn = document.querySelector(".menu-btn");
    const cancelBtn = document.querySelector(".cancel-btn");
    menuBtn.onclick = ()=>{
      menu.classList.add("active");
      menuBtn.classList.add("hide");
      cancelBtn.classList.add("show");
      body.classList.add("disabledScroll");
    }
    cancelBtn.onclick = ()=>{
      menu.classList.remove("active");
      menuBtn.classList.remove("hide");
      cancelBtn.classList.remove("show");
      body.classList.remove("disabledScroll");
    }

    window.onscroll = ()=>{
      this.scrollY > 20 ? navbar.classList.add("sticky") : navbar.classList.remove("sticky");
    }
  </script>

</body>
</html>