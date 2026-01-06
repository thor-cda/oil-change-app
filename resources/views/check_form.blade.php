<div style="font-family: sans-serif; max-width: 400px; margin: 20px auto;">
    <h1>Oil Change Checker</h1>
    <form action="{{ route('check.store') }}" method="POST">
        @csrf
        <p>Current Odometer (km):<br><input type="number" name="current_odometer" required></p>
        <p>Date of Last Change:<br><input type="date" name="previous_change_date" required></p>
        <p>Odometer at Last Change:<br><input type="number" name="previous_odometer" required></p>
        <button type="submit" style="padding: 10px 20px;">Check Status</button>
    </form>
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    @endif
</div>