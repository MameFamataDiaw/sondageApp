<!DOCTYPE html>
<html>
  <head> 
    <base href="/public">
    @include('admin.css')
  </head>
  <body>
    <header class="header">   
      @include('admin.header')
    </header>

    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">

        @if (session()->has('message'))
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
            {{session()->get('message')}}
        </div>
        @endif

        <div class="col-lg-6">
            <div class="block">
              <div class="title"><strong class="d-block">Modier le candidat</strong></div>
              <div class="block-body">
                <form class="form-horizontal" action="{{url('updateCandidat',$candidat->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group row">
                        <label class="col-sm-3 form-control-label"> Ancienne photo</label>
                        <div class="col-sm-9">
                          <img src="C:/Users/HP/OneDrive/Documents/Cours_L3GL/Laravel/{{$candidat->photo}}" alt="">
                        </div>
                      </div>
                  <div class="form-group row">
                    <label class="col-sm-3 form-control-label"> Nouvelle photo</label>
                    <div class="col-sm-9">
                      <input id="inputHorizontalSuccess" type="file" name="photo" value="{{$candidat->photo}}" placeholder="" class="form-control form-control-success">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 form-control-label">Prenom</label>
                    <div class="col-sm-9">
                        <input id="inputHorizontalSuccess" type="text" name="prenom" value="{{$candidat->prenom}}" placeholder="" class="form-control form-control-success">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 form-control-label">Nom</label>
                    <div class="col-sm-9">
                        <input id="inputHorizontalSuccess" type="text" name="nom" value="{{$candidat->nom}}" placeholder="" class="form-control form-control-success">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 form-control-label">Nom parti</label>
                    <div class="col-sm-9">
                        <input id="inputHorizontalSuccess" type="text" name="parti" value="{{$candidat->parti}}" placeholder="" class="form-control form-control-success">
                    </div>
                  </div>
                  {{-- <div class="form-group row">
                    <label class="col-sm-3 form-control-label">Programme</label>
                    <div class="col-sm-9">
                        <input id="inputHorizontalSuccess" type="text" name="programme" value="{{$candidat->programme}}" placeholder="" class="form-control form-control-success">
                    </div>
                  </div> --}}
                  <div class="form-group row">
                    <div class="col-sm-9 ml-auto">
                      <button type="submit" class="btn btn-secondary">Annuler</button>
                      <button type="submit" class="btn btn-primary" value="update">Sauvegarder les modifications</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
      </div>
        @include('admin.footer')
    </div>
  </body>
</html>