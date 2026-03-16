<div>
    <h1>Our team</h1>

    @foreach ($teams as $team)
        name: {{ $team['name'] }}
        <br>
        email: {{$team['email']}}
        <hr>
    
    @endforeach

</div>
