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
        @if (session()->has('message'))
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
            {{session()->get('message')}}
        </div>
            
        @endif
        <div class="card">
            <div class="card-header">
                <h1>Ajouter un candidat</h1>
            </div>
            <div class="card-body">
                <form action="{{url('ajouterCandidat')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="">Photo</label>
                        <input type="file" name="photo" id="" class="form-control"> 
                    </div>
                    <div class="form-group">
                        <label for="">Prenom</label>
                        <input type="text" name="prenom" id="" class="form-control"> 
                    </div>
                    <div class="form-group">
                        <label for="">Nom</label>
                        <input type="text" name="nom" id="" class="form-control"> 
                    </div>
                    <div class="form-group">
                        <label for=""> Nom Parti</label>
                        <input type="text" name="parti" id="" class="form-control"> 
                    </div>
                    <div class="form-group">
                        <label for="">Programme</label>
                        <input type="text" name="programme" id="" class="form-control"> 
                    </div>
                    <div class="form-group">
                        <button class="btn btn-success">Enregistrer</button>  
                    </div>
                </form>
            </div>
        </div>
      </div>
        @include('admin.footer')
  </body>
</html>