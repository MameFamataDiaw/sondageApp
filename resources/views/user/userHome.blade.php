<!DOCTYPE html>
<html>
  <head> 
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
      @include('user.body')
        @include('user.footer')
  </body>
</html>