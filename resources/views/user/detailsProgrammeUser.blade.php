<!DOCTYPE html>
<html>
  <head> 
    <base href="/public">
    @include('user.css')
  </head>
  <body>
    <header class="header">   
      @include('user.header')
    </header>

    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('user.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="col-lg-12">
            <div class="block">
                <div class="title"><strong>Details du programme</strong></div>
                <div class="col-sm-8">
                    <h1>{{ $programme->titre }}</h1>
                    <p>{{ $programme->contenu }}</p>
                    {{-- <p>{{ $programme->votes_positifs }}</p>
                    <p>{{ $programme->votes_negatifs }}</p> --}}
                    <p>Candidat ID: {{ $programme->candidat_id }}</p>
                    {{-- <div class="title"><strong>Actions</strong></div>
                    <form method="post" action="{{ route('voterPositif', $programme->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-success">J'aime</button>
                    </form>
                
                    <form method="post" action="{{ route('voterNegatif', $programme->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">Je n'aime pas</button>
                    </form> --}}
                </div>
                
            </div>
        </div>
      </div>
        @include('user.footer')
  </body>
</html>



{{-- <div id="myModal{{ $programmes->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><strong id="exampleModalLabel" class="modal-title">{{ $programmes->titre }}</strong>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                {{ $programmes->contenu }}
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-secondary">Close</button>
            </div>
        </div>
    </div>
</div> --}}