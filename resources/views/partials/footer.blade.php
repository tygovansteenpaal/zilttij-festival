<footer id="contact" class="site-footer">
    <div class="row"><span class="br">{{ $festival['dates'] }}</span><span>{{ $festival['location'] }}</span></div>
    <div class="links">
        <a href="{{ route('home') }}#lineup">Line-up →</a>
        <a href="{{ route('home') }}#tickets">Tickets →</a>
        <a href="{{ $festival['repo'] }}" target="_blank" rel="noopener">Source →</a>
    </div>
    <div class="big">{{ strtoupper($festival['name']) }}°</div>
    <div class="row">
        <span>Fictional festival. Concept site by Tygo van Steenpaal, built with Laravel</span>
        <span>Images generated with Higgsfield</span>
    </div>
</footer>
