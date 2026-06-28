@foreach($videos as $post)
@include('baiviet.partials.video_card', ['post' => $post])
@endforeach