<nav class="navbar navbar-expand bg-body-tertiary">
  <div class="container-fluid">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{route('activities.index')}}">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{route('abaut')}}">Sobre nosotros</a>
        </li>
        <a href="{{ route('activities.create')}}" class="btn btn-primary">Crear actividad</a>
    </ul>
  </div>
</nav>