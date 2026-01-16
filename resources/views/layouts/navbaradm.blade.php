<!doctype html>
<html lang="en">
  <head>
  	<title>Office Marine Marchande et Ports</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
		
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="{{asset('css/style6.css')}}">
  </head>
  <body>
		
		<div class="wrapper d-flex align-items-stretch">
			<nav id="sidebar">
				<div class="custom-menu">
					<button type="button" id="sidebarCollapse" class="btn btn-primary">
	        </button>
        </div>
	  		<div class="img bg-wrap text-center py-4" style="background-image: url('/img/ommp.jpg');">
	  			<div class="user-logo">
	  				<div class="img" style="background-image: url('/img/perso.jpg');"></div>
	  				<h3>{{ Auth::user()->name }}</h3>
	  			</div>
	  		</div>
        <ul class="list-unstyled components mb-5">
          <li class="active">
            <a href="{{ url('webmaster/home') }}"><span class="fa fa-home mr-3"></span> Acceuil</a>
          </li>
          <li>
            <a href="{{ url('listeuser') }}"><span class="fa fa-user mr-3"></span> liste des utilisateurs</a>
          </li>
          <li>
            <a href="{{ url('acces') }}"><span class="fa fa-cog mr-3"></span> gérer l'accés</a>
          </li>

          <li>
            <a href="{{ url('distr') }}"><span class="fa fa-user-plus mr-3"></span> répartition travailleurs</a>
          </li>
         
          <li>
            <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                                     <span class="fa fa-sign-out mr-3">
                                                       <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form></span> Déconnexion</a>
          </li>
        </ul>

    	</nav>

        <!-- Page Content  -->
      <div id="content" class="p-4 p-md-5 pt-5">
      @include('includes.messages')
            @yield('content')
      </div>
		</div>

    <script src="{{asset('js/jquery.min.js')}}"></script>
    <script src="{{asset('js/popper.js')}}"></script>
    <script src="{{asset('js/bootstrap.min.js')}}"></script>
    <script src="{{asset('js/main.js')}}"></script>
  </body>
</html>