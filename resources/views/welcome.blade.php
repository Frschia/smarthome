<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .box {
            width: 180px;
            padding: 20px;
            border: 1px solid #aaa;
            border-radius: 12px;
            margin: 10px;
            display: inline-block;
            text-align: center;
        }
        button {
            padding: 6px 15px;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Smart Home Control</h2>

@foreach($devices as $d)
<div class="box">
    <h3>{{ $d->label }}</h3>
    <p>Status: <span id="status{{ $d->id }}">{{ $d->status }}</span></p>

    <button onclick="toggleDevice({{ $d->id }})">Toggle</button>
</div>
@endforeach

<script>
function toggleDevice(id){
    fetch("/toggle/" + id, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("status"+id).innerText = data.status;
    });
}
</script>

</body>
</html>
