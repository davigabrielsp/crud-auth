<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="wvalueth=device-wvalueth, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Hello, world!</title>
  </head>
  <body>
    <section style="padding-top:60px">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <div class="card">
                        <div class="card-header">
                            <a href="{{ route('getPost') }}" class="btn btn-info">Voltar</a>
                        </div>
                        <div class="card-body">
                            @if(Session::has('post_update_error'))
                                <div class="alert alert-danger" role="alert">
                                    {{ Session::get('post_update_error') }}
                                </div>
                            @endif
                            <form action="{{ route('editPost') }}" method="post">
                                @csrf
                                @method('PUT')
                                <input type="hidden" value="{{ $post->id }}" name="id">
                                <div class="form-group">
                                    <label for="title">Titulo</label>
                                    <input type="text" name="title" value="{{ $post->title }}" class="form-control">
                                </div>
                                <div class="form-control">
                                    <input type="text" name="body" value="{{ $post->body }}" class="form-control">
                                </div>
                                <input type="submit" value="ENVIAR" class="btn btn-success">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>
