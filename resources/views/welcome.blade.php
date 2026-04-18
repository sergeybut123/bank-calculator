<!DOCTYPE html>
<html>
<head>
    <title>Банк калькулятор</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body { font-family: Arial; max-width: 400px; margin: auto; }
        input, select, button { width: 100%; padding: 10px; margin: 5px 0; }
        button { background: black; color: white; border: none; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>Кредитный калькулятор</h2>

<form id="calcForm">
    @csrf

    <select name="type" required>
        <option value="mortgage">Ипотека</option>
        <option value="auto">Автокредит</option>
        <option value="consumer">Потребительский</option>
    </select>

    <input type="number" name="amount" placeholder="Сумма" required>
    <input type="number" name="years" placeholder="Срок (лет)" required>
    <input type="email" name="email" placeholder="Email">

    <button type="submit">Рассчитать</button>
</form>

<h3 id="result"></h3>

<script>
document.getElementById('calcForm').onsubmit = function(e) {
    e.preventDefault();

    fetch('/calculate', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('[name=_token]').value,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            type: document.querySelector('[name=type]').value,
            amount: document.querySelector('[name=amount]').value,
            years: document.querySelector('[name=years]').value,
            email: document.querySelector('[name=email]').value
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('result').innerText =
            "Платёж: " + data.payment + " руб/мес\nДоход: " + data.income;
    })
    .catch(err => {
        document.getElementById('result').innerText = "Ошибка сервера";
    });
};
</script>

</body>
</html>