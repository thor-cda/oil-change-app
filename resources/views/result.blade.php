<div style="font-family: sans-serif; max-width: 400px; margin: 20px auto; text-align: center;">
    <h1>Assessment</h1>
    @if($isDue)
        <h2 style="color: red; border: 2px solid red; padding: 10px;">DUE FOR OIL CHANGE</h2>
    @else
        <h2 style="color: green; border: 2px solid green; padding: 10px;">OIL IS GOOD</h2>
    @endif

    <div style="text-align: left; background: #f4f4f4; padding: 15px; margin-top: 20px;">
        <p><strong>Current:</strong> {{ $check->current_odometer }} km</p>
        <p><strong>Last Change:</strong> {{ $check->previous_change_date }}</p>
        <p><strong>Odometer at Last:</strong> {{ $check->previous_odometer }} km</p>
    </div>

    <p><a href="{{ route('home') }}">← Check another car</a></p>
</div>