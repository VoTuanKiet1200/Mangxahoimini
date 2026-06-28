@foreach($sanPhams as $sp)
@include('sanpham.partials.card', ['sp' => $sp])
@endforeach