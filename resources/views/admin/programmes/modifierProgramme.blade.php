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
            <div class="title"><strong class="d-block">Modifier le programme</strong></div>
            <div class="block-body">
              <form class="form-horizontal" action="{{url('updateProgramme',$programme->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label">Secteur</label>
                  <div class="col-sm-9">
                     <select name="secteur_id" class="form-control mb-3 mb-3">
                        @foreach ($secteur as $secteurs)
                           <option value="{{ $secteurs->id }}" {{ $programme->secteur_id == $secteurs->id ? 'selected' : '' }}>
                              {{ $secteurs->nomSecteur }}
                           </option>
                        @endforeach
                     </select>
                  </div>
               </div>
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label">Titre</label>
                  <div class="col-sm-9">
                    <input id="" type="text" name="titre" value="{{$programme->titre}}" placeholder="" class="form-control form-control-success">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label">Contenu</label>
                  <div class="col-sm-9">
                    <input id="" name ="contenu" type="text" value="{{$programme->contenu}}" placeholder="" class="form-control form-control-warning">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label">ID du candidat</label>
                  <div class="col-sm-9">
                    <input id="" name="candidat_id" type="text" value="{{$programme->candidat_id}}" placeholder="" class="form-control form-control-warning">
                  </div>
                </div>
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
  </body>
</html>