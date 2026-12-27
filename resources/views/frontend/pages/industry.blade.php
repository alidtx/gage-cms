@extends('frontend.layouts.app')
@section('content')
    @include('frontend.components.sector-detail', [
        'title' => $industry->title,
        'parentLabel' => 'Industries',
        'parentUrl' => route('frontend.industries'),
    ])
@endsection
