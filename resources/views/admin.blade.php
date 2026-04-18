<!DOCTYPE html>
<html>
<head>
    <title>Админка</title>

    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        a { display: inline-block; margin-bottom: 10px; }
    </style>
</head>
<body>

<h2>Результаты</h2>

<a href="/export">Скачать CSV</a>

<table>
    <tr>
        <th>ID</th>
        <th>Тип</th>
        <th>Сумма</th>
        <th>Срок</th>
        <th>Ставка</th>
        <th>Платёж</th>
        <th>Email</th>
    </tr>

    @foreach($results as $r)
    <tr>
        <td>{{ $r->id }}</td>
        <td>{{ $r->type }}</td>
        <td>{{ $r->amount }}</td>
        <td>{{ $r->years }}</td>
        <td>{{ $r->rate }}</td>
        <td>{{ $r->monthly_payment }}</td>
        <td>{{ $r->email }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>