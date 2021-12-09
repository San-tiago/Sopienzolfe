@extends('layouts.menu')

@section('content')
<div class="d-flex justify-content-center shadow-sm p-3 mb-4 bg-white w-70 h-auto flex-wrap mx-auto rounded">
    <h3 class="text-dark">Terms & Conditions</h3>
</div>
    @foreach($titles as $title)
        <div class="w-100 h-auto mx-2 bg-white px-3 py-3">
            <h3 class="text-dark align-self-center mb-4">{{$title->title}}</h3>
            @foreach($tnccontents as $content)
                @if($content->title_id == $title->id)
                    <div>
                        <p class="text-secondary">{{$content->content}}</p>
                    </div>
                @endif
            @endforeach
        </div>
    @endforeach
@endsection
