@extends('layouts.app')

@section('content')
    <div id="loader" aria-hidden="true">
        <div class="col">
            @foreach ($headliners as $i => $act)
                <div style="animation-delay: {{ $i * 0.12 }}s">[0{{ $i + 1 }}] {{ $act['name'] }}</div>
            @endforeach
        </div>
        <div class="bar"></div>
        <div class="col right">
            @foreach ($support as $i => $act)
                <div style="animation-delay: {{ $i * 0.12 }}s">{{ $act['name'] }} [0{{ $i + 1 }}]</div>
            @endforeach
        </div>
    </div>

    <section class="reel" id="lineup" data-acts="{{ $reelActs->toJson() }}">
        <div class="photo" id="photo"></div>
        <div class="tint" id="tint"></div>
        <div class="shade"></div>
        <div class="lists">
            <div>
                <h4>headliners</h4>
                <ul>
                    @foreach ($headliners as $i => $act)
                        <li data-i="{{ $i }}"><span>[ 0{{ $i + 1 }} ]</span>{{ $act['name'] }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4>also playing</h4>
                <ul>
                    @foreach ($support as $i => $act)
                        <li data-i="{{ $headliners->count() + $i }}"><span>[ 0{{ $i + 1 }} ]</span>{{ $act['name'] }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="info">
            <div class="meta">
                <p><b>[ Genre ]</b><span id="mGenre"></span></p>
                <p><b>[ When ]</b><span id="mWhen"></span></p>
                <div class="desc" id="mDesc"></div>
                <div class="ctrl"><button id="prev" type="button">BACK →</button><button id="next" type="button">NEXT →</button><a id="mOpen" href="#">OPEN →</a></div>
            </div>
            <div><h2 id="mTitle"></h2><a class="thumb" id="thumb" href="#" aria-label="Open act"></a></div>
        </div>
    </section>

    <section class="about" id="about">
        <div class="hello">SAND.<br>SALT.<br>BASS.</div>
        <div class="txt">
            <p>{{ $festival['tagline'] }}. {{ $festival['dates'] }}.</p>
            <p>Three stages between the dunes and the water, open from the afternoon until the sun comes back up.</p>
            <small>{{ $festival['location'] }}</small>
        </div>
    </section>
    <div class="ribbon">
        <a class="br" href="#lineup">Line-up</a><a class="br" href="#stages">Stages</a><a class="br" href="#tickets">Tickets</a>
    </div>

    <section class="stairs" id="stairs">
        <div class="sticky">
            @foreach ($acts->take(5) as $i => $act)
                <div class="step" style="top: {{ 52 + $i * 9 }}vh; width: {{ $i === 4 ? 'calc(100vw - 32px)' : (34 + $i * 16) . 'vw' }}; background-image: url('{{ asset('images/' . $act['image']) }}')"></div>
            @endforeach
            <div class="statement" id="statement">®Three days<br>of music where<br>the land<br>meets the sea</div>
        </div>
    </section>

    <section class="facts">
        <div><div class="n" data-count="{{ $days }}">0</div><div class="l">Days</div></div>
        <div><div class="n" data-count="{{ count($festival['stages']) }}">0</div><div class="l">Stages</div></div>
        <div><div class="n" data-count="{{ $acts->count() }}">0</div><div class="l">Acts announced</div></div>
    </section>

    <section class="block" id="stages">
        <h3>[ Stages ]</h3>
        <div class="bgrid">
            @foreach ($festival['stages'] as $stage)
                <figure>
                    <img src="{{ asset('images/' . $stage['image']) }}" alt="{{ $stage['name'] }} stage" loading="lazy">
                    <figcaption><b>{{ $stage['name'] }}</b><span>{{ $stage['about'] }}</span></figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    <section class="block" id="tickets">
        <h3>[ Tickets ]</h3>
        <div class="tickets">
            @foreach ($festival['tickets'] as $ticket)
                <div class="ticket">
                    <span class="br">{{ $ticket['note'] }}</span>
                    <b>{{ $ticket['name'] }}</b>
                    <strong>€{{ $ticket['price'] }}</strong>
                </div>
            @endforeach
        </div>
        <p class="note">Golfslag is not a real festival. These tickets are part of the concept and cannot be bought.</p>
    </section>

    <section class="marquee" aria-label="Genres">
        <div class="cap">On the line-up</div>
        <div class="track">
            @foreach ([1, 2] as $loopRound)
                @foreach ($acts as $act)
                    <span>{{ $act['genre'] }}</span>
                @endforeach
            @endforeach
        </div>
    </section>
@endsection
