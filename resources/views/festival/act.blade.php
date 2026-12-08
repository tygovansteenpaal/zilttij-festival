@extends('layouts.app')

@section('title', $act['name'] . ' | ' . $festival['name'] . ' Festival')
@section('body-class', 'is-act')

@section('content')
    <section class="act" style="--act: {{ $act['color'] }}">
        <figure class="act-photo"><img src="{{ asset('images/' . $act['image']) }}" alt="{{ $act['name'] }} on stage"></figure>
        <div class="act-body">
            <a class="br back" href="{{ route('home') }}#lineup">Back to line-up</a>
            <h1>{{ $act['name'] }}</h1>
            <dl>
                <div><dt>[ Genre ]</dt><dd>{{ $act['genre'] }}</dd></div>
                <div><dt>[ Day ]</dt><dd>{{ $act['day'] }}</dd></div>
                <div><dt>[ Stage ]</dt><dd>{{ $act['stage'] }}</dd></div>
                <div><dt>[ Time ]</dt><dd>{{ $act['time'] }}</dd></div>
            </dl>
            <p>{{ $act['bio'] }}</p>
            <a class="next" href="{{ route('act', $next['slug']) }}">
                <span class="br">Next act</span>
                <b>{{ $next['name'] }} →</b>
            </a>
        </div>
    </section>
@endsection
