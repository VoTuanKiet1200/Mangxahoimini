@foreach($posts as $post)
@include('trangchu.partials.card', ['post' => $post])
@endforeach