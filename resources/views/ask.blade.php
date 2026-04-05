<!DOCTYPE html>
<html>
<head>
    <title>AI Events</title>
</head>
<body>

<h1>Ask about your events</h1>

<form method="POST" action="{{ route('ask.submit') }}">
    @csrf
    <input type="text" name="question" placeholder="Ask something..." required>
    <button type="submit">Ask</button>
</form>

@if(isset($response))
    <h3>Response:</h3>
    <p>{{ $response }}</p>
@endif

</body>
</html>