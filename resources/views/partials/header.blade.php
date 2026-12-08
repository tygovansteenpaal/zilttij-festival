<header class="site-header">
    <a href="{{ route('home') }}" class="logo">
        <img src="{{ asset('images/gs-logo.jpg') }}" alt="{{ $festival['name'] }} logo">
        <span>{{ strtoupper($festival['name']) }}<sup>°</sup><br>FESTIVAL</span>
    </a>
    <nav>
        <a class="br" href="{{ route('home') }}#lineup">Line-up</a>
        <span class="spacer"></span>
        <a class="br" href="{{ route('home') }}#stages">Stages</a>
        <a class="br" href="{{ route('home') }}#tickets">Tickets</a>
        <span class="spacer"></span>
        <a class="br keep" href="{{ route('home') }}#tickets">Get tickets</a>
    </nav>
</header>
