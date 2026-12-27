@extends('frontend.layouts.app')
@section('content')
    @include('frontend.components.sector-detail', [
        'title' => $solution->title,
        'parentLabel' => 'Solutions',
        'parentUrl' => route('frontend.solutions'),
        'entities' => $solutionEntities,
    ])
@endsection
