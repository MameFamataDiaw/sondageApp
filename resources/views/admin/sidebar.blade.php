<nav id="sidebar">
    <!-- Sidebar Header-->
    <div class="sidebar-header d-flex align-items-center">
      {{-- <div class="avatar"><img src="admincss/img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div> --}}
      <div class="title">
        <h1 class="h5"></h1>
        <p></p>
      </div>
    </div>
    <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
    <ul class="list-unstyled">
            <li class="active"><a href="{{url('/home')}}"> <i class="icon-home"></i>Home </a></li>
            {{-- <li><a href="{{url('programmePage')}}"> <i class="icon-grid"></i>Programmes</a></li>
            <li><a href="charts.html"> <i class="fa fa-bar-chart"></i>Charts </a></li>
            <li><a href="forms.html"> <i class="icon-padnote"></i>Forms </a></li> --}}
            <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Candidats </a>
                <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                  <li><a href="{{url('listeCandidats')}}">Listes des candidats</a></li>
                  <li><a href="{{url('ajouterCandidat')}}">Ajouter un candidat</a></li>
                  {{-- <li><a href="{{url('modifierCandidat')}}">Modifier un candidat</a></li> --}}
                </ul>
              </li>
            <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Programmes </a>
              <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                <li><a href="{{url('listeProgrammes')}}">Listes des programmes</a></li>
                <li><a href="{{url('ajouterProgramme')}}">Ajouter un programme</a></li>
                {{-- <li><a href="{{url('modifierProgramme')}}">Modifier un programme</a></li> --}}
              </ul>
            </li>
            {{-- <li><a href="login.html"> <i class="icon-logout"></i>Login page </a></li> --}}
    </ul>{{--<span class="heading">Extras</span> --}}
    {{-- <ul class="list-unstyled">
      <li> <a href="#"> <i class="icon-settings"></i>Demo </a></li>
      <li> <a href="#"> <i class="icon-writing-whiteboard"></i>Demo </a></li>
      <li> <a href="#"> <i class="icon-chart"></i>Demo </a></li>
    </ul> --}}
  </nav>