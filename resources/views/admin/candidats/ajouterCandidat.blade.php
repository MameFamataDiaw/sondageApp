<!DOCTYPE html>
<html>
  <head> 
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
        <div class="col-lg-6">
          <div class="block">
            <div class="title"><strong class="d-block">Ajouter un candidat</strong></div>
            <div class="block-body">
                @if (session()->has('message'))
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                    {{session()->get('message')}}
                </div>
                @endif
                <form class="form-horizontal" action="{{url('ajouterCandidat')}}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="form-group row">
                      <label class="col-sm-3 form-control-label" for="">Photo</label>
                      <div class="col-sm-9">
                        <input type="file" name="photo" id="" class="form-control form-control-success">
                      </div>
                  </div>
                  <div class="form-group row">
                      <label class="col-sm-3 form-control-label" for="">Prenom</label>
                      <div class="col-sm-9">
                        <input type="text" name="prenom" id="" class="form-control form-control-success"> 
                      </div>
                  </div>
                  <div class="form-group row">
                      <label class="col-sm-3 form-control-label" for="">Nom</label>
                      <div class="col-sm-9">
                        <input type="text" name="nom" id="" class="form-control form-control-success"> 
                      </div>
                  </div>
                  <div class="form-group row">
                      <label class="col-sm-3 form-control-label" for=""> Nom Parti</label>
                      <div class="col-sm-9">
                        <input wire:model="parti" type="text" name="parti" id="" class="form-control form-control-success"> 
                      </div>
                      <livewire:check-parti />
                  </div>
                  <div class="form-group row">
                    <div class="col-sm-9 offset-sm-3">
                      <input type="submit" value="Enregistrer" class="btn btn-primary">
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